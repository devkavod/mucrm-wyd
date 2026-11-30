<?php
$labels = \MUCRM\modules\account\support\labels::class;
$guild = !empty($guild);
$resumo = !empty($resumo);
$nome = $guild ? (string) ($linha->name ?? '') : (string) ($linha->nick ?? '');
$arquivo = '';
if ($guild) {
    $arquivo = 'guilds/b0300' . str_pad((string) (int) ($linha->guild ?? 0), 4, '0', STR_PAD_LEFT) . '.bmp';
}
?>
<span class="wyd-who">
    <?php if ($guild && $arquivo !== '' && is_file(public_path($arquivo))): ?>
        <img class="wyd-mark" src="<?= e(asset($arquivo)) ?>" alt="" width="16" height="12" />
    <?php endif; ?>
    <span class="wyd-who__text">
        <strong><?= e($nome !== '' ? $nome : '-') ?></strong>
        <?php if (!$resumo && $guild): ?>
            <small class="wyd-realm wyd-realm--<?= e($labels::kingdom_tone($linha->kingdom ?? 0)) ?>">
                <?= e($labels::kingdom($linha->kingdom ?? 0)) ?>
            </small>
        <?php elseif (!$resumo): ?>
            <small>
                <span class="wyd-class wyd-class--<?= e($labels::class_tone($linha->class ?? 0)) ?>"><?= e($labels::class_name($linha->class ?? 0)) ?></span>
                <span><?= e($labels::evolution($linha->evolution ?? 0)) ?></span>
            </small>
        <?php endif; ?>
    </span>
</span>
