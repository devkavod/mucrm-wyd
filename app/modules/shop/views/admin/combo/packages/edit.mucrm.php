<?= view('panels.admin._components.title', ['title' => 'Novo Shopping']) ?>

<div class="p-4 space-y-4">
    <?= view('panels.admin._components.button-action', ['route' => 'admin.shoppings.combo.packages', 'params' => ['category' => $shopping->id], 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>

    <?= view('panels.admin._components.alert-message') ?>

    <form action="<?= e(to('admin.shoppings.combo.packages.update',
        ['category' => $shopping->id, 'package' => $package->id])) ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
        <?= csrf() ?>
        <?= method('PUT') ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 pb-3 border-b border-[#222222]">
            <?= view('panels.admin._components.input', ['type' => 'file', 'label' => 'Imagem', 'model' => 'image', 'options' => ['' => 'Sem Imagem'], 'placeholder' => 'Selecione...']) ?>

            <?= view('panels.admin._components.input', ['value' => $package->name, 'label' => 'Nome', 'model' => 'name', 'placeholder' => 'Nome']) ?>

            <?= view('panels.admin._components.input', ['value' => $package->price, 'label' => 'Preço Unitário', 'model' => 'price', 'placeholder' => '0']) ?>

            <?= view('panels.admin._components.select', ['value' => $package->active, 'label' => 'Ativo', 'model' => 'active', 'options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecione o status']) ?>

        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?= view('panels.admin._components.select', ['value' => $package->level, 'label' => 'Level', 'model' => 'level', 'options' => ['0' => '0', '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6', '7' => '7', '8' => '8', '9' => '9', '10' => '10', '11' => '11', '12' => '12', '13' => '13', '14' => '14', '15' => '15'], 'placeholder' => 'Selecione...']) ?>

            <?= view('panels.admin._components.select', ['value' => $package->luck, 'label' => 'Luck', 'model' => 'luck', 'options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecione...']) ?>

            <?= view('panels.admin._components.select', ['value' => $package->skill, 'label' => 'Skill', 'model' => 'skill', 'options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecione...']) ?>

            <?= view('panels.admin._components.select', ['value' => $package->aditional, 'label' => 'Aditional', 'model' => 'aditional', 'options' => ['0' => '0', '16' => '16', '28' => '28'], 'placeholder' => 'Selecione...']) ?>

            <?= view('panels.admin._components.select', ['value' => $package->item_380_active, 'label' => 'Item 380 Ativo', 'model' => 'item_380_active', 'options' => ['0' => 'Não', '1' => 'Sim'], 'placeholder' => 'Selecione...']) ?>
        </div>

        <?php if (config('webshop.sockets_enabled')): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <div class="mb-5">
                <label for="socket_<?= e($i) ?>" class="block text-[#FAFAFA] text-xs font-semibold mb-2">
                    Socket <?= e($i) ?>
                </label>
                <select name="socket_<?= e($i) ?>" id="socket_<?= e($i) ?>" autocomplete="off"
                    class="w-full bg-[#0A0A0A] text-[#FAFAFA] border border-[#222222]  rounded py-2.5 px-4 transition-all duration-200 placeholder:text-[#737373] outline-none focus:outline-none text-sm focus:border-[#3B82F6] focus:ring-1 focus:ring-[#3B82F6]/20">
                    <option value="255" <?= e((int) $package->{"socket_$i"} === 255 ? 'selected' : '') ?>>Slot Vazio</option>
                    <?php foreach (\MUCRM\shared\services\vault\data\shop_item_options::socket_seed_groups() as $element => $seeds): ?>
                    <optgroup label="— <?= e($element) ?> —">
                        <?php foreach ($seeds as $id => $desc): ?>
                        <option value="<?= e($id) ?>" <?= e((int) $package->{"socket_$i"} === (int) $id ? 'selected' : '') ?>><?= e($desc) ?></option>
                        <?php endforeach; ?>
                    </optgroup>
                    <?php endforeach; ?>
                </select>
                <span class="text-red-500 text-xs"><?= e(error("socket_$i")) ?></span>
        </div>
        <?php endfor; ?>
        </div>
        <?php endif; ?>

        <div class="mb-5">
            <label for="harmony" class="block text-[#FAFAFA] text-xs font-semibold mb-2">
                Harmony
            </label>
            <select name="harmony_opt" id="harmony" autocomplete="off"
                class="w-full bg-[#0A0A0A] text-[#FAFAFA] border border-[#222222]  rounded py-2.5 px-4 transition-all duration-200 placeholder:text-[#737373] outline-none focus:outline-none text-sm focus:border-[#3B82F6] focus:ring-1 focus:ring-[#3B82F6]/20">
                <option value="0" <?= e((int) $package->harmony_opt === 0 ? 'selected' : '') ?>>Nenhum (Item Limpo)</option>
                <?php foreach (\MUCRM\shared\services\vault\data\shop_item_options::allharmony_options() as $opt): ?>
                <option value="<?= e($opt['value']) ?>" <?= e((int) $package->harmony_opt === (int) $opt['value'] ? 'selected' : '') ?>>
                    <?= e($opt['label']) ?>
                </option>
                <?php endforeach; ?>
            </select>
            <span class="text-red-500 text-xs"><?= e(error('harmony_opt')) ?></span>
        </div>

        <div class="mb-5">
            <label for="ancient_opt" class="block text-[#FAFAFA] text-xs font-semibold mb-2">
                Ancient Option
            </label>
            <select name="ancient_opt" id="ancient_opt" autocomplete="off"
                class="w-full bg-[#0A0A0A] text-[#FAFAFA] border border-[#222222]  rounded py-2.5 px-4 transition-all duration-200 placeholder:text-[#737373] outline-none focus:outline-none text-sm focus:border-[#3B82F6] focus:ring-1 focus:ring-[#3B82F6]/20">
                <option value="0" <?= e((int) $package->ancient_opt === 0 ? 'selected' : '') ?>>Nenhum (Item Limpo)</option>
                <option value="1" <?= e((int) $package->ancient_opt === 1 ? 'selected' : '') ?>>Ancient Tier 1</option>
                <option value="2" <?= e((int) $package->ancient_opt === 2 ? 'selected' : '') ?>>Ancient Tier 2</option>
            </select>
            <span class="text-red-500 text-xs"><?= e(error('ancient_opt')) ?></span>
        </div>

<div class="pt-4">
    <?= view('panels.admin._components.button-submit', ['title' => 'Atualizar']) ?>
</div>
</form>
</div>