<div class="bg-zinc-950 text-zinc-400 pb-4">
    <?= view('Market.item.tooltip-loader') ?>

    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Vender Item']) ?>
    </div>

    <div class="flex items-center gap-2 justify-center my-6">
        <a href="<?= e(to('user.panel')) ?>"
            class="flex items-center gap-2 px-4 py-2  rounded border border-zinc-800 text-xs font-bold uppercase tracking-widest text-zinc-500 hover:text-zinc-100 hover:bg-zinc-900 transition-all">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Voltar
        </a>
        <a href="<?= e(to('plugins.market.item.ads')) ?>"
            class="flex items-center gap-2 px-4 py-2  rounded border border-zinc-800 text-xs font-bold uppercase tracking-widest text-zinc-500 hover:text-zinc-100 hover:bg-zinc-900 transition-all">
            Meus Anúncios<i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
    </div>

    <div class="px-4 mb-1"><?= view('_components.web.alert-message') ?></div>

    <?php if (!auth_check()): ?>
    <div class="p-2">
        <p
            class="bg-yellow-500/10 border border-yellow-800  rounded p-2 text-center text-yellow-100 text-sm font-semibold flex items-center justify-center gap-2">
            Você precisa deslogar sua conta no jogo para vender itens!
        </p>
    </div>
    <?php else: ?>
    <div
        class="p-4 grid grid-cols-8 gap-1 max-w-md mx-auto bg-zinc-900/50 border border-zinc-800  rounded shadow-2xl">
        <?php for ($i = 0; $i < $vaultLines; $i++): ?>
        <?php for ($j = 0; $j < 8; $j++): ?>
        <?php if (isset($vaultItems[$i][$j])):
            $item    = $vaultItems[$i][$j];
            $canSell = !empty($item['active_market']);
            ?>
            <div
            class="bg-zinc-950/80 <?= e($canSell ? 'hover:bg-zinc-900' : '') ?> border <?= e($item['is_ancient'] ? 'border-yellow-900/50 bg-yellow-950/10' : ($item['is_excellent'] ? 'border-blue-900/50 bg-blue-950/20' : 'border-zinc-700/80')) ?> rounded flex items-center justify-center relative select-none transition-colors"
            style="grid-column: span <?= e($item['x']) ?>; grid-row: span <?= e($item['y']) ?>;"
            x-data="{ ...marketItemTooltip(), showModal: false }"
            @mouseenter="showItemTooltip()" @mouseleave="showTooltip = false"
            @mousemove="updatePos($event)">

            <div class="relative w-full h-full flex items-center justify-center p-1 <?= e($canSell ? 'cursor-pointer' : 'cursor-not-allowed') ?>"
                @click="<?= e($canSell ? 'showModal = true; showTooltip = false' : '') ?>">

                <img src="<?= e(item_image($item['image'])) ?>"
                    class="object-fit drop-shadow-[0_2px_8px_rgba(0,0,0,0.8)] <?= e(!$canSell ? 'opacity-50 grayscale' : '') ?>"
                    alt="<?= e($item['name']) ?>" />

                <?php if ($item['is_stackable'] && $item['quantity'] > 1): ?>
                <span
                    class="absolute -bottom-1 -right-1 bg-[#d4af37] text-zinc-950 font-black text-[9px] px-1 py-0.5 rounded border border-zinc-900 shadow-md leading-none z-10">
                    x<?= e($item['quantity']) ?>
                </span>
                <?php endif; ?>
            </div>

            <?php if ($canSell): ?>
            <template x-teleport="body">
                <div x-show="showModal" x-cloak
                    class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
                    @click.self="showModal = false">


                    <div @click.outside="showModal = false"
                        class="bg-zinc-900 border border-zinc-700 rounded p-6 shadow-2xl w-full max-w-xs transform transition-all">

                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="relative bg-zinc-950 border border-zinc-800 rounded p-1 size-12 flex items-center justify-center">
                                    <img src="<?= e(item_image($item['image'])) ?>" class="w-full h-full object-contain"
                                        alt="" />
                                    <?php if ($item['is_stackable'] && $item['quantity'] > 1): ?>
                                    <span
                                        class="absolute -bottom-2 -right-2 bg-[#d4af37] text-zinc-950 font-black text-[9px] px-1 py-0.5 rounded border border-zinc-900 shadow-md leading-none">
                                        x<?= e($item['quantity']) ?>
                                    </span>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-zinc-100 font-bold text-xs leading-tight"><?= e($item['display_name'] ?? $item['name']) ?></h3>
                                    <p class="text-[10px] text-zinc-500 mt-0.5">Definir preço de venda</p>
                                </div>
                            </div>
                            <button @click="showModal = false" type="button" class="text-zinc-500 hover:text-zinc-300">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>

                        <form action="<?= e(to('plugins.market.item.store')) ?>" method="POST" class="space-y-4">
                            <?= csrf() ?>
                            <input type="hidden" name="hex" value="<?= e($item['hex']) ?>">
                            <div>
                                <label class="block text-[10px] uppercase font-black text-zinc-500 mb-1">Preço do
                                    Item</label>
                                <input type="number" name="price" min="1" step="1" placeholder="0"
                                    class="w-full bg-zinc-950 border border-zinc-800  rounded px-3 py-2 text-zinc-100 text-sm focus:outline-none focus:border-zinc-600 transition-all"
                                    required>
                            </div>
                            <button type="submit"
                                class="w-full bg-zinc-100 hover:bg-zinc-200 text-zinc-950 font-bold text-xs uppercase tracking-widest py-2.5  rounded transition-all">
                                Colocar à Venda
                            </button>
                        </form>
                    </div>
                </div>
            </template>
            <?php endif; ?>

            <template x-teleport="body">
                <div x-show="showTooltip" x-transition:enter="transition ease-out duration-100"
                    x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95" :style="`left: ${posX}px; top: ${posY}px;`"
                    class="fixed z-50 pointer-events-none max-w-md bg-zinc-950/95 border <?= e($item['is_ancient'] ? 'border-yellow-500/40 shadow-yellow-950/50' : ($item['is_excellent'] ? 'border-blue-500/40 shadow-blue-950/50' : 'border-zinc-800/80 shadow-2xl')) ?> rounded p-4 backdrop-blur-sm text-sm min-w-[240px]">

                    <div class="flex flex-col items-center border-b border-zinc-800 pb-2 mb-2 text-center">
                        <div
                            class="size-20  rounded border flex items-center justify-center <?= e($item['is_ancient'] ? 'border-yellow-500/30 bg-yellow-900/10' : ($item['is_excellent'] ? 'border-blue-500/30 bg-blue-900/10' : 'border-zinc-800 bg-zinc-900/40')) ?> p-2">
                            <img src="<?= e(item_image($item['image'])) ?>" class="w-full h-full object-contain mb-1"
                                alt="" />
                        </div>
                        <h3 class="font-medium leading-tight mt-2 <?= e($item['is_ancient']
                                        ? 'bg-blue-800 text-green-300 px-2  rounded font-bold'
                                        : ($item['is_excellent'] ? 'text-blue-400 font-bold' : 'text-zinc-100')) ?>"><?= e($item['name']) ?></h3>

                        <p class="text-[11px] text-zinc-400 font-semibold tracking-wider mt-0.5">
                            <?php if ($item['is_stackable']): ?>
                            Quantidade: <?= e($item['quantity']) ?>
                            <?php else: ?>
                            Level: +<?= e($item['level']) ?>
                            <?php endif; ?>
                        </p>
                    </div>

                    <?php if (!$item['is_stackable'] && !empty($item['tooltip_html'])): ?>
                    <div class="space-y-1 font-medium tracking-wide text-xs text-center">
                        <?= $item['tooltip_html'] ?>
                    </div>
                    <?php endif; ?>
                </div>
            </template>
    </div>
    <?php elseif (!$vaultGrid[$i][$j]): ?>
    <div
        class="bg-zinc-950/30 border border-zinc-800/40 rounded aspect-square flex items-center justify-center relative select-none">
        <span class="text-zinc-800/80 text-[10px] font-mono">+</span>
    </div>
    <?php endif; ?>

    <?php endfor; ?>
    <?php endfor; ?>
</div>
<?php endif; ?>
</div>