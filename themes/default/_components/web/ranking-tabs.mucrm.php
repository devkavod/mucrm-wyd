<?php $atual = (string) ($atual ?? ''); ?>
<?php if (!empty($lista)): ?>
    <nav class="wyd-tabs" aria-label="Ranking">
        <a href="<?= e(to('rankings')) ?>" <?= $atual === '' ? 'class="is-on" aria-current="page"' : '' ?>>Visão geral</a>
        <?php foreach ($lista as $aba): ?>
            <?php $ligado = $atual === ($aba['slug'] ?? ''); ?>
            <a href="<?= e(to('rankings.show', ['slug' => $aba['slug']])) ?>" <?= $ligado ? 'class="is-on" aria-current="page"' : '' ?>>
                <?= e($aba['title']) ?>
            </a>
        <?php endforeach; ?>
    </nav>
<?php endif; ?>
