<!DOCTYPE html>
<html lang="pt-br" class="scroll-smooth">
    <head>
        <meta charset="UTF-8" />
        <meta name="csrf-token" content="<?= e(csrf_token()) ?>" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0" />
        <meta name="robots" content="index, follow" />
        <meta name="description" content="<?= e(description()) ?>" />
        <link rel="canonical" href="<?= e(config('app.base_url')) ?>" />

        <meta property="og:type" content="website" />
        <meta property="og:viewrl" content="<?= e(config('app.base_url')) ?>" />
        <meta property="og:title" content="<?= e(title()) ?>" />
        <meta property="og:description" content="<?= e(description()) ?>" />
        <meta property="og:image" content="<?= e(image()) ?>" />
        <meta property="og:site_name" content="<?= e(config('app.server.name', 'MUCRM Game Framework')) ?>" />
        <meta property="og:locale" content="pt_BR" />

        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:viewrl" content="<?= e(config('app.base_url')) ?>" />
        <meta name="twitter:title" content="<?= e(title()) ?>" />
        <meta name="twitter:description" content="<?= e(description()) ?>" />
        <meta name="twitter:image" content="<?= e(image()) ?>" />

        <link rel="icon" href="<?= e(src('images/favicon.ico')) ?>" type="image/x-icon" />
        <link rel="shortcut icon" href="<?= e(src('images/favicon.ico')) ?>" type="image/x-icon" />
        <meta name="theme-color" content="#000000" />

        <link rel="stylesheet" href="<?= e(src('css/mucrm.css')) ?>" />
        <script src="<?= e(src('js/dist/tailwind.js')) ?>?v=4"></script>
        <script>
            window.addEventListener('unhandledrejection', function (event) {
                var msg = event && event.reason ? String(event.reason.message || event.reason) : '';
                if (msg.indexOf("reading 'before'") !== -1) {
                    event.preventDefault();
                }
            });
        </script>

        <script src="<?= e(src('js/sortable.min.js')) ?>"></script>
        <script src="<?= e(src('js/dist/mucrm-core.min.js')) ?>" defer></script>
        <script src="<?= e(src('js/mucrm.js')) ?>"></script>

        <?= stack_styles() ?>

        <title><?= e(title()) ?></title>

        <link rel="preconnect" href="https://fonts.bunny.net" />
        <link href="https://fonts.bunny.net/css?family=Geist:100,200,300,400,500,600,700,800,900" rel="stylesheet" />

        <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css" />
        <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>

        <style>
            * {
                font-family: "Geist", sans-serif;
            }

            .admin-app {
                background: #000000;
                color: #fafafa;
                color-scheme: dark;
            }

            /* Neutralize leftover light-theme classes */
            .admin-app .text-black,
            .admin-app .text-gray-900,
            .admin-app .text-zinc-900,
            .admin-app .text-neutral-900 {
                color: #fafafa !important;
            }

            .admin-app .text-gray-500,
            .admin-app .text-zinc-500,
            .admin-app .text-neutral-500 {
                color: #737373 !important;
            }

            .admin-app .border-gray-200,
            .admin-app .border-zinc-200,
            .admin-app .border-neutral-200,
            .admin-app .divide-gray-200 > :not([hidden]) ~ :not([hidden]) {
                border-color: #222222 !important;
            }

            .admin-app .focus\:border-black:focus,
            .admin-app .focus\:border-zinc-900:focus {
                border-color: #3b82f6 !important;
            }

            .admin-app .focus\:ring-black:focus,
            .admin-app .focus\:ring-zinc-900:focus {
                --tw-ring-color: rgba(59, 130, 246, 0.25) !important;
            }

            .admin-app input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="hidden"]):not([type="submit"]):not([type="button"]):not([type="image"]),
            .admin-app select,
            .admin-app textarea {
                background-color: #0a0a0a;
                color: #fafafa;
                border-color: #222222;
            }

            .admin-app select option {
                background-color: #0a0a0a;
                color: #fafafa;
            }

            /* Edit = blue */
            .admin-app :is(a, button):has([data-lucide="pencil"]) {
                color: #60a5fa !important;
                border-color: rgba(59, 130, 246, 0.45) !important;
            }

            .admin-app :is(a, button):has([data-lucide="pencil"]):hover {
                background: rgba(59, 130, 246, 0.12) !important;
                color: #93c5fd !important;
                border-color: rgba(59, 130, 246, 0.65) !important;
            }

            /* Delete / block / lock = red */
            .admin-app :is(a, button):has([data-lucide="trash-2"]),
            .admin-app :is(a, button):has([data-lucide="ban"]),
            .admin-app :is(a, button):has([data-lucide="lock"]),
            .admin-app :is(a, button):has([data-lucide="shield-off"]),
            .admin-app :is(a, button):has([data-lucide="user-x"]) {
                color: #f87171 !important;
                border-color: rgba(127, 29, 29, 0.55) !important;
            }

            .admin-app :is(a, button):has([data-lucide="trash-2"]):hover,
            .admin-app :is(a, button):has([data-lucide="ban"]):hover,
            .admin-app :is(a, button):has([data-lucide="lock"]):hover,
            .admin-app :is(a, button):has([data-lucide="shield-off"]):hover,
            .admin-app :is(a, button):has([data-lucide="user-x"]):hover {
                background: rgba(127, 29, 29, 0.25) !important;
                color: #fca5a5 !important;
                border-color: rgba(248, 113, 113, 0.55) !important;
            }

            .admin-app .btn-edit {
                color: #60a5fa !important;
                border-color: rgba(59, 130, 246, 0.45) !important;
                background: transparent;
            }

            .admin-app .btn-edit:hover {
                background: rgba(59, 130, 246, 0.12) !important;
                color: #93c5fd !important;
                border-color: rgba(59, 130, 246, 0.65) !important;
            }

            .admin-app .btn-danger,
            .admin-app .btn-block {
                color: #f87171 !important;
                border-color: rgba(127, 29, 29, 0.55) !important;
                background: transparent;
            }

            .admin-app .btn-danger:hover,
            .admin-app .btn-block:hover {
                background: rgba(127, 29, 29, 0.25) !important;
                color: #fca5a5 !important;
            }

            .admin-app .btn-unblock {
                color: #34d399 !important;
                border-color: rgba(6, 78, 59, 0.55) !important;
                background: transparent;
            }

            .admin-app .btn-unblock:hover {
                background: rgba(6, 78, 59, 0.3) !important;
                color: #6ee7b7 !important;
            }

            .admin-app ::-webkit-scrollbar {
                width: 10px;
                height: 10px;
            }

            .admin-app ::-webkit-scrollbar-thumb {
                background: #222222;
                border: 2px solid #000000;
                border-radius: 999px;
            }

            /* Lucide: traço mais grosso (mais legível no dark) */
            .admin-app svg.lucide,
            .admin-app svg[data-lucide] {
                stroke-width: 2.5 !important;
                stroke-linecap: round;
                stroke-linejoin: round;
                shape-rendering: geometricPrecision;
            }

            /* Trix dark editor */
            .admin-app trix-toolbar {
                background: #0a0a0a !important;
                border: 1px solid #222222 !important;
                border-bottom: 0 !important;
                border-radius: 0.5rem 0.5rem 0 0;
                padding: 0.35rem;
            }

            .admin-app trix-toolbar .trix-button-row {
                background: transparent !important;
            }

            .admin-app trix-toolbar .trix-button-group {
                border: 1px solid #222222 !important;
                background: #111111 !important;
                margin-bottom: 0 !important;
                border-radius: 0.375rem;
                overflow: hidden;
            }

            .admin-app trix-toolbar .trix-button {
                background: #111111 !important;
                border: 0 !important;
                color: #a1a1a1 !important;
            }

            .admin-app trix-toolbar .trix-button:not(:first-child) {
                border-left: 1px solid #222222 !important;
            }

            .admin-app trix-toolbar .trix-button:hover {
                background: #171717 !important;
            }

            .admin-app trix-toolbar .trix-button.trix-active {
                background: #222222 !important;
                color: #fafafa !important;
            }

            .admin-app trix-toolbar .trix-button--icon::before {
                opacity: 0.85;
                filter: invert(1) brightness(1.15);
            }

            .admin-app trix-toolbar .trix-dialogs {
                background: #0a0a0a !important;
                border-color: #222222 !important;
                color: #fafafa !important;
            }

            .admin-app trix-toolbar .trix-input {
                background: #111111 !important;
                border-color: #222222 !important;
                color: #fafafa !important;
            }

            .admin-app trix-editor {
                background: #0a0a0a !important;
                border: 1px solid #222222 !important;
                border-radius: 0 0 0.5rem 0.5rem;
                color: #fafafa !important;
                min-height: 14rem;
            }

            .admin-app trix-editor:empty:not(:focus)::before {
                color: #737373 !important;
            }

            .admin-app trix-editor a {
                color: #60a5fa;
            }

            .admin-app trix-editor img,
            .admin-app trix-editor figure img {
                max-width: 100%;
                height: auto;
                border-radius: 0.5rem;
                border: 1px solid #222222;
                margin: 0.75rem 0;
                background: #111111;
            }

            .admin-app trix-editor figure {
                margin: 0.75rem 0;
            }

            .admin-list {
                font-size: 13px;
                line-height: 1.25rem;
            }

            .admin-list-head {
                border-bottom: 1px solid #222222;
                color: #737373;
                font-size: 12px;
                font-weight: 500;
            }

            .admin-list-row {
                transition: background-color 150ms ease;
            }

            .admin-list-label {
                display: block;
                margin-bottom: 2px;
                color: #737373;
                font-size: 11px;
                font-weight: 500;
            }

            /* Mobile: cards with 2-column field grid */
            @media (max-width: 1023px) {
                .admin-list {
                    display: grid;
                    grid-template-columns: 1fr;
                    gap: 0.5rem;
                    border: 0 !important;
                    background: transparent;
                    overflow: visible;
                }

                .admin-list-row {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 0.5rem 0.75rem;
                    padding: 0.75rem !important;
                    border: 1px solid #222222;
                    border-radius: 0.5rem;
                    background: #0a0a0a;
                }

                .admin-list-row:hover {
                    background: #111111;
                }

                .admin-list-span {
                    grid-column: 1 / -1;
                }
            }

            @media (min-width: 1024px) {
                .admin-list {
                    border: 1px solid #222222;
                    border-radius: 0.5rem;
                    overflow: hidden;
                }

                .admin-list-head,
                .admin-list-row {
                    text-align: left;
                }

                .admin-list-head > div,
                .admin-list-row > div {
                    min-width: 0;
                    text-align: left;
                }

                .admin-list-head > .text-right,
                .admin-list-row > .admin-list-actions {
                    text-align: right;
                    justify-self: end;
                }

                .admin-list-row {
                    border-bottom: 1px solid #1c1c1c;
                }

                .admin-list-row:last-child {
                    border-bottom: 0;
                }

                .admin-list-row:hover {
                    background: #111111;
                }

                .admin-list-label {
                    display: none;
                }
            }
        </style>

    </head>

    <body
        class="admin-app !bg-black font-inter antialiased text-[#FAFAFA] selection:bg-[#FAFAFA] selection:text-black"
        x-data="{sidebar: false}">
        <?= view('panels.admin._components.sidebar') ?>

        <div class="flex min-h-screen flex-col lg:ml-64">
            <header
                class="sticky top-0 z-40 flex h-16 items-center justify-between border-b border-[#222222] bg-black/80 px-4 backdrop-blur-md sm:px-8">
                <div class="flex items-center gap-3 text-xs font-medium tracking-wide text-[#A1A1A1]">
                    <button type="button" class="inline-flex size-8 items-center justify-center rounded-md text-[#A1A1A1] transition-colors hover:bg-[#171717] hover:text-[#FAFAFA] lg:hidden" @click="sidebar = !sidebar">
                        <i data-lucide="menu" class="size-4"></i>
                    </button>
                    <span>Painel Administrador</span>
                </div>
            </header>

            <main class="flex-1 px-4 py-5 sm:px-6 sm:py-6"><?= $content ?? '' ?></main>

            <footer class="border-t border-[#222222] bg-black px-4 py-6 sm:px-8">
                <div class="flex flex-wrap items-center justify-between gap-3 text-[11px] font-medium text-[#737373]">
                    <p>&copy; <?= e(date('Y')) ?> MUCRM Game Framework.</p>
                    <div class="flex items-center gap-4">
                        <a href="https://mucrm.com.br/docs" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-[#FAFAFA]">Documentação</a>
                        <a href="https://mucrm.com.br" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-[#FAFAFA]">Suporte</a>
                    </div>
                </div>
            </footer>
        </div>

        <?= stack_scripts() ?>
    </body>
</html>
