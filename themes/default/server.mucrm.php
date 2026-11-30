<?php
$wydIco = static fn (string $n, int $s = 18) => view('_components.web.icon', ['n' => $n, 's' => $s]);
$wydStatus = static function ($v): string {
    $v = (int) $v;
    if ($v === 0) {
        return '<span class="wyd-badge wyd-badge--off">Desligado</span>';
    }
    if ($v === 1) {
        return '<span class="wyd-badge wyd-badge--on">Ligado</span>';
    }
    return '<span class="wyd-badge wyd-badge--gold">Modo ' . $v . '</span>';
};
$wydHora = static fn ($v) => '<b>' . str_pad((string) (int) $v, 2, '0', STR_PAD_LEFT) . ':00</b>';
$wydNum = static fn ($v) => '<b>' . e((string) $v) . '</b>';

/* campo => [rótulo, tipo] agrupados por cartão */
$wydGrupos = [
    ['Experiência', 'star', [
        'globalexp' => ['Experiência global', 'num'],
        'doubleexp' => ['Experiência em dobro', 'status'],
        'autodouble' => ['Dobro automático', 'status'],
        'evento' => ['Evento ativo', 'status'],
    ]],
    ['Guerra de Torres', 'castle', [
        'gtorrestatus' => ['Situação', 'status'],
        'gtorrehour' => ['Horário', 'hora'],
    ]],
    ['Reino x Reino', 'shield', [
        'rvrstatus' => ['Situação', 'status'],
        'rvrhour' => ['Horário', 'hora'],
        'rvrbonus' => ['Bônus', 'num'],
    ]],
    ['Arena', 'swords', [
        'arenastatus' => ['Situação', 'status'],
        'arenahour' => ['Horário', 'hora'],
    ]],
    ['Sistemas', 'settings', [
        'evolutionstatus' => ['Evolução', 'status'],
        'pistastatus' => ['Pista', 'status'],
        'pesastatus' => ['Pesa', 'status'],
        'pergastatus' => ['Perga', 'status'],
    ]],
];

/* Experiência: transpõe linhas (tabelas) x faixas */
$wydFaixas = [];
$wydLinhas = [];
foreach ($exp as $faixa) {
    $attrs = $faixa->get_attributes();
    $wydLinhas[] = (int) ($attrs['id'] ?? count($wydLinhas) + 1);
    foreach ($attrs as $coluna => $valor) {
        if ($coluna === 'id') {
            continue;
        }
        $wydFaixas[$coluna][] = (int) $valor;
    }
}

