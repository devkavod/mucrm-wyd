<?= view('panels.admin._components.title', ['title' => 'Editar Faixa de Promoção']) ?>

<div class="relative mt-5 space-y-4" x-data="deleteConfirm()">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex justify-end">
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.donate.promotions',
            'label' => 'Voltar',
            'icon'  => 'arrow-left',
        ]) ?>
    </div>

    <form action="<?= e(to('admin.donate.promotions.update', ['promotion' => $promotion->id])) ?>" method="POST" class="space-y-4">
        <?= csrf() ?>
        <?= method('PUT') ?>

        <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4 space-y-4">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                <?= view('panels.admin._components.input', [
                    'label'       => 'Valor mínimo (R$)',
                    'model'       => 'min_amount',
                    'type'        => 'number',
                    'value'       => old('min_amount', $promotion->min_amount),
                    'placeholder' => '1.00',
                ]) ?>
                <?= view('panels.admin._components.input', [
                    'label'       => 'Valor máximo (R$)',
                    'model'       => 'max_amount',
                    'type'        => 'number',
                    'value'       => old('max_amount', $promotion->max_amount),
                    'placeholder' => '5.00',
                ]) ?>
                <?= view('panels.admin._components.input', [
                    'label'       => 'Multiplicador',
                    'model'       => 'multiplier',
                    'type'        => 'number',
                    'value'       => old('multiplier', $promotion->multiplier),
                    'placeholder' => '5',
                ]) ?>
                <?= view('panels.admin._components.select', [
                    'label'       => 'Status',
                    'model'       => 'active',
                    'value'       => old('active', $promotion->active ? '1' : '0'),
                    'options'     => ['1' => 'Ativo', '0' => 'Inativo'],
                    'placeholder' => 'Status',
                ]) ?>
            </div>

            <?= view('panels.admin._components.input', [
                'label'       => 'Ordem (opcional)',
                'model'       => 'sort_order',
                'type'        => 'number',
                'value'       => old('sort_order', $promotion->sort_order),
                'placeholder' => '0',
            ]) ?>
        </div>

        <div class="flex justify-end">
            <?= view('panels.admin._components.button-submit', ['title' => 'Atualizar faixa']) ?>
        </div>
    </form>

    <section class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4 space-y-4">
        <div>
            <h3 class="text-sm font-medium text-[#FAFAFA]">Brindes do pacote</h3>
            <p class="mt-1 text-xs text-[#737373]">
                Itens entregues em Meus Prêmios ao doar nesta faixa. Quantidade 5 = 5 linhas para resgate.
            </p>
        </div>

        <form action="<?= e(to('admin.donate.promotions.items.store', ['promotion' => $promotion->id])) ?>"
            method="POST" class="space-y-4">
            <?= csrf() ?>

            <?= view('Roulette.admin.partials.item-search', [
                'shopItems'      => $shopItems,
                'selectedItemId' => old('item_proto_id', ''),
            ]) ?>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <?= view('panels.admin._components.input', [
                    'label'       => 'Quantidade',
                    'model'       => 'quantity',
                    'type'        => 'number',
                    'value'       => old('quantity', '1'),
                    'placeholder' => '1',
                ]) ?>
                <?= view('panels.admin._components.select', [
                    'label' => 'Level', 'model' => 'item_level', 'value' => old('item_level', '0'),
                    'options' => array_combine(range(0, 15), range(0, 15)), 'placeholder' => 'Level',
                ]) ?>
                <?= view('panels.admin._components.select', [
                    'label' => 'Luck', 'model' => 'item_luck', 'value' => old('item_luck', '0'),
                    'options' => ['0' => 'Não', '1' => 'Sim'], 'placeholder' => 'Luck',
                ]) ?>
                <?= view('panels.admin._components.select', [
                    'label' => 'Skill', 'model' => 'item_skill', 'value' => old('item_skill', '0'),
                    'options' => ['0' => 'Não', '1' => 'Sim'], 'placeholder' => 'Skill',
                ]) ?>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <?= view('panels.admin._components.select', [
                    'label' => 'Aditional', 'model' => 'item_aditional', 'value' => old('item_aditional', '0'),
                    'options' => ['0' => '0', '16' => '16', '28' => '28'], 'placeholder' => 'Aditional',
                ]) ?>
                <?= view('panels.admin._components.select', [
                    'label' => 'Excelente', 'model' => 'item_excellent', 'value' => old('item_excellent', '0'),
                    'options' => [
                        '0' => 'Não excelente',
                        '3' => 'Semi-Full (3)',
                        '5' => 'Full - Asa com recuperação (5)',
                        '6' => 'Full (6)',
                    ],
                    'placeholder' => 'Excelente',
                ]) ?>
                <?= view('panels.admin._components.select', [
                    'label' => 'Item 380', 'model' => 'item_380_active', 'value' => old('item_380_active', '0'),
                    'options' => ['0' => 'Não', '1' => 'Sim'], 'placeholder' => '380',
                ]) ?>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="mb-5">
                    <label for="item_harmony_opt" class="mb-2 block text-xs font-semibold text-[#FAFAFA]">Harmony</label>
                    <select name="item_harmony_opt" id="item_harmony_opt"
                        class="w-full rounded border border-[#222222] bg-[#0A0A0A] px-4 py-2.5 text-sm text-[#FAFAFA] outline-none focus:border-[#3B82F6] focus:ring-1 focus:ring-[#3B82F6]/20">
                        <option value="0">Nenhum (Item Limpo)</option>
                        <?php foreach (\MUCRM\shared\services\vault\data\shop_item_options::allharmony_options() as $opt): ?>
                            <option value="<?= e($opt['value']) ?>"><?= e($opt['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?= view('panels.admin._components.select', [
                    'label' => 'Ancient', 'model' => 'item_ancient_opt', 'value' => old('item_ancient_opt', '0'),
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
                                class="w-full rounded border border-[#222222] bg-[#0A0A0A] px-4 py-2.5 text-sm text-[#FAFAFA] outline-none focus:border-[#3B82F6] focus:ring-1 focus:ring-[#3B82F6]/20">
                                <option value="255">Slot Vazio</option>
                                <?php foreach (\MUCRM\shared\services\vault\data\shop_item_options::socket_seed_groups() as $element => $seeds): ?>
                                    <optgroup label="— <?= e($element) ?> —">
                                        <?php foreach ($seeds as $id => $desc): ?>
                                            <option value="<?= e($id) ?>"><?= e($desc) ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>

            <?= view('panels.admin._components.input', [
                'label' => 'Ordem', 'model' => 'item_sort_order', 'value' => old('item_sort_order', '0'),
            ]) ?>

            <div class="flex justify-end border-t border-[#222222] pt-4">
                <button type="submit" class="rounded bg-zinc-900 px-6 py-2 text-xs font-bold text-white hover:bg-black">
                    Adicionar brinde
                </button>
            </div>
        </form>
    </section>

    <section class="admin-list overflow-hidden rounded-lg border border-[#222222]">
        <?php if (count($items) === 0): ?>
            <p class="px-3 py-10 text-center text-sm text-[#737373]">Nenhum brinde neste pacote.</p>
        <?php else: ?>
            <div class="admin-list-head hidden grid-cols-[1.4fr_0.5fr_1.2fr_0.5fr_auto] gap-3 px-3 py-2 lg:grid">
                <div>Item</div>
                <div>Qtd</div>
                <div>Attrs</div>
                <div>Ordem</div>
                <div class="text-right">Ações</div>
            </div>

            <?php foreach ($items as $item): ?>
                <div class="admin-list-row grid gap-3 px-3 py-2.5 lg:grid-cols-[1.4fr_0.5fr_1.2fr_0.5fr_auto] lg:items-center">
                    <div class="min-w-0">
                        <span class="admin-list-label">Item</span>
                        <div class="flex items-center gap-3">
                            <?php if ($item->proto): ?>
                                <img src="<?= e(item_image($item->proto->image)) ?>" alt="" class="h-10 w-10 object-contain">
                                <span class="truncate font-semibold text-[#FAFAFA]"><?= e($item->proto->name) ?></span>
                            <?php else: ?>
                                <span class="text-[#737373]">Item #<?= e($item->item_proto_id) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <span class="admin-list-label">Qtd</span>
                        <p class="font-medium text-emerald-400"><?= e((int) $item->quantity) ?>x</p>
                    </div>
                    <div>
                        <span class="admin-list-label">Attrs</span>
                        <p class="text-xs text-[#A1A1A1]">
                            +<?= e($item->item_level) ?>
                            <?= $item->item_luck ? ' · Luck' : '' ?>
                            <?= $item->item_skill ? ' · Skill' : '' ?>
                            <?= $item->item_excellent ? ' · Exc ' . e($item->item_excellent) : '' ?>
                            <?= $item->item_ancient_opt ? ' · Anc ' . e($item->item_ancient_opt) : '' ?>
                        </p>
                    </div>
                    <div>
                        <span class="admin-list-label">Ordem</span>
                        <p class="text-[#A1A1A1]"><?= e($item->sort_order) ?></p>
                    </div>
                    <div class="admin-list-actions flex items-center lg:justify-end">
                        <form action="<?= e(to('admin.donate.promotions.items.delete', ['promotion' => $promotion->id, 'item' => $item->id])) ?>"
                            method="POST" class="inline">
                            <?= csrf() ?>
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" @click="confirm($event)"
                                data-confirm-title="Remover brinde"
                                data-confirm-message="Remover este item do pacote promocional?"
                                data-confirm-label="Remover"
                                class="rounded bg-red-950/40 px-2.5 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-600 hover:text-white">
                                Remover
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <div x-show="open" class="fixed inset-0 z-[999] overflow-y-auto" style="display: none" x-cloak>
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-zinc-900/40 backdrop-blur-sm"></div>
        <div class="flex min-h-screen items-center justify-center p-4">
            <div x-show="open" x-transition.scale @click.away="cancel()"
                class="relative w-full max-w-sm rounded border border-[#222222] bg-[#0A0A0A] p-8 shadow-2xl">
                <div class="flex flex-col items-center text-center">
                    <div class="mb-5 flex size-14 items-center justify-center rounded-lg border border-red-900/40 bg-red-950/40 text-red-500 shadow-sm">
                        <i data-lucide="trash-2" class="size-7"></i>
                    </div>
                    <h3 class="text-xl font-bold uppercase tracking-tight text-[#FAFAFA]" x-text="title">Confirmar ação</h3>
                    <p class="mt-2 text-sm text-[#A1A1A1]" x-text="message">Deseja continuar?</p>
                </div>
                <div class="mt-5 grid grid-cols-2 gap-3">
                    <button type="button" @click="cancel()"
                        class="rounded-lg bg-[#111111] px-4 py-3 text-sm font-bold text-[#A1A1A1] transition-all hover:bg-[#333333]">
                        Voltar
                    </button>
                    <button type="button" @click="submit()"
                        class="rounded-lg bg-red-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-red-200 transition-all hover:bg-red-700"
                        x-text="confirmLabel">
                        Confirmar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
