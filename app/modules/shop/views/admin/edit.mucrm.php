<?= view('panels.admin._components.title', ['title' => 'Editar Categoria de Shopping']) ?>

<div class="p-4 space-y-4">
    <?= view('panels.admin._components.button-action', ['route' => 'admin.shoppings', 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>

    <?= view('panels.admin._components.alert-message') ?>

    <form action="<?= e(to('admin.shoppings.update', ['shopping' => $shopping->id])) ?>" method="POST">
        <?= method('PUT') ?>
        <?= csrf() ?>

        <?= view('panels.admin._components.input', ['label' => 'Nome', 'model' => 'name', 'placeholder' => 'Nome', 'value' => $shopping->name]) ?>
        <?= view('panels.admin._components.input', ['label' => 'Descrição', 'model' => 'description', 'placeholder' => 'Descrição', 'value' => $shopping->description]) ?>
        <?= view('panels.admin._components.select', ['label' => 'Ativo', 'model' => 'active', 'options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecione o status', 'value' => $shopping->active]) ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?= view('panels.admin._components.select', ['label' => 'Harmony Ativo', 'model' => 'harmony_active', 'options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecione o status', 'value' => $shopping->harmony_active]) ?>
            <?php if (config('webshop.sockets_enabled')): ?>
            <?= view('panels.admin._components.select', ['label' => 'Socket Ativo', 'model' => 'socket_active', 'options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecione o status', 'value' => $shopping->socket_active]) ?>
            <?= view('panels.admin._components.select', ['label' => 'Repetir Socket', 'model' => 'repeat_socket', 'options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecione o status', 'value' => $shopping->repeat_socket]) ?>
            <?php endif; ?>
            <?= view('panels.admin._components.select', ['label' => 'Ativar Requisito Level 380', 'model' => 'use_380_active', 'options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecione o status', 'value' => $shopping->use_380_active]) ?>
            <?= view('panels.admin._components.select', ['label' => 'Ancient Ativo', 'model' => 'ancient_active', 'options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecione o status', 'value' => $shopping->ancient_active]) ?>
            <?= view('panels.admin._components.select', ['label' => 'Ancient Mode', 'model' => 'ancient_mode', 'options' => ['0' => 'Não', '1' => 'Ancient Tier 1 (Pequeno)', '2' => 'Ancient Tier 2 (Grande)'], 'placeholder' => 'Selecione o status', 'value' => $shopping->ancient_mode]) ?>
            <div class="mb-5">
                        <label for="coin_discount" class="block text-[#FAFAFA] text-xs font-semibold mb-2">
                            Moeda de Desconto
                        </label>

                        <select name="coin_discount" id="coin_discount" autocomplete="off" 
                                class="w-full bg-[#0A0A0A] text-[#FAFAFA] border border-[#222222]  rounded py-2.5 px-4 transition-all duration-200
                            placeholder:text-[#737373] outline-none
                            focus:outline-none text-sm focus:border-[#3B82F6] focus:ring-1 focus:ring-[#3B82F6]/20">
                    <option value="" disabled selected>Selecione a moeda de desconto</option>
                    
                    <?php foreach ($coins as $key => $val): ?> 
                        <option value="<?= e($key) ?>" <?= e(old('coin_discount', $shopping->coin_discount) == $key ? 'selected' : '') ?>>
                            <?= e($val['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <span class="text-xs text-red-500"><?= e(error('coin_discount')) ?></span>
            </div>
        </div>
        <div>
            <?= view('panels.admin._components.button-submit', ['title' => 'Atualizar']) ?>
        </div>

    </form>
</div>