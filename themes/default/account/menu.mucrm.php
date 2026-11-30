<?php
$itens = [
    'user.panel' => 'Geral',
    'user.password' => 'Segurança',
    'user.guild' => 'Minha guilda',
    'shop' => 'Loja',
];
?>
<nav class="wyd-tabs" aria-label="Conta">
    <?php foreach ($itens as $rota => $nome): ?>
        <a href="<?= e(to($rota)) ?>" <?= to($rota)->is_route() ? 'class="is-on" aria-current="page"' : '' ?>>
            <?= e($nome) ?>
        </a>
    <?php endforeach; ?>
</nav>
