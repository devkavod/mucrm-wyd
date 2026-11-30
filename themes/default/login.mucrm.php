<?php $wydNome = (string) config('app.server.name', 'WYD'); ?>
<div class="wyd-auth-wrap">
    <div class="wyd-auth-art" style="--wyd-auth: url('<?= e(theme_src('images/hero-art.jpg')) ?>')">
        <p class="wyd-kicker">Bem-vindo de volta</p>
        <h2>A lenda espera por você</h2>
        <p>Entre para acompanhar seus personagens, guilda e recompensas.</p>
        <ul>
            <li><?= view('_components.web.icon', ['n' => 'check', 's' => 16]) ?> Painel com seus personagens</li>
            <li><?= view('_components.web.icon', ['n' => 'check', 's' => 16]) ?> Marca da guilda e segurança</li>
            <li><?= view('_components.web.icon', ['n' => 'check', 's' => 16]) ?> Loja com entrega no correio do jogo</li>
        </ul>
    </div>

    <section class="wyd-auth">
        <p class="wyd-kicker">Conta</p>
        <h1>Entrar</h1>
        <p class="wyd-auth__lead">O usuário é o mesmo do cliente do <?= e($wydNome) ?>.</p>

        <form method="post" action="<?= e(to('login.store')) ?>">
            <?= csrf() ?>
            <label class="wyd-field">Usuário
                <input type="text" name="username" value="<?= e(old('username')) ?>" maxlength="12" autocomplete="username" placeholder="Seu usuário" required />
                <?= view('_components.web.icon', ['n' => 'user', 's' => 17]) ?>
            </label>
            <label class="wyd-field">Senha
                <input type="password" name="password" maxlength="12" autocomplete="current-password" placeholder="••••••••" required />
                <?= view('_components.web.icon', ['n' => 'lock', 's' => 17]) ?>
            </label>
            <button type="submit">Entrar</button>
        </form>
        <p class="wyd-note">Ainda não tem conta? <a href="<?= e(to('register')) ?>">Criar agora</a></p>
    </section>
</div>
