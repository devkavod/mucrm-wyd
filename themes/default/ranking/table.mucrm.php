<?php
$guild = !empty($bloco['guild']);
$linhas = $bloco['linhas'] ?? [];
$coluna = (string) ($bloco['coluna'] ?? 'total_level');
$tag = (string) ($bloco['tag'] ?? '');
$rotulo = $tag !== '' ? $tag : 'Pontos';
$topo = array_slice($linhas, 0, 3);
$ordem = count($topo) >= 3 ? [1, 0, 2] : (count($topo) === 2 ? [1, 0] : array_keys($topo));
?>
<div class="wyd-page">
    <?= view('_components.web.page-head', [
        'kicker' => 'Ranking',
        'title' => $bloco['titulo'],
        'lead' => 'Classificação por ' . $rotulo . ' em ' . config('app.server.name', 'WYD') . '.',
        'crumbs' => ['Ranking' => to('rankings')],
    ]) ?>

    <?= view('_components.web.ranking-tabs', ['lista' => $lista, 'atual' => $bloco['slug']]) ?>

    <?php if ($estilo !== 'box' && $topo !== []): ?>
        <ol class="wyd-podium wyd-podium--<?= count($topo) ?>">
            <?php foreach ($ordem as $indice): ?>
                <?php
                $linha = $topo[$indice];
                $pos = $indice + 1;
                ?>
                <li class="wyd-podium__item wyd-podium__item--<?= $pos ?>">
                    <span class="wyd-pos wyd-pos--<?= $pos ?>"><?= $pos ?></span>
                    <?= view('_components.web.ranking-player', ['linha' => $linha, 'guild' => $guild]) ?>
                    <?php if (!$guild && $coluna !== 'level'): ?>
                        <em>Level <?= (int) ($linha->level ?? 0) ?></em>
                    <?php endif; ?>
                    <b class="wyd-score">
                        <?= e(number_format((int) ($linha->{$coluna} ?? 0), 0, ',', '.')) ?>
                        <span><?= e($rotulo) ?></span>
                    </b>
                </li>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>

    <?= view('_components.web.ranking-list', array_merge($bloco, [
        'modo' => 'full',
        'estilo' => $estilo,
    ])) ?>
</div>
