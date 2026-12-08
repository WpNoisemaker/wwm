<?php
declare(strict_types=1);

/**
 * Love Shop orders paid online, through Bachs, the same way guests send a couple a gift (Transfers).
 * The shop has its own Bachs account number. Each order gets an exact amount carrying a few kobo no
 * other waiting order is using (₦12,500.37) and a short code for the transfer description. The
 * customer's order page waits; Bachs' signed collection.succeeded webhook marks the order paid and
 * the page turns into a thank-you. HQ can also mark an order paid by hand.
 */
final class ShopOrder
{
    public const WAIT_MINUTES = 60;
    public const MAX_QTY = 20;

    public static function table(): void
    {
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;
        Db::run("CREATE TABLE IF NOT EXISTS shop_orders (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT, code VARCHAR(12) NOT NULL, product_id INT UNSIGNED NULL,
            product VARCHAR(200) NOT NULL DEFAULT '', qty SMALLINT UNSIGNED NOT NULL DEFAULT 1, options VARCHAR(500) NOT NULL DEFAULT '',
            amount_kobo BIGINT NOT NULL DEFAULT 0, user_id INT UNSIGNED NULL, name VARCHAR(160) NOT NULL DEFAULT '',
            email VARCHAR(190) NOT NULL DEFAULT '', phone VARCHAR(40) NOT NULL DEFAULT '', address VARCHAR(500) NOT NULL DEFAULT '',
            status ENUM('pending','paid','expired','cancelled') NOT NULL DEFAULT 'pending', gateway VARCHAR(20) NOT NULL DEFAULT 'bachs',
            gateway_ref VARCHAR(190) NOT NULL DEFAULT '', sender VARCHAR(160) NOT NULL DEFAULT '',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, paid_at DATETIME NULL,
            PRIMARY KEY (id), UNIQUE KEY uq_code (code), KEY ix_wait (status, amount_kobo), KEY ix_ref (gateway_ref)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    /** @return array{number:string,bank:string,name:string} The shop's own Bachs account number. */
    public static function account(): array
    {
        return [
            'number' => (string) preg_replace('/\D/', '', Site::setting('shop_va_number', '')),
            'bank'   => Site::setting('shop_va_bank', ''),
            'name'   => Site::setting('shop_va_name', 'Top Weddings Africa'),
        ];
    }

    /**
     * Customers can pay online when Bachs is connected, the shop has its account number and the
     * webhook secret is there (without it, a payment would arrive but the order would never know).
     */
    public static function online(): bool
    {
        return self::missing() === '';
    }

    /** What HQ still has to set up before customers can pay online, or '' when nothing is missing. */
    public static function missing(): string
    {
        if (!Bachs::on()) {
            return 'Bachs is not connected. Add the Bachs secret key in HQ → Settings.';
        }
        if (trim(Site::setting('bachs_whsec', '')) === '') {
            return 'The Bachs webhook signing secret is missing. Add it in HQ → Settings, so paid orders are confirmed.';
        }
        if (self::account()['number'] === '') {
            return 'The shop has no account number yet. Get one from Bachs below, or enter the one from your Bachs dashboard.';
        }
        return '';
    }

    /** Ask Bachs for the shop's own account number, on the platform's account (no couple's). Returns '' or what went wrong. */
    public static function setup(): string
    {
        if (!Bachs::on()) {
            return 'Bachs is not connected yet. Add the secret key in HQ → Settings first.';
        }
        [$code, $j] = Bachs::call('POST', '/v1/virtual-accounts', ['currency' => 'NGN']);
        $va = (array) ($j['data'] ?? $j);
        if ($code >= 300 || empty($va['account_number'])) {
            $m = $j['message'] ?? ($j['error']['message'] ?? ($j['error'] ?? 'Bachs did not say why.'));
            return 'Bachs did not give the shop an account number: ' . (is_string($m) ? $m : json_encode($m));
        }
        self::save((string) $va['account_number'], (string) ($va['bank_name'] ?? ''), (string) ($va['account_name'] ?? 'Top Weddings Africa'));
        return '';
    }

    public static function save(string $number, string $bank, string $name): void
    {
        foreach ([
            'shop_va_number' => (string) preg_replace('/\D/', '', $number),
            'shop_va_bank'   => mb_substr(trim($bank), 0, 120),
            'shop_va_name'   => mb_substr(trim($name), 0, 160),
        ] as $k => $v) {
            Db::run('INSERT INTO settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)', [$k, $v]);
        }
    }

    /** "₦12,500.37" */
    public static function amount(int $kobo): string
    {
        return '₦' . number_format(intdiv($kobo, 100)) . '.' . str_pad((string) ($kobo % 100), 2, '0', STR_PAD_LEFT);
    }

    private static function newCode(): string
    {
        do {
            $code = 'S' . str_pad(strtoupper(substr(base_convert(bin2hex(random_bytes(4)), 16, 36), 0, 5)), 5, '0', STR_PAD_LEFT);
        } while (Db::val('SELECT 1 FROM shop_orders WHERE code = ?', [$code]));
        return $code;
    }

    private static function expire(): void
    {
        Db::run("UPDATE shop_orders SET status = 'expired' WHERE status = 'pending' AND created_at < NOW() - INTERVAL ? MINUTE", [self::WAIT_MINUTES * 3]);
    }

    /**
     * A customer about to pay: the order, with the exact amount (its own kobo) and a code.
     *
     * @param array{name:string,email:string,phone:string,address:string} $who
     */
    public static function start(array $p, int $qty, string $options, array $who): array
    {
        self::table();
        self::expire();
        $naira = (int) $p['price'] * $qty;
        $taken = array_map('intval', array_column(Db::all("SELECT amount_kobo FROM shop_orders WHERE status = 'pending' AND amount_kobo DIV 100 = ?", [$naira]), 'amount_kobo'));
        $kobo = 0;
        for ($try = 0; $try < 200; $try++) {
            $k = $naira * 100 + mt_rand(11, 99);
            if (!in_array($k, $taken, true)) {
                $kobo = $k;
                break;
            }
        }
        if ($kobo === 0) {
            $kobo = $naira * 100 + 1;
        }
        $code = self::newCode();
        Db::insert('shop_orders', [
            'code' => $code, 'product_id' => (int) $p['id'], 'product' => mb_substr((string) $p['name'], 0, 200), 'qty' => $qty,
            'options' => mb_substr($options, 0, 500), 'amount_kobo' => $kobo, 'user_id' => Auth::id(),
            'name' => mb_substr($who['name'], 0, 160), 'email' => mb_substr($who['email'], 0, 190),
            'phone' => mb_substr($who['phone'], 0, 40), 'address' => mb_substr($who['address'], 0, 500),
        ]);
        return self::get($code);
    }

    public static function get(string $code): ?array
    {
        self::table();
        return Db::one('SELECT * FROM shop_orders WHERE code = ?', [strtoupper($code)]);
    }

    /** Is this order past waiting? (It can still be paid late: the code in the transfer finds it.) */
    public static function stale(array $o): bool
    {
        return $o['status'] === 'expired' || ($o['status'] === 'pending' && strtotime((string) $o['created_at']) < time() - self::WAIT_MINUTES * 3 * 60);
    }

    /** The newest orders, for HQ. */
    public static function recent(int $n = 40): array
    {
        self::table();
        self::expire();
        return Db::all('SELECT * FROM shop_orders ORDER BY id DESC LIMIT ' . max(1, $n));
    }

    /**
     * A transfer landed in the shop's account (from the Bachs webhook). Whose order is it? The code in
     * the description first, then the exact amount with its kobo, then the same naira amount from a
     * customer with a similar name. Money we cannot match is still recorded, so HQ can sort it out.
     */
    public static function receive(int $kobo, string $sender, string $narration, string $ref): ?array
    {
        self::table();
        if ($ref !== '' && Db::val('SELECT 1 FROM shop_orders WHERE gateway_ref = ?', [$ref])) {
            return null;   // already counted
        }
        $wait = "status = 'pending' AND created_at > NOW() - INTERVAL " . (self::WAIT_MINUTES * 3) . ' MINUTE';
        $o = null;
        if (preg_match('/\bS[0-9A-Z]{5}\b/', strtoupper($narration), $m)) {
            $o = Db::one("SELECT * FROM shop_orders WHERE code = ? AND status IN ('pending','expired')", [$m[0]]);
        }
        $o = $o ?: Db::one("SELECT * FROM shop_orders WHERE $wait AND amount_kobo = ? ORDER BY id LIMIT 1", [$kobo]);
        if (!$o && $sender !== '') {
            foreach (Db::all("SELECT * FROM shop_orders WHERE $wait AND amount_kobo DIV 100 = ? ORDER BY id", [intdiv($kobo, 100)]) as $c) {
                similar_text(strtolower((string) $c['name']), strtolower($sender), $pct);
                if ($pct >= 55) {
                    $o = $c;
                    break;
                }
            }
        }
        // Less than the order's naira amount is not a payment for it.
        if ($o && $kobo < intdiv((int) $o['amount_kobo'], 100) * 100) {
            self::stray($kobo, $sender, $ref, 'Part payment for order ' . $o['code']);
            return null;
        }
        if (!$o) {
            self::stray($kobo, $sender, $ref, 'Transfer with no matching order');
            return null;
        }
        self::paid($o, $ref, $sender);
        return $o;
    }

    /** Money in the shop's account that no order explains: a row of its own, for HQ to follow up. */
    private static function stray(int $kobo, string $sender, string $ref, string $what): void
    {
        Db::insert('shop_orders', [
            'code' => self::newCode(), 'product' => $what, 'qty' => 1, 'amount_kobo' => $kobo,
            'name' => $sender !== '' ? mb_substr(ucwords(strtolower($sender)), 0, 160) : 'Unknown sender',
            'status' => 'paid', 'gateway_ref' => $ref !== '' ? $ref : 'bachs-' . bin2hex(random_bytes(6)),
            'sender' => mb_substr($sender, 0, 160), 'paid_at' => date('Y-m-d H:i:s'),
        ]);
        error_log('[wwm] shop: a transfer of ' . self::amount($kobo) . ' did not match an order (' . $what . ')');
    }

    /** The money is in: the order is paid, the customer gets a thank-you and our team gets the order. */
    public static function paid(array $o, string $ref = '', string $sender = ''): void
    {
        Db::update('shop_orders', [
            'status' => 'paid', 'paid_at' => date('Y-m-d H:i:s'),
            'gateway_ref' => $ref !== '' ? $ref : 'hq-' . bin2hex(random_bytes(6)), 'sender' => mb_substr($sender, 0, 160),
        ], 'id = ?', [$o['id']]);
        $o = self::get((string) $o['code']) ?? $o;
        App::later(static function () use ($o): void {
            $url = App::url('/shop/order/' . $o['code']);
            $what = $o['product'] . ' × ' . (int) $o['qty'];
            $first = trim((string) strtok((string) $o['name'], ' ')) ?: 'there';
            $extra = trim((string) $o['options']) !== '' ? "\n\nPersonalisation: " . trim((string) $o['options']) : '';
            Mailer::send((string) $o['email'], 'Thank you for your order', "Hello {$first},\n\nThank you. Your payment of "
                . self::amount((int) $o['amount_kobo']) . " for {$what} has arrived.{$extra}\n\nWe will be in touch within one working day to confirm the details and arrange delivery. Your order number is {$o['code']}; mention it if you message us.\n\nWith love,\nTop Weddings Africa",
                ['button' => ['See your order', $url], 'why' => 'You get this email because you ordered from the Top Weddings Africa Love Shop.']);
            $team = Site::setting('email', '');
            if ($team !== '') {
                Mailer::send($team, 'Love Shop order paid: ' . $what, "A Love Shop order has been paid.\n\nOrder: {$o['code']}\nProduct: {$what}\nAmount: "
                    . self::amount((int) $o['amount_kobo']) . "{$extra}\n\nCustomer: {$o['name']}\nPhone: {$o['phone']}\nEmail: {$o['email']}\nDeliver to: {$o['address']}",
                    ['button' => ['Open the shop orders', App::url('/hq/shop#orders')]]);
            }
        });
    }
}
