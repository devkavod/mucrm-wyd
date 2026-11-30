<?php $taxes = [
    'excellent' => (int)($subCategory->tax_excellent ?? 0),
    'luck'                  => (int)($subCategory->tax_luck ?? 0),
    'skill'                 => (int)($subCategory->tax_skill ?? 0),
    'level'                 => (int)($subCategory->tax_level ?? 0),
];
$basePrice = (int)$item->price;
$fenrir = $itemOptions['fenrir'] ?? null;
$itemName = $item->proto->name;
?>

<div class="bg-zinc-950 text-zinc-400" x-data="shopItem(<?= e((int) $subCategory->excellent_count) ?>)">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => "Shopping / {$subCategory->name} / {$itemName}"]) ?>
    </div>

    <div
        class="bg-zinc-950 text-zinc-400 pb-20"
        x-data="{ 
        isLoading: false,
        ...shopItem(<?= e((int) $subCategory->excellent_count) ?>, <?= e($basePrice) ?>, <?= e(json_encode($taxes)) ?>, <?= e($category->repeat_socket) ?>), 
        ancient_1: false, 
        ancient_2: false,
        currentLevel: 0
     }"
        @update-price="handleUpdate($event.detail)">
        <div class="flex justify-center mt-6">
            <a
                href="<?= e(to('shoppings.category.subcategory', ['category' => $category->slug, 'subcategory' => $subCategory->slug])) ?>"
                class="flex items-center gap-2 px-4 py-2  rounded border border-zinc-800 text-xs font-bold uppercase tracking-widest text-zinc-500 hover:text-zinc-100 hover:bg-zinc-900 transition-all">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Voltar
            </a>
        </div>

        <div class="max-w-7xl mx-auto p-4 lg:p-8 space-y-2">
            <?php foreach (validation_errors() as $error): ?><div class="p-2 mb-1 flex items-center gap-2 bg-red-100 text-red-700 rounded text-sm">
                    <i data-lucide="x" class="w-4 h-4 cursor-pointer text-red-500"></i> <?= e($error) ?>
                </div><?php endforeach; ?> <?= view('_components.web.alert-message') ?>
            <form
                action="<?= e(to('buy.item', ['category' => $category->slug, 'subcategory' => $subCategory->slug, 'item' => $item->id])) ?>"
                method="post"
                class="grid grid-cols-1 lg:grid-cols-12 items-start gap-10">
                <?= csrf() ?>
                <div class="lg:col-span-5 xl:col-span-4">
                    <div class="space-y-6">
                        <div class="relative bg-zinc-900/20 border border-zinc-800 rounded p-12 overflow-hidden group">
                            <div
                                class="absolute -top-24 -left-24 w-48 h-48 bg-zinc-500/10 blur-[100px] rounded-full"></div>

                            <div class="relative z-10 flex flex-col items-center">
                                <img
                                    src="<?= e(item_image($item->proto->image)) ?>"
                                    alt="<?= e($itemName) ?>"
                                    class="w-24 h-24 object-contain drop-shadow-[0_0_35px_rgba(255,255,255,0.1)] transform transition-transform duration-700 group-hover:scale-110" />
                            </div>
                        </div>

                        <div class="bg-zinc-900 border border-zinc-800 rounded p-3 shadow-2xl relative overflow-hidden">
                            <div class="space-y-6 flex flex-col items-center justify-center">
                                <div class="flex flex-col">
                                    <div class="flex items-center flex-col gap-2">
                                        <span
                                            class="text-3xl font-medium text-white tracking-tighter"
                                            x-text="totalPrice"></span>
                                        <span class="text-sm font-bold text-zinc-500 uppercase truncate tracking-widest"><?= e($coin['name']) ?></span>
                                    </div>
                                </div>

                                <button
                                    @click="isLoading = true"
                                    type="submit"
                                    class="group relative rounded p-2 bg-gradient-to-r from-blue-700/50 
    via-blue-800/50 to-blue-900/50 hover:from-blue-600/50 hover:via-blue-700/50 hover:to-blue-800/50 border 
    border-blue-500/50 hover:border-blue-400/50 text-white text-xs font-bold uppercase tracking-wider transition-all duration-200 cursor-pointer overflow-hidden select-none">
                                    <span x-cloak x-show="!isLoading">Comprar</span>
                                    <span x-cloak x-show="isLoading" class="flex items-center gap-2">
                                        <i data-lucide="refresh-cw" class="w-4 h-4 animate-spin"></i>
                                        Aguarde...
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 xl:col-span-8 space-y-8">
                    <?php if ($fenrir): ?>
                        <?= view("shop.partials.fenrir", ["fenrir" => $fenrir]) ?>
                    <?php else: ?>
                    <div
                        class="flex items-center justify-between px-4 py-2 bg-zinc-900/40 border border-zinc-800 rounded">
                        <div class="flex items-center gap-3">
                            <span class="text-xs text-zinc-300 tracking-widest">Configuração de Excelentes</span>
                        </div>
                        <div class="flex items-center gap-2 bg-zinc-950 px-4 py-1.5 rounded border border-zinc-800">
                            <span class="text-xs font-bold text-zinc-500" x-text="selectedCount"></span>
                            <span class="text-zinc-700 text-xs">/</span>
                            <span class="text-xs font-bold text-zinc-400" x-text="maxExcelents"></span>
                        </div>
                    </div>

                    <div class="bg-zinc-900/10 border border-zinc-800/50 rounded p-2">
                        <div class="space-y-3 <?= e($subCategory->level == 0 ? 'hidden' : '') ?>">
                            <p class="text-xs font-bold uppercase tracking-widest text-zinc-500">Level do Item</p>
                            <select
                                name="level"
                                @change="changeLevel($event)"
                                id="level"
                                class="w-full text-xs group flex items-center px-2 py-2 bg-zinc-900/40 border border-zinc-800 rounded transition-all duration-300 hover:border-zinc-500/30 hover:bg-zinc-900/80 shadow-sm">
                                <?php for ($level = 0; $level <= $subCategory->level; $level++): ?>
                                    <option value="<?= e($level) ?>" class="bg-zinc-800">+ <?= e($level) ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <?= view("shop.partials.excellents", ["item" => $item, "subCategory" => $subCategory, "itemOptions" => $itemOptions]) ?>
                        <?php if ($category->ancient_active && !empty($itemOptions['can_ancient'])): ?> <?= view("shop.partials.ancient", ["category" => $category, "itemOptions" => $itemOptions]) ?> <?php endif; ?>
                        <?php if ($category->use_380_active && !empty($itemOptions['can_380'])): ?> <?= view("shop.partials.item380") ?> <?php endif; ?>
                        <?php if ($category->harmony_active && !empty($itemOptions['can_harmony'])): ?> <?= view("shop.partials.harmony", ["item" => $item, "itemOptions" => $itemOptions]) ?> <?php endif; ?>
                        <?php if ($category->socket_active && !empty($itemOptions['can_socket'])): ?> <?= view("shop.partials.socket", ["item" => $item, "category" => $category, "itemOptions" => $itemOptions]) ?> <?php endif; ?>
                        <?php if ($category->elemental_active): ?><?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>