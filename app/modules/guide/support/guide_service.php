<?php

namespace MUCRM\modules\guide\support;

use MUCRM\engine\support\str;
use MUCRM\modules\guide\models\{guide_category, guide_page, guide_redirect};

class guide_service
{
    public static function make_slug(string $text): string
    {
        if (method_exists(str::class, 'slugfy')) {
            $slug = (string) str::slugfy($text);
            if ($slug !== '') {
                return $slug;
            }
        }

        return guide_html::slug($text) ?: 'item';
    }

    public static function unique_category_slug(string $base, ?string $ignoreId = null): string
    {
        $slug = self::make_slug($base) ?: 'categoria';
        $candidate = $slug;
        $i = 2;
        while (true) {
            $q = guide_category::query()->where('slug', $candidate);
            if ($ignoreId) {
                $q->where('id', '!=', $ignoreId);
            }
            if (!$q->exists()) {
                return $candidate;
            }
            $candidate = $slug . '-' . $i++;
        }
    }

    public static function unique_page_slug(string $categoryId, string $base, ?string $ignoreId = null): string
    {
        $slug = self::make_slug($base) ?: 'pagina';
        $candidate = $slug;
        $i = 2;
        while (true) {
            $q = guide_page::query()
                ->where('category_id', $categoryId)
                ->where('slug', $candidate);
            if ($ignoreId) {
                $q->where('id', '!=', $ignoreId);
            }
            if (!$q->exists()) {
                return $candidate;
            }
            $candidate = $slug . '-' . $i++;
        }
    }

    /**
     * Caminho público da categoria: parent/.../slug
     */
    public static function category_path(guide_category $category): string
    {
        $parts = [$category->slug];
        $parentId = $category->parent_id;
        $guard = 0;
        while ($parentId && $guard++ < 20) {
            $parent = guide_category::query()->where('id', $parentId)->first();
            if (!$parent) {
                break;
            }
            array_unshift($parts, $parent->slug);
            $parentId = $parent->parent_id;
        }

        return implode('/', $parts);
    }

    public static function page_path(guide_page $page): string
    {
        $category = $page->category ?? guide_category::find($page->category_id);
        if (!$category) {
            return $page->slug;
        }

        return self::category_path($category) . '/' . $page->slug;
    }

    /**
     * Monta URL pública via rotas nomeadas (to()), nunca concatena host na mão.
     */
    public static function public_url(string $path = ''): string
    {
        $path = trim(str_replace('\\', '/', $path), '/');
        if ($path === '') {
            return (string) to('plugins.guide');
        }

        $segs = array_values(array_filter(explode('/', $path), static fn ($s) => $s !== ''));
        $count = count($segs);
        if ($count === 0) {
            return (string) to('plugins.guide');
        }

        if ($count > 4) {
            $segs = array_slice($segs, 0, 4);
            $count = 4;
        }

        $name = match ($count) {
            1       => 'plugins.guide.show',
            2       => 'plugins.guide.show.2',
            3       => 'plugins.guide.show.3',
            default => 'plugins.guide.show.4',
        };

        $params = [];
        foreach ($segs as $i => $seg) {
            $params['seg' . ($i + 1)] = $seg;
        }

        return (string) to($name, $params);
    }

    public static function page_url(guide_page $page): string
    {
        return self::public_url(self::page_path($page));
    }

    public static function category_url(guide_category $category): string
    {
        return self::public_url(self::category_path($category));
    }

    public static function remember_redirect(string $oldPath, string $newPath): void
    {
        $oldPath = trim($oldPath, '/');
        $newPath = trim($newPath, '/');
        if ($oldPath === '' || $oldPath === $newPath) {
            return;
        }

        $existing = guide_redirect::query()->where('old_path', $oldPath)->first();
        if ($existing) {
            $existing->new_path = $newPath;
            $existing->save();
        } else {
            guide_redirect::create([
                'old_path' => $oldPath,
                'new_path' => $newPath,
            ]);
        }
    }

    public static function find_redirect(string $path): ?string
    {
        $path = trim($path, '/');
        $row = guide_redirect::query()->where('old_path', $path)->first();

        return $row?->new_path;
    }

