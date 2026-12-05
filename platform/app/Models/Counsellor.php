<?php
declare(strict_types=1);

/** Marriage counsellors and therapists available for bookings. */
final class Counsellor
{
    public static function all(): array
    {
        return Db::all("SELECT * FROM counsellors ORDER BY type, id");
    }

    public static function available(): array
    {
        return Db::all("SELECT * FROM counsellors WHERE available = 1 ORDER BY type, id");
    }

    public static function bySlug(string $slug): ?array
    {
        return Db::one("SELECT * FROM counsellors WHERE slug = ?", [$slug]);
    }

    public static function forUser(int $uid): ?array
    {
        return $uid > 0 ? Db::one("SELECT * FROM counsellors WHERE user_id = ?", [$uid]) : null;
    }

    public static function book(int $cid, array $data): int
    {
        return (int) Db::insert('counsellor_bookings', array_merge($data, ['counsellor_id' => $cid]));
    }

    public static function bookings(int $cid): array
    {
        return Db::all("SELECT * FROM counsellor_bookings WHERE counsellor_id = ? ORDER BY created_at DESC", [$cid]);
    }

    public static function formatRate(array $c): string
    {
        return Fx::show((int) $c['rate'], Fx::pick()) . ' / hour';
    }

    /** Email address for a counsellor's linked user account. */
    public static function email(array $c): string
    {
        if (!(int) $c['user_id']) {
            return '';
        }
        return (string) (Db::val('SELECT email FROM users WHERE id = ?', [(int) $c['user_id']]) ?? '');
    }
}
