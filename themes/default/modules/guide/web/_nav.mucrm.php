<?php
$wydAtivo = (string) ($activePath ?? '');
$wydArvore = $nav ?? [];
$wydRender = function (array $nos, int $nivel = 0) use (&$wydRender, $wydAtivo): void {
    foreach ($nos as $no) {
        $caminho = (string) ($no['path'] ?? '');
        $aberto = $wydAtivo === $caminho || ($caminho !== '' && str_starts_with($wydAtivo, $caminho . '/'));
        $temFilhos = !empty($no['children']) || !empty($no['pages']);
        if (!$temFilhos) {
            ?>
            <a href="<?= e($no['url']) ?>" class="<?= $wydAtivo === $caminho ? 'is-on' : '' ?>">
                <?= view('_components.web.icon', ['n' => 'folder', 's' => 16]) ?>
                <?= e($no['name']) ?>
            </a>
            <?php
            continue;
        }
        ?>
        <details <?= $aberto ? 'open' : '' ?>>
            <summary>
                <?= view('_components.web.icon', ['n' => $nivel === 0 ? 'book' : 'folder', 's' => 16]) ?>
                <span><?= e($no['name']) ?></span>
                <?= view('_components.web.icon', ['n' => 'chevron-right', 's' => 14, 'c' => 'wyd-gnav__chev']) ?>
            </summary>
            <div class="wyd-gnav__sub">
                <a href="<?= e($no['url']) ?>" class="<?= $wydAtivo === $caminho ? 'is-on' : '' ?>">Visão geral</a>
                <?php foreach ($no['pages'] ?? [] as $pagina): ?>
                    <a href="<?= e($pagina['url']) ?>" class="<?= $wydAtivo === ($pagina['path'] ?? '') ? 'is-on' : '' ?>"><?= e($pagina['title']) ?></a>
                <?php endforeach; ?>
                <?php $wydRender($no['children'] ?? [], $nivel + 1); ?>
            </div>
        </details>
        <?php
    }
};
?>
<nav class="wyd-gnav" aria-label="Guia">
    <a href="<?= e(to('plugins.guide')) ?>" class="wyd-gnav__home <?= $wydAtivo === '' ? 'is-on' : '' ?>">
        <?= view('_components.web.icon', ['n' => 'home', 's' => 16]) ?>
        Início do guia
    </a>
    <?php if ($wydArvore !== []): ?>
        <p class="wyd-gnav__label">Conteúdo</p>
        <?php $wydRender($wydArvore); ?>
    <?php else: ?>
        <p class="wyd-note" style="padding:16px 10px;text-align:center">Nenhuma página publicada ainda.</p>
    <?php endif; ?>
</nav>
