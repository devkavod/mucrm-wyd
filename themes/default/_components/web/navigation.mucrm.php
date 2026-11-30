<?php
/**
 * Menu principal. $modo: 'bar' (desktop) ou 'drawer' (mobile).
 */
$modo = (string) ($modo ?? 'bar');
$caminho = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);

$links = [
    ['home', 'Início', 'home', false],
    ['posts.all', 'Notícias', 'newspaper', '/post'],
    ['rankings', 'Ranking', 'trophy', '*'],
    ['drop', 'Drop', 'gem', false],
    ['events', 'Eventos', 'calendar', false],
    ['plugins.guide', 'Guia', 'book', '*'],
    ['shop', 'Loja', 'cart', false],
    ['info', 'Servidor', 'server', false],
    ['download', 'Download', 'download', false],
];

$itens = [];
foreach ($links as [$rota, $nome, $icone, $regra]) {
    try {
        $alvo = to($rota);
        $url = (string) $alvo;
        if ($regra === '*') {
            $ativo = $alvo->is_route('*');
        } elseif (is_string($regra)) {
            $ativo = $alvo->is_route() || str_contains($caminho, $regra . '/') || str_ends_with(rtrim($caminho, '/'), $regra . 's');
        } else {
            $ativo = $alvo->is_route();
        }
    } catch (\Throwable $erro) {
        continue;
    }
    $itens[] = [$url, $nome, $icone, $ativo];
}
?>
<?php if ($modo === 'drawer'): ?>
    <nav class="wyd-drawer__nav" aria-label="Menu">
        <?php foreach ($itens as [$url, $nome, $icone, $ativo]): ?>
            <a href="<?= e($url) ?>" <?= $ativo ? 'class="is-on" aria-current="page"' : '' ?>>
                <?= view('_components.web.icon', ['n' => $icone, 's' => 18]) ?>
                <?= e($nome) ?>
            </a>
        <?php endforeach; ?>
    </nav>
<?php else: ?>
    <nav class="wyd-nav" aria-label="Principal">
        <ul>
            <?php foreach ($itens as [$url, $nome, $icone, $ativo]): ?>
                <li>
                    <a href="<?= e($url) ?>" <?= $ativo ? 'aria-current="page" class="is-on"' : '' ?>>
                        <?= view('_components.web.icon', ['n' => $icone, 's' => 15]) ?>
                        <?= e($nome) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
<?php endif; ?>
