<?php
$wydHome = false;
try {
    $wydHome = to('home')->is_route();
} catch (\Throwable $erro) {
    $wydHome = false;
}
?>
<!DOCTYPE html>
<html lang="pt-BR" class="no-js">

<head>
    <?= view('_components.web.head') ?>
    <link rel="stylesheet" href="<?= e(src('css/mucrm.css')) ?>" />
    <script src="<?= e(src('js/dist/tailwind.js')) ?>?v=4"></script>
    <link rel="stylesheet" href="<?= e(theme_src('css/style.css')) ?>?v=<?= @filemtime(base_path('themes/default/assets/css/style.css')) ?: 1 ?>" />
    <script src="<?= e(src('js/dist/mucrm-core.min.js')) ?>" defer></script>
    <script src="<?= e(src('js/mucrm.js')) ?>"></script>
    <script src="<?= e(theme_src('js/wyd.js')) ?>?v=<?= @filemtime(base_path('themes/default/assets/js/wyd.js')) ?: 1 ?>" defer></script>
    <?= stack_styles() ?>
</head>

<body class="wyd<?= $wydHome ? ' is-home' : '' ?>">
    <div class="wyd-noise" aria-hidden="true"></div>

    <?= view('_components.web.header') ?>
    <?= view('_components.web.alert-message') ?>

    <main class="wyd-main" id="conteudo">
        <div class="wyd-shell">
            <?= $content ?? '' ?>
        </div>
    </main>

    <?= view('_components.web.footer') ?>

    <?= stack_scripts() ?>
</body>

</html>
