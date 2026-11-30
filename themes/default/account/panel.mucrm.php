<?php $labels = \MUCRM\modules\account\support\labels::class; ?>
<div class="wyd-page">
    <?= view('_components.web.page-head', [
        'kicker' => 'Conta',
        'title' => $conta->username,
        'lead' => 'Saldo, recompensas e personagens desta conta.',
    ]) ?>
    <?= view('account.menu') ?>

    <section class="wyd-panel">
        <h2>Carteira</h2>
        <table class="wyd-table wyd-table--kv">
            <tbody>
                <?php
                $dados = [
                    'Doação' => (int) $conta->donate,
                    'Rubis' => (int) $conta->rubis,
                    'Divina' => (int) $conta->divina,
                    'Pix' => (string) $conta->pix,
                    'Missão diária' => (int) $conta->Quest_Diaria,
                    'Progresso da missão' => (int) $conta->ProgressoQuest,
                ];
                ?>
                <?php foreach ($dados as $rotulo => $valor): ?>
                    <tr>
                        <td><?= e($rotulo) ?></td>
                        <td class="is-num"><?= e($valor) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section class="wyd-panel">
        <h2>Personagens</h2>
        <div class="wyd-table-wrap">
            <table class="wyd-table">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Classe</th>
                        <th>Evolução</th>
                        <th>Reino</th>
                        <th class="is-num">Nível</th>
                        <th class="is-num">Guilda</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($personagens as $personagem): ?>
                        <tr>
                            <td><?= e($personagem->nick ?: '-') ?></td>
                            <td><span class="wyd-class wyd-class--<?= e($labels::class_tone($personagem->class)) ?>"><?= e($labels::class_name($personagem->class)) ?></span></td>
                            <td><?= e($labels::evolution($personagem->evolution)) ?></td>
                            <td><span class="wyd-realm wyd-realm--<?= e($labels::kingdom_tone($personagem->kingdom)) ?>"><?= e($labels::kingdom($personagem->kingdom)) ?></span></td>
                            <td class="is-num"><?= (int) $personagem->level ?></td>
                            <td class="is-num"><?= (int) $personagem->guild_id ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($personagens === []): ?>
                        <tr><td colspan="6">Nenhum personagem nesta conta.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
