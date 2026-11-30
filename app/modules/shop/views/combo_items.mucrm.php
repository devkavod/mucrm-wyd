<div class="bg-zinc-950 text-zinc-400"
    x-data="{ 
        modalOpen: false, 
        detailsModalOpen: false,
        itemName: '', 
        buyUrl: '',
        selectedItem: { name: '', luck: '', skill: '', aditional: '', level: '', ancient: '', socket_1: '', subitems: [] },
        openModal(name, url) {
            this.itemName = name;
            this.buyUrl = url;
            this.modalOpen = true;
        },
        openDetails(name, luck, skill, aditional, level, ancient, itemsJson) {
            this.selectedItem = {
                name: name,
                luck: luck,
                skill: skill,
                itional: aditional,
                level: level,
                ancient: ancient,
                subitems: itemsJson
            };
            this.detailsModalOpen = true;
        }
     }">

    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => "Shopping {$category->name} / {$subCategory->name}"]) ?>
    </div>

    <div class="p-4">
        <?php foreach (validation_errors() as $error): ?><div class="p-2 mb-1 flex items-center gap-2 bg-red-100 text-red-700 rounded text-sm">
                <i data-lucide="x" class="w-4 h-4 cursor-pointer text-red-500"></i> <?= e($error) ?>
            </div><?php endforeach; ?>
        <?= view('_components.web.alert-message') ?>
    </div>

    <div class="max-w-7xl mx-auto p-4">
        <div class="w-full">
            <?php if ($category && $category->sub_categories): ?>
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    <aside class="lg:col-span-3 flex flex-col gap-3">
                        <h3 class="text-xs font-bold uppercase tracking-widest text-zinc-500 px-2 mb-2">Subcategorias</h3>
                        <?php foreach ($category->sub_categories as $shopping): ?>
                            <a href="<?= e(to('shoppings.combo.category.subcategory', ['category' => $category->slug, 'subcategory' => $shopping->slug])) ?>"
                                class="group flex px-3 py-2.5 items-center gap-2  rounded border border-zinc-800 bg-zinc-900/30 transition-all duration-300 hover:border-zinc-500/30 hover:bg-zinc-900">
                                <span class="text-sm font-semibold text-zinc-200 group-hover:text-zinc-400 transition-colors">
                                    <?= e($shopping->name) ?>
                                </span>
                                <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 duration-200"></i>
                            </a>
                        <?php endforeach; ?>
                    </aside>

                    <main class="lg:col-span-9">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <form method="GET" class="col-span-full flex items-center gap-4">
                                <div class="relative flex-1">
                                    <input type="text" name="search" value="<?= e(request('search')) ?>"
                                        placeholder="Buscar por nome do item..."
                                        class="w-full py-2.5 pl-10 pr-4 text-sm bg-zinc-900/30 border border-zinc-800  rounded focus:outline-none focus:ring-2 focus:ring-zinc-500/50 transition-colors" />
                                    <i data-lucide="search"
                                        class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-zinc-500"></i>
                                </div>
                                <div>
                                    <select name="order" class="w-full py-2.5 text-sm bg-zinc-900/30 border border-zinc-800  rounded focus:outline-none focus:ring-2 focus:ring-zinc-500/50 transition-colors">
                                        <option class="bg-zinc-950" value="">Ordenar por preço</option>
                                        <option class="bg-zinc-950" value="price_asc" <?= e(request('order') == 'price_asc' ? 'selected' : '') ?>>Preço: Crescente</option>
                                        <option class="bg-zinc-950" value="price_desc" <?= e(request('order') == 'price_desc' ? 'selected' : '') ?>>Preço: Decrescente</option>
                                    </select>
                                </div>
                                <div><?= view('_components.web.button-submit', ['title' => 'Buscar']) ?></div>
                            </form>

                            <?php if (count($items ?? []) > 0): foreach ($items as $item): ?>

                                    <?php
                                    $subItemsFormatted = array_values(array_map(function ($i) {
                                        $i = (object) $i;
                                        return [
                                            'name' => $i->proto->name,
                                            'image' => item_image($i->proto->image),
                                            'quantity' => $i->quantity,
                                            'excellent' => $i->excellent,
                                            'stats' => []
                                        ];
                                    }, (array) $item->items));
                                    ?>

                                    <div class="group relative flex flex-col bg-zinc-900/40 border border-zinc-800 rounded transition-all duration-300 hover:border-zinc-500/50 hover:bg-zinc-900">
                                        <div class="relative aspect-square flex items-center justify-center p-1 bg-zinc-950/50">
                                            <div class="absolute inset-0 bg-gradient-to-t from-zinc-900 to-transparent opacity-50"></div>
                                            <img src="<?= e(src('platform/combo/' . $item->image)) ?>" alt="<?= e($item->name) ?>"
                                                class="relative z-10 w-24 max-h-full max-w-full object-contain" />

                                            <?php if ($item->ancient_opt > 0): ?>
                                                <div class="absolute top-2 left-2 px-1.5 py-0.5 bg-blue-950/80 border border-blue-700/50 rounded text-[9px] uppercase font-bold text-blue-400 tracking-wider z-20">
                                                    Ancient
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                        <div class="p-5 flex flex-col flex-grow border-t border-zinc-800/50">
                                            <h3 class="text-sm font-bold text-zinc-100 mb-1 truncate uppercase tracking-tight">
                                                <?= e($item->name) ?>
                                            </h3>

                                            <div class="flex items-center justify-between gap-1.5 mb-4">
                                                <span class="text-xs font-medium text-zinc-500">Preço:</span>
                                                <span class="text-sm font-bold text-zinc-200">
                                                    <?= e($item->price) ?>
                                                    <span class="text-[10px] text-zinc-500"><?= e($coin['name']) ?></span>
                                                </span>
                                            </div>

                                            <div class="mt-auto flex flex-col gap-2">
                                                <!-- Botão Detalhes acima -->
                                                <button type="button"
                                                    @click="openDetails('<?= e($item->name) ?>', '<?= e($item->luck) ?>', '<?= e($item->skill) ?>', '<?= e($item->aditional) ?>', '<?= e($item->level) ?>', '<?= e($item->ancient_opt) ?>', <?= e(json_encode($subItemsFormatted)) ?>)"
                                                    class="flex items-center justify-center w-full py-2 gap-2 text-xs font-semibold text-zinc-400 bg-zinc-800/50 border border-zinc-800  rounded transition-all duration-300 hover:bg-zinc-800 hover:text-zinc-200">
                                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                                    Ver Conteúdo
                                                </button>

                                                <?php if (auth_check()): ?>
                                                    <button type="button"
                                                        @click="openModal('<?= e($item->name) ?>', '<?= e(to('combo.buy.item', ['category' => $category->slug, 'subcategory' => $subCategory->slug, 'item' => $item->id])) ?>')"
                                                        class="flex items-center justify-center w-full py-2.5 gap-2 text-xs font-bold uppercase tracking-widest text-zinc-900 bg-zinc-200  rounded transition-all duration-300 hover:bg-white">
                                                        <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                                                        Comprar
                                                    </button>
                                                <?php else: ?>
                                                    <p class="group/tool relative flex flex-col items-center justify-center w-full py-2.5 text-xs font-bold uppercase tracking-widest text-zinc-600 bg-zinc-800  rounded cursor-not-allowed m-0">
                                                        <span class="flex items-center gap-2"><i data-lucide="lock" class="w-4 h-4"></i> Bloqueado</span>

                                                        <span class="absolute bottom-full mb-3 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/tool:block bg-red-950 text-[10px] text-red-300 px-3 py-1.5 rounded border border-red-800 shadow-2xl whitespace-nowrap z-50">
                                                            Você precisa estar logado
                                                        </span>
                                                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1 pointer-events-none hidden group-hover/tool:block border-8 border-transparent border-t-zinc-800 z-50"></span>
                                                    </p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach;
                            else: ?>
                                <div class="col-span-full flex flex-col items-center justify-center py-20 border-2 border-dashed border-zinc-800  rounded">
                                    <i data-lucide="package-open" class="w-12 h-12 text-zinc-700 mb-4"></i>
                                    <p class="text-zinc-500 font-medium italic text-center">
                                        Nenhum item encontrado nesta subcategoria.
                                    </p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?= $items->links() ?>
                    </main>
                </div>
            <?php else: ?>
                <div class="flex flex-col items-center justify-center py-24 border border-zinc-800 bg-zinc-900/10 rounded-[2rem] text-center">
                    <div class="relative mb-6">
                        <div class="absolute inset-0 bg-zinc-500/10 blur-2xl rounded-full"></div>
                        <div class="relative flex items-center justify-center w-20 h-20 bg-zinc-900 border border-zinc-800 rounded-full">
                            <i data-lucide="shopping-bag" class="w-10 h-10 text-zinc-700"></i>
                        </div>
                    </div>
                    <h3 class="text-lg font-semibold text-zinc-300">Nenhum shopping disponível</h3>
                    <p class="text-zinc-500 text-sm mt-1 italic">Volte mais tarde para conferir as novidades.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div x-show="detailsModalOpen"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        style="display: none;"
        x-cloak>

        <div class="absolute inset-0 bg-zinc-950/80 backdrop-blur-sm" @click="detailsModalOpen = false"></div>

        <div class="relative w-full max-w-2xl bg-zinc-900 border border-zinc-800 rounded-2xl shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">

            <div class="flex justify-between items-start border-b border-zinc-800 p-6">
                <div>
                    <span class="text-[10px] text-zinc-500 uppercase font-bold tracking-widest">Conteúdo do Combo</span>
                    <h3 class="font-bold text-base text-white uppercase mt-0.5" x-text="selectedItem.name"></h3>
                </div>
                <button @click="detailsModalOpen = false" class="text-zinc-500 hover:text-white transition-colors text-sm">✕</button>
            </div>

            <div class="overflow-y-auto p-6 space-y-5 flex-grow">

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="bg-zinc-950/60 p-2.5 text-center  rounded border border-zinc-800/80">
                        <span class="block text-[10px] text-zinc-500 uppercase font-semibold">Level</span>
                        <span class="text-xs font-bold text-zinc-200" x-text="'+' + selectedItem.level"></span>
                    </div>
                    <div class="bg-zinc-950/60 p-2.5 text-center  rounded border border-zinc-800/80">
                        <span class="block text-[10px] text-zinc-500 uppercase font-semibold">Luck</span>
                        <span class="text-xs font-bold" :class="selectedItem.luck == '1' ? 'text-green-400' : 'text-zinc-600'" x-text="selectedItem.luck == '1' ? 'Sim' : 'Não'"></span>
                    </div>
                    <div class="bg-zinc-950/60 p-2.5 text-center  rounded border border-zinc-800/80">
                        <span class="block text-[10px] text-zinc-500 uppercase font-semibold">Skill</span>
                        <span class="text-xs font-bold" :class="selectedItem.skill == '1' ? 'text-green-400' : 'text-zinc-600'" x-text="selectedItem.skill == '1' ? 'Sim' : 'Não'"></span>
                    </div>
                    <div class="bg-zinc-950/60 p-2.5 text-center  rounded border border-zinc-800/80">
                        <span class="block text-[10px] text-zinc-500 uppercase font-semibold">Adicional</span>
                        <span class="text-xs font-bold text-yellow-500" x-text="'+' + (selectedItem.itional || '0')"></span>
                    </div>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-zinc-400 mb-3">Itens Inclusos:</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <template x-for="(subitem, index) in selectedItem.subitems" :key="index">
                            <div class="flex items-center justify-between gap-3 p-2.5 bg-zinc-950/40 border border-zinc-800  rounded hover:border-zinc-700 transition-all">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-12 h-12 p-1 bg-zinc-900 border border-zinc-800 rounded flex items-center justify-center flex-shrink-0">
                                        <img :src="subitem.image" :title="subitem.name" class="max-h-full max-w-full object-contain" />
                                    </div>
                                    <div class="min-w-0">
                                        <span class="text-xs font-semibold text-zinc-200 block truncate" x-text="subitem.name"></span>
                                        <span x-show="subitem.excellent == '1'" class="text-[9px] text-green-400 font-bold uppercase tracking-wider block mt-0.5">Excelente</span>
                                        <template x-for="(stat, statIndex) in subitem.stats" :key="statIndex">
                                            <span class="text-[10px] text-blue-300 block mt-0.5" x-text="stat"></span>
                                        </template>
                                    </div>
                                </div>
                                <div class="px-2 py-1 bg-zinc-800 text-zinc-300 rounded text-[10px] font-bold whitespace-nowrap flex-shrink-0">
                                    Qtd: <span x-text="subitem.quantity"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <div class="p-4 bg-zinc-950/40 border-t border-zinc-800 flex justify-end">
                <button type="button" @click="detailsModalOpen = false"
                    class="px-5 py-2 font-bold text-xs tracking-wider uppercase bg-zinc-800 hover:bg-zinc-700 text-zinc-200  rounded transition-colors border border-zinc-700">
                    Fechar Janela
                </button>
            </div>
        </div>
    </div>

    <?php if (auth_check()): ?>
        <div x-show="modalOpen"
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            style="display: none;">

            <div class="absolute inset-0 bg-zinc-950/80 backdrop-blur-sm" @click="modalOpen = false"></div>

            <div class="relative w-full max-w-md bg-zinc-900 border border-zinc-800 p-6 rounded-2xl shadow-2xl"
                @click.away="modalOpen = false">
                <h3 class="text-base font-bold text-zinc-200 uppercase tracking-wider mb-2">Confirmar Compra</h3>
                <p class="text-sm text-zinc-400 mb-6">
                    Você está prestes a adquirir o pacote de item: <br>
                    <span x-text="itemName" class="font-bold text-white uppercase text-xs tracking-wide block mt-1"></span>
                </p>

                <form :action="buyUrl" method="POST" class="flex items-center justify-end gap-3 m-0">
                    <?= csrf() ?>
                    <button type="button" @click="modalOpen = false"
                        class="px-4 py-2 text-xs font-bold uppercase tracking-widest text-zinc-400 border border-zinc-800  rounded transition-all duration-300 hover:bg-zinc-800 hover:text-zinc-200">
                        Cancelar
                    </button>
                    <button type="submit"
                        class="px-5 py-2 text-xs font-bold uppercase tracking-widest text-zinc-900 bg-zinc-200  rounded transition-all duration-300 hover:bg-white">
                        Confirmar
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>