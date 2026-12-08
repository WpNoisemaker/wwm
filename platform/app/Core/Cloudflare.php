<?php
declare(strict_types=1);

/**
 * Cloudflare, in front of the site. HQ saves the zone and an API token once (HQ → Settings); from
 * then on HQ can check the connection and empty Cloudflare's cache by hand, and, when switched on,
 * Cloudflare's cache is emptied once by itself the first time a page loads after a new upload.
 *
 * Plain HTTPS calls to Cloudflare's v4 API, like Drive and Bachs: nothing to install on shared
 * hosting. The token needs only two permissions on the zone: Zone · Zone · Read and
 * Zone · Cache Purge · Purge. Nothing here ever stops a page: every failure comes back as a message.
 */
final class Cloudflare
{
    private const API = 'https://api.cloudflare.com/client/v4';

    /**
     * Cloudflare's own addresses (cloudflare.com/ips). CF-Connecting-IP is only believed on a request
     * from one of these, so a visitor who reaches the server directly cannot choose their own address.
     */
    private const EDGE = [
        '173.245.48.0/20', '103.21.244.0/22', '103.22.200.0/22', '103.31.4.0/22', '141.101.64.0/18',
        '108.162.192.0/18', '190.93.240.0/20', '188.114.96.0/20', '197.234.240.0/22', '198.41.128.0/17',
        '162.158.0.0/15', '104.16.0.0/13', '104.24.0.0/14', '172.64.0.0/13', '131.0.72.0/22',
        '2400:cb00::/32', '2606:4700::/32', '2803:f800::/32', '2405:b500::/32', '2405:8100::/32',
        '2a06:98c0::/29', '2c0f:f248::/32',
    ];

    /** What Cloudflare's zone statuses mean, in plain words. */
    private const STATUS = [
        'active'       => 'active, so visitors reach the site through Cloudflare',
        'pending'      => 'pending: Cloudflare is waiting for the domain\'s name servers to be changed at the registrar',
        'initializing' => 'still being set up by Cloudflare',
        'moved'        => 'moved: the domain\'s name servers no longer point to Cloudflare',
        'deactivated'  => 'switched off in Cloudflare',
        'deleted'      => 'deleted in Cloudflare',
    ];

    /* ------------------------------------------------------------------------ saved settings */

    public static function zone(): string
    {
        return trim(Site::setting('cf_zone'));
    }

    public static function token(): string
    {
        return trim(Site::setting('cf_token'));
    }

    public static function configured(): bool
    {
        return self::zone() !== '' && self::token() !== '';
    }

    public static function trustIp(): bool
    {
        return Site::setting('cf_trust_ip') === '1';
    }

    public static function autoPurge(): bool
    {
        return Site::setting('cf_auto_purge') === '1';
    }

    /** Turnstile is not used by any form yet; the keys are only kept until it is. */
    public static function turnstileSiteKey(): string
    {
        return trim(Site::setting('cf_turnstile_site'));
    }

    public static function turnstileSecret(): string
    {
        return trim(Site::setting('cf_turnstile_secret'));
    }

    /** "••••1234" for a saved secret, so HQ can tell which one is saved. Never more than the last four. */
    public static function hint(string $key): string
    {
        $v = trim(Site::setting($key));
        return $v === '' ? '' : '••••' . (strlen($v) > 12 ? substr($v, -4) : '');
    }

    /** The last check and the last purge, as saved: ['ok' => bool, 'msg' => string, 'at' => 'Y-m-d H:i:s', ...]. */
    public static function last(string $what): array
    {
        $j = json_decode(Site::setting($what === 'purge' ? 'cf_last_purge' : 'cf_checked'), true);
        return is_array($j) ? $j : [];
    }

    /* ---------------------------------------------------------------------------- the API */

    /** @return array{ok:bool,msg:string,name?:string,status?:string} */
    public static function test(): array
    {
        if (!self::configured()) {
            return ['ok' => false, 'msg' => 'Add the Zone ID and an API token first.'];
        }
        [$st, $j, $err] = self::call('GET', '/zones/' . rawurlencode(self::zone()));
        if ($st === 200 && !empty($j['success'])) {
            $name   = (string) ($j['result']['name'] ?? '');
            $status = (string) ($j['result']['status'] ?? '');
            $r = ['ok' => true, 'name' => $name, 'status' => $status,
                  'msg' => 'Cloudflare is connected. ' . ($name !== '' ? $name : 'The zone') . ' is ' . (self::STATUS[$status] ?? ($status !== '' ? $status : 'there')) . '.'];
        } else {
            $r = ['ok' => false, 'msg' => self::why($st, $j, $err)];
        }
        self::put('cf_checked', (string) json_encode($r + ['at' => date('Y-m-d H:i:s')]));
        return $r;
    }

    /**
     * Empty Cloudflare's whole cache for the zone. $how is 'hq' for the button, 'upload' for the
     * automatic purge after a new upload; either way the outcome is kept for HQ to see.
     *
     * @return array{ok:bool,msg:string}
     */
    public static function purgeAll(string $how = 'hq'): array
    {
        if (!self::configured()) {
            $r = ['ok' => false, 'msg' => 'Add the Zone ID and an API token first.'];
        } else {
            [$st, $j, $err] = self::call('POST', '/zones/' . rawurlencode(self::zone()) . '/purge_cache', ['purge_everything' => true]);
            $r = $st === 200 && !empty($j['success'])
                ? ['ok' => true, 'msg' => 'Cloudflare\'s cache is emptied.']
                : ['ok' => false, 'msg' => self::why($st, $j, $err)];
        }
        self::put('cf_last_purge', (string) json_encode($r + ['at' => date('Y-m-d H:i:s'), 'how' => $how, 'version' => App::version()]));
        return $r;
    }