    /**
     * Árvore de navegação pública (só categorias com páginas publicadas, direta ou indireta).
     * Cache guarda só paths — URLs são hidratadas com to() a cada request (evita host CLI errado).
     */
    public static function nav_tree(): array
    {
        $tree = guide_cache::remember('nav_tree', function () {
            $categories = guide_category::query()
                ->order_by('sort_order', 'ASC')
                ->order_by('name', 'ASC')
                ->get();

            $pages = guide_page::query()
                ->where('status', guide_page::STATUS_PUBLISHED)
                ->order_by('sort_order', 'ASC')
                ->order_by('title', 'ASC')
                ->get();

            $pagesByCat = [];
            foreach ($pages as $page) {
                $pagesByCat[$page->category_id][] = [
                    'id'    => $page->id,
                    'title' => $page->title,
                    'slug'  => $page->slug,
                    'path'  => self::page_path($page),
                ];
            }

            $byParent = [];
            foreach ($categories as $cat) {
                $pid = $cat->parent_id ?: '_root';
                $byParent[$pid][] = $cat;
            }

            $build = function ($parentKey) use (&$build, $byParent, $pagesByCat): array {
                $nodes = [];
                foreach ($byParent[$parentKey] ?? [] as $cat) {
                    $children = $build($cat->id);
                    $ownPages = $pagesByCat[$cat->id] ?? [];
                    if ($children === [] && $ownPages === []) {
                        continue;
                    }
                    $nodes[] = [
                        'id'          => $cat->id,
                        'name'        => $cat->name,
                        'slug'        => $cat->slug,
                        'icon'        => $cat->icon,
                        'description' => $cat->description,
                        'path'        => self::category_path($cat),
                        'children'    => $children,
                        'pages'       => $ownPages,
                    ];
                }

                return $nodes;
            };

            return $build('_root');
        });

        return self::hydrate_nav_urls(is_array($tree) ? $tree : []);
    }

    /**
     * @param list<array<string,mixed>> $nodes
     * @return list<array<string,mixed>>
     */
    private static function hydrate_nav_urls(array $nodes): array
    {
        foreach ($nodes as &$node) {
            $node['url'] = self::public_url((string) ($node['path'] ?? ''));
            $pages = [];
            foreach ($node['pages'] ?? [] as $page) {
                $page['url'] = self::public_url((string) ($page['path'] ?? ''));
                $pages[] = $page;
            }
            $node['pages'] = $pages;
            $node['children'] = self::hydrate_nav_urls($node['children'] ?? []);
        }
        unset($node);

        return $nodes;
    }

    /**
     * Resolve /guia/{path...}
     *
     * @return array{type:string,category?:guide_category,page?:guide_page,breadcrumbs:array}|null
     */
    public static function resolve_path(string $path): ?array
    {
        $path = trim($path, '/');
        if ($path === '') {
            return ['type' => 'home', 'breadcrumbs' => []];
        }

        $segments = array_values(array_filter(explode('/', $path), fn ($s) => $s !== ''));
        if ($segments === []) {
            return ['type' => 'home', 'breadcrumbs' => []];
        }

        // Tenta página: todos menos o último = categorias, último = page slug
        if (count($segments) >= 2) {
            $pageSlug = array_pop($segments);
            $category = self::resolve_category_chain($segments);
            if ($category) {
                $page = guide_page::query()
                    ->where('category_id', $category->id)
                    ->where('slug', $pageSlug)
                    ->where('status', guide_page::STATUS_PUBLISHED)
                    ->first();
                if ($page) {
                    $page->set_relation('category', $category);

                    return [
                        'type'        => 'page',
                        'category'    => $category,
                        'page'        => $page,
                        'breadcrumbs' => self::breadcrumbs_for_page($page, $category),
                    ];
                }
            }
            // restaura segmentos
            $segments[] = $pageSlug;
        }

        $category = self::resolve_category_chain($segments);
        if ($category) {
            return [
                'type'        => 'category',
                'category'    => $category,
                'breadcrumbs' => self::breadcrumbs_for_category($category),
            ];
        }

        return null;
    }

    /**
     * @param list<string> $slugs
     */
    private static function resolve_category_chain(array $slugs): ?guide_category
    {
        $parentId = null;
        $current  = null;
        foreach ($slugs as $slug) {
            $q = guide_category::query()->where('slug', $slug);
            if ($parentId === null) {
                $q->where_null('parent_id');
            } else {
                $q->where('parent_id', $parentId);
            }
            $current = $q->first();
            if (!$current) {
                // Fallback: slug único global (sem exigir cadeia)
                $current = guide_category::query()->where('slug', $slug)->first();
                if (!$current) {
                    return null;
                }
            }
            $parentId = $current->id;
        }

        return $current;
    }

