<?php

namespace MUCRM\modules\guide\support;

use Closure;
use MUCRM\shared\services\platform_cache;

class guide_cache
{
    public const BUCKET = 'guide';

    public static function remember(string $key, Closure $callback): mixed
    {
        return platform_cache::remember(self::BUCKET, $key, $callback);
    }

    public static function forget(?string $key = null): void
    {
        if ($key === null) {
            // Limpa chaves conhecidas do guia (flush total do store seria agressivo demais).
            foreach (['nav_tree', 'home_stats', 'published_index'] as $k) {
                platform_cache::forget(self::BUCKET, $k);
            }

            return;
        }

        platform_cache::forget(self::BUCKET, $key);
    }

    public static function flush_all(): void
    {
        self::forget(null);
        // Também limpa buscas em cache (prefixo search:)
        $dir = base_path('storage/framework/cache/platform');
        if (!is_dir($dir)) {
            return;
        }
        foreach (glob($dir . '/*.cache') ?: [] as $file) {
            $name = basename($file);
            if (str_contains($name, 'guide') || str_contains($name, md5(self::BUCKET))) {
                @unlink($file);
            }
        }
    }
}
