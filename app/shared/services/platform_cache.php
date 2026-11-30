<?php

namespace MUCRM\shared\services;

use Closure;

/**
 * Cache de leitura da plataforma (rankings, online, home…).
 * Usa serialize+base64 dentro do file_cache pra não corromper binários (G_Mark).
 *
 * Marketplace / moedas / vault NÃO passam por aqui.
 */
class platform_cache
{
    private const STORE = 'platform';

    /**
     * @template T
     * @param  Closure(): T  $callback
     * @return T
     */
    public static function remember(string $bucket, string $key, Closure $callback): mixed
    {
        if (!self::bucket_enabled($bucket)) {
            return $callback();
        }

        $cacheKey = self::cache_key($bucket, $key);
        $cached   = cache(self::STORE)->get($cacheKey);

        if (is_array($cached) && !empty($cached['__ser']) && isset($cached['data'])) {
            $value = @unserialize(base64_decode((string) $cached['data'], true) ?: '');

            if ($value !== false) {
                return $value;
            }
        }

        $value = $callback();

        cache(self::STORE)->set(
            $cacheKey,
            [
                '__ser' => true,
                'data'  => base64_encode(serialize($value)),
            ],
            self::ttl($bucket)
        );

        return $value;
    }

    public static function forget(string $bucket, ?string $key = null): void
    {
        if ($key === null) {
            self::flush();

            return;
        }

        cache(self::STORE)->forget(self::cache_key($bucket, $key));
    }

    /**
     * Limpa todo o store `platform` (só caches desta camada).
     */
    public static function flush(): void
    {
        $dir = dirname(__DIR__, 3) . '/storage/framework/cache/' . self::STORE;

        if (!is_dir($dir)) {
            return;
        }

        foreach (glob($dir . '/*.cache') ?: [] as $file) {
            @unlink($file);
        }
    }

    public static function flush_rankings(): void
    {
        self::flush();
    }

    private static function bucket_enabled(string $bucket): bool
    {
        if (!(bool) config('cache.enabled', true)) {
            return false;
        }

        return (bool) config("cache.buckets.{$bucket}.enabled", true);
    }

    private static function ttl(string $bucket): int
    {
        return max(1, (int) config("cache.buckets.{$bucket}.ttl", 5));
    }

    private static function cache_key(string $bucket, string $key): string
    {
        return 'platform:' . $bucket . ':' . $key;
    }
}
