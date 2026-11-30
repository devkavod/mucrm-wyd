<?php
$market_data = plug('market::home@items');
$items       = $market_data['items'] ?? null;
?>

<?php if ($items && $items->is_not_empty()): ?>
    <div class=" rounded border border-zinc-900 bg-zinc-950 font-sans select-none overflow-hidden">
        <?= view('Market.item.tooltip-loader') ?>

        <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
            <h3 class="text-white font-semibold text-xs uppercase tracking-wider">Mercado de Itens</h3>
            <a href="<?= e(to('plugins.market.item')) ?>"
                class="flex items-center gap-1 text-xs font-semibold uppercase tracking-wider text-zinc-500 transition-colors hover:text-blue-400">
                Ver todos
            </a>
        </div>

        <div class="p-3">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-2">
                <?php if (count($items) > 0): ?>
                    <?php foreach ($items as $item): ?>
                        <?php
                        $details       = $item->details ?? [];
                        $is_excellent  = (bool) ($details['is_excellent'] ?? false);
                        $is_ancient    = (bool) ($details['is_ancient'] ?? false);
                        $is_fenrir     = (bool) ($details['is_fenrir'] ?? false);
                        $is_stackable  = (bool) ($details['is_stackable'] ?? false);
                        $item_quantity = (int) ($details['quantity'] ?? 1);

                        $coin_key     = config('app.plugins.market_items.coin');
                        $coin_name    = config('user.coins')[$coin_key]['name'] ?? ($coin['name'] ?? 'Moedas');
                        $display_name = item_display_name($item->proto->name, $details);

                        $border_color = match (true) {
                            $is_fenrir    => 'border-orange-500/40',
                            $is_ancient   => 'border-yellow-500/40',
                            $is_excellent => 'border-blue-500/40',
                            default       => 'border-zinc-900',
                        };

                        $name_class = $is_fenrir
                            ? match ((string) ($details['fenrir_type'] ?? 'red')) {
                                'golden' => 'text-yellow-400',
                                'black'  => 'text-zinc-300',
                                'blue'   => 'text-blue-400',
                                default  => 'text-red-400',
                            }
                            : ($is_ancient ? 'text-yellow-400' : ($is_excellent ? 'text-blue-400' : 'text-zinc-200'));

                        $modal_border = match (true) {
                            $is_fenrir    => 'border-orange-500/50',
                            $is_ancient   => 'border-yellow-500/50',
                            $is_excellent => 'border-blue-500/50',
                            default       => 'border-zinc-800',
                        };

                        $modal_title_class = match (true) {
                            $is_ancient   => 'bg-blue-950/80 text-emerald-400 px-2 py-0.5 rounded border border-blue-900/50 font-semibold',
                            $is_fenrir    => $name_class . ' font-semibold',
                            $is_excellent => 'text-blue-400 font-semibold',
                            default       => 'text-white font-semibold',
                        };
                        ?>

                        <div x-data="marketItemTooltip()"
                            class=" rounded border <?= e($border_color) ?> bg-zinc-900/90 p-2.5 flex flex-col justify-between hover:border-zinc-800 transition-colors">

                            <div class="flex flex-col items-center">
                                <div class="relative my-2 cursor-help" @mouseenter="showItemTooltip()"
                                    @mouseleave="showTooltip = false" @mousemove="updatePos($event)">
                                    <img src="<?= e(item_image($item->proto->image)) ?>" alt="<?= e($display_name) ?>"
                                        class="w-14 h-14 object-contain" />

                                    <?php if ($is_stackable && $item_quantity > 1): ?>
                                        <span class="absolute -top-1 -right-1 bg-amber-400 text-zinc-950 font-semibold text-[10px] px-1.5 py-0.2 rounded border border-zinc-950">
                                            x<?= e($item_quantity) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <h2 class="font-semibold text-xs text-center line-clamp-1 w-full <?= e($name_class) ?>">
                                    <?= e($display_name) ?>
                                </h2>

                                <span class="text-[10px] uppercase font-semibold tracking-wider text-zinc-400 bg-zinc-950 px-2 py-0.5 rounded border border-zinc-800 mt-1.5 inline-block">
                                    <?= e(config('webshop.categories_items')[$item->proto->section] ?? 'Outro') ?>
                                </span>
                            </div>

                            <template x-teleport="body">
                                <div x-show="showTooltip" x-transition:enter="transition ease-out duration-100"
                                    x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100"
                                    x-transition:leave-end="opacity-0 scale-95" :style="`left: ${posX}px; top: ${posY}px;`"
                                    class="fixed z-50 pointer-events-none max-w-md bg-zinc-950 border <?= e($modal_border) ?>  rounded p-3.5 text-xs min-w-[220px]">

                                    <div class="flex flex-col items-center border-b border-zinc-900 pb-2 mb-2 text-center">
                                        <div class="w-16 h-16 rounded border border-zinc-800 bg-zinc-900/60 flex items-center justify-center p-2 mb-1.5">
                                            <img src="<?= e(item_image($item->proto->image)) ?>" class="w-full h-full object-contain" alt="" />
                                        </div>
                                        <h3 class="leading-tight <?= e($modal_title_class) ?>"><?= e($display_name) ?></h3>

                                        <p class="text-xs text-zinc-400 font-semibold tracking-wider mt-1">
                                            <?php if ($is_stackable): ?>
                                                Quantidade: <?= e($item_quantity) ?>
                                            <?php else: ?>
                                                Level: +<?= e($details['level'] ?? 0) ?>
                                            <?php endif; ?>
                                        </p>
                                    </div>

                                    <?php if (!$is_stackable && !empty($item->tooltip_html)): ?>
                                        <div class="space-y-1 font-medium tracking-wide text-xs text-center">
                                            <?= $item->tooltip_html ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </template>

                            <div class="mt-2.5 pt-2 border-t border-zinc-800">
                                <form action="<?= e(to('plugins.market.item.buy', ['id' => $item->id])) ?>" method="POST">
                                    <?= csrf() ?>
                                    <div class="flex items-center justify-center gap-1.5 px-2 py-1 rounded bg-zinc-950 border border-zinc-800">
                                        <span class="text-xs font-semibold text-white">
                                            <?= e(number_format((float) $item->price, 0, ',', '.')) ?>
                                        </span>
                                        <span class="text-xs font-semibold uppercase text-blue-400">
                                            <?= e($coin_name) ?>
                                        </span>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-full py-8 text-center  rounded border border-dashed border-zinc-900">
                        <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Nenhum item encontrado no mercado no momento</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>