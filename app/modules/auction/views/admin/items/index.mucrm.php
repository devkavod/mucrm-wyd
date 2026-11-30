<?= view('panels.admin._components.title', ['title' => 'Itens do Leilão']) ?>

<div class="relative mt-6 space-y-4" x-data="deleteConfirm()">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h3 class="text-sm font-bold text-[#FAFAFA]"><?= e($auction->name) ?></h3>
            <p class="text-xs text-[#A1A1A1]">Cada item será uma linha na Central de Prêmios do vencedor.</p>
        </div>
        <div class="flex gap-2">
            <?= view('panels.admin._components.button-action', [
                'route' => 'admin.auction.edit', 'params' => ['auction' => $auction->id],
                'label' => 'Voltar ao leilão', 'icon' => 'arrow-left',
            ]) ?>
        </div>
    </div>

    <?php if (!$hasBids || $auction->status === 'draft'): ?>
    <form action="<?= e(to('admin.auction.items.store', ['auction' => $auction->id])) ?>" method="POST"
        class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4 shadow-sm space-y-4">
        <?= csrf() ?>
        <h4 class="text-xs font-bold uppercase tracking-wider text-[#FAFAFA]">Adicionar item</h4>

        <?= view('Roulette.admin.partials.item-search', [
            'shopItems' => $shopItems,
            'selectedItemId' => old('item_proto_id', ''),
        ]) ?>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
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
                <label for="item_harmony_opt" class="mb-2 block text-xs font-semibold text-black">Harmony</label>
                <select name="item_harmony_opt" id="item_harmony_opt"
                    class="w-full rounded border border-[#e5e5e5] bg-[#0A0A0A] px-4 py-2.5 text-sm text-black outline-none focus:border-black focus:ring-1 focus:ring-black">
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
                        <label for="socket_<?= e($i) ?>" class="mb-2 block text-xs font-semibold text-black">Socket <?= e($i) ?></label>
                        <select name="socket_<?= e($i) ?>" id="socket_<?= e($i) ?>"
                            class="w-full rounded border border-[#e5e5e5] bg-[#0A0A0A] px-4 py-2.5 text-sm text-black outline-none focus:border-black focus:ring-1 focus:ring-black">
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
            'label' => 'Ordem', 'model' => 'sort_order', 'value' => old('sort_order', '0'),
        ]) ?>

        <div class="flex justify-end border-t border-[#222222] pt-4">
            <button type="submit" class="rounded bg-zinc-900 px-6 py-2 text-xs font-bold text-white hover:bg-black">
                Adicionar item
            </button>
        </div>
    </form>
    <?php else: ?>
        <div class="rounded-lg border border-amber-900/50 bg-amber-950/30 px-4 py-3 text-sm text-amber-800">
            Itens bloqueados para edição porque o leilão já possui lances.
        </div>
    <?php endif; ?>

    <div class="overflow-hidden rounded-lg border border-[#222222] bg-[#0A0A0A] shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-[#111111] text-left text-xs uppercase text-[#A1A1A1]">
                <tr>
                    <th class="px-4 py-3">Item</th>
                    <th class="px-4 py-3">Attrs</th>
                    <th class="px-4 py-3">Ordem</th>
                    <th class="px-4 py-3 text-right">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#222222]">
                <?php foreach ($auction->items as $item): ?>
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <?php if ($item->proto): ?>
                                    <img src="<?= e(item_image($item->proto->image)) ?>" alt="" class="h-10 w-10 object-contain">
                                    <span class="font-semibold text-[#FAFAFA]"><?= e($item->proto->name) ?></span>
                                <?php else: ?>
                                    <span class="text-[#737373]">Item #<?= e($item->item_proto_id) ?></span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-xs text-[#A1A1A1]">
                            +<?= e($item->item_level) ?>
                            <?= $item->item_luck ? ' · Luck' : '' ?>
                            <?= $item->item_skill ? ' · Skill' : '' ?>
                            <?= $item->item_excellent ? ' · Exc ' . e($item->item_excellent) : '' ?>
                            <?= $item->item_ancient_opt ? ' · Anc ' . e($item->item_ancient_opt) : '' ?>
                        </td>
                        <td class="px-4 py-3"><?= e($item->sort_order) ?></td>
                        <td class="px-4 py-3 text-right">
                            <?php if (!$hasBids || $auction->status === 'draft'): ?>
                                <form action="<?= e(to('admin.auction.items.delete', ['auction' => $auction->id, 'item' => $item->id])) ?>"
                                    method="POST" class="inline">
                                    <?= csrf() ?>
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" @click="confirm($event)"
                                        data-confirm-title="Remover item"
                                        data-confirm-message="Deseja remover este item da premiação do leilão?"
                                        data-confirm-label="Remover"
                                        class="rounded bg-red-950/40 px-2.5 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-600 hover:text-white">
                                        Remover
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="text-xs text-[#737373]">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($auction->items->count() === 0): ?>
                    <tr><td colspan="4" class="px-4 py-8 text-center text-[#737373]">Nenhum item adicionado.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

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
