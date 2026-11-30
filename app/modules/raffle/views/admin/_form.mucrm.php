<?php
$isEdit = !empty($raffle);
$prizeType = old('prize_type', $isEdit ? $raffle->prize_type : 'coin');
$scheduledValue = old('scheduled_at', '');
if ($scheduledValue === '' && $isEdit && $raffle->scheduled_at) {
    try {
        $scheduledValue = date('Y-m-d\TH:i', strtotime((string) $raffle->scheduled_at));
    } catch (\Throwable) {
        $scheduledValue = '';
    }
}
$shopItems = $shopItems ?? [];
?>

<div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4 space-y-4"
    x-data="{ prizeType: <?= e(json_encode((string) $prizeType)) ?> }">

    <?= view('panels.admin._components.input', [
        'label'       => 'Nome',
        'model'       => 'name',
        'value'       => old('name', $isEdit ? $raffle->name : ''),
        'placeholder' => 'Ex: Evento online da noite',
    ]) ?>

    <div class="mb-4">
        <label for="description" class="mb-2 block text-xs font-medium text-[#A1A1A1]">Descrição (opcional)</label>
        <textarea name="description" id="description" rows="2"
            placeholder="Texto exibido no site"
            class="block w-full rounded-md border border-[#222222] bg-[#0A0A0A] px-3 py-2 text-sm text-[#FAFAFA] outline-none placeholder:text-[#737373] focus:border-[#3B82F6]"><?= e(old('description', $isEdit ? ($raffle->description ?? '') : '')) ?></textarea>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <?= view('panels.admin._components.input', [
            'label'       => 'Data do sorteio (site)',
            'model'       => 'scheduled_at',
            'type'        => 'datetime-local',
            'value'       => $scheduledValue,
            'placeholder' => '',
        ]) ?>
        <?= view('panels.admin._components.input', [
            'label'       => 'Qtd. de ganhadores (para Sortear)',
            'model'       => 'winners_count',
            'type'        => 'number',
            'value'       => old('winners_count', $isEdit ? $raffle->winners_count : '1'),
            'placeholder' => '1',
        ]) ?>
        <div class="mb-4">
            <label for="prize_type" class="mb-2 block text-xs font-medium text-[#A1A1A1]">Tipo de premiação</label>
            <select name="prize_type" id="prize_type" x-model="prizeType"
                class="block h-9 w-full rounded-md border border-[#222222] bg-[#0A0A0A] px-3 text-sm text-[#FAFAFA] outline-none focus:border-[#3B82F6]">
                <option value="coin">Coin</option>
                <option value="vip">VIP</option>
                <option value="item">Item (Meus Prêmios)</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <div x-show="prizeType === 'coin'" x-cloak>
            <?= view('panels.admin._components.select', [
                'label'       => 'Moeda',
                'model'       => 'coin_id',
                'value'       => old('coin_id', $isEdit ? (string) ($raffle->coin_id ?? '0') : '0'),
                'options'     => $coinOptions,
                'placeholder' => 'Selecione',
            ]) ?>
        </div>

        <div x-show="prizeType === 'vip'" x-cloak>
            <?= view('panels.admin._components.select', [
                'label'       => 'Plano VIP',
                'model'       => 'vip_type',
                'value'       => old('vip_type', $isEdit ? (string) ($raffle->vip_type ?? '') : ''),
                'options'     => $vipOptions,
                'placeholder' => 'Selecione',
            ]) ?>
        </div>

        <div x-show="prizeType !== 'item'" x-cloak>
            <label for="prize_amount" class="mb-2 block text-xs font-medium text-[#A1A1A1]">
                <span x-text="prizeType === 'vip' ? 'Dias de VIP (por jogador)' : 'Moedas (por jogador)'">Quantidade</span>
            </label>
            <input type="number" name="prize_amount" id="prize_amount" min="1"
                value="<?= e(old('prize_amount', $isEdit && ($raffle->prize_type ?? '') !== 'item' ? $raffle->prize_amount : '100')) ?>"
                class="block h-9 w-full rounded-md border border-[#222222] bg-[#0A0A0A] px-3 text-sm text-[#FAFAFA] outline-none focus:border-[#3B82F6]"
                :disabled="prizeType === 'item'">
        </div>
    </div>

    <div x-show="prizeType === 'item'" x-cloak class="space-y-4 border-t border-[#222222] pt-4">
        <p class="text-xs text-[#737373]">Item entregue em Meus Prêmios. Quantidade 5 = 5 linhas para resgate.</p>

        <?= view('Roulette.admin.partials.item-search', [
            'shopItems'      => $shopItems,
            'selectedItemId' => old('item_proto_id', $isEdit ? ($raffle->item_proto_id ?? '') : ''),
        ]) ?>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <?= view('panels.admin._components.input', [
                'label'       => 'Quantidade (por ganhador)',
                'model'       => 'prize_amount_item',
                'type'        => 'number',
                'value'       => old('prize_amount', $isEdit && ($raffle->prize_type ?? '') === 'item' ? $raffle->prize_amount : '1'),
                'placeholder' => '1',
            ]) ?>
            <?= view('panels.admin._components.select', [
                'label' => 'Level', 'model' => 'item_level',
                'value' => old('item_level', $isEdit ? (string) ($raffle->item_level ?? '0') : '0'),
                'options' => array_combine(range(0, 15), range(0, 15)), 'placeholder' => 'Level',
            ]) ?>
            <?= view('panels.admin._components.select', [
                'label' => 'Luck', 'model' => 'item_luck',
                'value' => old('item_luck', $isEdit ? (string) ($raffle->item_luck ?? '0') : '0'),
                'options' => ['0' => 'Não', '1' => 'Sim'], 'placeholder' => 'Luck',
            ]) ?>
            <?= view('panels.admin._components.select', [
                'label' => 'Skill', 'model' => 'item_skill',
                'value' => old('item_skill', $isEdit ? (string) ($raffle->item_skill ?? '0') : '0'),
                'options' => ['0' => 'Não', '1' => 'Sim'], 'placeholder' => 'Skill',
            ]) ?>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <?= view('panels.admin._components.select', [
                'label' => 'Aditional', 'model' => 'item_aditional',
                'value' => old('item_aditional', $isEdit ? (string) ($raffle->item_aditional ?? '0') : '0'),
                'options' => ['0' => '0', '16' => '16', '28' => '28'], 'placeholder' => 'Aditional',
            ]) ?>
            <?= view('panels.admin._components.select', [
                'label' => 'Excelente', 'model' => 'item_excellent',
                'value' => old('item_excellent', $isEdit ? (string) ($raffle->item_excellent ?? '0') : '0'),
                'options' => [
                    '0' => 'Não excelente',
                    '3' => 'Semi-Full (3)',
                    '5' => 'Full - Asa com recuperação (5)',
                    '6' => 'Full (6)',
                ],
                'placeholder' => 'Excelente',
            ]) ?>
            <?= view('panels.admin._components.select', [
                'label' => 'Item 380', 'model' => 'item_380_active',
                'value' => old('item_380_active', $isEdit ? (string) ($raffle->item_380_active ?? '0') : '0'),
                'options' => ['0' => 'Não', '1' => 'Sim'], 'placeholder' => '380',
            ]) ?>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="mb-5">
                <label for="item_harmony_opt" class="mb-2 block text-xs font-semibold text-[#FAFAFA]">Harmony</label>
                <select name="item_harmony_opt" id="item_harmony_opt"
                    class="w-full rounded border border-[#222222] bg-[#0A0A0A] px-4 py-2.5 text-sm text-[#FAFAFA] outline-none focus:border-[#3B82F6]">
                    <option value="0">Nenhum (Item Limpo)</option>
                    <?php foreach (\MUCRM\shared\services\vault\data\shop_item_options::allharmony_options() as $opt): ?>
                        <option value="<?= e($opt['value']) ?>"
                            <?= (string) old('item_harmony_opt', $isEdit ? ($raffle->item_harmony_opt ?? '0') : '0') === (string) $opt['value'] ? 'selected' : '' ?>>
                            <?= e($opt['label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?= view('panels.admin._components.select', [
                'label' => 'Ancient', 'model' => 'item_ancient_opt',
                'value' => old('item_ancient_opt', $isEdit ? (string) ($raffle->item_ancient_opt ?? '0') : '0'),
                'options' => ['0' => 'Nenhum', '1' => 'Ancient Tier 1', '2' => 'Ancient Tier 2'],
                'placeholder' => 'Ancient',
            ]) ?>
        </div>

        <?php if (config('webshop.sockets_enabled')): ?>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <div class="mb-5">
                        <label for="socket_<?= e($i) ?>" class="mb-2 block text-xs font-semibold text-[#FAFAFA]">Socket <?= e($i) ?></label>
                        <select name="socket_<?= e($i) ?>" id="socket_<?= e($i) ?>"
                            class="w-full rounded border border-[#222222] bg-[#0A0A0A] px-4 py-2.5 text-sm text-[#FAFAFA] outline-none focus:border-[#3B82F6]">
                            <option value="255">Slot Vazio</option>
                            <?php
                                $sockVal = (string) old("socket_{$i}", $isEdit ? ($raffle->{"socket_{$i}"} ?? '255') : '255');
                            ?>
                            <?php foreach (\MUCRM\shared\services\vault\data\shop_item_options::socket_seed_groups() as $element => $seeds): ?>
                                <optgroup label="— <?= e($element) ?> —">
                                    <?php foreach ($seeds as $id => $desc): ?>
                                        <option value="<?= e($id) ?>" <?= $sockVal === (string) $id ? 'selected' : '' ?>><?= e($desc) ?></option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>

    <p class="text-xs text-[#737373]">
        A data aparece no site com cronômetro. Execução manual:
        <span class="text-[#A1A1A1]">Sortear</span> ou <span class="text-[#A1A1A1]">Bonificar todos os online</span>.
        Item vai para Meus Prêmios.
    </p>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var root = document.querySelector('[x-data*="prizeType"]');
    if (!root) return;
    var coinAmt = root.querySelector('#prize_amount');
    var itemAmt = root.querySelector('#prize_amount_item');
    function sync() {
        var typeEl = document.getElementById('prize_type');
        var type = typeEl ? typeEl.value : 'coin';
        if (type === 'item') {
            if (itemAmt) itemAmt.setAttribute('name', 'prize_amount');
            if (coinAmt) coinAmt.removeAttribute('name');
        } else {
            if (coinAmt) coinAmt.setAttribute('name', 'prize_amount');
            if (itemAmt) itemAmt.removeAttribute('name');
        }
    }
    root.addEventListener('change', sync);
    setTimeout(sync, 30);
});
</script>
