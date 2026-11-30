
<?php
$taxes = [
    'excellent' => (int) ($subCategory->tax_excellent ?? 0),
    'luck' => (int) ($subCategory->tax_luck ?? 0),
    'skill' => (int) ($subCategory->tax_skill ?? 0),
    'level' => (int) ($subCategory->tax_level ?? 0),
];

$basePrice = (int) $item->price;
$fenrir = $itemOptions['fenrir'] ?? null;
$itemName = $item->proto->name;
?>

<section
    x-data="{
        isLoading: false,
        ...shopItem(
            <?= e((int) $subCategory->excellent_count) ?>,
            <?= e($basePrice) ?>,
            <?= e(json_encode($taxes)) ?>,
            <?= e((int) $category->repeat_socket) ?>
        ),
        ancient_1: false,
        ancient_2: false,
        currentLevel: 0
    }"
    @update-price="handleUpdate($event.detail)"
    class="min-w-0 border border-[#4A1418] bg-[#1A0709] p-3 text-[#E2CFC8] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#4A1418] bg-[#22090C] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', [
                'title' => "Shopping / {$subCategory->name} / {$itemName}"
            ]) ?>

            <p class="mt-2 text-xs leading-5 text-[#A8877F]">
                <?= e($fenrir ? 'Confira os atributos desta variação antes de finalizar sua compra.' : 'Personalize os atributos do equipamento antes de finalizar sua compra.') ?>
            </p>

        </div>

        <a
            href="<?= e(to('shoppings.category.subcategory', [
                'category' => $category->slug,
                'subcategory' => $subCategory->slug
            ])) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#4A1418] bg-[#1A0709] px-4 py-2 text-xs font-semibold text-[#E2CFC8] transition-colors hover:border-[#FF4B57] hover:bg-[#3A0F14] hover:text-[#F3E3DC]">

            Voltar ao Shopping

        </a>

    </div>

    <div class="mt-4 space-y-4">

        <?php foreach (validation_errors() as $error): ?>

            <div class="border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-[#FF5C66]">
                <?= e($error) ?>
            </div>

        <?php endforeach; ?>

        <?= view('_components.web.alert-message') ?>

        <form
            action="<?= e(to('buy.item', [
                'category' => $category->slug,
                'subcategory' => $subCategory->slug,
                'item' => $item->id
            ])) ?>"
            method="POST"
            @submit="isLoading = true"
            class="grid min-w-0 grid-cols-1 items-start gap-3 lg:grid-cols-12">

            <?= csrf() ?>

            <div class="min-w-0 space-y-3 lg:sticky lg:top-24 lg:col-span-5 xl:col-span-4">

                <div class="border border-[#4A1418] bg-[#1A0709]">

                    <div class="border-b border-[#4A1418] bg-[#22090C] px-4 py-3">

                        <h2 class="text-xs font-bold uppercase tracking-wide text-[#FF4B57]">
                            Equipamento selecionado
                        </h2>

                    </div>

                    <div class="p-3 sm:p-4">

                        <div class="flex min-h-48 items-center justify-center border border-[#3E1115] bg-[#22090C] p-5">

                            <img
                                src="<?= e(item_image($item->proto->image)) ?>"
                                alt="<?= e($itemName) ?>"
                                class="max-h-40 max-w-full object-contain" />

                        </div>

                        <div class="mt-4 text-center">

                            <h3 class="break-words text-base font-bold leading-6 text-[#F3E3DC]">
                                <?= e($itemName) ?>
                            </h3>

                            <p class="mt-2 text-xs font-medium text-[#A8877F]">
                                <?= e($subCategory->name) ?>
                            </p>

                        </div>

                    </div>

                </div>

                <div class="border border-[#4A1418] bg-[#1A0709]">

                    <div class="border-b border-[#4A1418] bg-[#22090C] px-4 py-3">

                        <h3 class="text-xs font-bold uppercase tracking-wide text-[#FF4B57]">
                            Resumo da compra
                        </h3>

                    </div>

                    <div class="p-3 sm:p-4">

                        <div class="<?= e($fenrir ? 'hidden' : 'flex') ?> flex-wrap items-center justify-between gap-3 border-b border-[#3E1115] pb-4">

                            <span class="text-xs font-medium text-[#A8877F]">
                                Preço base
                            </span>

                            <div class="inline-flex min-w-0 items-center gap-1.5">

                                <span class="text-sm font-bold tabular-nums text-[#F3E3DC]">
                                    <?= e(number_format($basePrice, 0, ',', '.')) ?>
                                </span>

                                <span class="text-xs font-medium text-[#A8877F]">
                                    <?= e($coin['name']) ?>
                                </span>

                            </div>

                        </div>

                        <div class="py-4">

                            <div class="flex flex-wrap items-center justify-between gap-3">

                                <span class="text-xs font-bold uppercase tracking-wide text-[#E2CFC8]">
                                    Valor total
                                </span>

                                <div class="inline-flex min-w-0 flex-wrap items-baseline justify-end gap-1.5">

                                    <span
                                        class="break-all text-xl font-bold tabular-nums text-[#FF4B57]"
                                        x-text="totalPrice">
                                        <?= e($basePrice) ?>
                                    </span>

                                    <span class="text-xs font-semibold uppercase text-[#A8877F]">
                                        <?= e($coin['name']) ?>
                                    </span>

                                </div>

                            </div>

                        </div>

                        <button
                            type="submit"
                            :disabled="isLoading"
                            class="inline-flex min-h-12 w-full cursor-pointer items-center justify-center bg-[#B0202C] px-5 py-3 text-sm font-bold uppercase text-[#FFF1EC] transition-colors hover:bg-[#D4303C] disabled:cursor-not-allowed disabled:opacity-60">

                            <span x-show="!isLoading">
                                Confirmar compra
                            </span>

                            <span x-show="isLoading" x-cloak>
                                Processando...
                            </span>

                        </button>

                        <p class="mt-3 text-center text-xs leading-5 text-[#A8877F]">
                            Confira todas as opções selecionadas antes de finalizar.
                        </p>

                    </div>

                </div>

            </div>

            <div class="min-w-0 space-y-3 lg:col-span-7 xl:col-span-8">

                <div class="border border-[#4A1418] bg-[#1A0709]">

                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#4A1418] bg-[#22090C] px-4 py-3">

                        <div class="min-w-0">

                            <h2 class="text-sm font-bold uppercase text-[#F3E3DC]">
                                Personalização do Item
                            </h2>

                            <p class="mt-2 text-xs leading-5 text-[#A8877F]">
                                <?= e($fenrir ? 'Atributos desta variação do Fenrir.' : 'Configure os atributos disponíveis para este equipamento.') ?>
                            </p>

                        </div>

                        <?php if (!$fenrir): ?>
                        <div class="flex shrink-0 items-center gap-2 border border-[#6B2228] bg-[#3A0F14] px-3 py-2">

                            <span class="text-xs font-medium text-[#FF4B57]">
                                Excellent
                            </span>

                            <div class="flex items-center gap-1 text-xs font-bold tabular-nums text-[#F3E3DC]">

                                <span x-text="selectedCount">
                                    0
                                </span>

                                <span class="text-[#6B9BBC]">
                                    /
                                </span>

                                <span x-text="maxExcelents">
                                    <?= e((int) $subCategory->excellent_count) ?>
                                </span>

                            </div>

                        </div>
                        <?php endif; ?>

                    </div>

                    <div class="min-w-0 p-3 sm:p-4">

                        <?php if ($fenrir): ?>

                            <?= view('shop.partials.fenrir', [
                                'fenrir' => $fenrir
                            ]) ?>

                        <?php else: ?>

                        <?php if ($subCategory->level > 0): ?>

                            <div class="mb-4 border border-[#4A1418] bg-[#1A0709] p-3 sm:p-4">

                                <div class="mb-4 border-b border-[#4A1418] pb-3">

                                    <h3 class="text-xs font-bold uppercase tracking-wide text-[#FF4B57]">
                                        Level do Item
                                    </h3>

                                    <p class="mt-2 text-xs leading-5 text-[#A8877F]">
                                        Escolha o nível desejado para seu equipamento.
                                    </p>

                                </div>

                                <div>

                                    <label
                                        for="level"
                                        class="mb-2 block text-xs font-semibold text-[#E2CFC8]">
                                        Selecionar Level
                                    </label>

                                    <select
                                        name="level"
                                        id="level"
                                        @change="changeLevel($event)"
                                        class="h-11 w-full min-w-0 cursor-pointer border border-[#5A1A1F] bg-[#1A0709] px-3 text-sm text-[#E2CFC8] outline-none transition-colors hover:border-[#6B2228] focus:border-[#FF4B57]">

                                        <?php for ($level = 0; $level <= $subCategory->level; $level++): ?>

                                            <option
                                                value="<?= e($level) ?>"
                                                class="bg-[#1A0709] text-[#E2CFC8]">
                                                +<?= e($level) ?>
                                            </option>

                                        <?php endfor; ?>

                                    </select>

                                </div>

                            </div>

                        <?php endif; ?>

                        <?= view('shop.partials.excellents', [
                            'item' => $item,
                            'subCategory' => $subCategory,
                            'itemOptions' => $itemOptions
                        ]) ?>

                        <?php if ($category->ancient_active && !empty($itemOptions['can_ancient'])): ?>

                            <?= view('shop.partials.ancient', [
                                'category' => $category,
                                'itemOptions' => $itemOptions
                            ]) ?>

                        <?php endif; ?>

                        <?php if ($category->use_380_active && !empty($itemOptions['can_380'])): ?>

                            <?= view('shop.partials.item380') ?>

                        <?php endif; ?>

                        <?php if ($category->harmony_active && !empty($itemOptions['can_harmony'])): ?>

                            <?= view('shop.partials.harmony', [
                                'item' => $item,
                                'itemOptions' => $itemOptions
                            ]) ?>

                        <?php endif; ?>

                        <?php if ($category->socket_active && !empty($itemOptions['can_socket'])): ?>

                            <?= view('shop.partials.socket', [
                                'item' => $item,
                                'category' => $category,
                                'itemOptions' => $itemOptions
                            ]) ?>

                        <?php endif; ?>

                        <?php if ($category->elemental_active): ?>
                        <?php endif; ?>

                        <?php endif; ?>

                    </div>

                </div>

                <div class="border border-[#4A1418] bg-[#1A0709] px-3 py-4 sm:px-4">

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                        <div class="min-w-0">

                            <h3 class="text-xs font-bold uppercase text-[#FF4B57]">
                                Configuração do equipamento
                            </h3>

                            <p class="mt-2 text-xs leading-5 text-[#A8877F]">
                                <?= e($fenrir ? 'Esta variação tem preço fixo.' : 'O preço é atualizado conforme os adicionais selecionados.') ?>
                            </p>

                        </div>

                        <div class="flex min-w-0 flex-wrap items-baseline gap-1.5 sm:justify-end">

                            <span
                                class="break-all text-lg font-bold tabular-nums text-[#F3E3DC]"
                                x-text="totalPrice">
                                <?= e($basePrice) ?>
                            </span>

                            <span class="text-xs font-semibold uppercase text-[#FF4B57]">
                                <?= e($coin['name']) ?>
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </form>

    </div>

</section>
