<?php
declare(strict_types=1);

/** A product in the Love Shop. All content is managed from HQ. */
final class ShopProduct
{
    public static function all(): array
    {
        return Db::all("SELECT * FROM shop_products ORDER BY sort_order, id");
    }

    public static function active(): array
    {
        return Db::all("SELECT * FROM shop_products WHERE active = 1 ORDER BY sort_order, id");
    }

    public static function bySlug(string $slug): ?array
    {
        return Db::one("SELECT * FROM shop_products WHERE slug = ? AND active = 1", [$slug]);
    }

    public static function one(int $id): ?array
    {
        return Db::one("SELECT * FROM shop_products WHERE id = ?", [$id]);
    }

    public static function save(array $data, ?int $id = null): int
    {
        if ($id) {
            Db::update('shop_products', $data, 'id = ?', [$id]);
            return $id;
        }
        return Db::insert('shop_products', $data);
    }

    public static function delete(int $id): void
    {
        Db::run("DELETE FROM shop_products WHERE id = ?", [$id]);
    }

    /** The number WhatsApp orders go to: the one set in HQ, or the team's own line. Digits only. */
    public static function waNumber(): string
    {
        $n = (string) preg_replace('/\D+/', '', Site::setting('whatsapp', ''));
        return $n !== '' ? $n : '2349078987201';
    }

    /** "₦12,500": a plain-text price for messages (the page itself uses Fx::show()). */
    public static function naira(int $n): string
    {
        return '₦' . number_format($n);
    }

    /**
     * The WhatsApp order message, written for our team: the product, how many, the personalisation,
     * the price and the page. The opening line is the product's own message from HQ when it has one.
     * The product page rebuilds the same text in the browser as the quantity and details change.
     */
    public static function waText(array $p, int $qty = 1, string $options = ''): string
    {
        $qty = max(1, $qty);
        $each = (int) $p['price'];
        $own = trim((string) ($p['whatsapp_text'] ?? ''));
        $lines = [
            $own !== '' ? $own : "Hello Top Weddings Africa, I'd like to order:",
            '',
            $p['name'] . ' × ' . $qty,
            'Price: ' . self::naira($each * $qty) . ($qty > 1 ? ' (' . self::naira($each) . ' each)' : ''),
        ];
        if (trim($options) !== '') {
            $lines[] = 'Personalisation: ' . trim($options);
        }
        $lines[] = App::url('/shop/' . $p['slug']);
        return implode("\n", $lines);
    }

    public static function waUrl(array $p, int $qty = 1, string $options = ''): string
    {
        return 'https://wa.me/' . self::waNumber() . '?text=' . rawurlencode(self::waText($p, $qty, $options));
    }

    public static function makeSlug(string $name, ?int $excludeId = null): string
    {
        $s = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', $name), '-')) ?: 'product';
        $base = $s;
        $i = 1;
        while (Db::val(
            "SELECT 1 FROM shop_products WHERE slug = ?" . ($excludeId ? " AND id <> ?" : ""),
            $excludeId ? [$s, $excludeId] : [$s]
        )) {
            $s = $base . '-' . $i++;
        }
        return $s;
    }
}
