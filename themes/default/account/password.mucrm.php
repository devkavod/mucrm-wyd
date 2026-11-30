<div class="wyd-page">
    <?= view('_components.web.page-head', [
        'kicker' => 'Conta',
        'title' => 'Segurança',
        'lead' => 'A senha do jogo e a senha numérica do baú.',
    ]) ?>
    <?= view('account.menu') ?>

    <div class="wyd-grid wyd-grid--2">
        <section class="wyd-panel">
            <h2>Senha do jogo</h2>
            <form class="wyd-form" method="post" action="<?= e(to('user.password.update')) ?>">
                <?= csrf() ?>
                <label>Senha atual
                    <input type="password" name="atual" maxlength="12" autocomplete="current-password" />
                </label>
                <label>Nova senha
                    <input type="password" name="nova" maxlength="12" autocomplete="new-password" />
                </label>
                <button type="submit">Salvar</button>
            </form>
        </section>

        <section class="wyd-panel">
            <h2>Senha numérica</h2>
            <p class="wyd-note">6 números. Hoje: <?= str_pad((string) (int) $conta->numerica, 6, '0', STR_PAD_LEFT) ?></p>
            <form class="wyd-form" method="post" action="<?= e(to('user.pin.update')) ?>">
                <?= csrf() ?>
                <label>Nova senha numérica
                    <input type="text" name="numerica" maxlength="6" inputmode="numeric" autocomplete="off" />
                </label>
                <button type="submit">Salvar</button>
            </form>
        </section>
    </div>
</div>
