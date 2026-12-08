<?php
declare(strict_types=1);

/**
 * Reviews of the Love Shop, on a product or on the shop as a whole (product_id NULL). Signed-in
 * customers write them; each waits for HQ to approve it before anyone else sees it. The table is
 * made by Upgrade (step shop-reviews-1) and by db/schema.sql on a fresh install.
 */
final class ShopReview
{
    /** Approved reviews of one product, newest first. */
    public static function forProduct(int $productId, int $n = 30): array
    {
        return Db::all('SELECT * FROM shop_reviews WHERE approved = 1 AND product_id = ? ORDER BY created_at DESC, id DESC LIMIT ' . max(1, $n), [$productId]);
    }

    /** @return array{avg:float,count:int} The average rating and how many, for one product or (null) the whole shop. */
    public static function summary(?int $productId = null): array
    {
        $r = $productId === null
            ? Db::one('SELECT AVG(rating) a, COUNT(*) n FROM shop_reviews WHERE approved = 1')
            : Db::one('SELECT AVG(rating) a, COUNT(*) n FROM shop_reviews WHERE approved = 1 AND product_id = ?', [$productId]);
        return ['avg' => round((float) ($r['a'] ?? 0), 1), 'count' => (int) ($r['n'] ?? 0)];
    }

    /** A few of the best recent reviews across the shop, with the product each is about. */
    public static function highlights(int $n = 3): array
    {
        return Db::all('SELECT r.*, p.name product, p.slug FROM shop_reviews r LEFT JOIN shop_products p ON p.id = r.product_id AND p.active = 1
            WHERE r.approved = 1 AND r.rating >= 4 ORDER BY r.rating DESC, r.created_at DESC, r.id DESC LIMIT ' . max(1, $n));
    }

    public static function wrote(int $productId, int $userId): bool
    {
        return (bool) Db::val('SELECT 1 FROM shop_reviews WHERE product_id = ? AND user_id = ?', [$productId, $userId]);
    }

    /** A new review from a signed-in customer. It waits for approval. */
    public static function add(int $productId, int $userId, string $name, string $city, int $rating, string $body): void
    {
        Db::insert('shop_reviews', [
            'product_id' => $productId, 'user_id' => $userId, 'name' => mb_substr($name, 0, 80), 'city' => mb_substr($city, 0, 80),
            'rating' => max(1, min(5, $rating)), 'body' => mb_substr($body, 0, 1500), 'approved' => 0,
        ]);
    }

    /** Every review for HQ: those waiting first. Each says whether it is demo content. */
    public static function forHq(): array
    {
        $demo = Db::val("SHOW TABLES LIKE 'demo_rows'") ? "EXISTS (SELECT 1 FROM demo_rows d WHERE d.tbl = 'shop_reviews' AND d.row_id = r.id)" : '0';
        return Db::all("SELECT r.*, p.name product, p.slug, $demo AS sample FROM shop_reviews r LEFT JOIN shop_products p ON p.id = r.product_id
            ORDER BY r.approved, r.created_at DESC, r.id DESC LIMIT 200");
    }

    public static function waiting(): int
    {
        return (int) Db::val('SELECT COUNT(*) FROM shop_reviews WHERE approved = 0', [], 0);
    }

    public static function one(int $id): ?array
    {
        return Db::one('SELECT * FROM shop_reviews WHERE id = ?', [$id]);
    }

    public static function approve(int $id): void
    {
        Db::run('UPDATE shop_reviews SET approved = 1 WHERE id = ?', [$id]);
    }

    public static function delete(int $id): void
    {
        Db::run('DELETE FROM shop_reviews WHERE id = ?', [$id]);
    }

    /** ★★★★☆ in the site's star style. */
    public static function stars(int $n): string
    {
        $n = max(0, min(5, $n));
        return str_repeat('★', $n) . '<span class="stars__off">' . str_repeat('★', 5 - $n) . '</span>';
    }

    /** "Adaeze, Lagos" */
    public static function who(array $r): string
    {
        return trim((string) $r['name'] . ((string) $r['city'] !== '' ? ', ' . $r['city'] : ''), ', ') ?: 'A customer';
    }
}
