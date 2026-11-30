<?php
$serverName = (string) config('app.server.name', 'MUCRM Game Framework');
$version    = (string) filemtime(__DIR__ . '/../assets/css/style.css');
$isHome     = to('home')->is_route();
$online     = array_sum(array_map('intval', get_accounts_online()));

$stats = [
    ['value' => number_format($online, 0, ',', '.'), 'label' => 'Online agora'],
    ['value' => (string) config('app.server.experience'), 'label' => 'Experiência'],
    ['value' => (string) config('app.server.max_level'), 'label' => 'Level máximo'],
];
?>
<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0" />
    <meta name="robots" content="index, follow" />
    <meta name="description" content="<?= e(description()) ?>" />
    <link rel="canonical" href="<?= e(config('app.base_url')) ?>" />

    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?= e(config('app.base_url')) ?>" />
    <meta property="og:title" content="<?= e(title()) ?>" />
    <meta property="og:description" content="<?= e(description()) ?>" />
    <meta property="og:image" content="<?= e(image()) ?>" />
    <meta property="og:site_name" content="<?= e($serverName) ?>" />
    <meta property="og:locale" content="pt_BR" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:url" content="<?= e(config('app.base_url')) ?>" />
    <meta name="twitter:title" content="<?= e(title()) ?>" />
    <meta name="twitter:description" content="<?= e(description()) ?>" />
    <meta name="twitter:image" content="<?= e(image()) ?>" />

    <link rel="icon" href="<?= e(src('images/favicon.ico')) ?>" type="image/x-icon" />
    <link rel="shortcut icon" href="<?= e(src('images/favicon.ico')) ?>" type="image/x-icon" />
    <meta name="theme-color" content="#140406" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Barlow+Condensed:wght@500;600;700&family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="<?= e(src('css/mucrm.css')) ?>" />
    <link rel="stylesheet" href="<?= e(theme_src('css/style.css')) ?>?v=<?= e($version) ?>" />

    <script src="<?= e(src('js/dist/tailwind.js')) ?>?v=4"></script>

    <script>
        window.addEventListener('unhandledrejection', function(event) {
            var msg = event && event.reason ? String(event.reason.message || event.reason) : '';
            if (msg.indexOf("reading 'before'") !== -1) {
                event.preventDefault();
            }
        });
    </script>

    <script src="<?= e(src('js/dist/mucrm-core.min.js')) ?>" defer></script>
    <script src="<?= e(src('js/mucrm.js')) ?>"></script>
    <script src="<?= e(src('js/events.js')) ?>"></script>

    <?= stack_styles() ?>

    <title><?= e(title()) ?></title>
</head>

<body class="cs-body min-h-screen overflow-x-hidden antialiased">

    <div class="relative isolate flex min-h-screen flex-col">

        <?= view('_components.web.navigation') ?>

        <!-- Hero: castelo, guerreiro em tons carmesim e estatísticas do servidor -->
        <header class="cs-hero<?= $isHome ? '' : ' cs-hero--compact' ?>" style="--cs-hero: url('<?= e(theme_src('images/banner.png')) ?>'); --cs-knight: url('<?= e(theme_src('images/banner.jpg')) ?>');">

            <div class="cs-hero__knight" aria-hidden="true"></div>
            <div class="cs-embers" aria-hidden="true">
                <?php for ($i = 0; $i < 14; $i++): ?><span></span><?php endfor; ?>
            </div>

            <div class="cs-hero__inner">

                <a href="<?= e(to('home')) ?>" class="cs-logo" aria-label="<?= e($serverName) ?>">
                    <span class="cs-logo__name" data-text="<?= e($serverName) ?>"><?= e($serverName) ?></span>
                </a>

                <p class="cs-hero__tagline">
                    Desafie seus limites e forje o seu destino
                </p>

                <?php if ($isHome): ?>

                    <ul class="cs-stats">
                        <?php foreach ($stats as $stat): ?>
                            <?php if ($stat['value'] !== ''): ?>
                                <li class="cs-stat">
                                    <span class="cs-stat__seal" aria-hidden="true">
                                        <svg viewBox="0 0 24 24"><path d="M12 2 4 6v6c0 5 3.4 8.4 8 10 4.6-1.6 8-5 8-10V6l-8-4Z" /><path d="m9 12 2 2 4-4" /></svg>
                                    </span>
                                    <span class="cs-stat__text">
                                        <strong><?= e($stat['value']) ?></strong>
                                        <span><?= e($stat['label']) ?></span>
                                    </span>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>

                    <div class="cs-hero__actions">
                        <a href="<?= e(to(logged() ? 'user.panel' : 'register')) ?>" class="cs-btn"><?= logged() ? 'Minha conta' : 'Criar conta grátis' ?></a>
                        <a href="<?= e(to('download')) ?>" class="cs-btn cs-btn--ghost">Baixar o jogo</a>
                    </div>

                <?php endif; ?>

            </div>

        </header>

        <main class="cs-main">

            <div class="cs-main__inner">

                <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[300px_minmax(0,1fr)]">

                    <!-- No Castle a coluna lateral fica à esquerda (no celular, depois do conteúdo) -->
                    <aside class="web-sidebar cs-sidebar order-2 min-w-0 lg:order-1">

                        <?= view('_components.web.sidebar-right') ?>

                    </aside>

                    <div class="cs-content order-1 min-w-0 space-y-6 lg:order-2">

                        <?= $content ?? '' ?>

                    </div>

                </div>

            </div>

        </main>

        <footer class="cs-footer">

            <div class="cs-footer__grid">

                <div class="cs-footer__about">
                    <a href="<?= e(to('home')) ?>" class="cs-footer__brand"><?= e($serverName) ?></a>
                    <p>Desafie seus limites e forje o seu destino.</p>
                    <a href="<?= e(to(logged() ? 'user.panel' : 'register')) ?>" class="cs-btn cs-btn--sm"><?= logged() ? 'Minha conta' : 'Criar conta' ?></a>
                </div>

                <nav class="cs-footer__col" aria-label="Navegação do rodapé">
                    <h3>Navegação</h3>
                    <a href="<?= e(to('home')) ?>">Início</a>
                    <a href="<?= e(to('download')) ?>">Downloads</a>
                    <a href="<?= e(to('rankings')) ?>">Rankings</a>
                    <a href="<?= e(to('info')) ?>">Informações</a>
                    <a href="<?= e(to('posts.all')) ?>">Notícias</a>
                </nav>

                <div class="cs-footer__col">
                    <h3>Servidor</h3>
                    <dl>
                        <?php foreach ([
                            'Versão'      => config('app.server.version'),
                            'Experiência' => config('app.server.experience'),
                            'Drop'        => config('app.server.bug_bless'),
                            'Online'      => number_format($online, 0, ',', '.'),
                        ] as $label => $value): ?>
                            <?php if ((string) $value !== ''): ?>
                                <div><dt><?= e($label) ?></dt><dd><?= e($value) ?></dd></div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </dl>
                </div>

            </div>

            <div class="cs-footer__bar">
                <div class="cs-footer__bar-inner">
                    <p>© <?= e(date('Y')) ?> <span><?= e($serverName) ?></span>. Todos os direitos reservados. · Powered by MUCRM Game Framework</p>
                    <a href="<?= e(to('home')) ?>" class="cs-footer__logo"><?= e($serverName) ?></a>
                </div>
            </div>

        </footer>

    </div>

    <?= stack_scripts() ?>

</body>

</html>
