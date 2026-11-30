<?= view('panels.admin._components.title', ['title' => 'Nova Categoria']) ?>

<div class="p-4 space-y-4">
    <?= view('panels.admin._components.button-action', ['route' => 'admin.shoppings.categories', 'params' => ['shopping' => $shopping->id], 'label' => 'Voltar', 'icon' => 'arrow-left']) ?> <?= view('panels.admin._components.alert-message') ?>

    <form action="<?= e(to('admin.shoppings.categories.store', ['shopping' => $shopping->id])) ?>" method="POST">
        <?= csrf() ?>

        <?= view('panels.admin._components.input', ['label' => 'Nome', 'model' => 'name', 'placeholder' => 'Nome']) ?>

        <?= view('panels.admin._components.select', ['label' => 'Ativo', 'model' => 'active', 'options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecione...']) ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?= view('panels.admin._components.select', ['label' => 'Level', 'model' => 'level',
                'options'                                       => ['0' => '0', '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6', '7' => '7', '8' => '8', '9' => '9', '10' => '10', '11' => '11', '12' => '12', '13' => '13', '14' => '14', '15' => '15'],
                'placeholder'                                   => 'Selecione...']) ?>

            <?= view('panels.admin._components.select', ['label' => 'Luck', 'model' => 'luck', 'options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecione...']) ?>

            <?= view('panels.admin._components.select', ['label' => 'Skill', 'model' => 'skill', 'options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecione...']) ?>

            <?= view('panels.admin._components.select', ['label' => 'Aditional', 'model' => 'aditional', 'options' => ['0' => '0', '16' => '16',
                '28'                                                                                                      => '28'], 'placeholder' => 'Selecione...']) ?>

            <?= view('panels.admin._components.select', ['label' => 'Máximo de Excelentes', 'model' => 'excellent_count',
                'options'                                       => ['0' => '0', '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6'],
                'placeholder'                                   => 'Selecione...']) ?>

            <?= view('panels.admin._components.input', ['type' => 'number', 'label' => 'Tax Excellent', 'model' => 'tax_excellent', 'placeholder' => '0', 'value' => 0]) ?>

            <?= view('panels.admin._components.input', ['type' => 'number', 'label' => 'Tax Luck', 'model' => 'tax_luck',
                'placeholder'                                 => '0', 'value' => 0]) ?>

            <?= view('panels.admin._components.input', ['type' => 'number', 'label' => 'Tax Skill', 'model' => 'tax_skill', 'placeholder' => '0', 'value' => 0]) ?>

            <?= view('panels.admin._components.input', ['type' => 'number', 'label' => 'Tax Level', 'model' => 'tax_level', 'placeholder' => '0', 'value' => 0]) ?>
        </div>
        <div><?= view('panels.admin._components.button-submit', ['title' => 'Registrar']) ?></div>
    </form>
</div>