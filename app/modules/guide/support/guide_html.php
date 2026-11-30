<?php

namespace MUCRM\modules\guide\support;

/**
 * Sanitização de HTML do editor (Trix) para publicação segura.
 * Remove scripts, handlers e tags fora da allowlist.
 */
class guide_html
{
    private const ALLOWED_TAGS = [
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'p', 'br', 'hr', 'div', 'span',
        'strong', 'b', 'em', 'i', 'u', 's', 'del',
        'ul', 'ol', 'li',
        'a', 'img',
        'blockquote', 'pre', 'code',
        'table', 'thead', 'tbody', 'tr', 'th', 'td',
        'figure', 'figcaption',
        'iframe',
    ];

    public static function sanitize(?string $html): string
    {
        $html = (string) $html;
        if ($html === '') {
            return '';
        }

        // Remove scripts / styles / event handlers
        $html = preg_replace('#<\s*(script|style|object|embed|link|meta)[^>]*>.*?<\s*/\s*\1\s*>#is', '', $html) ?? '';
        $html = preg_replace('#<\s*(script|style|object|embed|link|meta)[^>]*/?\s*>#is', '', $html) ?? '';
        $html = preg_replace('/\son[a-z]+\s*=\s*("|\').*?\1/iu', '', $html) ?? '';
        $html = preg_replace('/\son[a-z]+\s*=\s*[^\s>]+/iu', '', $html) ?? '';
        $html = preg_replace('/javascript\s*:/iu', '', $html) ?? '';

        $allowed = '<' . implode('><', self::ALLOWED_TAGS) . '>';
        $html = strip_tags($html, $allowed);

        // Filtra atributos perigosos em âncoras e iframes
        $html = preg_replace_callback(
            '#<(a|img|iframe)\b([^>]*)>#iu',
            static function (array $m): string {
                $tag = strtolower($m[1]);
                $attrs = self::filter_attrs($tag, $m[2] ?? '');

                return '<' . $tag . $attrs . '>';
            },
            $html
        ) ?? $html;

        // Trix: garante <img> a partir do attachment JSON se faltar
        $html = preg_replace_callback(
            '#<figure\b([^>]*)>(.*?)</figure>#isu',
            static function (array $m): string {
                $attrs = $m[1] ?? '';
                $inner = $m[2] ?? '';
                if (stripos($inner, '<img') !== false) {
                    return '<figure' . $attrs . '>' . $inner . '</figure>';
                }

                if (preg_match('/data-trix-attachment=(["\'])(.*?)\1/iu', $attrs, $am)) {
                    $json = html_entity_decode($am[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $data = json_decode($json, true);
                    $url  = is_array($data) ? (string) ($data['url'] ?? $data['href'] ?? '') : '';
                    if ($url !== '' && self::safe_image_src($url)) {
                        $safe = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
                        $inner = '<img src="' . $safe . '" alt="" loading="lazy">' . $inner;
                    }
                }

                return '<figure class="guide-figure">' . $inner . '</figure>';
            },
            $html
        ) ?? $html;

        return $html;
    }

    /**
     * Injeta id âncora em h2/h3 para TOC e devolve HTML + índice.
     *
     * @return array{html:string,toc:array<int,array{id:string,text:string,level:int}>}
     */
    public static function with_toc(string $html): array
    {
        $toc = [];
        $used = [];

        $html = preg_replace_callback(
            '#<(h2|h3)\b([^>]*)>(.*?)</\1>#isu',
            static function (array $m) use (&$toc, &$used): string {
                $level = (int) substr($m[1], 1);
                $text  = trim(html_entity_decode(strip_tags($m[3]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                if ($text === '') {
                    return $m[0];
                }

                $base = self::slug($text) ?: 'secao';
                $id   = $base;
                $i    = 2;
                while (isset($used[$id])) {
                    $id = $base . '-' . $i++;
                }
                $used[$id] = true;
                $toc[] = ['id' => $id, 'text' => $text, 'level' => $level];

                return '<' . $m[1] . ' id="' . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . '"' . $m[2] . '>' . $m[3] . '</' . $m[1] . '>';
            },
            $html
        ) ?? $html;

        return ['html' => $html, 'toc' => $toc];
    }

    public static function excerpt(string $html, int $max = 160): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', strip_tags($html)) ?? '');
        if (mb_strlen($text) <= $max) {
            return $text;
        }

        return rtrim(mb_substr($text, 0, $max - 1)) . '…';
    }

    public static function slug(string $text): string
    {
        $text = mb_strtolower($text, 'UTF-8');
        $map = [
            'á'=>'a','à'=>'a','ã'=>'a','â'=>'a','ä'=>'a',
            'é'=>'e','ê'=>'e','è'=>'e','ë'=>'e',
            'í'=>'i','ì'=>'i','î'=>'i','ï'=>'i',
            'ó'=>'o','ò'=>'o','õ'=>'o','ô'=>'o','ö'=>'o',
            'ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u',
            'ç'=>'c','ñ'=>'n',
        ];
        $text = strtr($text, $map);
        $text = preg_replace('/[^a-z0-9]+/u', '-', $text) ?? '';

        return trim($text, '-');
    }

    private static function filter_attrs(string $tag, string $raw): string
    {
        $out = [];
        if (preg_match_all('/([a-zA-Z_:][-a-zA-Z0-9_:.]*)\s*=\s*("([^"]*)"|\'([^\']*)\'|[^\s>]+)/u', $raw, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $name = strtolower($m[1]);
                $val  = $m[3] !== '' ? $m[3] : ($m[4] !== '' ? $m[4] : ($m[2] ?? ''));

                if ($tag === 'a') {
                    if (!in_array($name, ['href', 'title', 'target', 'rel'], true)) {
                        continue;
                    }
                    if ($name === 'href' && preg_match('/^\s*(javascript|data)\s*:/i', $val)) {
                        continue;
                    }
                    if ($name === 'target') {
                        $val = '_blank';
                        $out['rel'] = 'noopener noreferrer';
                    }
                } elseif ($tag === 'img') {
                    if (!in_array($name, ['src', 'alt', 'width', 'height', 'loading', 'class'], true)) {
                        continue;
                    }
                    if ($name === 'src' && !self::safe_image_src($val)) {
                        continue;
                    }
                    if ($name === 'loading') {
                        $val = 'lazy';
                    }
                } elseif ($tag === 'iframe') {
                    if (!in_array($name, ['src', 'width', 'height', 'allow', 'allowfullscreen', 'frameborder', 'title'], true)) {
                        continue;
                    }
                    if ($name === 'src' && !self::safe_embed_src($val)) {
                        continue;
                    }
                } else {
                    continue;
                }

                $out[$name] = $val;
            }
        }

        if ($tag === 'img' && empty($out['src'])) {
            return ' hidden';
        }

        if ($tag === 'iframe' && empty($out['src'])) {
            return ' hidden';
        }

        if ($tag === 'img' && !isset($out['loading'])) {
            $out['loading'] = 'lazy';
        }

        $html = '';
        foreach ($out as $k => $v) {
            $html .= ' ' . $k . '="' . htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8') . '"';
        }

        return $html;
    }

    /**
     * Imagens: https externas (Imgur etc.), paths locais /platform/... ou //CDN.
     */
    public static function safe_image_src(string $src): bool
    {
        $src = trim($src);
        if ($src === '' || preg_match('/^\s*(javascript|data|vbscript)\s*:/i', $src)) {
            return false;
        }

        // Absolute http(s) — Imgur, CDN, src() local
        if (preg_match('#^https?://#i', $src)) {
            return true;
        }

        // Protocol-relative
        if (str_starts_with($src, '//')) {
            return true;
        }

        // Local absolute path (/platform/guide/...)
        if (str_starts_with($src, '/') && !str_starts_with($src, '//')) {
            return true;
        }

        return false;
    }

    private static function safe_embed_src(string $src): bool
    {
        $src = trim($src);
        if ($src === '') {
            return false;
        }

        $host = parse_url($src, PHP_URL_HOST);
        if (!$host) {
            return false;
        }

        $host = strtolower($host);
        $allowed = [
            'www.youtube.com', 'youtube.com', 'youtu.be', 'www.youtu.be',
            'player.vimeo.com', 'vimeo.com',
        ];

        foreach ($allowed as $ok) {
            if ($host === $ok || str_ends_with($host, '.' . $ok)) {
                return true;
            }
        }

        return false;
    }
}
