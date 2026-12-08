<?php
declare(strict_types=1);

/**
 * Cache busting: a new upload is what everyone sees, straight away.
 *
 * Stylesheets, scripts and pictures already carry the upload's version in their address, and the
 * service worker and page cache are named for it. This covers the rest:
 *
 * - The first request after a new zip goes up empties PHP's code cache (OPcache), our own page
 *   cache and LiteSpeed's server cache, once.
 * - Pages tell LiteSpeed never to keep them; they come from PHP every time.
 * - A visitor whose browser last saw an older upload gets the old files cleared from their browser
 *   cache on their next page (once per upload; logins and saved choices are left alone).
 * - The layout carries the version, so a page left open in a tab, or brought back from the
 *   back/forward cache, checks /version and reloads itself when a newer upload is live.
 */
final class Fresh
{
    private const COOKIE = 'wwm_v';

    public static function run(): void
    {
        $v = App::version();
        if (!headers_sent()) {
            header('X-LiteSpeed-Cache-Control: no-cache');
        }
        self::server($v);
        self::browser($v);
    }

    /** Once per upload: clear what the server holds from the previous one. */
    private static function server(string $v): void
    {
        $was = Db::val("SELECT v FROM settings WHERE k = 'live_version'");
        if ((string) $was === $v) {
            return;
        }
        // Of two requests arriving together, only the one whose write changes the row goes on.
        $won = $was === null
            ? Db::run("INSERT IGNORE INTO settings (k, v) VALUES ('live_version', ?)", [$v])
            : Db::run("UPDATE settings SET v = ? WHERE k = 'live_version' AND (v IS NULL OR v <> ?)", [$v, $v]);
        if ($won !== 1) {
            return;
        }
        if (function_exists('opcache_reset')) {
            @opcache_reset();
        }
        PageCache::clear();
        if (!headers_sent()) {
            header('X-LiteSpeed-Purge: *');
        }
    }

    /** Once per upload per visitor: drop the old upload's files from their browser cache. */
    private static function browser(string $v): void
    {
        $seen = (string) ($_COOKIE[self::COOKIE] ?? '');
        if ($seen === $v || headers_sent()) {
            return;
        }
        if ($seen !== '' && !empty($_SERVER['HTTPS'])) {
            header('Clear-Site-Data: "cache"');
        }
        setcookie(self::COOKIE, $v, [
            'expires'  => time() + 31536000,
            'path'     => '/',
            'secure'   => !empty($_SERVER['HTTPS']),
            'httponly' => false,
            'samesite' => 'Lax',
        ]);
    }
}
