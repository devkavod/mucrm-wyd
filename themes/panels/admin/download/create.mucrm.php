<?= view('panels.admin._components.title', ['title' => 'Downloads']) ?>

<div class="p-4 space-y-4">
    <?= view('panels.admin._components.button-action', ['route' => 'admin.downloads', 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>
    <?= view('panels.admin._components.alert-message') ?>

    <form action="<?= e(to('admin.downloads.store')) ?>" method="POST">
        <?= csrf() ?> <?= view('panels.admin._components.input', ['label' => 'Nome', 'model' => 'name', 'placeholder' => 'Nome']) ?>
        <?= view('panels.admin._components.input', ['label' => 'Descrição', 'model' => 'description', 'placeholder' => 'Descrição']) ?>
        <?= view('panels.admin._components.input', ['label' => 'Link', 'model' => 'url', 'placeholder' => 'Link']) ?>
        <?= view('panels.admin._components.input', ['label' => 'Versão', 'model' => 'version', 'placeholder' => 'Ex: 10.10.10']) ?>
        <?= view('panels.admin._components.input', ['label' => 'Tamanho', 'model' => 'size', 'placeholder' => 'Ex: 10MB']) ?>
        <?= view('panels.admin._components.select', ['label' => 'Ativo', 'model' => 'active', 'options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecione o status']) ?>

        <div><?= view('panels.admin._components.button-submit', ['title' => 'Registrar']) ?></div>
    </form>
</div>