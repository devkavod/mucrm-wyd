<?= view('panels.admin._components.title', ['title' => 'Editar Sub Categoria de ' . $shopping->name]) ?>

<div class="p-4 space-y-4">
    <?= view('panels.admin._components.button-action', ['route' => 'admin.shoppings.categories', 'params' => ['shopping' => $shopping->id], 'label' => 'Voltar', 'icon' => 'arrow-left']) ?> <?= view('panels.admin._components.alert-message') ?>

    <form
        action="<?= e(to('admin.shoppings.categories.update', ['shopping' => $shopping->id, 'category' => $category->id])) ?>"
        method="POST">
        <?= csrf() ?> <?= method('PUT') ?> <?= view('panels.admin._components.input', ['label' => 'Nome', 'model' => 'name', 'placeholder' => 'Nome', 'value' => $category->name]) ?> <?= view('panels.admin._components.select', ['label' => 'Ativo', 'model' => 'active',
            'options'                                                                                                                                                                                                                    => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecione...', 'value' => $category->active]) ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?= view('panels.admin._components.select', ['label' => 'Level', 'model' => 'level', 'options' => ['0' => '0', '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6', '7' => '7', '8' => '8', '9' => '9', '10' => '10', '11' => '11', '12' => '12', '13' => '13', '14' => '14', '15' => '15'], 'placeholder' => 'Selecione o nivel', 'value' => $category->level]) ?> <?= view('panels.admin._components.select', ['label' => 'Luck', 'model' => 'luck', 'options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecione...', 'value' => $category->luck]) ?> <?= view('panels.admin._components.select', ['label' => 'Skill', 'model' => 'skill', 'options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecione...', 'value' => $category->skill]) ?>
            <?= view('panels.admin._components.select', ['label' => 'Aditional', 'model' => 'aditional', 'options' => ['0' => '0', '16' => '16',
                '28'                                                                                                      => '28'], 'placeholder' => 'Selecione...', 'value' => $category->aditional]) ?>
            <?= view('panels.admin._components.select', ['label' => 'Máximo de Excelentes', 'model' => 'excellent_count', 'options' => ['0' => '0', '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6'], 'placeholder' => 'Selecione...', 'value' => $category->excellent_count]) ?> <?= view('panels.admin._components.input', ['label' => 'Tax Excellent', 'model' => 'tax_excellent', 'placeholder' => '0', 'value' => $category->tax_excellent]) ?>
            <?= view('panels.admin._components.input', ['label' => 'Tax Luck', 'model' => 'tax_luck', 'placeholder' => '0',
                'value'                                        => $category->tax_luck]) ?> <?= view('panels.admin._components.input', ['label' => 'Tax Skill', 'model' => 'tax_skill', 'placeholder' => '0', 'value' => $category->tax_skill]) ?> <?= view(
                    'panels.admin._components.input',
                    ['label' => 'Tax Level', 'model' => 'tax_level', 'placeholder' => '0', 'value' => $category->tax_level]
                ) ?>
        </div>
        <div><?= view('panels.admin._components.button-submit', ['title' => 'Atualizar']) ?></div>
    </form>
</div>
