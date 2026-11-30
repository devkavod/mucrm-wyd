<?php
$wydNome = (string) config('app.server.name', 'WYD');
$wydTituloPagina = trim((string) ($titulo ?? ($_SESSION['__page_title'] ?? '')));
$wydDescricao = trim((string) ($descricao ?? ($_SESSION['__page_description'] ?? '')));
$wydAba = $wydTituloPagina !== '' ? $wydTituloPagina . ' · ' . $wydNome : $wydNome;
if ($wydDescricao === '') {
    $wydDescricao = $wydNome . ' — a lenda continua. Reviva a emoção de um dos maiores MMORPGs de todos os tempos.';
}
?>
<meta charset="UTF-8" />
<meta name="csrf-token" content="<?= e(csrf_token()) ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="description" content="<?= e($wydDescricao) ?>" />
<meta name="theme-color" content="#070916" />
<meta property="og:title" content="<?= e($wydAba) ?>" />
<meta property="og:description" content="<?= e($wydDescricao) ?>" />
<meta property="og:image" content="<?= e(theme_src('images/hero-art.jpg')) ?>" />
<link rel="icon" href="<?= e(src('images/favicon.ico')) ?>" type="image/x-icon" />
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@500;600;700;800;900&display=swap" rel="stylesheet" />
<link rel="preload" as="image" href="<?= e(theme_src('images/logo-wyd.png')) ?>" />
<title><?= e($wydAba) ?></title>
