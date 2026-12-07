<?php
declare(strict_types=1);

/**
 * Whole public pages, kept for ten minutes for visitors who are not signed in. Each saved copy
 * is for one page, one currency and one upload of the site (App::version()), so a new upload is
 * never answered with a page the old one made. The CSRF token in its forms is swapped for the
 * visitor's own token on the way out, so the cached copy works for everyone. Any change made in
 * HQ, and any new community post, clears the cache, and HQ can clear it by hand at any time.
 */
final class PageCache
{
    private const TTL = 600;

    /** Pages that look the same for every visitor. Anything else, and any query, is never cached. */
    private const PAGES = ['/', '/weddings', '/rankings', '/services', '/counselling', '/shop', '/pricing', '/about', '/blog', '/help', '/community'];

    /** Serve a saved copy and stop, if there is a fresh one for this visitor's request. */
    public static function hit(string $uri): void
    {
        if (!self::cacheable($uri)) {
            return;
        }
        $file = self::file($uri);
        if (!is_file($file) || time() - (int) filemtime($file) > self::TTL) {
            return;
        }
        $html = (string) file_get_contents($file);
        $html = preg_replace('/name="_t" value="[^"]*"/', 'name="_t" value="' . Guard::token() . '"', $html) ?? $html;
        header('Content-Type: text/html; charset=utf-8');
        header('X-WWM-Cache: hit');
        echo $html;
        exit;
    }

    /** Called with the finished page: keeps it when it may be kept, clears the cache after a change. */
    public static function finish(string $method, string $uri, string $html): void
    {
        if ($method === 'POST' && (str_starts_with($uri, '/hq') || str_starts_with($uri, '/community'))) {
            self::clear();
            return;
        }
        if (!self::cacheable($uri) || http_response_code() !== 200 || self::flagged()) {
            return;
        }
        foreach (headers_list() as $h) {
            if (stripos($h, 'X-WWM-Edit:') === 0) {
                return;
            }
        }
        $dir = self::dir();
        if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
            return;
        }
        $file = self::file($uri);
        $tmp  = $file . '.' . bin2hex(random_bytes(4));
        if (file_put_contents($tmp, $html) !== false) {
            rename($tmp, $file);
        }
    }

    /** Removes every saved page. */
    public static function clear(): void
    {
        foreach (glob(self::dir() . '/*.html') ?: [] as $f) {
            @unlink($f);
        }
    }

    private static function cacheable(string $uri): bool
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' || !in_array($uri, self::PAGES, true)) {
            return false;
        }
        if (array_diff_key($_GET, ['cur' => true]) !== []) {
            return false;
        }
        return !Auth::check();
    }

    /** A flash message waiting for the next page must be shown to the visitor who caused it, not cached. */
    private static function flagged(): bool
    {
        return !empty($_SESSION['_f']);
    }

    private static function file(string $uri): string
    {
        return self::dir() . '/' . sha1($uri . '|' . Fx::pick() . '|' . App::version()) . '.html';
    }

    private static function dir(): string
    {
        return App::root() . '/storage/cache/pages';
    }
}
