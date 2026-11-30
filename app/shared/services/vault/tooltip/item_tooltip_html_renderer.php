<?php

namespace MUCRM\shared\services\vault\tooltip;

class item_tooltip_html_renderer
{
    public static function render(array $tooltip, bool $isExcellent = false): string
    {
        $html = [];

        foreach ($tooltip as $key => $value) {
            foreach (self::lines($value) as $line) {
                if ($line === '') {
                    continue;
                }

                $html[] = \item_tooltip_line($line, (string) $key, $isExcellent);
            }
        }

        return implode('', $html);
    }

    private static function lines(mixed $value): array
    {
        if (!is_array($value)) {
            return [is_scalar($value) ? (string) $value : ''];
        }

        $lines = [];

        foreach ($value as $child) {
            $lines = array_merge($lines, self::lines($child));
        }

        return $lines;
    }
}
