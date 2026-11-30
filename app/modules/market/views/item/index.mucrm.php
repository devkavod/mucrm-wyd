<div class="bg-zinc-950 text-zinc-400">
    <?= module('market.item.tooltip-loader') ?>
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Mercado de Itens']) ?>
    </div>

    <div class="px-4 mt-4"><?= view('_components.web.alert-message') ?></div>

    <form method="GET" class="w-full px-4 my-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2 font-sans select-none">
        <div class="relative w-full">
            <input type="text" name="search" value="<?= e(request('search')) ?>" placeholder="Buscar..."
                class="w-full py-2 pl-8 pr-3 text-xs bg-zinc-900/90 border border-zinc-900 rounded-md outline-none focus:border-blue-500 focus:bg-zinc-900 transition-colors text-white placeholder:text-zinc-500" />
            <i data-lucide="search" class="w-3.5 h-3.5 absolute left-2.5 top-1/2 -translate-y-1/2 text-zinc-500 pointer-events-none"></i>
        </div>

        <div class="w-full">
            <select name="section"
                class="w-full py-2 px-3 text-xs bg-zinc-900/90 border border-zinc-900 rounded-md outline-none focus:border-blue-500 focus:bg-zinc-900 transition-colors text-zinc-300 cursor-pointer">
                <option class="bg-zinc-950 text-zinc-400" value="">Todas as Categorias</option>
                <?php foreach ($categories as $id => $name): ?>
                    <option class="bg-zinc-950 text-white" value="<?= e($id) ?>" <?= e(request('section') == $id ? 'selected' : '') ?>><?= e($name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="w-full">
            <select name="order"
                class="w-full py-2 px-3 text-xs bg-zinc-900/90 border border-zinc-900 rounded-md outline-none focus:border-blue-500 focus:bg-zinc-900 transition-colors text-zinc-300 cursor-pointer">
                <option class="bg-zinc-950 text-white" value="price_asc" <?= e(request('order') == 'price_asc' ? 'selected' : '') ?>>
                    Preço: Crescente
                </option>
                <option class="bg-zinc-950 text-white" value="price_desc" <?= e(request('order') == 'price_desc' ? 'selected' : '') ?>>
                    Preço: Decrescente
                </option>
            </select>
        </div>

        <div class="w-full [&>button]:w-full [&>button]:h-full [&>button]:py-2">
            <?= view('_components.web.button-submit', ['title' => 'Buscar']) ?>
        </div>
    </form>

    <div class="p-4 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
        <?php if (!empty($items) && count($items) > 0): ?>
            <?php foreach ($items as $item): ?>
                <?php
                $details     = $item->details ?? [];
                $isExcellent = (bool) ($details['is_excellent'] ?? false);
                $isAncient   = (bool) ($details['is_ancient'] ?? false);
                $is_fenrir   = (bool) ($details['is_fenrir'] ?? false);
                // Só packs do Lahap e joias empilhadas guardam quantidade no hex.
                $isStackable  = (bool) ($details['is_stackable'] ?? false);
                $itemQuantity = (int) ($details['quantity'] ?? 1);
                $coinName     = $coin['name'] ?? 'Moedas';
                $displayName  = item_display_name($item->proto->name, $details);
                $nameClass    = $is_fenrir
                    ? match ((string) ($details['fenrir_type'] ?? 'red')) {
                        'golden' => 'text-yellow-400',
                        'black'  => 'text-zinc-300',
                        'blue'   => 'text-blue-400',
                        default  => 'text-red-400',
                    }
                    : ($isAncient ? 'text-yellow-500' : ($isExcellent ? 'text-blue-400' : 'text-zinc-200'));
                ?>

                <div x-data="{ ...marketItemTooltip(), showConfirmModal: false }"
                    class="bg-zinc-900 border <?= e($is_fenrir ? 'border-orange-900/50' : ($isAncient ? 'border-yellow-900/50' : ($isExcellent ? 'border-blue-900/50' : 'border-zinc-800'))) ?> rounded p-3 flex flex-col justify-between relative select-none">

                    <div class="flex flex-col items-center">
                        <div class="relative group my-2 cursor-help" @mouseenter="showItemTooltip()"
                            @mouseleave="showTooltip = false" @mousemove="updatePos($event)">
                            <div
                                class="absolute inset-0 <?= e($is_fenrir ? 'bg-orange-500/10' : ($isAncient ? 'bg-yellow-500/10' : ($isExcellent ? 'bg-blue-500/10' : 'bg-green-500/5'))) ?> blur-lg rounded-full">
                            </div>
                            <img src="<?= e(item_image($item->proto->image)) ?>" alt="<?= e($displayName) ?>"
                                class="relative w-16 h-16 object-contain drop-shadow-[0_4px_8px_rgba(0,0,0,0.7)] transition-transform group-hover:scale-105" />

                            <?php if ($isStackable && $itemQuantity > 1): ?>
                                <span
                                    class="absolute -top-1 -right-1 bg-[#d4af37] text-zinc-950 font-bold text-[9px] px-1.5 py-0.5 rounded border border-zinc-900 shadow-md">
                                    x<?= e($itemQuantity) ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <h2
                            class="font-bold text-xs tracking-tight text-center line-clamp-2 w-full <?= e($nameClass) ?>">
                            <?= e($displayName) ?>
                        </h2>
                        <span
                            class="text-[9px] uppercase font-bold tracking-wider text-zinc-500 bg-zinc-950 px-2 py-0.5 rounded-full border border-zinc-800/80 mt-1.5 inline-block">
                            <?= e($categories[$item->proto->section] ?? 'Outro') ?>
                        </span>
                    </div>

                    <!-- Tooltip Hover -->
                    <template x-teleport="body">
                        <div x-show="showTooltip" x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95" :style="`left: ${posX}px; top: ${posY}px;`"
                            class="fixed z-50 pointer-events-none max-w-md bg-zinc-950/95 border <?= e($is_fenrir ? 'border-orange-500/40 shadow-orange-950/50' : ($isAncient ? 'border-yellow-500/40 shadow-yellow-950/50' : ($isExcellent ? 'border-blue-500/40 shadow-blue-950/50' : 'border-zinc-800/80 shadow-2xl'))) ?> rounded p-4 backdrop-blur-sm text-sm min-w-[240px]">

                            <div class="flex flex-col items-center border-b border-zinc-800 pb-2 mb-2 text-center">
                                <div
                                    class="size-20  rounded border flex items-center justify-center <?= e($is_fenrir ? 'border-orange-500/30 bg-orange-900/10' : ($isAncient ? 'border-yellow-500/30 bg-yellow-900/10' : ($isExcellent ? 'border-blue-500/30 bg-blue-900/10' : 'border-zinc-800 bg-zinc-900/40'))) ?> p-2">
                                    <img src="<?= e(item_image($item->proto->image)) ?>" class="w-full h-full object-contain mb-1"
                                        alt="" />
                                </div>
                                <h3 class="font-medium leading-tight mt-2 <?= e($isAncient
                                                                                ? 'bg-blue-800 text-green-300 px-2  rounded font-bold'
                                                                                : ($is_fenrir ? $nameClass . ' font-bold' : ($isExcellent ? 'text-blue-400 font-bold' : 'text-zinc-100'))) ?>"><?= e($displayName) ?></h3>

                                <p class="text-[11px] text-zinc-400 font-semibold tracking-wider mt-0.5">
                                    <?php if ($isStackable): ?>
                                        Quantidade: <?= e($itemQuantity) ?>
                                    <?php else: ?>
                                        Level: +<?= e($details['level'] ?? 0) ?>
                                    <?php endif; ?>
                                </p>
                            </div>

                            <?php if (!$isStackable && !empty($item->tooltip_html)): ?>
                                <div class="space-y-1 font-medium tracking-wide text-xs text-center">
                                    <?= $item->tooltip_html ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </template>

                    <!-- Modal de Confirmação de Compra -->
                    <template x-teleport="body">
                        <div x-show="showConfirmModal" x-cloak
                            class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm"
                            @click.self="showConfirmModal = false">

                            <div class="bg-zinc-900 border border-zinc-800  rounded p-6 shadow-2xl w-full max-w-sm text-center transform transition-all">
                                <div class="size-16 mx-auto rounded border border-zinc-800 bg-zinc-950 p-2 flex items-center justify-center mb-3">
                                    <img src="<?= e(item_image($item->proto->image)) ?>" class="w-full h-full object-contain" alt="" />
                                </div>

                                <h3 class="text-zinc-100 font-bold text-base mb-1">Confirmar Compra</h3>
                                <p class="text-xs text-zinc-400 mb-4">Deseja realmente comprar o item <strong class="text-zinc-200"><?= e($displayName) ?></strong> por <strong class="text-zinc-100"><?= e(number_format($item->price, 0, ',', '.')) ?> <?= e($coinName) ?></strong>?</p>

                                <form action="<?= e(to('plugins.market.item.buy', ['id' => $item->id])) ?>" method="POST">
                                    <?= csrf() ?>
                                    <div class="grid grid-cols-2 gap-2">
                                        <button type="button" @click="showConfirmModal = false"
                                            class="w-full bg-zinc-800 hover:bg-zinc-700 text-zinc-300 font-bold text-xs uppercase tracking-wider py-2.5  rounded transition-all">
                                            Cancelar
                                        </button>
                                        <button type="submit"
                                            class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs uppercase tracking-wider py-2.5  rounded transition-all shadow-md">
                                            Confirmar
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </template>

                    <div class="mt-3 pt-2 border-t border-zinc-800/60">
                        <div class="space-y-2">
                            <div class="text-center">
                                <p class="text-zinc-100 text-xs font-bold tracking-tight">
                                    <?= e(number_format($item->price, 0, ',', '.')) ?> <span class="text-[10px] text-zinc-500 font-normal uppercase"><?= e($coinName) ?></span>
                                </p>
                            </div>

                            <?php if (auth_check()): ?>
                                <button type="button" @click="showConfirmModal = true; showTooltip = false"
                                    class="w-full bg-zinc-100 hover:bg-zinc-200 text-zinc-950 font-bold text-[11px] uppercase tracking-wider py-1.5 rounded transition-all shadow">
                                    Comprar
                                </button>
                            <?php else: ?>
                                <p
                                    class="w-full py-1.5 text-[10px] font-bold uppercase text-center text-zinc-500 bg-zinc-800/60 rounded cursor-not-allowed">
                                    Deslogado
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach;
        else: ?>
            <div class="col-span-full text-center py-12 bg-zinc-900 border border-zinc-800 rounded">
                <p class="text-zinc-500 text-sm font-medium">Nenhum item encontrado no mercado no momento.</p>
            </div>
        <?php endif; ?>
    </div>

    <?php if (!empty($items)): ?>
        <div class="p-4 flex justify-end border-t border-zinc-900 mt-4">
            <?= $items->links() ?>
        </div>
    <?php endif; ?>
</div>