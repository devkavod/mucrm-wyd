<?php
$modo = $modo ?? 'mini';
$estilo = $estilo ?? 'compact';
$guild = !empty($guild);
$linhas = $linhas ?? [];
$titulo = (string) ($titulo ?? 'Ranking');
$tag = (string) ($tag ?? '');
$coluna = (string) ($coluna ?? ($guild ? 'fame' : 'total_level'));
$url = (string) ($url ?? '');
$cheio = $modo === 'full';
$tabela = $estilo === 'table' || ($cheio && $estilo !== 'box');
$caixas = $cheio && $estilo === 'box';
$mostraLevel = !$guild && $coluna !== 'level';
$rotulo = $tag !== '' ? $tag : 'Pontos';
$icons = [
    'level' => 'bars',
    'frags' => 'swords',
    'kefra' => 'diamond',
    'guildas' => 'users',
    'guilda' => 'users',
    'arena' => 'swords',
    'verid' => 'shield',
    'sombra' => 'skull',
];
$icon = $icons[strtolower($titulo)] ?? ($guild ? 'users' : 'trophy');
$preencher = (int) ($preencher ?? 0);
?>
<article class="wyd-board wyd-board--<?= e($estilo) ?>">
    <header class="wyd-board__head">
        <div class="wyd-board__title">
            <span class="wyd-board__icon" aria-hidden="true"><?= view('_components.web.icon', ['n' => $icon, 's' => 22]) ?></span>
            <h2><?= e($titulo) ?></h2>
        </div>
        <?php if (!$cheio && $url !== ''): ?>
            <a href="<?= e($url) ?>">Ver</a>
        <?php else: ?>
            <span><?= count($linhas) ?></span>
        <?php endif; ?>
    </header>

    <?php if ($linhas === [] && $preencher === 0): ?>
        <p class="wyd-empty">Ninguém nesta lista ainda.</p>
    <?php elseif ($caixas): ?>
        <ol class="wyd-cards">
            <?php foreach ($linhas as $n => $linha): ?>
                <?php $pos = $n + 1; ?>
                <li class="wyd-pcard<?= $pos <= 3 ? ' is-' . $pos : '' ?>">
                    <span class="wyd-pos<?= $pos <= 3 ? ' wyd-pos--' . $pos : '' ?>"><?= $pos ?></span>
                    <?= view('_components.web.ranking-player', ['linha' => $linha, 'guild' => $guild]) ?>
                    <b class="wyd-score"><?= e(number_format((int) ($linha->{$coluna} ?? 0), 0, ',', '.')) ?></b>
                </li>
            <?php endforeach; ?>
        </ol>
    <?php elseif ($tabela): ?>
        <div class="wyd-table-wrap">
            <table class="wyd-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th><?= $guild ? 'Guilda' : 'Personagem' ?></th>
                        <?php if (!$guild): ?>
                            <th>Classe</th>
                            <th>Evolução</th>
                            <th>Reino</th>
                            <?php if ($mostraLevel): ?>
                                <th class="is-num">Level</th>
                            <?php endif; ?>
                        <?php else: ?>
                            <th>Reino</th>
                        <?php endif; ?>
                        <th class="is-num"><?= e($rotulo) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($linhas as $n => $linha): ?>
                        <?php
                        $labels = \MUCRM\modules\account\support\labels::class;
                        $pos = $n + 1;
                        ?>
                        <tr class="<?= $pos <= 3 ? 'is-' . $pos : '' ?>">
                            <td><span class="wyd-pos<?= $pos <= 3 ? ' wyd-pos--' . $pos : '' ?>"><?= $pos ?></span></td>
                            <td><?= view('_components.web.ranking-player', ['linha' => $linha, 'guild' => $guild, 'resumo' => true]) ?></td>
                            <?php if (!$guild): ?>
                                <td><span class="wyd-class wyd-class--<?= e($labels::class_tone($linha->class ?? 0)) ?>"><?= e($labels::class_name($linha->class ?? 0)) ?></span></td>
                                <td><?= e($labels::evolution($linha->evolution ?? 0)) ?></td>
                                <td><span class="wyd-realm wyd-realm--<?= e($labels::kingdom_tone($linha->kingdom ?? 0)) ?>"><?= e($labels::kingdom($linha->kingdom ?? 0)) ?></span></td>
                                <?php if ($mostraLevel): ?>
                                    <td class="is-num"><?= (int) ($linha->level ?? 0) ?></td>
                                <?php endif; ?>
                            <?php else: ?>
                                <td><span class="wyd-realm wyd-realm--<?= e($labels::kingdom_tone($linha->kingdom ?? 0)) ?>"><?= e($labels::kingdom($linha->kingdom ?? 0)) ?></span></td>
                            <?php endif; ?>
                            <td class="is-num"><b class="wyd-score"><?= e(number_format((int) ($linha->{$coluna} ?? 0), 0, ',', '.')) ?></b></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <ol class="wyd-mini">
            <?php foreach ($linhas as $n => $linha): ?>
                <?php $pos = $n + 1; ?>
                <li>
                    <span class="wyd-pos<?= $pos <= 3 ? ' wyd-pos--' . $pos : '' ?>"><?= $pos ?></span>
                    <?= view('_components.web.ranking-player', ['linha' => $linha, 'guild' => $guild, 'resumo' => true]) ?>
                    <b class="wyd-score"><?= e(number_format((int) ($linha->{$coluna} ?? 0), 0, ',', '.')) ?></b>
                </li>
            <?php endforeach; ?>
            <?php for ($pos = count($linhas) + 1; $pos <= $preencher; $pos++): ?>
                <li class="is-empty">
                    <span class="wyd-pos<?= $pos <= 3 ? ' wyd-pos--' . $pos : '' ?>"><?= $pos ?></span>
                    <span class="wyd-who"><span class="wyd-who__text"><strong>-</strong></span></span>
                    <b class="wyd-score"></b>
                </li>
            <?php endfor; ?>
        </ol>
    <?php endif; ?>
</article>
