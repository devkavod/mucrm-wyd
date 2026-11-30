<div class="bg-zinc-950 text-zinc-400">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => "Shopping {$category->name} / {$subCategory->name}"]) ?>
    </div>

    <div>
        <?php foreach (validation_errors() as $error): ?>
            <div class="p-2 mb-1 flex items-center gap-2 bg-red-100 text-red-700 rounded text-sm">
                <i data-lucide="x" class="w-4 h-4 cursor-pointer text-red-500"></i> <?= e($error) ?>
            </div>
        <?php endforeach; ?>
        <?= view('_components.web.alert-message') ?>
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

                <main class="lg:col-span-9 space-y-3">
                    <form method="GET" class="w-full grid grid-cols-1 sm:grid-cols-12 gap-2">
                        <div class="relative sm:col-span-6">
                            <input type="text" name="search" value="<?= e(request('search')) ?>"
                                placeholder="Buscar por nome do item..."
                                class="w-full py-2 pl-8 pr-3 text-xs bg-zinc-900/90 border border-zinc-900 rounded-md outline-none focus:border-blue-500 focus:bg-zinc-900 transition-colors text-white placeholder:text-zinc-500" />
                            <i data-lucide="search"
                                class="w-3.5 h-3.5 absolute left-2.5 top-1/2 -translate-y-1/2 text-zinc-500 pointer-events-none"></i>
                        </div>
                        <div class="sm:col-span-3">
                            <select name="order"
                                class="w-full py-2 px-3 text-xs bg-zinc-900/90 border border-zinc-900 rounded-md outline-none focus:border-blue-500 focus:bg-zinc-900 transition-colors text-zinc-300 cursor-pointer">
                                <option class="bg-zinc-950 text-white" value="">Ordenar por preço</option>
                                <option class="bg-zinc-950 text-white" value="price_asc" <?= e(request('order') == 'price_asc' ? 'selected' : '') ?>>Preço: Crescente</option>
                                <option class="bg-zinc-950 text-white" value="price_desc" <?= e(request('order') == 'price_desc' ? 'selected' : '') ?>>Preço: Decrescente</option>
                            </select>
                        </div>
                        <div class="sm:col-span-3 [&>button]:w-full [&>button]:h-full [&>button]:py-2">
                            <?= view('_components.web.button-submit', ['title' => 'Buscar']) ?>
                        </div>
                    </form>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <?php if (count($items ?? []) > 0): foreach ($items as $item): ?>
                                <div class="group rounded-md border border-zinc-900 bg-zinc-950 p-2.5 flex flex-col justify-between hover:border-zinc-800 transition-colors">
                                    <div class="relative w-full aspect-video rounded-md border border-zinc-900 bg-zinc-900/50 flex items-center justify-center p-3 mb-2.5 overflow-hidden">
                                        <img src="<?= e(item_image($item->proto->image)) ?>" alt="<?= e($item->proto->name) ?>"
                                            class="w-16 h-16 object-contain transition-transform group-hover:scale-105" />
                                    </div>

                                    <div class="space-y-2">
                                        <h3 class="text-white font-semibold text-xs truncate uppercase tracking-wider">
                                            <?= e($item->proto->name) ?>
                                        </h3>

                                        <div class="flex items-center justify-between px-2 py-1.5 rounded-md bg-zinc-900/90 border border-zinc-900">
                                            <span class="text-xs text-zinc-400 font-medium">Preço:</span>
                                            <div class="flex items-center gap-1">
                                                <span class="text-xs font-semibold text-white">
                                                    <?= e(number_format((float) $item->price, 0, ',', '.')) ?>
                                                </span>
                                                <span class="text-xs font-semibold text-blue-400 uppercase">
                                                    <?= e($coin['name']) ?>
                                                </span>
                                            </div>
                                        </div>

                                        <div>
                                            <?php if (auth_check()): ?>
                                                <a href="<?= e(to('shoppings.category.subcategory.show_item', ['category' => $category->slug, 'subcategory' => $subCategory->slug, 'item' => $item->id])) ?>"
                                                    class="flex items-center justify-center w-full py-1.5 gap-1.5 text-xs font-semibold uppercase tracking-wider text-white bg-blue-600 hover:bg-blue-500 rounded-md transition-colors">
                                                    <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
                                                    <span>Comprar</span>
                                                </a>
                                            <?php else: ?>
                                                <div class="group/tool relative flex items-center justify-center w-full py-1.5 gap-1.5 text-xs font-semibold uppercase tracking-wider text-zinc-500 bg-zinc-900 border border-zinc-900 rounded-md cursor-not-allowed">
                                                    <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                                                    <span>Bloqueado</span>

                                                    <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/tool:block bg-zinc-900 text-xs text-zinc-300 px-2 py-1 rounded-md border border-zinc-800 whitespace-nowrap z-30">
                                                        Faça login para comprar
                                                    </span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach;
                        else: ?>
                            <div class="col-span-full py-12 flex flex-col items-center justify-center rounded-md border border-dashed border-zinc-900 text-center space-y-1">
                                <i data-lucide="package-open" class="w-6 h-6 text-zinc-600 mb-1"></i>
                                <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">
                                    Nenhum item encontrado nesta subcategoria
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (method_exists($items, 'links')): ?>
                        <div class="pt-2">
                            <?= $items->links() ?>
                        </div>
                    <?php endif; ?>
                </main>
            </div>
        <?php else: ?>
            <div class="rounded-md border border-dashed border-zinc-900 bg-zinc-950 p-10 flex flex-col items-center justify-center text-center space-y-2">
                <div class="w-12 h-12 rounded-md border border-zinc-900 bg-zinc-900/50 flex items-center justify-center text-zinc-600 mb-1">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                </div>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Nenhum shopping disponível</h3>
                <p class="text-xs text-zinc-600">Selecione uma subcategoria para visualizar os itens disponíveis.</p>
            </div>
        <?php endif; ?>
    </div>
</div>