<!DOCTYPE html>
<html lang="pt-BR" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#000000">
    <?php
    $muName = (string) config('app.server.name', 'MU');
    $muLogo = asset('images/logo.png');
    ?>
    <title><?= e($title ?? 'Guia do Jogo') ?> · <?= e($muName) ?></title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Geist:400,500,600,700" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --guide-bg: #000000;
            --guide-panel: #0a0a0a;
            --guide-elevated: #111111;
            --guide-border: #222222;
            --guide-text: #fafafa;
            --guide-muted: #737373;
            --guide-subtle: #a1a1a1;
            --guide-accent: #3b82f6;
            --guide-accent-soft: rgba(59, 130, 246, 0.12);
        }

        * {
            font-family: "Geist", ui-sans-serif, system-ui, sans-serif;
        }

        html,
        body {
            height: 100%;
            overflow: hidden;
        }

        body {
            background: var(--guide-bg);
            color: var(--guide-text);
            color-scheme: dark;
        }

        .guide-prose h1,
        .guide-prose h2,
        .guide-prose h3 {
            font-weight: 600;
            letter-spacing: -0.02em;
            margin: 1.75em 0 0.65em;
            scroll-margin-top: 1.5rem;
            color: #fafafa;
        }

        .guide-prose h1 {
            font-size: 1.75rem;
        }

        .guide-prose h2 {
            font-size: 1.3rem;
            border-bottom: 1px solid #222;
            padding-bottom: 0.4rem;
        }

        .guide-prose h3 {
            font-size: 1.05rem;
            color: #e5e5e5;
        }

        .guide-prose p {
            margin: 0.9em 0;
            line-height: 1.75;
            color: #a1a1a1;
        }

        .guide-prose a {
            color: #60a5fa;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .guide-prose a:hover {
            color: #93c5fd;
        }

        .guide-prose ul,
        .guide-prose ol {
            margin: 0.9em 0 0.9em 1.25rem;
            color: #a1a1a1;
        }

        .guide-prose li {
            margin: 0.35em 0;
            line-height: 1.65;
        }

        .guide-prose strong,
        .guide-prose b {
            color: #fafafa;
            font-weight: 600;
        }

        .guide-prose blockquote {
            border-left: 3px solid #3b82f6;
            margin: 1.25em 0;
            padding: 0.5em 0 0.5em 1em;
            color: #a1a1a1;
            background: rgba(59, 130, 246, 0.08);
            border-radius: 0 0.375rem 0.375rem 0;
        }

        .guide-prose pre,
        .guide-prose code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.85em;
        }

        .guide-prose pre {
            background: #0a0a0a;
            border: 1px solid #222;
            border-radius: 0.5rem;
            padding: 1rem;
            overflow-x: auto;
            margin: 1.25em 0;
            color: #e5e5e5;
        }

        .guide-prose code {
            background: #171717;
            padding: 0.12em 0.4em;
            border-radius: 0.25rem;
            color: #e5e5e5;
        }

        .guide-prose pre code {
            background: transparent;
            padding: 0;
        }

        .guide-prose img,
        .guide-prose figure img {
            max-width: 100%;
            height: auto;
            border-radius: 0.5rem;
            margin: 1.25em 0;
            border: 1px solid #222;
            background: #0a0a0a;
        }

        .guide-prose figure {
            margin: 1.25em 0;
        }

        .guide-prose figcaption {
            margin-top: 0.5rem;
            font-size: 0.8rem;
            color: #737373;
            text-align: center;
        }

        .guide-prose table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.25em 0;
            font-size: 0.9rem;
        }

        .guide-prose th,
        .guide-prose td {
            border: 1px solid #222;
            padding: 0.55rem 0.75rem;
            text-align: left;
        }

        .guide-prose th {
            background: #111;
            color: #fafafa;
        }

        .guide-prose td {
            color: #a1a1a1;
        }

        .guide-prose iframe {
            max-width: 100%;
            aspect-ratio: 16/9;
            width: 100%;
            border-radius: 0.5rem;
            margin: 1.25em 0;
            border: 0;
            background: #0a0a0a;
        }

        .guide-prose hr {
            border: 0;
            border-top: 1px solid #222;
            margin: 2em 0;
        }

        [x-cloak] {
            display: none !important;
        }

        /* Lucide mais grosso (padrão fino fica fraco no dark) */
        svg.lucide,
        svg[data-lucide] {
            stroke-width: 2.5 !important;
            stroke-linecap: round;
            stroke-linejoin: round;
            shape-rendering: geometricPrecision;
        }

        .guide-scroll {
            scrollbar-width: thin;
            scrollbar-color: #333 transparent;
        }

        .guide-scroll::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .guide-scroll::-webkit-scrollbar-thumb {
            background: #333;
            border-radius: 999px;
        }

        .guide-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
    </style>
</head>

