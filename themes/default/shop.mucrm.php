<?php
$labels = \MUCRM\modules\account\support\labels::class;
$wydTotal = 0;
foreach ($secoes as $secao) {
    $wydTotal += count($secao['itens']);
}
$wydIcones = ['sparkles', 'gem', 'shield', 'swords', 'flame', 'zap', 'star', 'wallet'];
?>
<div class="wyd-page">
    <?= view('_components.web.page-head', [
        'kicker' => 'Doação',
        'title' => 'Loja',
        'lead' => 'O item comprado vai direto para o correio do jogo.',
    ]) ?>

    <div class="wyd-shopbar">
        <label class="wyd-shopbar__search">
            <?= view('_components.web.icon', ['n' => 'search', 's' => 18]) ?>
            <input type="search" placeholder="Buscar item… ex: poção, passe, divina" autocomplete="off" data-wyd-shop-search aria-label="Buscar item" />
        </label>
        <?php if ($conta): ?>
            <div class="wyd-shopbar__balance">
                <span class="wyd-stat__icon"><?= view('_components.web.icon', ['n' => 'wallet', 's' => 18]) ?></span>
                <div><small>Seu saldo</small><strong><?= number_format((int) $conta->donate, 0, ',', '.') ?></strong></div>
            </div>
        <?php else: ?>
            <a class="wyd-btn wyd-btn--gold" href="<?= e(to('login')) ?>"><?= view('_components.web.icon', ['n' => 'log-in', 's' => 16]) ?> Entrar para comprar</a>
        <?php endif; ?>
    </div>

    <?php if (count($secoes) > 1): ?>
        <nav class="wyd-tabs" aria-label="Categorias da loja" data-wyd-shop-tabs>
            <a href="#" class="is-on" data-sec="">Todas <span class="wyd-tabs__n"><?= $wydTotal ?></span></a>
            <?php foreach ($secoes as $secao): ?>
                <a href="#" data-sec="<?= (int) $secao['numero'] ?>"><?= e($secao['titulo']) ?> <span class="wyd-tabs__n"><?= count($secao['itens']) ?></span></a>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>

    <?php foreach ($secoes as $s => $secao): ?>
        <section class="wyd-shop-sec" data-sec="<?= (int) $secao['numero'] ?>">
            <header class="wyd-section__head">
                <div class="wyd-section__title">
                    <?= view('_components.web.icon', ['n' => $wydIcones[$s % count($wydIcones)], 's' => 22]) ?>
                    <h2><?= e($secao['titulo']) ?></h2>
                </div>
                <span class="wyd-note"><?= count($secao['itens']) ?> itens</span>
            </header>

            <?php if ($secao['itens'] === []): ?>
                <div class="wyd-empty-box"><?= view('_components.web.icon', ['n' => 'cart', 's' => 32]) ?><span>Esta loja está vazia.</span></div>
            <?php else: ?>
                <div class="wyd-items">
                    <?php foreach ($secao['itens'] as $item): ?>
                        <?php
                        $nomeItem = $labels::text($item->nome);
                        $infinito = (int) $item->estoque === 255;
                        $preco = (int) $item->value;
                        $podeComprar = $conta && (int) $conta->donate >= $preco && ($infinito || (int) $item->estoque > 0);
                        ?>
                        <article class="wyd-item" data-name="<?= e(mb_strtolower($nomeItem)) ?>">
                            <div class="wyd-item__top">
                                <span class="wyd-item__icon"><?= view('_components.web.icon', ['n' => $wydIcones[$s % count($wydIcones)], 's' => 22]) ?></span>
                                <span class="wyd-item__stock<?= !$infinito && (int) $item->estoque <= 0 ? ' is-out' : '' ?>">
                                    <?= $infinito ? 'Ilimitado' : ((int) $item->estoque > 0 ? (int) $item->estoque . ' em estoque' : 'Esgotado') ?>
                                </span>
                            </div>
                            <h3><?= e($nomeItem) ?></h3>
                            <div class="wyd-item__foot">
                                <div class="wyd-item__price">
                                    <small>Preço</small>
                                    <strong><?= number_format($preco, 0, ',', '.') ?></strong>
                                </div>
                                <?php if ($conta): ?>
                                    <form method="post" action="<?= e(to('shop.buy')) ?>">
                                        <?= csrf() ?>
                                        <input type="hidden" name="loja" value="<?= (int) $secao['numero'] ?>" />
                                        <input type="hidden" name="id" value="<?= (int) $item->id ?>" />
                                        <button type="submit" class="wyd-btn wyd-btn--gold wyd-btn--sm" <?= $podeComprar ? '' : 'disabled title="Saldo ou estoque insuficiente"' ?>>
                                            <?= view('_components.web.icon', ['n' => 'cart', 's' => 14]) ?> Comprar
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <a class="wyd-btn wyd-btn--line wyd-btn--sm" href="<?= e(to('login')) ?>">Entrar</a>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>

    <div class="wyd-empty-box" data-wyd-shop-empty hidden>
        <?= view('_components.web.icon', ['n' => 'search', 's' => 32]) ?>
        <strong>Nenhum item encontrado</strong>
        <span>Tente outro nome ou categoria.</span>
    </div>
</div>

<script>
    (function () {
        var input = document.querySelector('[data-wyd-shop-search]');
        var tabs = Array.prototype.slice.call(document.querySelectorAll('[data-wyd-shop-tabs] a'));
        var secs = Array.prototype.slice.call(document.querySelectorAll('.wyd-shop-sec'));
        var empty = document.querySelector('[data-wyd-shop-empty]');
        var atual = '';
        var limpar = function (t) {
            return (t || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
        };
        function filtrar() {
            var q = limpar(input ? input.value.trim() : '');
            var achou = 0;
            secs.forEach(function (sec) {
                var naAba = atual === '' || sec.getAttribute('data-sec') === atual;
                var vis = 0;
                sec.querySelectorAll('.wyd-item').forEach(function (it) {
                    var ok = naAba && (q === '' || limpar(it.getAttribute('data-name')).indexOf(q) !== -1);
                    it.hidden = !ok;
                    if (ok) vis++;
                });
                var semItens = sec.querySelectorAll('.wyd-item').length === 0;
                sec.hidden = !naAba || (!semItens && vis === 0);
                achou += vis;
            });
            if (empty) empty.hidden = achou > 0 || (q === '' && atual !== '');
        }
        if (input) input.addEventListener('input', filtrar);
        tabs.forEach(function (a) {
            a.addEventListener('click', function (ev) {
                ev.preventDefault();
                atual = a.getAttribute('data-sec');
                tabs.forEach(function (t) { t.classList.toggle('is-on', t === a); });
                filtrar();
            });
        });
    })();
</script>