/* Balanceamento */
$wydClasses = ['TK' => 'tk', 'FM' => 'fm', 'BM' => 'bm', 'HT' => 'ht'];
$wydCols = [];
if ($balance !== []) {
    foreach ($balance[0]->get_attributes() as $coluna => $valor) {
        if ($coluna === 'index' || $coluna === 'define') {
            continue;
        }
        $p = str_starts_with($coluna, 'p');
        preg_match('/\(([^)]+)\)/', $coluna, $m);
        $wydCols[$coluna] = ($m[1] ?? $coluna) . ($p ? ' %' : '');
    }
}
$wydLado = static function (string $parte) use ($wydClasses): string {
    $bits = explode('_', $parte);
    $classe = strtoupper($bits[0] ?? '');
    $tipo = ucfirst(strtolower(implode(' ', array_slice($bits, 1))));
    $tipo = str_replace(['Fisico', 'Magico', 'Mago'], ['Físico', 'Mágico', 'Mágico'], $tipo);
    $tom = $wydClasses[$classe] ?? '';
    return '<span class="wyd-class' . ($tom ? ' wyd-class--' . $tom : '') . '"><b>' . e($classe) . '</b></span> ' . e($tipo);
};
?>
<div class="wyd-page">
    <?= view('_components.web.page-head', [
        'kicker' => 'Mundo',
        'title' => 'Servidor',
        'lead' => 'Configuração, experiência e balanceamento lidos diretamente do jogo.',
    ]) ?>

    <!-- Configuração -->
    <section>
        <header class="wyd-section__head">
            <div class="wyd-section__title"><?= $wydIco('server', 22) ?><h2>Configuração</h2></div>
        </header>
        <?php if (!$cfg): ?>
            <div class="wyd-empty-box"><?= $wydIco('server', 32) ?><span>A tabela de configuração ainda não respondeu.</span></div>
        <?php else: ?>
            <div class="wyd-cfg">
                <?php foreach ($wydGrupos as [$titulo, $icone, $campos]): ?>
                    <article class="wyd-card wyd-cfg__card">
                        <div class="wyd-cfg__head">
                            <span class="wyd-stat__icon"><?= $wydIco($icone, 19) ?></span>
                            <h3><?= e($titulo) ?></h3>
                        </div>
                        <ul class="wyd-cfg__list">
                            <?php foreach ($campos as $campo => [$rotulo, $tipo]): ?>
                                <?php $valor = $cfg->{$campo} ?? null; ?>
                                <li>
                                    <span><?= e($rotulo) ?></span>
                                    <?= $tipo === 'status' ? $wydStatus($valor) : ($tipo === 'hora' ? $wydHora($valor) : $wydNum($valor ?? '-')) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- Experiência -->
    <section class="wyd-panel" style="margin-top:12px">
        <div class="wyd-panel__head">
            <div class="wyd-section__title"><?= $wydIco('bars', 20) ?><h2 style="margin:0">Experiência por faixa de level</h2></div>
        </div>
        <?php if ($wydFaixas === []): ?>
            <div class="wyd-empty-box"><?= $wydIco('star', 32) ?><span>A tabela de experiência ainda não respondeu.</span></div>
        <?php else: ?>
            <div class="wyd-xp">
                <?php foreach ($wydFaixas as $faixa => $valores): ?>
                    <div class="wyd-xp__tile">
                        <span class="wyd-xp__lvl">Lv <?= e(str_replace('-', ' – ', (string) $faixa)) ?></span>
                        <?php foreach ($valores as $i => $valor): ?>
                            <div class="wyd-xp__row">
                                <small>Tabela <?= (int) ($wydLinhas[$i] ?? $i + 1) ?></small>
                                <b><?= number_format($valor, 0, ',', '.') ?></b>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- Balanceamento -->
    <section class="wyd-panel">
        <div class="wyd-panel__head">
            <div class="wyd-section__title"><?= $wydIco('swords', 20) ?><h2 style="margin:0">Balanceamento de dano</h2></div>
            <?php if ($balance !== []): ?>
                <nav class="wyd-tabs" aria-label="Filtrar classe" data-wyd-bal-tabs>
                    <a href="#" class="is-on" data-c="">Todas</a>
                    <?php foreach (array_keys($wydClasses) as $c): ?>
                        <a href="#" data-c="<?= e($c) ?>"><?= e($c) ?></a>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>
        </div>
        <?php if ($balance === []): ?>
            <div class="wyd-empty-box"><?= $wydIco('swords', 32) ?><span>A tabela de balanceamento ainda não respondeu.</span></div>
        <?php else: ?>
            <div class="wyd-table-wrap wyd-scroll-y">
                <table class="wyd-table wyd-table--grid">
                    <thead>
                        <tr>
                            <th>Atacante</th>
                            <th>Defensor</th>
                            <?php foreach ($wydCols as $rotulo): ?>
                                <th><?= e($rotulo) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($balance as $linha): ?>
                            <?php
                            $def = (string) $linha->define;
                            $partes = preg_split('/_DMG_vs_|_vs_/i', $def);
                            $atk = $partes[0] ?? $def;
                            $alvo = $partes[1] ?? '';
                            $atk = preg_replace('/_DMG$/i', '', $atk);
                            $classeAtk = strtoupper(explode('_', $atk)[0] ?? '');
                            ?>
                            <tr data-c="<?= e($classeAtk) ?>">
                                <td><span class="wyd-vs"><?= $wydLado($atk) ?></span></td>
                                <td><span class="wyd-vs"><?= $alvo !== '' ? $wydLado($alvo) : '-' ?></span></td>
                                <?php foreach (array_keys($wydCols) as $coluna): ?>
                                    <td class="<?= (int) $linha->{$coluna} !== 0 ? 'is-strong' : '' ?>"><?= (int) $linha->{$coluna} ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<script>
    (function () {
        var tabs = Array.prototype.slice.call(document.querySelectorAll('[data-wyd-bal-tabs] a'));
        tabs.forEach(function (a) {
            a.addEventListener('click', function (ev) {
                ev.preventDefault();
                var c = a.getAttribute('data-c');
                tabs.forEach(function (t) { t.classList.toggle('is-on', t === a); });
                document.querySelectorAll('tr[data-c]').forEach(function (tr) {
                    tr.hidden = c !== '' && tr.getAttribute('data-c') !== c;
                });
            });
        });
    })();
</script>
