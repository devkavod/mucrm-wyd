<?php
// Build gerado por app/modules/studio/frontend (npm run build) em public/assets/studio.
// O manifest.json do Vite indica o entry e o CSS atuais (nomes com hash).
$studioManifest = public_path('assets/studio/manifest.json');
$studioEntry    = null;

if (is_file($studioManifest)) {
    $studioEntry = json_decode((string) file_get_contents($studioManifest), true)['src/js/main.js'] ?? null;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="robots" content="noindex, nofollow" />
        <meta name="csrf-token" content="<?= e(csrf_token()) ?>" />
        <meta name="theme-color" content="#0A0A0A" />
        <title><?= title() ?></title>
        <?php /* Cópia própria da marca: trocar o logo do site não altera o editor. */ ?>
        <link rel="icon" href="<?= e(src('assets/studio/brand/favicon.ico')) ?>" type="image/x-icon" />
        <link rel="icon" href="<?= e(src('assets/studio/brand/mucrm-icon.png')) ?>" type="image/png" sizes="256x256" />

        <?php if (is_array($studioEntry)): ?>
        <?php foreach ($studioEntry['css'] ?? [] as $studioCss): ?>
        <link rel="stylesheet" href="<?= e(src('assets/studio/' . $studioCss)) ?>" />
        <?php endforeach; ?>
        <script type="module" src="<?= e(src('assets/studio/' . $studioEntry['file'])) ?>"></script>
        <?php endif; ?>
    </head>
    <body class="studio-body">
        <?= $content ?? '' ?>
    </body>
</html>
