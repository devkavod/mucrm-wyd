<?php $labels = \MUCRM\modules\account\support\labels::class; ?>
<div class="wyd-page">
    <?= view('_components.web.page-head', [
        'kicker' => 'Caça',
        'title' => 'Drop',
        'lead' => 'Procure um monstro e veja os itens cadastrados.',
    ]) ?>

    <form class="wyd-search" method="get" action="<?= e(to('drop')) ?>">
        <input type="search" name="q" value="<?= e($busca) ?>" placeholder="Nome do monstro" />
        <button type="submit" class="wyd-btn wyd-btn--gold"><?= view('_components.web.icon', ['n' => 'search', 's' => 15]) ?> Buscar</button>
    </form>

    <div class="wyd-drop">
        <?php foreach ($linhas as $monstro): ?>
            <article class="wyd-panel">
                <h2><?= e($labels::text($monstro->nome)) ?></h2>
                <p><?= view('_components.web.icon', ['n' => 'map', 's' => 13]) ?> Região <?= (int) $monstro->region ?></p>
                <p>
                    <?php $itens = $monstro->itens(); ?>
                    <?php if ($itens === []): ?>
                        Sem item cadastrado.
                    <?php else: ?>
                        <?php foreach ($itens as $item): ?>
                            <span><?= (int) $item ?></span>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </p>
            </article>
        <?php endforeach; ?>
        <?php if ($linhas === []): ?>
            <p class="wyd-empty">Nenhum monstro encontrado.</p>
        <?php endif; ?>
    </div>
</div>
