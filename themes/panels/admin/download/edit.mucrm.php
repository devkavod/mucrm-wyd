<?= view('panels.admin._components.title', ['title' => 'Downloads']) ?>

<div class="p-4 space-y-4">
    <?= view('panels.admin._components.button-action', ['route' => 'admin.downloads', 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>
    <?= view('panels.admin._components.alert-message') ?>

    <form action="<?= e(to('admin.downloads.update', ['download' => $download->id])) ?>" method="POST">
        <?= csrf() ?> <?= view('panels.admin._components.input', ['label' => 'Nome', 'model' => 'name', 'placeholder' => 'Nome', 'value' => $download->name]) ?> <?= view('panels.admin._components.input', ['label' => 'Descrição', 'model' => 'description',
            'placeholder'                                                                                                                                                                                          => 'Descrição', 'value' => $download->description]) ?> <?= view('panels.admin._components.input', ['label' => 'Link', 'model' => 'url', 'placeholder' => 'Link', 'value' => $download->url]) ?> <?= view(
                'panels.admin._components.input',
                ['label' => 'Versão', 'model' => 'version', 'placeholder' => 'Ex: 10.10.10', 'value' => $download->version]
            ) ?>
        <?= view('panels.admin._components.input', ['label' => 'Tamanho', 'model' => 'size', 'placeholder' => 'Ex: 10MB', 'value' => $download->size]) ?> <?= view('panels.admin._components.select', ['label' => 'Ativo', 'model' => 'active', 'options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecione o status', 'value' => $download->active]) ?>

        <div><?= view('panels.admin._components.button-submit', ['title' => 'Atualizar']) ?></div>
    </form>
</div>
