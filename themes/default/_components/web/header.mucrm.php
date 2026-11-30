<?php
$wydConta = account();
$wydOnline = \MUCRM\modules\account\support\safe_query::number(
    fn () => \MUCRM\modules\account\models\user::query()->where('online', 1)->count()
);
$wydNome = (string) config('app.server.name', 'WYD');
$wydLigado = (int) config('app.server.status', 1) === 1;
?>
<header class="wyd-header" data-wyd-header>
    <div class="wyd-shell wyd-header__bar">
        <a class="wyd-logo" href="<?= e(to('home')) ?>" aria-label="<?= e($wydNome) ?> — início">
            <img src="<?= e(theme_src('images/logo-wyd.png')) ?>" alt="<?= e($wydNome) ?>" width="126" height="70" />
        </a>

        <?= view('_components.web.navigation') ?>

        <div class="wyd-header__side">
            <a class="wyd-pill <?= $wydLigado ? 'is-on' : 'is-off' ?>" href="<?= e(to('players.online')) ?>" title="Jogadores conectados">
                <i></i>
                <?= $wydLigado ? 'Servidor Online' : 'Manutenção' ?>
                <?php if ($wydOnline > 0): ?>
                    <b><?= (int) $wydOnline ?></b>
                <?php endif; ?>
            </a>

            <?php if ($wydConta): ?>
                <div class="wyd-user-menu wyd-hide-md" data-wyd-dropdown>
                    <button type="button" class="wyd-btn wyd-btn--line wyd-btn--sm" data-wyd-dropdown-toggle aria-expanded="false">
                        <?= view('_components.web.icon', ['n' => 'user', 's' => 15]) ?>
                        <?= e($wydConta->username) ?>
                        <?= view('_components.web.icon', ['n' => 'chevron-down', 's' => 14]) ?>
                    </button>
                    <div class="wyd-user-menu__panel" role="menu">
                        <a href="<?= e(to('user.panel')) ?>"><?= view('_components.web.icon', ['n' => 'user', 's' => 16]) ?> Minha conta</a>
                        <a href="<?= e(to('user.password')) ?>"><?= view('_components.web.icon', ['n' => 'lock', 's' => 16]) ?> Segurança</a>
                        <a href="<?= e(to('user.guild')) ?>"><?= view('_components.web.icon', ['n' => 'shield', 's' => 16]) ?> Minha guilda</a>
                        <a href="<?= e(to('shop')) ?>"><?= view('_components.web.icon', ['n' => 'cart', 's' => 16]) ?> Loja</a>
                        <hr />
                        <a href="<?= e(to('logout')) ?>"><?= view('_components.web.icon', ['n' => 'log-out', 's' => 16]) ?> Sair</a>
                    </div>
                </div>
            <?php else: ?>
                <a class="wyd-btn wyd-btn--line wyd-btn--sm wyd-hide-md" href="<?= e(to('login')) ?>">
                    <?= view('_components.web.icon', ['n' => 'user', 's' => 15]) ?>
                    Entrar
                </a>
            <?php endif; ?>

            <button type="button" class="wyd-burger" data-wyd-drawer-open aria-label="Abrir menu">
                <?= view('_components.web.icon', ['n' => 'menu', 's' => 20]) ?>
            </button>
        </div>
    </div>
</header>

<div class="wyd-drawer" data-wyd-drawer aria-hidden="true">
    <div class="wyd-drawer__veil" data-wyd-drawer-close></div>
    <aside class="wyd-drawer__panel">
        <div class="wyd-drawer__head">
            <a class="wyd-logo wyd-logo--sm" href="<?= e(to('home')) ?>">
                <img src="<?= e(theme_src('images/logo-wyd.png')) ?>" alt="<?= e($wydNome) ?>" />
            </a>
            <button type="button" class="wyd-burger" style="display:grid" data-wyd-drawer-close aria-label="Fechar menu">
                <?= view('_components.web.icon', ['n' => 'x', 's' => 20]) ?>
            </button>
        </div>

        <a class="wyd-pill <?= $wydLigado ? 'is-on' : 'is-off' ?>" href="<?= e(to('players.online')) ?>" style="align-self:flex-start">
            <i></i>
            <?= $wydLigado ? 'Servidor Online' : 'Manutenção' ?>
            <?php if ($wydOnline > 0): ?><b><?= (int) $wydOnline ?></b><?php endif; ?>
        </a>

        <?= view('_components.web.navigation', ['modo' => 'drawer']) ?>

        <div class="wyd-drawer__foot">
            <?php if ($wydConta): ?>
                <a class="wyd-btn wyd-btn--gold" href="<?= e(to('user.panel')) ?>"><?= view('_components.web.icon', ['n' => 'user', 's' => 16]) ?> <?= e($wydConta->username) ?></a>
                <a class="wyd-btn wyd-btn--ghost" href="<?= e(to('logout')) ?>"><?= view('_components.web.icon', ['n' => 'log-out', 's' => 16]) ?> Sair</a>
            <?php else: ?>
                <a class="wyd-btn wyd-btn--gold" href="<?= e(to('login')) ?>"><?= view('_components.web.icon', ['n' => 'log-in', 's' => 16]) ?> Entrar</a>
                <a class="wyd-btn wyd-btn--line" href="<?= e(to('register')) ?>"><?= view('_components.web.icon', ['n' => 'user-plus', 's' => 16]) ?> Criar Conta</a>
            <?php endif; ?>
        </div>
    </aside>
</div>
