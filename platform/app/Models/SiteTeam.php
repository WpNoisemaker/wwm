<?php
declare(strict_types=1);

/** The public-facing team page members, managed from HQ. */
final class SiteTeam
{
    public static function all(): array
    {
        return Db::all("SELECT * FROM site_team ORDER BY sort_order, id");
    }

    public static function active(): array
    {
        return Db::all("SELECT * FROM site_team WHERE active = 1 ORDER BY sort_order, id");
    }

    public static function one(int $id): ?array
    {
        return Db::one("SELECT * FROM site_team WHERE id = ?", [$id]);
    }

    public static function save(array $data, ?int $id = null): int
    {
        if ($id) {
            Db::update('site_team', $data, 'id = ?', [$id]);
            return $id;
        }
        return (int) Db::insert('site_team', $data);
    }

    public static function delete(int $id): void
    {
        Db::run("DELETE FROM site_team WHERE id = ?", [$id]);
    }

    /** Initials for a team member without a photo. */
    public static function initials(string $name): string
    {
        $parts = array_filter(explode(' ', $name));
        return mb_strtoupper(implode('', array_map(static fn ($p) => mb_substr($p, 0, 1), array_slice($parts, 0, 2))));
    }
}
