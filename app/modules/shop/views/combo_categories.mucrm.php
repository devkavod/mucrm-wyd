<div class="bg-zinc-950 text-zinc-400">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => "Shopping {$category->name}"]) ?>
    </div>

    <div class="max-w-7xl mx-auto p-4">
        <div class="w-full">
            <?php if ($category && $category->sub_categories): ?>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <aside class="lg:col-span-3 flex flex-col gap-3">
                    <h3 class="text-xs font-bold uppercase tracking-widest text-zinc-500 px-2 mb-2">Subcategorias</h3>
                    <?php foreach ($category->sub_categories as $shopping): ?>
                    <a
                        href="<?= e(to('shoppings.combo.category.subcategory', ['category' => $category->slug, 'subcategory' => $shopping->slug])) ?>"
                        class="group flex px-3 py-2.5 items-center gap-2  rounded border border-zinc-800 bg-zinc-900/30 transition-all duration-300 hover:border-zinc-500/30 hover:bg-zinc-900">
                        <span class="text-sm font-semibold text-zinc-200 group-hover:text-zinc-400 transition-colors">
                            <?= e($shopping->name) ?>
                        </span>
                        <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 duration-200"></i>
                    </a>
                    <?php endforeach; ?>
                </aside>

                <main class="lg:col-span-9">
                    <div
                        class="relative overflow-hidden  rounded border border-zinc-800 bg-zinc-900/20 p-8 min-h-[400px] flex flex-col items-center justify-center text-center">
                        <div
                            class="absolute top-0 right-0 -mt-20 -mr-20 w-64 h-64 bg-zinc-500/5 blur-[100px] rounded-full"></div>

                        <div class="relative">
                            <div
                                class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-zinc-900 border border-zinc-800 mb-6 shadow-xl">
                                <i data-lucide="layout-grid" class="w-8 h-8 text-zinc-500"></i>
                            </div>
                            <h2 class="text-2xl font-semibold text-zinc-100 mb-2">Explore a Categoria</h2>
                            <p class="text-zinc-400 max-w-xs mx-auto">
                                Selecione uma das subcategorias ao lado para visualizar os itens disponíveis no Shopping.
                            </p>
                        </div>
                    </div>
                </main>
            </div>
            <?php else: ?>
            <div
                class="flex flex-col items-center justify-center py-24 border border-zinc-800 bg-zinc-900/10 rounded-[2rem] text-center">
                <div class="relative mb-6">
                    <div class="absolute inset-0 bg-zinc-500/10 blur-2xl rounded-full"></div>
                    <div
                        class="relative flex items-center justify-center w-20 h-20 bg-zinc-900 border border-zinc-800 rounded-full">
                        <i data-lucide="shopping-bag" class="w-10 h-10 text-zinc-700"></i>
                    </div>
                </div>
                <h3 class="text-lg font-semibold text-zinc-300">Nenhuma categoria de shopping disponível</h3>
                <p class="text-zinc-500 text-sm mt-1 italic">Volte mais tarde para conferir as novidades.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
