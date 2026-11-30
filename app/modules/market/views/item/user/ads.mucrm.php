<div class="bg-zinc-950 text-zinc-400 pb-4">
    <?= view('Market.item.tooltip-loader') ?>

    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Meus Anúncios']) ?>
    </div>

    <div class="flex justify-center my-6">
        <a href="<?= e(to('plugins.market.item.index')) ?>"
            class="flex items-center gap-2 px-4 py-2  rounded border border-zinc-800 text-xs font-bold uppercase tracking-widest text-zinc-500 hover:text-zinc-100 hover:bg-zinc-900 transition-all">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Voltar
        </a>
    </div>

    <div class="px-4 mb-1"><?= view('_components.web.alert-message') ?></div>

    <div class="p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-3">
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
                $displayName  = item_display_name($item->proto->name, $details);
                $nameClass    = $is_fenrir
                    ? match ((string) ($details['fenrir_type'] ?? 'red')) {
                        'golden' => 'text-yellow-400',
                        'black'  => 'text-zinc-300',
                        'blue'   => 'text-blue-400',
                        default  => 'text-red-400',
                    }
                    : ($isAncient ? 'text-yellow-500' : ($isExcellent ? 'text-blue-400' : 'text-zinc-100'));
                ?>

                <div x-data="marketItemTooltip()"
                    class="bg-zinc-900 border <?= e($is_fenrir ? 'border-orange-900/50' : 'border-zinc-800') ?> rounded p-6 flex flex-col relative">

                    <div class="flex flex-col items-center mb-4">
                        <div @mouseenter="showItemTooltip()" @mouseleave="showTooltip = false" @mousemove="updatePos($event)"
                            class="relative group mb-3 cursor-help transition-transform">
                            <div
                                class="absolute inset-0 <?= e($is_fenrir ? 'bg-orange-500/10' : ($isAncient ? 'bg-yellow-500/10' : ($isExcellent ? 'bg-blue-500/10' : 'bg-zinc-100/5'))) ?> blur-xl rounded-full">
                            </div>
                            <img src="<?= e(item_image($item->proto->image)) ?>" alt="<?= e($displayName) ?>"
                                class="relative w-16 h-16 object-contain drop-shadow-lg" />

                            <?php if ($isStackable && $itemQuantity > 1): ?>
                                <span
                                    class="absolute -top-1 -right-1 bg-[#d4af37] text-zinc-950 font-black text-[9px] px-1 py-0.5 rounded border border-zinc-900 shadow-md leading-none z-10">
                                    x<?= e($itemQuantity) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <h2
                            class="font-semibold text-center tracking-tight <?= e($nameClass) ?>">
                            <?= e($displayName) ?>
                        </h2>
                        <span
                            class="text-[10px] uppercase font-bold tracking-widest text-zinc-500 bg-zinc-950 px-3 py-1 rounded-full border border-zinc-800 mt-2 inline-block">
                            <?= e(config('webshop.categories_items')[$item->proto->section] ?? 'Outro') ?>
                        </span>
                    </div>

                    <template x-teleport="body">
                        <div x-show="showTooltip" x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95" :style="`left: ${posX}px; top: ${posY}px;`"
                            class="fixed z-50 pointer-events-none max-w-md bg-zinc-950/95 border <?= e($isAncient ? 'border-yellow-500/40 shadow-yellow-950/50' : ($isExcellent ? 'border-blue-500/40 shadow-blue-950/50' : 'border-zinc-800/80 shadow-2xl')) ?> rounded p-4 backdrop-blur-sm text-sm min-w-[240px]">

                            <div class="flex flex-col items-center border-b border-zinc-800 pb-2 mb-2 text-center">
                                <div
                                    class="size-20  rounded border flex items-center justify-center <?= e($isAncient ? 'border-yellow-500/30 bg-yellow-900/10' : ($isExcellent ? 'border-blue-500/30 bg-blue-900/10' : 'border-zinc-800 bg-zinc-900/40')) ?> p-2">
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

                    <div class="mt-auto">
                        <form action="<?= e(to('plugins.market.item.delete', ['id' => $item->id])) ?>" method="POST"
                            class="space-y-3">
                            <?= csrf() ?> <?= method('DELETE') ?>
                            <div>
                                <label class="block text-xs uppercase font-bold text-zinc-500 mb-2">Preço do Item</label>
                                <p
                                    class="bg-zinc-950 border border-zinc-800  rounded px-4 py-2.5 text-zinc-100 text-sm text-center">
                                    <?= e(number_format($item->price, 0, ',', '.')) ?> <?= e(config('user.coins')[config('app.plugins.market_items.coin')]['name'] ?? 'Moedas') ?>
                                </p>
                            </div>
                            <button type="submit"
                                class="w-full bg-red-900 border border-red-800 hover:bg-red-800 text-white font-semibold text-xs uppercase tracking-widest p-2
                                 rounded transition-all">
                                Remover Anúncio
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach;
        else: ?>
            <div class="col-span-full text-center py-12 bg-zinc-900 border border-zinc-800 rounded">
                <p class="text-zinc-500 text-sm font-medium">Você não tem itens à venda no momento.</p>
            </div>
        <?php endif; ?>
    </div>
</div>