<?php $wydNome = (string) config('app.server.name', 'WYD'); ?>
<div class="wyd-auth-wrap">
    <div class="wyd-auth-art" style="--wyd-auth: url('<?= e(theme_src('images/news-art.jpg')) ?>')">
        <p class="wyd-kicker">Junte-se a nós</p>
        <h2>Comece sua jornada em <?= e($wydNome) ?></h2>
        <p>Crie sua conta grátis em segundos e baixe o cliente.</p>
        <ul>
            <li><?= view('_components.web.icon', ['n' => 'check', 's' => 16]) ?> Experiência <?= e((string) config('app.server.experience', '')) ?></li>
            <li><?= view('_components.web.icon', ['n' => 'check', 's' => 16]) ?> Nível máximo <?= (int) config('app.server.max_level', 0) ?></li>
            <li><?= view('_components.web.icon', ['n' => 'check', 's' => 16]) ?> Guerras, Arena e eventos diários</li>
        </ul>
    </div>

    <section class="wyd-auth">
        <p class="wyd-kicker">Conta</p>
        <h1>Criar Conta</h1>
        <p class="wyd-auth__lead">Usuário e senha de 4 a 12 caracteres. São os mesmos do cliente.</p>

        <form method="post" action="<?= e(to('register.store')) ?>">
            <?= csrf() ?>
            <label class="wyd-field">Usuário
                <input type="text" name="username" value="<?= e(old('username')) ?>" maxlength="12" minlength="4" autocomplete="username" placeholder="Escolha um usuário" required />
                <?= view('_components.web.icon', ['n' => 'user', 's' => 17]) ?>
            </label>
            <label class="wyd-field">Senha
                <input type="password" name="password" maxlength="12" minlength="4" autocomplete="new-password" placeholder="••••••••" required />
                <?= view('_components.web.icon', ['n' => 'lock', 's' => 17]) ?>
            </label>
            <label class="wyd-field">Repita a senha
                <input type="password" name="password_confirmation" maxlength="12" minlength="4" autocomplete="new-password" placeholder="••••••••" required />
                <?= view('_components.web.icon', ['n' => 'lock', 's' => 17]) ?>
            </label>
            <button type="submit">Criar Conta</button>
        </form>
        <p class="wyd-note">Já tem conta? <a href="<?= e(to('login')) ?>">Entrar</a></p>
    </section>
</div>
