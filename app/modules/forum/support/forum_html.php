<?php

namespace MUCRM\modules\forum\support;

/**
 * Sanitização de HTML do editor (Trix) para posts/assinaturas do fórum.
 * Remove scripts, handlers e tags fora da allowlist.
 * Permite tabelas e cores de texto (hex) no estilo dos guias MU.
 */
class forum_html
{
    public const SIGNATURE_MAX_CHARS = 500;

    private const ALLOWED_TAGS = [
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'p', 'br', 'hr', 'div', 'span',
        'strong', 'b', 'em', 'i', 'u', 's', 'del',
        'ul', 'ol', 'li',
        'a', 'img',
        'blockquote', 'pre', 'code',
        'table', 'thead', 'tbody', 'tfoot', 'colgroup', 'col', 'tr', 'th', 'td',
        'figure', 'figcaption',
        'iframe',
    ];

    /** Cores liberadas (paleta do editor + aliases CSS comuns). */
    private const COLOR_HEX = '/^#([0-9a-f]{3}|[0-9a-f]{6}|[0-9a-f]{8})$/i';

    public static function sanitize(?string $html, bool $imageGrid = true): string
    {
        $html = (string) $html;
        if ($html === '') {
            return '';
        }

        $html = preg_replace('#<\s*(script|style|object|embed|link|meta)[^>]*>.*?<\s*/\s*\1\s*>#is', '', $html) ?? '';
        $html = preg_replace('#<\s*(script|style|object|embed|link|meta)[^>]*/?\s*>#is', '', $html) ?? '';
        $html = preg_replace('/\son[a-z]+\s*=\s*("|\').*?\1/iu', '', $html) ?? '';
        $html = preg_replace('/\son[a-z]+\s*=\s*[^\s>]+/iu', '', $html) ?? '';
        $html = preg_replace('/javascript\s*:/iu', '', $html) ?? '';

        // <font color="#x"> → <span style="color:#x"> (legado / execCommand)
        $html = preg_replace_callback(
            '#<font\b([^>]*)>(.*?)</font>#isu',
            static function (array $m): string {
                $attrs = $m[1] ?? '';
                $inner = $m[2] ?? '';
                $color = null;
                if (preg_match('/\bcolor\s*=\s*("|\')(.*?)\1/iu', $attrs, $cm)) {
                    $color = $cm[2];
                } elseif (preg_match('/\bstyle\s*=\s*("|\')(.*?)\1/iu', $attrs, $sm)
                    && preg_match('/\bcolor\s*:\s*([^;]+)/i', $sm[2], $cm2)) {
                    $color = trim($cm2[1]);
                }
                if ($color) {
                    $hex = self::normalize_color($color);
                    if ($hex) {
                        return '<span style="color: ' . $hex . '">' . $inner . '</span>';
                    }
                }

                return $inner;
            },
            $html
        ) ?? $html;

        $allowed = '<' . implode('><', self::ALLOWED_TAGS) . '>';
        $html = strip_tags($html, $allowed);

        // Imagem dentro de <a> → só a img (clique abre lightbox, não a URL)
        $html = preg_replace(
            '#<a\b[^>]*>\s*(?:<figure\b[^>]*>\s*)?(<img\b[^>]*>)(?:\s*</figure>)?\s*</a>#iu',
            '$1',
            $html
        ) ?? $html;

        // Remove caption "image" do Trix e links só com texto image
        $html = preg_replace('#<figcaption\b[^>]*>.*?</figcaption>#isu', '', $html) ?? $html;
        $html = preg_replace('#<a\b[^>]*>\s*image\s*</a>#iu', '', $html) ?? $html;

        $html = preg_replace_callback(
            '#<(a|img|iframe)\b([^>]*)>#iu',
            static function (array $m): string {
                $tag = strtolower($m[1]);
                $attrs = self::filter_attrs($tag, $m[2] ?? '');

                return '<' . $tag . $attrs . '>';
            },
            $html
        ) ?? $html;

        // span / table / células / col — class, style (color/align/width%), colspan/rowspan
        $html = preg_replace_callback(
            '#<(span|div|table|thead|tbody|tfoot|colgroup|col|tr|th|td)\b([^>]*)>#iu',
            static function (array $m): string {
                $tag = strtolower($m[1]);
                $attrs = self::filter_rich_attrs($tag, $m[2] ?? '');

                return '<' . $tag . $attrs . '>';
            },
            $html
        ) ?? $html;

        $html = preg_replace_callback(
            '#<figure\b([^>]*)>(.*?)</figure>#isu',
            static function (array $m): string {
                $attrs = $m[1] ?? '';
                $inner = $m[2] ?? '';

                // Tabela (attachment content do Trix) — mantém o HTML da tabela
                if (stripos($inner, '<table') !== false) {
                    return self::extract_table_block($inner);
                }

                if (stripos($inner, '<img') !== false) {
                    if (preg_match('#<img\b[^>]*>#iu', $inner, $im)) {
                        return $im[0];
                    }

                    return $inner;
                }

                if (preg_match('/data-trix-attachment=(["\'])(.*?)\1/iu', $attrs, $am)) {
                    $json = html_entity_decode($am[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $data = json_decode($json, true);
                    if (is_array($data)) {
                        $content = (string) ($data['content'] ?? '');
                        if ($content !== '' && stripos($content, '<table') !== false) {
                            return self::extract_table_block($content);
                        }
                        $url  = (string) ($data['url'] ?? $data['href'] ?? '');
                        $norm = $url !== '' ? self::normalize_image_url($url) : null;
                        if ($norm !== null) {
                            $safe = htmlspecialchars($norm, ENT_QUOTES, 'UTF-8');

                            return '<img src="' . $safe . '" alt="" class="forum-lightbox-img" loading="lazy" referrerpolicy="no-referrer" decoding="async">';
                        }
                    }
                }

                return '';
            },
            $html
        ) ?? $html;

        // Garante wrapper nas tabelas cruas
        $html = preg_replace_callback(
            '#(<div\b[^>]*class="[^"]*forum-table-wrap[^"]*"[^>]*>\s*)?<table\b[^>]*>.*?</table>(\s*</div>)?#isu',
            static function (array $m): string {
                $block = $m[0];
                if (stripos($block, 'forum-table-wrap') !== false) {
                    return $block;
                }
                if (preg_match('#<table\b[^>]*>.*?</table>#isu', $block, $tm)) {
                    return '<div class="forum-table-wrap">' . $tm[0] . '</div>';
                }

                return $block;
            },
            $html
        ) ?? $html;

        if ($imageGrid) {
            $html = self::compose_image_grid($html);
        }

        return $html;
    }

    /**
     * Extrai o bloco de tabela limpo (com wrapper).
     */
    private static function extract_table_block(string $html): string
    {
        if (preg_match('#<div\b[^>]*class="[^"]*forum-table-wrap[^"]*"[^>]*>.*?</div>#isu', $html, $wm)) {
            return $wm[0];
        }
        if (preg_match('#<table\b[^>]*>.*?</table>#isu', $html, $tm)) {
            return '<div class="forum-table-wrap">' . $tm[0] . '</div>';
        }

        return '';
    }

    /**
     * Extrai imagens (máx. 10) para um grid no topo; texto fica embaixo.
     * Imagens dentro de tabelas permanecem no lugar (ícones de item etc.).
     */
    private static function compose_image_grid(string $html): string
    {
        $tables = [];
        $html = preg_replace_callback(
            '#<div\b[^>]*class="[^"]*forum-table-wrap[^"]*"[^>]*>.*?</div>|<table\b[^>]*>.*?</table>#isu',
            static function (array $m) use (&$tables): string {
                $key = '<!--FORUM_TBL_' . count($tables) . '-->';
                $tables[] = $m[0];

                return $key;
            },
            $html
        ) ?? $html;

        $urls = [];
        $html = preg_replace_callback(
            '#<img\b([^>]*)>#iu',
            static function (array $m) use (&$urls): string {
                if (preg_match('/\bsrc\s*=\s*("|\')(.*?)\1/iu', $m[1] ?? '', $sm)) {
                    $norm = self::normalize_image_url(html_entity_decode($sm[2], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                    if ($norm !== null && count($urls) < 10 && !in_array($norm, $urls, true)) {
                        $urls[] = $norm;
                    }
                }

                return '';
            },
            $html
        ) ?? $html;

        // restaura tabelas
        foreach ($tables as $i => $tbl) {
            $html = str_replace('<!--FORUM_TBL_' . $i . '-->', $tbl, $html);
        }

        // limpa parágrafos/divs vazios sobrados
        $html = preg_replace('#<(p|div|span)\b[^>]*>\s*(?:&nbsp;|\s|<br\s*/?>)*\s*</\1>#iu', '', $html) ?? $html;
        $html = trim($html);

        $out = '';
        if ($urls !== []) {
            $solo = count($urls) === 1 ? ' forum-img-grid--solo' : '';
            $out .= '<div class="forum-img-grid' . $solo . '">';
            foreach ($urls as $src) {
                $safe = htmlspecialchars($src, ENT_QUOTES, 'UTF-8');
                $out .= '<div class="forum-img-grid__item">'
                    . '<img src="' . $safe . '" alt="" class="forum-lightbox-img" loading="lazy" referrerpolicy="no-referrer" decoding="async">'
                    . '</div>';
            }
            $out .= '</div>';
        }

        if ($html !== '') {
            $out .= '<div class="forum-post-text">' . $html . '</div>';
        }

        return $out;
    }

    /**
     * HTML pronto para exibir no post (grid em posts antigos sem reprocessar no save).
     */
    public static function display(?string $html): string
    {
        $html = (string) $html;
        if ($html === '') {
            return '';
        }
        if (str_contains($html, 'forum-img-grid')) {
            return $html;
        }

        return self::sanitize($html, true);
    }

    /**
     * Prepara HTML salvo para o Trix (tabelas → content attachment).
     */
    public static function for_editor(?string $html): string
    {
        $html = (string) $html;
        if ($html === '') {
            return '';
        }

        // Remove wrappers de exibição; imagens do grid voltam como <img>
        if (preg_match('#<div class="forum-img-grid[^"]*">(.*?)</div>#isu', $html, $gm)) {
            $imgs = '';
            if (preg_match_all('#<img\b[^>]*>#iu', $gm[1], $im)) {
                $imgs = implode('', $im[0]);
            }
            $html = $imgs . preg_replace('#<div class="forum-img-grid[^"]*">.*?</div>#isu', '', $html, 1);
        }
        $html = preg_replace('#<div class="forum-post-text">(.*?)</div>#isu', '$1', $html) ?? $html;

        $wrapTable = static function (string $block): string {
            $payload = htmlspecialchars(
                json_encode([
                    'contentType' => 'application/vnd.mucrm.table+html',
                    'content'     => $block,
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                ENT_QUOTES,
                'UTF-8'
            );

            return '<figure data-trix-attachment="' . $payload . '" class="attachment attachment--content">'
                . $block
                . '</figure>';
        };

        // Já é attachment? deixa
        if (!str_contains($html, 'application/vnd.mucrm.table+html')) {
            $html = preg_replace_callback(
                '#(?:<div\b[^>]*class="[^"]*forum-table-wrap[^"]*"[^>]*>\s*)?<table\b[^>]*>.*?</table>(?:\s*</div>)?#isu',
                static function (array $m) use ($wrapTable): string {
                    $block = $m[0];
                    if (stripos($block, 'forum-table-wrap') === false) {
                        $block = '<div class="forum-table-wrap">' . $block . '</div>';
                    }

                    return $wrapTable($block);
                },
                $html
            ) ?? $html;
        }

        return $html;
    }

    /**
     * Sanitiza assinatura e limita texto plano a SIGNATURE_MAX_CHARS.
     */
    public static function sanitize_signature(?string $html): string
    {
        $html = self::sanitize($html, false);
        if ($html === '') {
            return '';
        }

        // Marca imagens da assinatura para CSS (altura limitada no tema).
        $html = preg_replace_callback(
            '#<img\b([^>]*)>#iu',
            static function (array $m): string {
                $attrs = $m[1] ?? '';
                if (preg_match('/\bclass\s*=\s*("|\')(.*?)\1/iu', $attrs, $cm)) {
                    $cls = trim($cm[2] . ' forum-sig-img');
                    $attrs = preg_replace(
                        '/\bclass\s*=\s*("|\')(.*?)\1/iu',
                        'class="' . htmlspecialchars($cls, ENT_QUOTES, 'UTF-8') . '"',
                        $attrs,
                        1
                    );

                    return '<img' . $attrs . '>';
                }

                return '<img class="forum-sig-img"' . $attrs . '>';
            },
            $html
        ) ?? $html;

        $plain = trim(preg_replace('/\s+/u', ' ', strip_tags($html)) ?? '');
        if (mb_strlen($plain) > self::SIGNATURE_MAX_CHARS) {
            return htmlspecialchars(mb_substr($plain, 0, self::SIGNATURE_MAX_CHARS), ENT_QUOTES, 'UTF-8');
        }

        return $html;
    }

    public static function truncate_plain(?string $html, int $max = 160): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $html)) ?? '');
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

    /**
     * Atributos seguros para span/div/table/células (cor, alinhamento, colspan).
     */
    private static function filter_rich_attrs(string $tag, string $raw): string
    {
        $out = [];
        if (preg_match_all('/([a-zA-Z_:][-a-zA-Z0-9_:.]*)\s*=\s*("([^"]*)"|\'([^\']*)\'|[^\s>]+)/u', $raw, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $name = strtolower($m[1]);
                $val  = ($m[3] ?? '') !== '' ? $m[3] : ((($m[4] ?? '') !== '') ? $m[4] : ($m[2] ?? ''));

                if ($name === 'style') {
                    $safe = self::sanitize_style($val, $tag);
                    if ($safe !== '') {
                        $out['style'] = $safe;
                    }
                    continue;
                }

                if ($name === 'class') {
                    $cls = self::sanitize_class($val);
                    if ($cls !== '') {
                        $out['class'] = $cls;
                    }
                    continue;
                }

                if (in_array($tag, ['td', 'th'], true) && in_array($name, ['colspan', 'rowspan'], true)) {
                    $n = (int) $val;
                    if ($n >= 1 && $n <= 20) {
                        $out[$name] = (string) $n;
                    }
                    continue;
                }

                if ($tag === 'div' && $name === 'data-forum-tid' && preg_match('/^ft\d+$/', $val)) {
                    $out['data-forum-tid'] = $val;
                    continue;
                }
            }
        }

        if ($tag === 'table') {
            $cls = trim((string) ($out['class'] ?? ''));
            if (!str_contains($cls, 'forum-table')) {
                $out['class'] = trim($cls . ' forum-table');
            }
        }

        if ($tag === 'div') {
            $cls = (string) ($out['class'] ?? '');
            // só mantém divs com classes do fórum (wrappers)
            if ($cls === '' || !preg_match('/\bforum-[\w-]+\b/', $cls)) {
                return '';
            }
            if (str_contains($cls, 'forum-table-wrap') && empty($out['style'])) {
                $out['style'] = 'width: 100%';
            }
        }

        $html = '';
        foreach ($out as $k => $v) {
            $html .= ' ' . $k . '="' . htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8') . '"';
        }

        return $html;
    }

    private static function sanitize_style(string $style, string $tag): string
    {
        $parts = [];
        foreach (explode(';', $style) as $decl) {
            $decl = trim($decl);
            if ($decl === '' || !str_contains($decl, ':')) {
                continue;
            }
            [$prop, $value] = array_map('trim', explode(':', $decl, 2));
            $prop = strtolower($prop);
            $value = trim($value);

            if ($prop === 'color') {
                $hex = self::normalize_color($value);
                if ($hex !== null) {
                    $parts[] = 'color: ' . $hex;
                }
            } elseif ($prop === 'text-align' && in_array($tag, ['td', 'th', 'div', 'p', 'span'], true)) {
                $align = strtolower($value);
                if (in_array($align, ['left', 'center', 'right'], true)) {
                    $parts[] = 'text-align: ' . $align;
                }
            } elseif ($prop === 'font-weight' && in_array(strtolower($value), ['bold', '700', '600'], true)) {
                $parts[] = 'font-weight: 700';
            } elseif ($prop === 'width' && in_array($tag, ['table', 'td', 'th', 'col', 'colgroup', 'div'], true)) {
                // ex.: 20% ou 120px (limitado)
                if (preg_match('/^(\d{1,3})%\s*$/', $value, $wm)) {
                    $pct = max(1, min(100, (int) $wm[1]));
                    $parts[] = 'width: ' . $pct . '%';
                } elseif (preg_match('/^(\d{1,4})px\s*$/i', $value, $wm)) {
                    $px = max(1, min(1200, (int) $wm[1]));
                    $parts[] = 'width: ' . $px . 'px';
                }
            } elseif ($prop === 'table-layout' && $tag === 'table' && strtolower($value) === 'fixed') {
                $parts[] = 'table-layout: fixed';
            } elseif ($prop === 'max-width' && $tag === 'table' && preg_match('/^100%\s*$/', $value)) {
                $parts[] = 'max-width: 100%';
            }
        }

        return implode('; ', $parts);
    }

    private static function normalize_color(string $value): ?string
    {
        $value = trim($value);
        if (preg_match(self::COLOR_HEX, $value)) {
            return strtolower($value);
        }
        // rgb(r,g,b) → hex
        if (preg_match('/^rgb\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})\s*\)$/i', $value, $m)) {
            $r = max(0, min(255, (int) $m[1]));
            $g = max(0, min(255, (int) $m[2]));
            $b = max(0, min(255, (int) $m[3]));

            return sprintf('#%02x%02x%02x', $r, $g, $b);
        }

        return null;
    }

    private static function sanitize_class(string $class): string
    {
        $keep = [];
        foreach (preg_split('/\s+/', trim($class)) ?: [] as $c) {
            $c = trim($c);
            if ($c === '') {
                continue;
            }
            // só classes do fórum / alinhamento simples
            if (preg_match('/^(forum-[\w-]+|text-(left|center|right))$/', $c)) {
                $keep[] = $c;
            }
        }

        return implode(' ', array_unique($keep));
    }

    private static function filter_attrs(string $tag, string $raw): string
    {
        $out = [];
        if (preg_match_all('/([a-zA-Z_:][-a-zA-Z0-9_:.]*)\s*=\s*("([^"]*)"|\'([^\']*)\'|[^\s>]+)/u', $raw, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $name = strtolower($m[1]);
                $val  = ($m[3] ?? '') !== '' ? $m[3] : ((($m[4] ?? '') !== '') ? $m[4] : ($m[2] ?? ''));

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
                    if (!in_array($name, ['src', 'alt', 'width', 'height', 'loading', 'class', 'referrerpolicy', 'decoding', 'style'], true)) {
                        continue;
                    }
                    if ($name === 'src') {
                        $val = self::normalize_image_url($val);
                        if ($val === null) {
                            continue;
                        }
                    }
                    if ($name === 'style') {
                        // só width/height numéricos seguros em imgs de tabela
                        continue;
                    }
                    if ($name === 'loading') {
                        $val = 'lazy';
                    }
                    if ($name === 'referrerpolicy') {
                        $val = 'no-referrer';
                    }
                    if ($name === 'decoding') {
                        $val = 'async';
                    }
                    if ($name === 'class') {
                        $val = self::sanitize_class($val);
                        $val = trim($val . ' forum-lightbox-img');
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
        if ($tag === 'img') {
            $cls = trim((string) ($out['class'] ?? ''));
            if (!str_contains($cls, 'forum-lightbox-img')) {
                $out['class'] = trim($cls . ' forum-lightbox-img');
            }
            $out['referrerpolicy'] = 'no-referrer';
            $out['decoding'] = 'async';
        }

        $html = '';
        foreach ($out as $k => $v) {
            $html .= ' ' . $k . '="' . htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8') . '"';
        }

        return $html;
    }

    /**
     * Valida e normaliza URL de imagem (anti-injection).
     * Só https? + extensão de imagem segura (sem SVG).
     */
    public static function normalize_image_url(string $src): ?string
    {
        $src = trim(html_entity_decode($src, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $src = preg_replace('/[\x00-\x1f\x7f]/u', '', $src) ?? '';
        $src = str_replace(["\r", "\n", "\t"], '', $src);

        if ($src === '' || mb_strlen($src) > 2048) {
            return null;
        }
        if (preg_match('/[<>"\'`\\\\]/u', $src)) {
            return null;
        }
        if (preg_match('/^\s*(javascript|data|vbscript|blob|file)\s*:/i', $src)) {
            return null;
        }
        if (!preg_match('#^https?://#i', $src)) {
            // paths relativos só do próprio site (uploads legados)
            if (preg_match('#^/[a-zA-Z0-9/_\-.%~]+$#', $src) && self::path_looks_like_image($src)) {
                return $src;
            }

            return null;
        }

        $parts = parse_url($src);
        if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return null;
        }
        if (!empty($parts['user']) || !empty($parts['pass'])) {
            return null;
        }

        $scheme = strtolower((string) $parts['scheme']);
        if ($scheme !== 'http' && $scheme !== 'https') {
            return null;
        }

        $host = strtolower((string) $parts['host']);
        if ($host === '' || str_contains($host, '..') || preg_match('/[^a-z0-9.\-]/', $host)) {
            return null;
        }

        $path = (string) ($parts['path'] ?? '');
        if (!self::path_looks_like_image($path)) {
            return null;
        }

        // Remonta URL limpa (sem fragmento)
        $clean = $scheme . '://' . $host;
        if (!empty($parts['port'])) {
            $clean .= ':' . (int) $parts['port'];
        }
        $clean .= $path;
        if (!empty($parts['query'])) {
            // query só com chars seguros (CDN com tokens)
            $q = (string) $parts['query'];
            if (!preg_match('/^[a-zA-Z0-9\-._~%&=+,;!*\'()]*$/', $q)) {
                return null;
            }
            $clean .= '?' . $q;
        }

        return $clean;
    }

    public static function safe_image_src(string $src): bool
    {
        return self::normalize_image_url($src) !== null;
    }

    private static function path_looks_like_image(string $path): bool
    {
        $path = strtolower($path);
        // SVG bloqueado (XSS via XML)
        if (preg_match('/\.svg(\?|#|$)/', $path)) {
            return false;
        }

        return (bool) preg_match('/\.(jpe?g|png|gif|webp|avif|bmp)(\?|#|$)/', $path);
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
