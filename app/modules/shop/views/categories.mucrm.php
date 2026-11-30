<div class="bg-zinc-950 text-zinc-400">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => "Shopping {$category->name}"]) ?>
    </div>

    <div class="w-full p-4 font-sans select-none">
        <?php if ($category && $category->sub_categories): ?>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-3">
                <aside class="lg:col-span-3 flex flex-col gap-1.5">
                    <div class="px-1 py-1 flex items-center justify-between">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Subcategorias</h3>
                    </div>

                    <div class="flex flex-col gap-1">
                        <?php foreach ($category->sub_categories as $shopping): ?>
                            <a href="<?= e(to('shoppings.category.subcategory', ['category' => $category->slug, 'subcategory' => $shopping->slug])) ?>"
                                class="group flex items-center justify-between px-3 py-2 rounded-md border border-zinc-900 bg-zinc-950 hover:bg-zinc-900/90 hover:border-zinc-800 transition-colors">
                                <span class="text-xs font-medium text-zinc-300 group-hover:text-white transition-colors truncate">
                                    <?= e($shopping->name) ?>
                                </span>
                                <span class="text-zinc-600 group-hover:text-blue-400 group-hover:translate-x-0.5 transition-transform text-xs font-semibold">&rsaquo;</span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </aside>

                <main class="lg:col-span-9">
                    <div class="rounded-md border border-zinc-900 bg-zinc-950 overflow-hidden">
                        <div class="px-3.5 py-2.5 border-b border-zinc-800 bg-zinc-900/40 flex items-center justify-between">
                            <h2 class="text-white font-semibold text-xs uppercase tracking-wider">Shopping</h2>
                            <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">Catálogo</span>
                        </div>

                        <div class="p-8 min-h-[360px] flex flex-col items-center justify-center text-center space-y-2">
                            <div class="w-12 h-12 rounded-md border border-zinc-800 bg-zinc-900/90 flex items-center justify-center text-blue-400 mb-1">
                                <i data-lucide="layout-grid" class="w-5 h-5"></i>
                            </div>
                            <h3 class="text-white font-semibold text-xs uppercase tracking-wider">Nenhum shopping selecionado</h3>
                            <p class="text-xs text-zinc-500 max-w-sm">
                                Selecione uma das subcategorias no menu ao lado para listar os itens disponíveis para compra.
                            </p>
                        </div>
                    </div>
                </main>
            </div>
        <?php else: ?>
            <div class="rounded-md border border-dashed border-zinc-900 bg-zinc-950 p-10 flex flex-col items-center justify-center text-center space-y-2">
                <div class="w-12 h-12 rounded-md border border-zinc-900 bg-zinc-900/50 flex items-center justify-center text-zinc-600 mb-1">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                </div>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Nenhuma categoria de shopping disponível</h3>
                <p class="text-xs text-zinc-600">Volte mais tarde para conferir as novidades no catálogo.</p>
            </div>
        <?php endif; ?>
    </div>
</div>