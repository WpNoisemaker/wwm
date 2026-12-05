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