    /**
     * Called on every page load, so when nothing has changed it costs one small query. The first
     * load after a new upload claims the new version, so only one request ever tries and a failure
     * is not tried again on every page, then empties Cloudflare's cache after the page has gone out.
     */
    public static function afterUpload(): void
    {
        $s = array_column(Db::all("SELECT k, v FROM settings WHERE k IN ('cf_auto_purge', 'cf_last_version')"), 'v', 'k');
        $v = App::version();
        if (($s['cf_auto_purge'] ?? '') !== '1' || (string) ($s['cf_last_version'] ?? '') === $v) {
            return;
        }
        // Of two requests arriving together, only the one whose write changes the row goes on.
        $won = array_key_exists('cf_last_version', $s)
            ? Db::run("UPDATE settings SET v = ? WHERE k = 'cf_last_version' AND (v IS NULL OR v <> ?)", [$v, $v])
            : Db::run("INSERT IGNORE INTO settings (k, v) VALUES ('cf_last_version', ?)", [$v]);
        if ($won !== 1 || !self::configured()) {
            return;
        }
        App::later(static function (): void {
            $r = self::purgeAll('upload');
            PageCache::clear();
            if (!$r['ok']) {
                error_log('[wwm] cloudflare purge after upload: ' . $r['msg']);
            }
        });
    }

    /** True when an address is one of Cloudflare's own. */
    public static function edge(string $ip): bool
    {
        $bin = @inet_pton($ip);
        if ($bin === false) {
            return false;
        }
        foreach (self::EDGE as $cidr) {
            [$net, $bits] = explode('/', $cidr);
            $n = (string) @inet_pton($net);
            if (strlen($n) !== strlen($bin)) {
                continue;   // IPv4 against IPv6
            }
            $bytes = intdiv((int) $bits, 8);
            $rest  = (int) $bits % 8;
            if (substr($bin, 0, $bytes) !== substr($n, 0, $bytes)) {
                continue;
            }
            if ($rest === 0) {
                return true;
            }
            $mask = (0xff << (8 - $rest)) & 0xff;
            if ((ord($bin[$bytes]) & $mask) === (ord($n[$bytes]) & $mask)) {
                return true;
            }
        }
        return false;
    }

    /** @return array{0:int,1:array,2:string} HTTP status (0 when Cloudflare was never reached), the decoded reply, and what went wrong on the way. */
    private static function call(string $method, string $path, ?array $body = null): array
    {
        if (!function_exists('curl_init')) {
            return [0, [], 'no-curl'];
        }
        $key = self::token();
        $email = trim(Site::setting('cf_email'));
        // An API token goes in a Bearer header; the older Global API Key (37 hex characters) needs the account email.
        $auth = $email !== '' && preg_match('/^[a-f0-9]{37}$/', $key)
            ? ['X-Auth-Email: ' . $email, 'X-Auth-Key: ' . $key]
            : ['Authorization: Bearer ' . $key];
        $c = curl_init(self::API . $path);
        if ($c === false) {
            return [0, [], 'no-curl'];
        }
        curl_setopt_array($c, [
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => array_merge($auth, ['Accept: application/json', 'Content-Type: application/json']),
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_USERAGENT      => 'TopWeddingsAfrica/' . App::version(),
        ]);
        if ($body !== null) {
            curl_setopt($c, CURLOPT_POSTFIELDS, (string) json_encode($body));
        }
        $raw = curl_exec($c);
        $st  = (int) curl_getinfo($c, CURLINFO_HTTP_CODE);
        $err = $raw === false ? curl_error($c) : '';
        unset($c);
        $j = is_string($raw) ? json_decode($raw, true) : null;
        return [$raw === false ? 0 : $st, is_array($j) ? $j : [], $err];
    }

    /** Why a call failed, in words HQ can act on. Cloudflare's own words are added where they help. */
    private static function why(int $st, array $j, string $err): string
    {
        if ($err === 'no-curl') {
            return 'This server cannot make web requests because PHP\'s curl extension is missing. Ask your host to turn it on.';
        }
        if ($st === 0) {
            return 'Could not reach Cloudflare' . ($err !== '' ? ' (' . mb_substr($err, 0, 160) . ')' : '')
                 . '. The server may not be allowed to make outside connections, or Cloudflare is having trouble. Try again in a few minutes.';
        }
        $codes = [];
        $said  = [];
        foreach ((array) ($j['errors'] ?? []) as $e) {
            if (is_array($e)) {
                $codes[] = (int) ($e['code'] ?? 0);
                if (!empty($e['message']) && is_string($e['message'])) {
                    $said[] = $e['message'];
                }
            }
        }
        $quote = $said ? ' Cloudflare said: "' . mb_substr(implode('; ', $said), 0, 200) . '".' : '';
        if (array_intersect($codes, [7003, 7000, 1001]) || $st === 404) {
            return 'Cloudflare could not find that Zone ID. Copy it again from your site\'s Overview page in Cloudflare.' . $quote;
        }
        if ($st === 401 || $st === 403 || array_intersect($codes, [6003, 6111, 9103, 9106, 9109, 10000])) {
            return 'Cloudflare did not accept the API token for this zone. Check that it was copied in full, that it has the Zone Read and Cache Purge permissions, and that this site is chosen under Zone Resources.' . $quote;
        }
        if ($st === 429) {
            return 'Cloudflare says there have been too many requests. Wait a few minutes and try again.';
        }
        return 'Cloudflare did not do it (HTTP ' . $st . ').' . $quote;
    }

    private static function put(string $k, string $v): void
    {
        Db::run('INSERT INTO settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)', [$k, $v]);
    }
}
