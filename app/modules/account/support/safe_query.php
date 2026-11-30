<?php

namespace MUCRM\modules\account\support;

/** Soft DB reads — empty result instead of breaking the page. */
class safe_query
{
    public static function rows(callable $search): array
    {
        try {
            $result = $search();

            if (is_object($result) && method_exists($result, 'get_items')) {
                return $result->get_items();
            }

            return is_array($result) ? $result : [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function one(callable $search): mixed
    {
        try {
            return $search();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function number(callable $search): int
    {
        try {
            return (int) $search();
        } catch (\Throwable $e) {
            return 0;
        }
    }
}