<body class="flex h-dvh flex-col overflow-hidden antialiased"
    x-data="{ navOpen: false }"
    @keydown.escape.window="navOpen = false">

    <header class="z-40 shrink-0 border-b border-[#222222] bg-black/95 backdrop-blur-md">
        <div class="mx-auto flex h-14 w-full max-w-7xl items-center gap-3 px-3 sm:px-4">
            <button type="button"
                class="inline-flex size-9 items-center justify-center rounded-md border border-[#222222] bg-[#0a0a0a] text-[#a1a1a1] hover:text-[#fafafa] lg:hidden"
                @click="navOpen = !navOpen" aria-label="Menu">
                <i data-lucide="menu" class="size-4"></i>
            </button>

            <a href="<?= e(to('plugins.guide')) ?>" class="flex min-w-0 items-center gap-2.5">
                <span class="flex items-center justify-center">
                    <img src="<?= e($muLogo) ?>" alt="<?= e($muName) ?>" class=" size-32 object-contain">
                </span>
                <span class="min-w-0">
                    <span class="block truncate text-sm font-semibold text-[#fafafa]"><?= e($muName) ?></span>
                    <span class="block truncate text-[11px] font-medium text-[#737373]">Guia do Jogo</span>
                </span>
            </a>

            <form action="<?= e(to('plugins.guide.search')) ?>" method="GET" class="ml-auto hidden max-w-sm flex-1 md:block">
                <div class="relative">
                    <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 size-3.5 -translate-y-1/2 text-[#737373]"></i>
                    <input type="search" name="q" value="<?= e($q ?? '') ?>" placeholder="Pesquisar documentação…"
                        class="w-full rounded-md border border-[#222222] bg-[#0a0a0a] py-2 pl-9 pr-3 text-sm text-[#fafafa] outline-none placeholder:text-[#737373] focus:border-[#3b82f6]">
                </div>
            </form>

            <a href="<?= e(to('plugins.guide')) ?>" class="hidden text-xs text-[#a1a1a1] hover:text-[#fafafa] sm:inline">Início</a>
            <a href="<?= e(to('home')) ?>" class="hidden text-xs text-[#a1a1a1] hover:text-[#fafafa] lg:inline">Site</a>
        </div>
        <form action="<?= e(to('plugins.guide.search')) ?>" method="GET" class="border-t border-[#222222] px-3 py-2 md:hidden">
            <div class="mx-auto w-full max-w-5xl">
                <input type="search" name="q" value="<?= e($q ?? '') ?>" placeholder="Pesquisar…"
                    class="w-full rounded-md border border-[#222222] bg-[#0a0a0a] px-3 py-2 text-sm text-[#fafafa] outline-none focus:border-[#3b82f6]">
            </div>
        </form>
    </header>

    <div class="relative flex min-h-0 flex-1 justify-center">
        <div x-show="navOpen" x-cloak class="fixed inset-0 z-40 bg-black/70 lg:hidden" @click="navOpen = false"></div>

        <div class="flex min-h-0 w-full max-w-7xl">
            <aside
                class="guide-scroll fixed inset-y-0 left-0 z-50 flex w-56 shrink-0 flex-col overflow-y-auto border-r border-[#222222] bg-black p-3 pt-16 transition-transform lg:static lg:z-0 lg:translate-x-0 lg:pt-3"
                :class="navOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
                <?= view('guide.web._nav', ['nav' => $nav ?? [], 'activePath' => $activePath ?? '']) ?>
            </aside>

            <div class="flex min-h-0 min-w-0 flex-1 flex-col border-[#222222] lg:border-r">
                <div class="flex min-h-0 flex-1">
                    <main class="guide-scroll min-h-0 min-w-0 flex-1 overflow-y-auto px-5 py-6 sm:px-6">
                        <div class="flex min-h-full flex-col">
                            <?php if (!empty($breadcrumbs)): ?>
                                <nav class="mb-5 flex flex-wrap items-center gap-1.5 text-[12px] text-[#737373]">
                                    <?php foreach ($breadcrumbs as $i => $crumb): ?>
                                        <?php if ($i > 0): ?><span class="text-[#222222]">/</span><?php endif; ?>
                                        <?php if ($i < count($breadcrumbs) - 1): ?>
                                            <a href="<?= e($crumb['url']) ?>" class="hover:text-[#fafafa]"><?= e($crumb['label']) ?></a>
                                        <?php else: ?>
                                            <span class="text-[#a1a1a1]"><?= e($crumb['label']) ?></span>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </nav>
                            <?php endif; ?>

                            <div class="flex-1">
                                <?= $content ?? '' ?>
                            </div>
                        </div>
                    </main>

                    <?php if (!empty($toc)): ?>
                        <aside class="guide-scroll hidden w-44 shrink-0 overflow-y-auto border-l border-[#222222] xl:block">
                            <div class="p-3">
                                <p class="mb-3 text-[11px] font-semibold uppercase tracking-wider text-[#737373]">Nesta página</p>
                                <ul class="space-y-1.5 border-l border-[#222222]">
                                    <?php foreach ($toc as $item): ?>
                                        <li>
                                            <a href="#<?= e($item['id']) ?>"
                                                class="block border-l-2 border-transparent py-0.5 text-[12px] text-[#737373] hover:border-[#3b82f6] hover:text-[#fafafa] <?= $item['level'] > 2 ? 'pl-5' : 'pl-3' ?>">
                                                <?= e($item['text']) ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </aside>
                    <?php endif; ?>
                </div>

                <footer class="shrink-0 border-t border-[#222222] bg-black px-5 py-3 sm:px-6">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-[#737373]">
                        <p class="text-[#525252]"><?= e($muName) ?> · Guia do Jogo</p>
                        <p>
                            Criado pela
                            <a href="https://mucrm.com.br" target="_blank" rel="noopener noreferrer"
                                class="font-medium text-[#a1a1a1] underline-offset-2 transition-colors hover:text-[#fafafa] hover:underline">
                                MUCRM Game Framework
                            </a>
                        </p>
                    </div>
                </footer>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                lucide.createIcons({
                    attrs: {
                        'stroke-width': 2.5,
                        'stroke-linecap': 'round',
                        'stroke-linejoin': 'round',
                    },
                });
            }
        });
    </script>
</body>

</html>