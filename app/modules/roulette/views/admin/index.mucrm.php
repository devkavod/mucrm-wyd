<?= view('panels.admin._components.title', ['title' => 'Roleta da Sorte']) ?>

<div class="relative mt-6 space-y-8">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-3">
        <form action="<?= e(to('admin.roulette.toggle_active.plugin')) ?>" method="post">
            <?= csrf() ?>
            <?= method('PATCH') ?>
            <div class="flex flex-col gap-1">
                <span class="text-[10px] font-bold <?= e(config('app.plugins.roulette.active') ? 'text-emerald-400' : 'text-red-500') ?> uppercase tracking-tighter">
                    <?= e(config('app.plugins.roulette.active') ? 'Plugin ativo' : 'Plugin Desativado') ?>
                </span>
                <button type="submit" class="relative inline-flex h-5 w-10 items-center rounded-full transition-colors focus:outline-none <?= e(config('app.plugins.roulette.active') ? 'bg-emerald-500' : 'bg-[#333333]') ?>">
                    <span class="inline-block h-3 w-3 transform rounded-full bg-[#0A0A0A] transition-transform <?= e(config('app.plugins.roulette.active') ? 'translate-x-6' : 'translate-x-1') ?>"></span>
                </button>
            </div>
        </form>

        <form action="<?= e(to('admin.roulette.settings')) ?>" method="POST" class="flex flex-wrap items-end gap-3 bg-[#111111] border border-[#222222] rounded-lg p-4">
            <?= csrf() ?>
            <div>
                <label class="block text-[10px] font-bold text-[#A1A1A1] uppercase mb-1">Custo por giro</label>
                <input type="number" name="cost" min="0" value="<?= e(config('app.plugins.roulette.cost', 5)) ?>"
                    class="w-28  rounded border border-[#222222] px-3 py-2 text-sm font-semibold text-[#FAFAFA]" />
            </div>
            <div>
                <label class="block text-[10px] font-bold text-[#A1A1A1] uppercase mb-1">Moeda</label>
                <select name="coin" class=" rounded border border-[#222222] px-3 py-2 text-sm font-semibold text-[#FAFAFA]">
                    <?php foreach (config('user.coins') as $idx => $coin): ?>
                    <option value="<?= e($idx) ?>" <?= e((int) config('app.plugins.roulette.coin', 0) === (int) $idx ? 'selected' : '') ?>>
                        <?= e($coin['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="bg-zinc-900 hover:bg-black text-white  rounded py-2 px-4 text-xs font-bold">
                Salvar custo
            </button>
        </form>

        <?= view('panels.admin._components.button-action', ['route' => 'admin.roulette.create', 'label' => 'Novo Prêmio', 'icon' => 'plus']) ?>
    </div>

    <div class="bg-amber-950/30 border border-amber-900/50 rounded-lg p-4 text-xs text-amber-800">
        <strong>Probabilidades:</strong> use pesos relativos (ex.: 15, 10, 5). O sistema normaliza automaticamente.
        Soma atual dos prêmios ativos: <strong><?= e(number_format($totalWeight, 2, ',', '.')) ?></strong>
    </div>

    <div x-data="{ openDelete: false, formToSubmit: null }">
        <div class="mb-4">
            <h3 class="text-sm font-bold text-[#FAFAFA]">Prêmios cadastrados</h3>
            <p class="text-xs text-[#A1A1A1]">Configure nome, imagem, raridade, tipo de entrega e peso de sorteio.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
            <?php $_i = $prizes;

if (count($_i ?? []) > 0): foreach ($prizes as $prize): ?>
            <div class="group relative border-[#222222] bg-[#0A0A0A] hover:border-[#333333] hover:shadow-none duration-300 border rounded-lg p-4 flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="flex justify-between items-start gap-2">
                        <span class="text-[9px] uppercase font-bold tracking-wider px-2 py-0.5  rounded border
                            <?= e($prize->rarity === 'gold' ? 'bg-amber-950/30 text-amber-300 border-amber-900/50' : ($prize->rarity === 'red' ? 'bg-red-950/40 text-red-600 border-red-900/40' : ($prize->rarity === 'pink' ? 'bg-pink-50 text-pink-600 border-pink-100' : ($prize->rarity === 'purple' ? 'bg-purple-950/40 text-purple-300 border-purple-900/40' : 'bg-blue-50 text-blue-600 border-blue-100')))) ?>">
                            <?= e(strtoupper($prize->rarity)) ?>
                        </span>
                        <span class="text-[10px] font-bold text-[#A1A1A1] uppercase">
                            <?= e($prize->type === 'coin' ? 'Moeda' : ($prize->type === 'vip' ? 'VIP' : ($prize->type === 'item' ? 'Item' : 'Troll'))) ?>
                        </span>
                    </div>

                    <div class="flex items-center gap-3">
                        <?php if ($prize->type === 'item' && $prize->proto && $prize->proto->image): ?>
                        <img src="<?= e(item_image($prize->proto->image)) ?>" alt="<?= e($prize->name) ?>"
                            class="w-14 h-14 object-contain rounded bg-[#111111] border border-[#222222]" />
                        <?php elseif ($prize->image): ?>
                        <img src="<?= e(src('platform/roulette/' . $prize->image)) ?>" alt="<?= e($prize->name) ?>"
                            class="w-14 h-14 object-contain rounded bg-[#111111] border border-[#222222]" />
                        <?php else: ?>
                        <div class="w-14 h-14 rounded bg-[#111111] border border-[#222222] flex items-center justify-center text-[#737373]">
                            <i data-lucide="gift" class="size-5"></i>
                        </div>
                        <?php endif; ?>
                        <div class="min-w-0">
                            <p class="text-[#FAFAFA] text-sm font-bold truncate"><?= e($prize->name) ?></p>
                            <p class="text-[#A1A1A1] text-xs">Peso: <?= e($prize->probability) ?></p>
                        </div>
                    </div>

                    <div class="bg-[#111111] p-2.5  rounded border border-[#222222] text-[11px] font-medium text-[#A1A1A1] space-y-1">
                        <?php if ($prize->type === 'coin'): ?>
                        <p>Entrega: <span class="text-[#FAFAFA] font-semibold"><?= e($prize->quantity) ?> <?= e(config('user.coins.' . $prize->type_coin . '.name')) ?></span></p>
                        <?php elseif ($prize->type === 'vip'): ?>
                        <p>Entrega: <span class="text-[#FAFAFA] font-semibold"><?= e($prize->quantity) ?> dias <?= e(config('app.vip.types.' . $prize->type_vip)) ?></span></p>
                        <?php elseif ($prize->type === 'item'): ?>
                        <p>Baú: <span class="text-[#FAFAFA] font-semibold"><?= e($prize->proto->name ?? ('#' . $prize->item_proto_id)) ?> +<?= e($prize->item_level) ?></span></p>
                        <p class="text-[10px]">
                            <?php if ($prize->item_skill): ?><span class="text-emerald-400 font-bold mr-1">[S]</span><?php endif; ?>
                            <?php if ($prize->item_luck): ?><span class="text-amber-500 font-bold mr-1">[L]</span><?php endif; ?>
                            <?php if ($prize->item_excellent > 0): ?><span class="text-purple-300 font-bold">[EXC <?= e($prize->item_excellent) ?>]</span><?php endif; ?>
                        </p>
                        <?php else: ?>
                        <p>Troll — sem recompensa</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-between pt-4 border-t border-[#222222]">
                    <form action="<?= e(to('admin.roulette.toggle_active', ['prize' => $prize->id])) ?>" method="POST" class="m-0">
                        <?= csrf() ?>
                        <?= method('PATCH') ?>
                        <div class="flex flex-col gap-1">
                            <span class="text-[10px] font-bold <?= e($prize->active ? 'text-emerald-400' : 'text-red-500') ?> uppercase tracking-tighter">
                                <?= e($prize->active ? 'Ativo' : 'Inativo') ?>
                            </span>
                            <button type="submit" class="relative inline-flex h-5 w-10 items-center rounded-full transition-colors focus:outline-none <?= e($prize->active ? 'bg-emerald-500' : 'bg-[#333333]') ?>">
                                <span class="inline-block h-3 w-3 transform rounded-full bg-[#0A0A0A] transition-transform <?= e($prize->active ? 'translate-x-6' : 'translate-x-1') ?>"></span>
                            </button>
                        </div>
                    </form>

                    <div class="flex items-center gap-2">
                        <form action="<?= e(to('admin.roulette.delete', ['prize' => $prize->id])) ?>" method="POST" class="m-0" id="form-delete-<?= e($prize->id) ?>">
                            <?= csrf() ?>
                            <?= method('DELETE') ?>
                            <button type="button" @click="formToSubmit = 'form-delete-<?= e($prize->id) ?>'; openDelete = true"
                                class="p-2 group/btn relative bg-red-950/40 text-red-500 hover:bg-red-500 hover:text-white rounded transition-all border border-red-900/40 cursor-pointer">
                                <i data-lucide="trash-2" class="size-3.5"></i>
                                <?= view('panels.admin._components.btn-tooltip', ['label' => 'Deletar', 'variant' => 'danger']) ?>
                            </button>
                        </form>
                        <a href="<?= e(to('admin.roulette.edit', ['prize' => $prize->id])) ?>"
                            class="p-2.5 group/btn relative bg-[#111111] text-[#A1A1A1] hover:bg-[#FAFAFA] hover:text-[#000000]  rounded transition-all border border-[#222222] cursor-pointer">
                            <i data-lucide="pencil" class="size-4"></i>
                            <?= view('panels.admin._components.btn-tooltip', ['label' => 'Editar']) ?>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach;
else: ?>
            <div class="col-span-full text-center py-10 border-2 border-dashed border-[#222222]  rounded bg-[#111111]/50">
                <i data-lucide="dices" class="size-10 text-zinc-300 mx-auto mb-4"></i>
                <p class="text-[#737373] font-medium">Nenhum prêmio cadastrado ainda.</p>
            </div>
            <?php endif; ?>
        </div>

        <div x-show="openDelete" class="fixed inset-0 z-[9999] overflow-y-auto" style="display: none">
            <div x-show="openDelete" x-transition.opacity class="fixed inset-0 bg-zinc-900/40 backdrop-blur-sm"></div>
            <div class="flex items-center justify-center min-h-screen p-4">
                <div x-show="openDelete" x-transition.scale @click.away="openDelete = false"
                    class="bg-[#0A0A0A] border border-[#222222] w-full max-w-sm  rounded p-8 shadow-2xl relative text-center">
                    <div class="size-14 rounded-lg bg-red-950/40 text-red-500 flex items-center justify-center mb-5 mx-auto border border-red-900/40">
                        <i data-lucide="alert-triangle" class="size-7"></i>
                    </div>
                    <h3 class="text-[#FAFAFA] text-xl font-bold uppercase tracking-tight">Remover Prêmio</h3>
                    <p class="text-[#A1A1A1] text-sm mt-3">Deseja realmente apagar este prêmio da roleta?</p>
                    <div class="grid grid-cols-2 gap-3 mt-5">
                        <button type="button" @click="openDelete = false" class="px-4 py-3 rounded-lg bg-[#111111] text-[#A1A1A1] text-sm font-bold">Cancelar</button>
                        <button type="button" @click="document.getElementById(formToSubmit).submit(); openDelete = false"
                            class="px-4 py-3 rounded-lg bg-red-600 text-white text-sm font-bold">Confirmar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5"><?= $prizes->links() ?></div>
</div>
