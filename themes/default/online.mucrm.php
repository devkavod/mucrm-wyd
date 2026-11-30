<div class="wyd-page">
    <?= view('_components.web.page-head', [
        'kicker' => 'Ao vivo',
        'title' => 'Jogadores no ar',
        'lead' => count($contas) . ' conta' . (count($contas) === 1 ? '' : 's') . ' conectada' . (count($contas) === 1 ? '' : 's') . ' agora.',
    ]) ?>

    <section class="wyd-panel">
        <?php if ($contas === []): ?>
            <div class="wyd-empty-box"><?= view('_components.web.icon', ['n' => 'users', 's' => 36]) ?><span>Ninguém conectado no momento.</span></div>
        <?php else: ?>
            <ul class="wyd-list">
                <?php foreach ($contas as $conta): ?>
                    <li><strong><?= e($conta->username) ?></strong><span class="is-live">No ar</span></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>
