<?= view('panels.admin._components.title', ['title' => 'Editar Prêmio da Roleta']) ?>

<form action="<?= e(to('admin.roulette.update', ['prize' => $prize->id])) ?>" method="POST" class="relative mt-6 space-y-8" enctype="multipart/form-data"
    x-data="{ prizeType: '<?= e(old('type', $prize->type)) ?>' }">
    <?= view('panels.admin._components.alert-message') ?>
    <?= csrf() ?>
    <?= method('PUT') ?>

    <div class="bg-[#0A0A0A] rounded-lg border border-[#222222] p-4 shadow-sm space-y-4">
        <div class="mb-2 flex justify-between items-center">
            <div>
                <h3 class="text-sm font-bold text-[#FAFAFA]">Editar Prêmio</h3>
                <p class="text-xs text-[#A1A1A1]">Altere tipo, peso, raridade ou item do shopping.</p>
            </div>
            <?= view('panels.admin._components.button-action', ['route' => 'admin.roulette', 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>
        </div>

        <?php if ($prize->display_image_url()): ?>
        <div x-show="prizeType === 'item' || prizeType === 'coin' || prizeType === 'vip' || prizeType === 'troll'">
            <img src="<?= e($prize->display_image_url()) ?>" alt="<?= e($prize->name) ?>"
                class="w-20 h-20 object-contain  rounded border border-[#222222] bg-[#111111]" />
        </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 bg-[#111111]/50 p-4  rounded border border-[#222222]">
            <?= view('panels.admin._components.input', ['label' => 'Nome do Prêmio', 'model' => 'name', 'value' => $prize->name, 'placeholder' => 'Ex: Sword +15']) ?>

            <div x-show="prizeType !== 'item'" x-cloak>
                <?= view('panels.admin._components.input', ['label' => 'Substituir Imagem', 'model' => 'image', 'value' => '', 'type' => 'file', 'placeholder' => 'Upload']) ?>
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#A1A1A1] mb-1">Tipo de Entrega</label>
                <select name="type" x-model="prizeType"
                    class="w-full  rounded border border-[#222222] px-3 py-2.5 text-sm font-semibold text-[#FAFAFA] bg-[#0A0A0A]">
                    <option value="coin">Moedas / Coins</option>
                    <option value="vip">Plano VIP</option>
                    <option value="item">Item (vai para o baú)</option>
                    <option value="troll">Troll (não ganha nada)</option>
                </select>
            </div>

            <?= view('panels.admin._components.select', [
                'label'   => 'Raridade ',
                'model'   => 'rarity',
                'value'   => $prize->rarity,
                'options' => [
                    'blue' => 'Blue (comum)', 'purple' => 'Purple', 'pink' => 'Pink',
                    'red'  => 'Red (raro)', 'gold' => 'Gold (especial)',
                ],
                'placeholder' => 'Selecione a raridade',
            ]) ?>

            <?= view('panels.admin._components.input', ['label' => 'Peso / Probabilidade', 'model' => 'probability', 'value' => $prize->probability, 'placeholder' => 'Ex: 15']) ?>
            <?= view('panels.admin._components.input', ['label' => 'Ordem de exibição', 'model' => 'sort_order', 'value' => $prize->sort_order, 'placeholder' => '0']) ?>

            <?= view('panels.admin._components.select', [
                'label'       => 'Status',
                'model'       => 'active',
                'value'       => $prize->active ? '1' : '0',
                'options'     => ['1' => 'Ativo', '0' => 'Inativo'],
                'placeholder' => 'Status',
            ]) ?>
        </div>

        <template x-if="prizeType === 'coin'">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-[#111111] p-4  rounded border border-[#222222]">
                <?= view('panels.admin._components.input', ['label' => 'Quantidade de moedas', 'model' => 'quantity', 'value' => $prize->quantity, 'placeholder' => '0']) ?>
                <?= view('panels.admin._components.select', [
                    'label'       => 'Moeda de Entrega',
                    'model'       => 'type_coin',
                    'value'       => $prize->type_coin,
                    'options'     => $coinIds,
                    'placeholder' => 'Selecione a moeda',
                ]) ?>
            </div>
        </template>

        <template x-if="prizeType === 'vip'">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-[#111111] p-4  rounded border border-[#222222]">
                <?= view('panels.admin._components.input', ['label' => 'Dias de VIP', 'model' => 'quantity', 'value' => $prize->quantity, 'placeholder' => '0']) ?>
                <?= view('panels.admin._components.select', [
                    'label'       => 'Tipo de VIP',
                    'model'       => 'type_vip',
                    'value'       => $prize->type_vip,
                    'options'     => $vipIds,
                    'placeholder' => 'Selecione o VIP',
                ]) ?>
            </div>
        </template>

        <div x-show="prizeType === 'item'" x-cloak class="space-y-4 bg-emerald-950/40 p-4  rounded border border-emerald-900/40">
            <h4 class="text-xs font-bold text-[#FAFAFA] uppercase tracking-wider">Item do Shopping (entrega no baú)</h4>
            <p class="text-[11px] text-[#A1A1A1]">A imagem vem do catálogo do shopping — não precisa fazer upload.</p>

            <?= view('Roulette.admin.partials.item-search', [
                'shopItems'      => $shopItems,
                'selectedItemId' => old('item_proto_id', $prize->item_proto_id),
            ]) ?>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <?= view('panels.admin._components.select', [
                    'label'   => 'Level', 'model' => 'item_level', 'value' => (string) $prize->item_level,
                    'options' => [
                        '0'  => '0', '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5',
                        '6'  => '6', '7' => '7', '8' => '8', '9' => '9', '10' => '10', '11' => '11',
                        '12' => '12', '13' => '13', '14' => '14', '15' => '15',
                    ],
                    'placeholder' => 'Level',
                ]) ?>
                <?= view('panels.admin._components.select', [
                    'label'   => 'Luck', 'model' => 'item_luck', 'value' => (string) $prize->item_luck,
                    'options' => ['0' => 'Não', '1' => 'Sim'], 'placeholder' => 'Luck',
                ]) ?>
                <?= view('panels.admin._components.select', [
                    'label'   => 'Skill', 'model' => 'item_skill', 'value' => (string) $prize->item_skill,
                    'options' => ['0' => 'Não', '1' => 'Sim'], 'placeholder' => 'Skill',
                ]) ?>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <?= view('panels.admin._components.select', [
                    'label'   => 'Aditional', 'model' => 'item_aditional', 'value' => (string) $prize->item_aditional,
                    'options' => ['0' => '0', '16' => '16', '28' => '28'], 'placeholder' => 'Aditional',
                ]) ?>
                <?= view('panels.admin._components.select', [
                    'label'   => 'Excelente', 'model' => 'item_excellent', 'value' => (string) $prize->item_excellent,
                    'options' => [
                        '0' => 'Não excelente',
                        '3' => 'Semi-Full (3)',
                        '5' => 'Full - Asa com recuperação (5)',
                        '6' => 'Full (6)',
                    ],
                    'placeholder' => 'Excelente',
                ]) ?>
                <?= view('panels.admin._components.select', [
                    'label'   => 'Item 380', 'model' => 'item_380_active', 'value' => (string) $prize->item_380_active,
                    'options' => ['0' => 'Não', '1' => 'Sim'], 'placeholder' => '380',
                ]) ?>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="mb-5">
                    <label for="item_harmony_opt" class="block text-[#FAFAFA] text-xs font-semibold mb-2">Harmony</label>
                    <select name="item_harmony_opt" id="item_harmony_opt"
                        class="w-full bg-[#0A0A0A] text-[#FAFAFA] border border-[#222222]  rounded py-2.5 px-4 text-sm outline-none focus:border-[#3B82F6] focus:ring-1 focus:ring-[#3B82F6]/20">
                        <option value="0" <?= e((int) $prize->item_harmony_opt === 0 ? 'selected' : '') ?>>Nenhum (Item Limpo)</option>
                        <?php foreach (\MUCRM\shared\services\vault\data\shop_item_options::allharmony_options() as $opt): ?>
                        <option value="<?= e($opt['value']) ?>" <?= e((int) $prize->item_harmony_opt === (int) $opt['value'] ? 'selected' : '') ?>>
                            <?= e($opt['label']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <?= view('panels.admin._components.select', [
                    'label'       => 'Ancient', 'model' => 'item_ancient_opt', 'value' => (string) $prize->item_ancient_opt,
                    'options'     => ['0' => 'Nenhum', '1' => 'Ancient Tier 1', '2' => 'Ancient Tier 2'],
                    'placeholder' => 'Ancient',
                ]) ?>
            </div>

            <?php if (config('webshop.sockets_enabled')): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                <div class="mb-5">
                    <label for="socket_<?= e($i) ?>" class="block text-[#FAFAFA] text-xs font-semibold mb-2">Socket <?= e($i) ?></label>
                    <select name="socket_<?= e($i) ?>" id="socket_<?= e($i) ?>"
                        class="w-full bg-[#0A0A0A] text-[#FAFAFA] border border-[#222222]  rounded py-2.5 px-4 text-sm outline-none focus:border-[#3B82F6] focus:ring-1 focus:ring-[#3B82F6]/20">
                        <option value="255" <?= e((int) $prize->{"socket_$i"} === 255 ? 'selected' : '') ?>>Slot Vazio</option>
                        <?php foreach (\MUCRM\shared\services\vault\data\shop_item_options::socket_seed_groups() as $element => $seeds): ?>
                        <optgroup label="— <?= e($element) ?> —">
                            <?php foreach ($seeds as $id => $desc): ?>
                            <option value="<?= e($id) ?>" <?= e((int) $prize->{"socket_$i"} === (int) $id ? 'selected' : '') ?>><?= e($desc) ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endfor; ?>
            </div>
            <?php endif; ?>
        </div>

        <div x-show="prizeType === 'troll'" x-cloak class="p-4  rounded border border-[#222222] bg-[#111111] text-xs text-[#A1A1A1]">
            Prêmio troll: o jogador gasta a moeda e não recebe nada.
        </div>

        <div class="pt-4 border-t border-[#222222] flex justify-end">
            <button type="submit" class="bg-zinc-900 hover:bg-black text-white flex items-center gap-2  rounded py-2 px-6 text-xs font-bold transition-all shadow-md">
                Salvar Alterações
            </button>
        </div>
    </div>
</form>
