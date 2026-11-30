<?php $labels = \MUCRM\modules\account\support\labels::class; ?>
<div class="wyd-page">
    <?= view('_components.web.page-head', [
        'kicker' => 'Guilda',
        'title' => 'Minha guilda',
        'lead' => 'A marca enviada aqui vira a imagem 16×12 do cliente.',
    ]) ?>
    <?= view('account.menu') ?>

    <?php if ($guildas === []): ?>
        <p class="wyd-empty">Nenhum personagem desta conta está em uma guilda.</p>
    <?php endif; ?>

    <?php foreach ($guildas as $guilda): ?>
        <?php
        $arquivo = method_exists($guilda, 'mark_file')
            ? $guilda->mark_file()
            : 'guilds/b0300' . str_pad((string) (int) $guilda->guild, 4, '0', STR_PAD_LEFT) . '.bmp';
        $temMarca = is_file(public_path($arquivo));
        ?>
        <section class="wyd-panel">
            <h2><?= e($guilda->name) ?></h2>
            <p class="wyd-note">
                Número <?= (int) $guilda->guild ?>
                · <span class="wyd-realm wyd-realm--<?= e($labels::kingdom_tone($guilda->kingdom)) ?>"><?= e($labels::kingdom($guilda->kingdom)) ?></span>
                · fama <?= number_format((int) $guilda->fame, 0, ',', '.') ?>
            </p>
            <?php if ($temMarca): ?>
                <img class="wyd-mark" src="<?= e(asset($arquivo)) ?>" alt="Marca da guilda" width="64" height="48" style="width:64px;height:48px;" />
            <?php else: ?>
                <p class="wyd-empty">Ainda sem marca.</p>
            <?php endif; ?>
            <form class="wyd-form" method="post" action="<?= e(to('user.guild.update')) ?>" enctype="multipart/form-data">
                <?= csrf() ?>
                <input type="hidden" name="guild" value="<?= (int) $guilda->guild ?>" />
                <label>Imagem da marca
                    <input type="file" name="marca" accept="image/*" />
                </label>
                <button type="submit">Enviar marca</button>
            </form>
        </section>
    <?php endforeach; ?>
</div>
