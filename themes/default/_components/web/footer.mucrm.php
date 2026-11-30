<?php
$wydNome = (string) config('app.server.name', 'WYD');
$wydVersao = trim((string) config('app.server.version', ''));
$wydExp = trim((string) config('app.server.experience', ''));
$redes = (array) config('app.social', []);
$sociais = [
    'discord' => 'Discord',
    'youtube' => 'YouTube',
    'facebook' => 'Facebook',
    'twitter' => 'X / Twitter',
];
$rota = static function (string $nome): string {
    try {
        return (string) to($nome);
    } catch (\Throwable $erro) {
        return '#';
    }
};
?>
<footer class="wyd-footer">
    <div class="wyd-shell">
        <div class="wyd-footer__grid">
            <div class="wyd-footer__brand">
                <a class="wyd-logo wyd-logo--sm" href="<?= e(to('home')) ?>">
                    <img src="<?= e(theme_src('images/logo-wyd.png')) ?>" alt="<?= e($wydNome) ?>" loading="lazy" />
                </a>
                <p><?= e($wydNome) ?> — A lenda continua! Reviva a emoção de um dos maiores MMORPGs de todos os tempos.</p>
                <div class="wyd-social" aria-label="Redes sociais">
                    <?php foreach ($sociais as $chave => $rotulo): ?>
                        <?php $link = (string) ($redes[$chave] ?? '#'); ?>
                        <a href="<?= e($link) ?>" aria-label="<?= e($rotulo) ?>" <?= $link !== '#' ? 'target="_blank" rel="noopener"' : '' ?>>
                            <?= view('_components.web.icon', ['n' => $chave, 's' => 18]) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div>
                <h4>Jogo</h4>
                <ul>
                    <li><a href="<?= e($rota('download')) ?>">Download</a></li>
                    <li><a href="<?= e($rota('register')) ?>">Criar conta</a></li>
                    <li><a href="<?= e($rota('info')) ?>">Servidor</a></li>
                    <li><a href="<?= e($rota('players.online')) ?>">Jogadores online</a></li>
                </ul>
            </div>

            <div>
                <h4>Comunidade</h4>
                <ul>
                    <li><a href="<?= e($rota('posts.all')) ?>">Notícias</a></li>
                    <li><a href="<?= e($rota('rankings')) ?>">Ranking</a></li>
                    <li><a href="<?= e($rota('events')) ?>">Eventos</a></li>
                    <li><a href="<?= e($rota('plugins.guide')) ?>">Guia do jogo</a></li>
                </ul>
            </div>

            <div>
                <h4>Conta</h4>
                <ul>
                    <li><a href="<?= e($rota('user.panel')) ?>">Painel</a></li>
                    <li><a href="<?= e($rota('shop')) ?>">Loja</a></li>
                    <li><a href="<?= e($rota('drop')) ?>">Drop list</a></li>
                    <li><a href="<?= e($rota('login')) ?>">Entrar</a></li>
                </ul>
            </div>
        </div>

        <div class="wyd-footer__bar">
            <p>© <?= date('Y') ?> <?= e($wydNome) ?> · A lenda continua!</p>
            <?php if ($wydVersao !== '' || $wydExp !== ''): ?>
                <p>
                    <?php if ($wydVersao !== ''): ?>Versão <?= e($wydVersao) ?><?php endif; ?>
                    <?php if ($wydExp !== ''): ?><?= $wydVersao !== '' ? ' · ' : '' ?>EXP <?= e($wydExp) ?><?php endif; ?>
                </p>
            <?php endif; ?>
        </div>
    </div>
</footer>
