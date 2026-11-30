<?= view('panels.admin._components.title', ['title' => 'Editar Sub Categoria de ' . $shopping->name]) ?>

<div class="p-4 space-y-4">
    <?= view('panels.admin._components.button-action', ['route' => 'admin.shoppings.combo.categories', 'params' => ['shopping' => $shopping->id], 'label' => 'Voltar', 'icon' => 'arrow-left']) ?> <?= view('panels.admin._components.alert-message') ?>

    <form
        action="<?= e(to('admin.shoppings.combo.categories.update', ['shopping' => $shopping->id, 'category' => $category->id])) ?>"
        method="POST">
        <?= csrf() ?> 
        <?= method('PUT') ?> 

        <?= view('panels.admin._components.input', ['label' => 'Nome', 'model' => 'name', 'placeholder' => 'Nome', 'value' => $category->name]) ?>

        <div><?= view('panels.admin._components.button-submit', ['title' => 'Atualizar']) ?></div>
    </form>
</div>
