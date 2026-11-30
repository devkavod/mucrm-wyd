<?php
$wydArte = (string) ($art ?? theme_src('images/hero-art.jpg'));
$wydMigalhas = (array) ($crumbs ?? []);
?>
<header class="wyd-pagehead" style="--wyd-head: url('<?= e($wydArte) ?>')">
    <div class="wyd-pagehead__art" aria-hidden="true"></div>
    <div class="wyd-pagehead__inner">
        <nav class="wyd-crumbs" aria-label="Você está em">
            <a href="<?= e(to('home')) ?>">Início</a>
            <?php foreach ($wydMigalhas as $rotulo => $url): ?>
                <span aria-hidden="true">/</span>
                <a href="<?= e($url) ?>"><?= e($rotulo) ?></a>
            <?php endforeach; ?>
            <span aria-hidden="true">/</span>
            <span><?= e($title) ?></span>
        </nav>
        <?php if (!empty($kicker)): ?>
            <p class="wyd-kicker"><?= e($kicker) ?></p>
        <?php endif; ?>
        <h1><?= e($title) ?></h1>
        <?php if (!empty($lead)): ?>
            <p class="wyd-pagehead__lead"><?= e($lead) ?></p>
        <?php endif; ?>
    </div>
</header>
