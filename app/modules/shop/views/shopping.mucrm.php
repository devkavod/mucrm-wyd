<div class="bg-zinc-950 text-zinc-400">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Nossos Shoppings']) ?>
    </div>

    <div class="max-w-7xl mx-auto p-4">
        <?php if ((isset($shoppings) && count($shoppings) > 0) || (isset($shoppings_combo) && count($shoppings_combo) > 0)): ?>
            <?php if (isset($shoppings) && count($shoppings) > 0): ?>
                <?= view('_components.web.sub_title', ['title' => 'Shoppings Únicos']) ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                    <?php foreach ($shoppings as $shopping): ?>
                        <div class="group relative bg-zinc-900/50 border border-zinc-800 p-6 rounded transition-all duration-300 hover:border-zinc-500/50 hover:bg-zinc-900">
                            <div class="flex flex-col h-full">
                                <div class="mb-4">
                                    <h2 class="text-xl font-semibold text-zinc-100 group-hover:text-zinc-400 transition-colors">
                                        <?= e($shopping->name) ?>
                                    </h2>
                                    <p class="mt-2 text-sm leading-relaxed text-zinc-400"><?= e($shopping->description) ?></p>
                                </div>

                                <div class="mt-auto pt-6">
                                    <a href="<?= e(to('shoppings.category', ['category' => $shopping->slug])) ?>"
                                        class="group relative rounded flex items-center justify-center px-4 py-2 bg-gradient-to-r from-blue-700/50 
    via-blue-800/50 to-blue-900/50 hover:from-blue-600/50 hover:via-blue-700/50 hover:to-blue-800/50 border 
    border-blue-500/50 hover:border-blue-400/50 text-white text-xs font-bold uppercase tracking-wider transition-all duration-200 cursor-pointer overflow-hidden select-none">
                                        Acessar
                                        <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 duration-200"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($shoppings_combo) && count($shoppings_combo) > 0): ?>
                <?= view('_components.web.sub_title', ['title' => 'Shoppings Combo']) ?>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
                    <?php foreach ($shoppings_combo as $shop_combo): ?>
                        <div class="group relative bg-zinc-900/50 border border-zinc-800 p-6 rounded transition-all duration-300 hover:border-zinc-500/50 hover:bg-zinc-900">
                            <div class="flex flex-col h-full">
                                <div class="mb-4">
                                    <h2 class="text-xl font-semibold text-zinc-100 group-hover:text-zinc-400 transition-colors">
                                        <?= e($shop_combo->name) ?>
                                    </h2>
                                    <p class="mt-2 text-sm leading-relaxed text-zinc-400"><?= e($shop_combo->description) ?></p>
                                </div>

                                <div class="mt-auto pt-6">
                                    <a href="<?= e(to('shoppings.combo.category', ['category' => $shop_combo->slug])) ?>"
                                        class="group relative rounded flex items-center justify-center px-4 py-2 bg-gradient-to-r from-blue-700/50 
                                                via-blue-800/50 to-blue-900/50 hover:from-blue-600/50 hover:via-blue-700/50 hover:to-blue-800/50 border 
                                                border-blue-500/50 hover:border-blue-400/50 text-white text-xs font-bold uppercase tracking-wider transition-all duration-200 cursor-pointer overflow-hidden select-none">
                                        Acessar
                                        <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 duration-200"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="flex flex-col items-center justify-center py-20 border-2 border-dashed border-zinc-800  rounded">
                <div class="text-zinc-600 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <p class="text-zinc-500 font-medium italic">Nenhum shopping disponível</p>
            </div>
        <?php endif; ?>
    </div>
</div>