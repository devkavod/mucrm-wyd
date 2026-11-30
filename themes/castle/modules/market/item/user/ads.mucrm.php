
<?php
$coinName = config('user.coins')[config('app.plugins.market_items.coin')]['name'] ?? 'Moedas';
?>

<section class="min-w-0 border border-[#4A1418] bg-[#1A0709] p-3 text-[#E2CFC8] sm:p-4">

    <?= view('Market.item.tooltip-loader') ?>

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#4A1418] bg-[#22090C] px-4 py-3">

        <div class="min-w-0 flex-1">

            <h1 class="text-sm font-semibold uppercase tracking-wide text-[#A8877F]">
                Meus Anúncios
            </h1>

            <p class="mt-2 text-xs leading-5 text-[#A8877F]">
                Gerencie os itens que você colocou à venda no mercado.
            </p>

        </div>

        <a href="<?= e(to('plugins.market.item.index')) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#4A1418] bg-[#260A0E] px-4 py-2 text-xs font-semibold text-[#E2CFC8] transition-colors hover:border-[#FF4B57] hover:bg-[#2A0C10] hover:text-[#F3E3DC]">
            Voltar ao mercado
        </a>

    </div>

    <div class="mt-4 space-y-4">

        <?= view('_components.web.alert-message') ?>

        <?php if (!empty($items) && count($items) > 0): ?>

            <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2">

                <?php foreach ($items as $item): ?>

                    <?php
                    $details = $item->details ?? [];

                    $isExcellent = (bool) ($details['is_excellent'] ?? false);
                    $isAncient = (bool) ($details['is_ancient'] ?? false);
                    $isFenrir = (bool) ($details['is_fenrir'] ?? false);
                    $isStackable = (bool) ($details['is_stackable'] ?? false);

                    $itemQuantity = (int) ($details['quantity'] ?? 1);
                    $displayName = item_display_name($item->proto->name, $details);

                    $nameClass = $isFenrir
                        ? match ((string) ($details['fenrir_type'] ?? 'red')) {
                            'golden' => 'text-[#E8B04A]',
                            'black' => 'text-[#D6C0B8]',
                            'blue' => 'text-[#FF4B57]',
                            default => 'text-[#FF5C66]',
                        }
                        : ($isAncient
                            ? 'text-[#E8B04A]'
                            : ($isExcellent ? 'text-[#FF4B57]' : 'text-[#F3E3DC]'));

                    $cardBorder = match (true) {
                        $isFenrir => 'border-orange-500/40 hover:border-orange-400',
                        $isAncient => 'border-yellow-500/40 hover:border-yellow-400',
                        $isExcellent => 'border-blue-500/40 hover:border-blue-400',
                        default => 'border-[#4A1418] hover:border-[#FF4B57]',
                    };

                    $itemBorder = match (true) {
                        $isFenrir => 'border-orange-500/40',
                        $isAncient => 'border-yellow-500/40',
                        $isExcellent => 'border-blue-500/40',
                        default => 'border-[#4A1418]',
                    };

                    $tooltipBorder = match (true) {
                        $isFenrir => 'border-orange-500/50',
                        $isAncient => 'border-yellow-500/50',
                        $isExcellent => 'border-blue-500/50',
                        default => 'border-[#FF4B57]',
                    };
                    ?>

                    <article x-data="marketItemTooltip()"
                        class="group flex min-w-0 flex-col border bg-[#1A0709] transition-colors duration-200 hover:bg-[#120405] <?= $cardBorder ?>">

                        <div class="flex min-w-0 flex-1 items-start gap-3 p-3 sm:p-4">

                            <div class="relative flex size-20 shrink-0 cursor-help items-center justify-center border bg-[#22090C] p-2 sm:size-24 <?= $itemBorder ?>"
                                @mouseenter="showItemTooltip()"
                                @mouseleave="showTooltip = false"
                                @mousemove="updatePos($event)">

                                <img
                                    src="<?= e(item_image($item->proto->image)) ?>"
                                    alt="<?= e($displayName) ?>"
                                    loading="lazy"
                                    class="max-h-full max-w-full object-contain" />

                                <?php if ($isStackable && $itemQuantity > 1): ?>

                                    <span class="absolute -right-2 -top-2 flex min-h-6 min-w-6 items-center justify-center border border-[#6B2228] bg-[#B0202C] px-1.5 text-xs font-bold tabular-nums text-[#FFF1EC]">
                                        x<?= e($itemQuantity) ?>
                                    </span>

                                <?php endif; ?>

                            </div>

                            <div class="flex min-w-0 flex-1 flex-col items-start">

                                <p class="mb-2 text-xs font-bold uppercase text-[#FF4B57]">
                                    Item anunciado
                                </p>

                                <h2 class="line-clamp-2 w-full break-words text-sm font-bold leading-5 <?= $nameClass ?>"
                                    title="<?= e($displayName) ?>">
                                    <?= e($displayName) ?>
                                </h2>

                                <span class="mt-2 inline-flex max-w-full items-center border border-[#3E1115] bg-[#1A0709] px-2 py-1 text-xs font-medium text-[#A8877F]">

                                    <span class="truncate">
                                        <?= e(config('webshop.categories_items')[$item->proto->section] ?? 'Outro') ?>
                                    </span>

                                </span>

                                <p class="mt-3 text-xs text-[#A8877F]">

                                    <?php if ($isStackable): ?>

                                        Quantidade:
                                        <span class="font-bold text-[#F3E3DC]">
                                            <?= e($itemQuantity) ?>
                                        </span>

                                    <?php else: ?>

                                        Level:
                                        <span class="font-bold text-[#F3E3DC]">
                                            +<?= e($details['level'] ?? 0) ?>
                                        </span>

                                    <?php endif; ?>

                                </p>

                            </div>

                        </div>

                        <?php if (!$isStackable && !empty($item->tooltip_html)): ?>

                            <details class="mx-3 mb-3 border border-[#3E1115] bg-[#22090C] lg:hidden">

                                <summary class="cursor-pointer px-3 py-2.5 text-center text-xs font-semibold text-[#FF4B57]">
                                    Detalhes do item
                                </summary>

                                <div class="border-t border-[#3E1115] px-3 py-4 text-center text-xs leading-5 text-[#D6C0B8]">
                                    <?= $item->tooltip_html ?>
                                </div>

                            </details>

                        <?php endif; ?>

                        <div class="mt-auto border-t border-[#4A1418] bg-[#22090C] p-3 sm:p-4">

                            <div class="mb-4 flex min-w-0 flex-wrap items-center justify-between gap-3">

                                <div class="min-w-0">

                                    <p class="text-xs font-medium text-[#A8877F]">
                                        Preço anunciado
                                    </p>

                                    <div class="mt-2 inline-flex max-w-full items-center gap-1.5 border border-[#3E1115] bg-[#260A0E] px-3 py-2">

                                        <span class="min-w-0 truncate text-sm font-bold tabular-nums text-[#F3E3DC]">
                                            <?= e(number_format((float) $item->price, 0, ',', '.')) ?>
                                        </span>

                                        <span class="shrink-0 text-xs font-semibold uppercase text-[#FF4B57]">
                                            <?= e($coinName) ?>
                                        </span>

                                    </div>

                                </div>

                            </div>

                            <form action="<?= e(to('plugins.market.item.delete', ['id' => $item->id])) ?>"
                                method="POST">

                                <?= csrf() ?>
                                <?= method('DELETE') ?>

                                <button type="submit"
                                    class="inline-flex min-h-10 w-full cursor-pointer items-center justify-center border border-[#6B3029] bg-[#291A19] px-4 py-2.5 text-xs font-bold uppercase text-[#FF5C66] transition-colors duration-200 hover:border-[#A64235] hover:bg-[#421F1B] hover:text-[#FF5C66]">

                                    Remover anúncio

                                </button>

                            </form>

                        </div>

                        <template x-teleport="body">

                            <div x-show="showTooltip"
                                x-cloak
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                :style="`left: ${posX}px; top: ${posY}px;`"
                                x-ref="tooltip" class="cs-tooltip pointer-events-none fixed z-50 w-max min-w-56 max-w-xs border bg-[#22090C] p-4 text-[#D6C0B8] shadow-2xl shadow-black/80 <?= $tooltipBorder ?>">

                                <div class="mb-3 flex flex-col items-center border-b border-[#3E1115] pb-3 text-center">

                                    <div class="mb-3 flex size-20 items-center justify-center border border-[#3E1115] bg-[#1F080B] p-2">

                                        <img
                                            src="<?= e(item_image($item->proto->image)) ?>"
                                            alt="<?= e($displayName) ?>"
                                            class="size-full object-contain" />

                                    </div>

                                    <h3 class="text-xs font-bold leading-5 <?= $nameClass ?>">
                                        <?= e($displayName) ?>
                                    </h3>

                                    <p class="mt-2 text-xs text-[#A8877F]">

                                        <?php if ($isStackable): ?>

                                            Quantidade: <?= e($itemQuantity) ?>

                                        <?php else: ?>

                                            Level: +<?= e($details['level'] ?? 0) ?>

                                        <?php endif; ?>

                                    </p>

                                </div>

                                <?php if (!$isStackable && !empty($item->tooltip_html)): ?>

                                    <div class="space-y-1 text-center text-xs font-medium leading-5">
                                        <?= $item->tooltip_html ?>
                                    </div>

                                <?php endif; ?>

                            </div>

                        </template>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="border border-[#4A1418] bg-[#1A0709] px-5 py-12 text-center">

                <h3 class="text-sm font-semibold uppercase text-[#D6C0B8]">
                    Nenhum anúncio encontrado
                </h3>

                <p class="mt-3 text-xs leading-5 text-[#A8877F]">
                    Você não possui itens à venda no mercado neste momento.
                </p>

                <a href="<?= e(to('plugins.market.item.index')) ?>"
                    class="mt-5 inline-flex min-h-10 items-center justify-center bg-[#B0202C] px-5 py-2.5 text-xs font-bold uppercase text-[#FFF1EC] transition-colors hover:bg-[#D4303C]">

                    Acessar mercado

                </a>

            </div>

        <?php endif; ?>

    </div>

</section>
