<?= view('panels.admin._components.title', ['title' => 'Sliders e Modals']) ?>

<div class="p-4 space-y-4">
    <?= view('panels.admin._components.button-action', ['route' => 'admin.sliders', 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>
    <?= view('panels.admin._components.alert-message') ?>

    <form action="<?= e(to('admin.sliders.store')) ?>" enctype="multipart/form-data" method="post">
        <?= csrf() ?>
        <?= view('panels.admin._components.input', ['type' => 'file', 'label' => 'Imagem', 'model' => 'image', 'placeholder' => 'Imagem']) ?>

        <?= view('panels.admin._components.select', ['label' => 'Tipo', 'model' => 'type', 'options' => ['slider' => 'Slider', 'modal' => 'Modal'], 'placeholder' => 'Selecione o tipo']) ?>

        <?= view('panels.admin._components.input', ['label' => 'Link', 'model' => 'url', 'placeholder' => 'Link']) ?>
        <?= view('panels.admin._components.input', ['label' => 'Descrição', 'model' => 'description',
            'placeholder'                                  => 'Descrição']) ?>
        <?= view('panels.admin._components.select', ['label' => 'Ativo', 'model' => 'active', 'options' => ['1' => 'Sim',
            '0'                                                                                                => 'Não'], 'placeholder' => 'Selecione o status']) ?>

        <div><?= view('panels.admin._components.button-submit', ['title' => 'Registrar']) ?></div>
    </form>
</div>