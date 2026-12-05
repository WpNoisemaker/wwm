<?php
declare(strict_types=1);

/**
 * Features a free page can buy on its own, without moving to a paid plan. Their prices are set in
 * HQ and must cost more than the plan that includes them, so a couple who wants a lot is pushed
 * to the plan instead: guest uploads alone cost more than Pro, and the three Premium features
 * together cost more than Premium. The page stays black and white whatever it buys.
 */
final class Addon
{
    /** feature => [name, what it does, default price in naira] */
    public const FEATURES = [
        'gallery' => ['Guest photo uploads', 'Guests add their photos to a gallery on your page.', 220000],
        'music'   => ['Background music', 'A song plays softly on your page.', 160000],
        'live'    => ['Livestream', 'Stream the ceremony on your page for family who cannot be there.', 160000],
        'voice'   => ['Voice notes on your wall', 'Guests leave voice notes on your wall of love.', 160000],
    ];

    public static function price(string $feature): int
    {
        return (int) Site::setting('addon_' . $feature, (string) self::FEATURES[$feature][2]);
    }

    /** The add-ons a page has bought, as feature keys. */
    public static function owned(array $w): array
    {
        return array_values(array_filter(explode(',', (string) ($w['addons'] ?? '')),
            static fn (string $f): bool => isset(self::FEATURES[$f])));
    }

    /** A page on the free plan can buy an add-on it does not already have. */
    public static function canBuy(array $w, string $feature): bool
    {
        return (string) $w['plan'] === 'free' && isset(self::FEATURES[$feature]) && !in_array($feature, self::owned($w), true);
    }

    /** Why the add-on prices break the rule, or null when they hold. */
    public static function priceError(int $pro, int $premium, array $prices): ?string
    {
        if (($prices['gallery'] ?? 0) <= $pro) {
            return 'Guest photo uploads must cost more than the Pro plan, or couples will not upgrade.';
        }
        if (($prices['music'] ?? 0) + ($prices['live'] ?? 0) + ($prices['voice'] ?? 0) <= $premium) {
            return 'Music, livestream and voice notes together must cost more than the Premium plan, or couples will not upgrade.';
        }
        return null;
    }

    /** Opens an order for one feature and returns it, with the reference to put on the transfer. */
    public static function order(array $w, string $feature): array
    {
        $ref = 'WWM-ADDON-' . strtoupper($feature) . '-' . str_pad((string) $w['id'], 6, '0', STR_PAD_LEFT) . '-' . strtoupper(bin2hex(random_bytes(2)));
        $id = Db::insert('addon_orders', [
            'wedding_id' => (int) $w['id'],
            'feature'    => $feature,
            'amount'     => self::price($feature),
            'ref'        => $ref,
            'status'     => 'requested',
        ]);
        return Db::one('SELECT * FROM addon_orders WHERE id = ?', [$id]);
    }

    /** Staff have seen the transfer: the feature switches on for the page. */
    public static function markPaid(int $orderId): bool
    {
        $o = Db::one("SELECT * FROM addon_orders WHERE id = ? AND status = 'requested'", [$orderId]);
        if (!$o) {
            return false;
        }
        Db::update('addon_orders', ['status' => 'paid', 'paid_at' => date('Y-m-d H:i:s')], 'id = ?', [$orderId]);
        $w = Db::one('SELECT id, addons FROM weddings WHERE id = ?', [(int) $o['wedding_id']]);
        $have = self::owned($w ?? []);
        if (!in_array((string) $o['feature'], $have, true)) {
            $have[] = (string) $o['feature'];
        }
        Db::update('weddings', ['addons' => implode(',', $have)], 'id = ?', [(int) $o['wedding_id']]);
        return true;
    }
}