    private static function breadcrumbs_for_category(guide_category $category): array
    {
        $crumbs = [['label' => 'Guia', 'url' => to('plugins.guide')]];
        $chain  = [];
        $cur    = $category;
        $guard  = 0;
        while ($cur && $guard++ < 20) {
            array_unshift($chain, $cur);
            $cur = $cur->parent_id ? guide_category::find($cur->parent_id) : null;
        }
        foreach ($chain as $c) {
            $crumbs[] = [
                'label' => $c->name,
                'url'   => self::category_url($c),
            ];
        }

        return $crumbs;
    }

    private static function breadcrumbs_for_page(guide_page $page, guide_category $category): array
    {
        $crumbs   = self::breadcrumbs_for_category($category);
        $crumbs[] = [
            'label' => $page->title,
            'url'   => self::page_url($page),
        ];

        return $crumbs;
    }

    /**
     * @return array{prev:?array,next:?array}
     */
    public static function adjacent_pages(guide_page $page): array
    {
        $flat = [];
        $walk = function (array $nodes) use (&$walk, &$flat): void {
            foreach ($nodes as $node) {
                foreach ($node['pages'] as $p) {
                    $flat[] = $p;
                }
                $walk($node['children']);
            }
        };
        $walk(self::nav_tree());

        $prev = null;
        $next = null;
        foreach ($flat as $i => $item) {
            if ($item['id'] === $page->id) {
                $prev = $flat[$i - 1] ?? null;
                $next = $flat[$i + 1] ?? null;
                break;
            }
        }

        return ['prev' => $prev, 'next' => $next];
    }

    /**
     * @return list<array{title:string,description:?string,url:string,category:string,excerpt:string}>
     */
    public static function search(string $term, int $limit = 30): array
    {
        $term = trim($term);
        if (mb_strlen($term) < 2) {
            return [];
        }

        $cacheKey = 'search:' . md5(mb_strtolower($term) . ':' . $limit);

        $rows = guide_cache::remember($cacheKey, function () use ($term, $limit) {
            $like = '%' . $term . '%';
            $pages = guide_page::query()
                ->where('status', guide_page::STATUS_PUBLISHED)
                ->where(function ($q) use ($like) {
                    $q->where('title', 'like', $like)
                        ->or_where('description', 'like', $like)
                        ->or_where('content', 'like', $like);
                })
                ->order_by('updated_at', 'DESC')
                ->limit($limit)
                ->get();

            $out = [];
            foreach ($pages as $page) {
                $cat = $page->category;
                $out[] = [
                    'title'       => $page->title,
                    'description' => $page->description,
                    'path'        => self::page_path($page),
                    'category'    => $cat?->name ?? '—',
                    'excerpt'     => guide_html::excerpt((string) $page->content, 180),
                ];
            }

            $cats = guide_category::query()
                ->where('name', 'like', $like)
                ->or_where('description', 'like', $like)
                ->limit(10)
                ->get();

            foreach ($cats as $cat) {
                $out[] = [
                    'title'       => $cat->name,
                    'description' => $cat->description,
                    'path'        => self::category_path($cat),
                    'category'    => 'Categoria',
                    'excerpt'     => (string) ($cat->description ?? ''),
                ];
            }

            return array_slice($out, 0, $limit);
        });

        if (!is_array($rows)) {
            return [];
        }

        foreach ($rows as &$row) {
            $row['url'] = self::public_url((string) ($row['path'] ?? ''));
        }
        unset($row);

        return $rows;
    }

    public static function admin_stats(): array
    {
        return [
            'categories' => guide_category::query()->count(),
            'pages'      => guide_page::query()->count(),
            'published'  => guide_page::query()->where('status', guide_page::STATUS_PUBLISHED)->count(),
            'drafts'     => guide_page::query()->where('status', guide_page::STATUS_DRAFT)->count(),
            'recent'     => guide_page::query()->order_by('updated_at', 'DESC')->limit(8)->get(),
        ];
    }

    public static function category_options(?string $excludeId = null): array
    {
        $all = guide_category::query()->order_by('sort_order', 'ASC')->order_by('name', 'ASC')->get();
        $byParent = [];
        foreach ($all as $c) {
            $byParent[$c->parent_id ?: '_root'][] = $c;
        }

        $out = [];
        $walk = function ($parentKey, $depth) use (&$walk, &$out, $byParent, $excludeId): void {
            foreach ($byParent[$parentKey] ?? [] as $c) {
                if ($excludeId && $c->id === $excludeId) {
                    continue;
                }
                $pad = str_repeat('— ', $depth);
                $out[$c->id] = $pad . $c->name;
                $walk($c->id, $depth + 1);
            }
        };
        $walk('_root', 0);

        return $out;
    }

    public static function touch_cache(): void
    {
        guide_cache::flush_all();
    }
}
