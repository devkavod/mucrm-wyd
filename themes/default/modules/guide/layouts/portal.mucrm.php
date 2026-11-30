<?php
$wydNav = $nav ?? [];
$wydAtivo = (string) ($activePath ?? '');
$wydToc = $toc ?? [];
$wydMigalhas = $breadcrumbs ?? [];
$wydBusca = (string) ($q ?? '');
?>
<!DOCTYPE html>
<html lang="pt-BR" class="no-js">

<head>
    <?= view('_components.web.head', isset($title) ? ['titulo' => (string) $title] : []) ?>
    <link rel="stylesheet" href="<?= e(theme_src('css/style.css')) ?>?v=<?= @filemtime(base_path('themes/default/assets/css/style.css')) ?: 1 ?>" />
    <script src="<?= e(theme_src('js/wyd.js')) ?>?v=<?= @filemtime(base_path('themes/default/assets/js/wyd.js')) ?: 1 ?>" defer></script>
</head>

<body class="wyd wyd-guide-page">
    <div class="wyd-noise" aria-hidden="true"></div>

    <?= view('_components.web.header') ?>

    <main class="wyd-main" id="conteudo">
        <div class="wyd-shell">
            <header class="wyd-pagehead" style="--wyd-head: url('<?= e(theme_src('images/hero-art.jpg')) ?>')">
                <div class="wyd-pagehead__art" aria-hidden="true"></div>
                <div class="wyd-pagehead__inner">
                    <nav class="wyd-crumbs" aria-label="Você está em">
                        <a href="<?= e(to('home')) ?>">Início</a>
                        <?php foreach ($wydMigalhas as $i => $crumb): ?>
                            <span aria-hidden="true">/</span>
                            <?php if ($i < count($wydMigalhas) - 1): ?>
                                <a href="<?= e($crumb['url']) ?>"><?= e($crumb['label']) ?></a>
                            <?php else: ?>
                                <span><?= e($crumb['label']) ?></span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </nav>
                    <p class="wyd-kicker">Documentação oficial</p>
                    <h1>Guia do Jogo</h1>
                    <p class="wyd-pagehead__lead">Tutoriais, classes, eventos e regras do servidor — tudo em um só lugar.</p>
                    <form class="wyd-guide-search" action="<?= e(to('plugins.guide.search')) ?>" method="get" role="search">
                        <?= view('_components.web.icon', ['n' => 'search', 's' => 18]) ?>
                        <input type="search" name="q" value="<?= e($wydBusca) ?>" placeholder="Pesquisar no guia… ex: evolução, kefra, arena" autocomplete="off" />
                    </form>
                </div>
            </header>

            <button type="button" class="wyd-btn wyd-btn--ghost wyd-btn--sm wyd-guide-toggle" style="margin:-4px 0 14px" data-wyd-guide-toggle>
                <?= view('_components.web.icon', ['n' => 'menu', 's' => 16]) ?> Navegar no guia
            </button>

            <div class="wyd-guide<?= $wydToc === [] ? ' wyd-guide--notoc' : '' ?>">
                <aside class="wyd-card wyd-guide__side" data-wyd-guide-side>
                    <?= view('guide.web._nav', ['nav' => $wydNav, 'activePath' => $wydAtivo]) ?>
                </aside>

                <div class="wyd-card wyd-guide__main">
                    <?= $content ?? '' ?>
                </div>

                <?php if ($wydToc !== []): ?>
                    <aside class="wyd-card wyd-guide__toc" aria-label="Nesta página">
                        <h4>Nesta página</h4>
                        <ul>
                            <?php foreach ($wydToc as $item): ?>
                                <li>
                                    <a href="#<?= e($item['id']) ?>" class="<?= (int) $item['level'] > 2 ? 'is-sub' : '' ?>" data-wyd-toc><?= e($item['text']) ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </aside>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <?= view('_components.web.footer') ?>

    <script>
        (function () {
            var b = document.querySelector('[data-wyd-guide-toggle]');
            var s = document.querySelector('[data-wyd-guide-side]');
            if (b && s) b.addEventListener('click', function () { s.classList.toggle('is-open'); });

            var links = Array.prototype.slice.call(document.querySelectorAll('[data-wyd-toc]'));
            if (!links.length || !('IntersectionObserver' in window)) return;
            var map = {};
            links.forEach(function (a) { map[a.getAttribute('href').slice(1)] = a; });
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) {
                    if (!en.isIntersecting) return;
                    links.forEach(function (a) { a.classList.remove('is-on'); });
                    var a = map[en.target.id];
                    if (a) a.classList.add('is-on');
                });
            }, { rootMargin: '-20% 0px -70% 0px' });
            Object.keys(map).forEach(function (id) {
                var el = document.getElementById(id);
                if (el) io.observe(el);
            });
        })();
    </script>
</body>

</html>
