<?php $nome = (string) config('app.server.name', 'WYD'); ?>
<div class="wyd-page">
    <?= view('_components.web.page-head', [
        'kicker' => 'Salão da fama',
        'title' => 'Ranking',
        'lead' => 'Escolha uma categoria. Kefra fica em /ranking/kefra.',
    ]) ?>

    <?= view('_components.web.ranking-tabs', ['lista' => $lista, 'atual' => '']) ?>

    <?php if ($previews === []): ?>
        <p class="wyd-empty">Nenhum ranking ativo.</p>
    <?php else: ?>
        <div class="wyd-hall">
            <?php foreach ($previews as $bloco): ?>
                <?= view('_components.web.ranking-list', array_merge($bloco, [
                    'modo' => 'mini',
                    'estilo' => 'compact',
                ])) ?>
            <?php endforeach; ?>
        </div>
        <p class="wyd-note">Prévia dos cinco primeiros de <?= e($nome) ?>.</p>
    <?php endif; ?>
</div>
