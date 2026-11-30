<div class="wyd-page">
    <?= view('_components.web.page-head', [
        'kicker' => 'Cliente',
        'title' => 'Download',
        'lead' => 'Baixe o cliente e entre no jogo com o mesmo usuário e senha do site.',
    ]) ?>

    <div class="wyd-grid wyd-grid--side">
        <section class="wyd-panel">
            <div class="wyd-panel__head"><h2>Links de download</h2></div>
            <?php if (empty($links)): ?>
                <div class="wyd-empty-box">
                    <?= view('_components.web.icon', ['n' => 'download', 's' => 36]) ?>
                    <span>Os links serão liberados em breve.</span>
                </div>
            <?php else: ?>
                <div class="wyd-dl">
                    <?php foreach ($links as $link): ?>
                        <div class="wyd-dl__item">
                            <span class="wyd-stat__icon" style="width:46px;height:46px"><?= view('_components.web.icon', ['n' => 'monitor', 's' => 20]) ?></span>
                            <div>
                                <strong><?= e($link['nome']) ?></strong>
                                <small><?= $link['url'] !== '' ? 'Cliente completo' : 'Em breve' ?></small>
                            </div>
                            <?php if ($link['url'] !== ''): ?>
                                <a class="wyd-btn wyd-btn--gold wyd-btn--sm" href="<?= e($link['url']) ?>" target="_blank" rel="noopener"><?= view('_components.web.icon', ['n' => 'download', 's' => 14]) ?> Baixar</a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="wyd-panel">
            <div class="wyd-panel__head"><h2>Como instalar</h2></div>
            <ol class="wyd-steps">
                <li><span><a class="wyd-note" href="<?= e(to('register')) ?>" style="color:var(--gold-2);font-weight:600">Crie sua conta</a> no site (gratuito).</span></li>
                <li><span>Baixe o cliente em um dos links ao lado.</span></li>
                <li><span>Extraia ou instale e execute o launcher.</span></li>
                <li><span>Entre com o mesmo usuário e senha do site.</span></li>
            </ol>
            <p class="wyd-note" style="margin-top:18px">Dica: se o antivírus bloquear o launcher, adicione a pasta do jogo às exceções.</p>
        </section>
    </div>
</div>
