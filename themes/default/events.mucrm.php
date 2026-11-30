<?php $labels = \MUCRM\modules\account\support\labels::class; ?>
<div class="wyd-page">
    <?= view('_components.web.page-head', [
        'kicker' => 'Calendário',
        'title' => 'Eventos',
        'lead' => 'Horários do servidor e prêmios cadastrados.',
    ]) ?>

    <?php if ($cfg): ?>
        <div class="wyd-chips">
            <article class="wyd-chip">
                <span class="wyd-stat__icon" style="width:46px;height:46px"><?= view('_components.web.icon', ['n' => 'castle', 's' => 20]) ?></span>
                <div><span>Guerra de Torres</span><strong><?= (int) $cfg->gtorrehour ?>h</strong></div>
            </article>
            <article class="wyd-chip">
                <span class="wyd-stat__icon" style="width:46px;height:46px"><?= view('_components.web.icon', ['n' => 'shield', 's' => 20]) ?></span>
                <div><span>Reino x Reino</span><strong><?= (int) $cfg->rvrhour ?>h</strong></div>
            </article>
            <article class="wyd-chip">
                <span class="wyd-stat__icon" style="width:46px;height:46px"><?= view('_components.web.icon', ['n' => 'swords', 's' => 20]) ?></span>
                <div><span>Arena</span><strong><?= (int) $cfg->arenahour ?>h</strong></div>
            </article>
            <article class="wyd-chip">
                <span class="wyd-stat__icon" style="width:46px;height:46px"><?= view('_components.web.icon', ['n' => 'star', 's' => 20]) ?></span>
                <div><span>Experiência global</span><strong><?= (int) $cfg->globalexp ?></strong></div>
            </article>
        </div>
    <?php endif; ?>

    <?php if ($grupos === []): ?>
        <div class="wyd-empty-box"><?= view('_components.web.icon', ['n' => 'calendar', 's' => 36]) ?><span>Nenhum prêmio de evento cadastrado.</span></div>
    <?php endif; ?>

    <?php foreach ($grupos as $npc => $premios): ?>
        <section class="wyd-panel">
            <h2><?= e($labels::text($npc)) ?></h2>
            <div class="wyd-table-wrap">
                <table class="wyd-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th class="is-num">Código</th>
                            <th class="is-num">Quantidade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($premios as $premio): ?>
                            <tr>
                                <td><?= e($labels::text($premio->item_name)) ?></td>
                                <td class="is-num"><?= (int) $premio->item_index ?></td>
                                <td class="is-num"><?= (int) $premio->item_cAffect0 ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endforeach; ?>
</div>
