<?= view('panels.admin._components.title', ['title' => 'Minha Loja']) ?>

<div class="flex items-center justify-between gap-4 py-4">
    <?= view('panels.admin._components.button-action', ['route' => 'admin.shoppings.categories', 'params' => ['shopping' => $category->category->id], 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>
    <div class="flex items-center justify-end gap-2">
        <?= view('panels.admin._components.button-action', ['route' => 'admin.shoppings.categories.items', 'params' => ['category' => $category->id], 'label' => 'Minha Loja', 'icon' => 'sword']) ?>
        <?= view('panels.admin._components.button-action', ['route' => 'admin.shoppings.items.all', 'params' => ['category' => $category->id], 'label' => 'Todos os Itens', 'icon' => 'swords']) ?>
    </div>

</div>

<?= view('panels.admin._components.alert-message') ?>
<div class="mt-3 space-y-2 max-fit">
    <?php foreach (validation_errors() as $error): ?><div class="p-2 flex items-center gap-2  rounded text-xs text-red-300 bg-red-500/20 mt-1">
            <i data-lucide="alert-triangle" class="size-4"></i>
            <?= e($error) ?>
        </div><?php endforeach; ?>
</div>

<div class="relative mt-4" x-data="deleteConfirm()">
    <form action="<?= e(to('admin.shoppings.categories.items', ['category' => $category->id])) ?>" method="GET"
        class="mb-4">
        <div class="flex items-center gap-3">
            <div class="relative">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 size-4 text-[#737373]"></i>
                <input type="text" name="search" value="<?= e(request()->search) ?>"
                    class="border border-[#333333]  rounded py-2 pl-10 pr-4 outline-none focus:ring-2 focus:ring-zinc-200 focus:border-[#3B82F6] transition-all text-sm w-80"
                    placeholder="Filtrar itens..." />
            </div>
            <div>
                <select name="section" id="section"
                    class="border border-[#333333]  rounded py-2 px-4 outline-none focus:ring-2 focus:ring-zinc-200 focus:border-[#3B82F6] transition-all text-sm">
                    <option value="">Todas as Categorias</option>
                    <?php foreach (config('webshop.categories_items') as $key => $value): ?>
                        <option value="<?= e($key) ?>" <?= e(request()->section == $key ? 'selected' : '') ?>><?= e($value) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <select name="order" id="order"
                    class="border border-[#333333]  rounded py-2 px-4 outline-none focus:ring-2 focus:ring-zinc-200 focus:border-[#3B82F6] transition-all text-sm">
                    <option value="desc" <?= e(request()->order == 'asc' ? 'selected' : '') ?>>Maior Preço</option>
                    <option value="asc" <?= e(request()->order == 'desc' ? 'selected' : '') ?>>Menor Preço</option>
                </select>
            </div>
            <button type="submit"
                class="bg-[#0A0A0A] border border-[#333333] hover:bg-[#171717] text-[#A1A1A1] font-bold py-2 px-6  rounded transition-all text-sm flex items-center gap-2">
                Buscar
            </button>
        </div>
    </form>

    <div class="grid lg:grid-cols-6 md:grid-cols-4 grid-cols-2 gap-4">
        <?php $_i = $items;

        if (count($_i ?? []) > 0): foreach ($items as $item): ?>
                <div
                    class="group relative border-[#222222] bg-[#0A0A0A] hover:border-[#333333] hover:shadow-none hover:shadow-none duration-300 border rounded-lg p-4 flex flex-col">
                    <form action="<?= e(to('admin.shoppings.items.delete', ['offer' => $item->id])) ?>" method="POST" class="m-0">
                        <?= csrf() ?> <?= method('DELETE') ?>
                        <button type="submit" @click="confirm($event)"
                            class="p-2 absolute group/btn z-20 top-3 right-3 bg-red-950/40 text-red-500 hover:bg-red-500 hover:text-white rounded transition-all border border-red-900/40 cursor-pointer">
                            <i data-lucide="trash-2" class="size-4"></i>

                            <span
                                class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block bg-red-600 text-[10px] text-white px-2 py-1 rounded shadow-none whitespace-nowrap z-50">Deletar</span>
                        </button>
                    </form>

                    <form action="<?= e(to('admin.shoppings.items.update', ['item' => $item->id])) ?>" method="POST"
                        class="m-0 flex flex-col h-full">
                        <?= csrf() ?> <?= method('PUT') ?>

                        <div class="flex flex-col items-center w-full flex-grow">
                            <div class="relative mb-4">
                                <div
                                    class="absolute inset-0 bg-[#333333] blur-2xl rounded-full opacity-0 group-hover:opacity-100 duration-500">
                                </div>
                                <img src="<?= e(item_image($item->proto->image)) ?>" alt="<?= e($item->proto->name) ?>"
                                    class="relative w-20 h-20 rounded-lg p-3 bg-[#111111] border border-[#222222] object-contain shadow-sm group-hover:scale-110 duration-300" />
                            </div>

                            <h3
                                class="text-[#FAFAFA] font-bold text-sm leading-tight mb-4 text-center min-h-[2.5rem] flex items-center">
                                <?= e($item->proto->name) ?>
                            </h3>

                            <div class="w-full space-y-1.5 mb-4">
                                <label class="text-[10px] uppercase font-bold text-[#737373] ml-1 tracking-wider">Preço Unitário</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[#737373] pointer-events-none">
                                        <i data-lucide="coins" class="size-4"></i>
                                    </span>
                                    <input type="number" name="price" placeholder="0" value="<?= e($item->price) ?>"
                                        class="w-full pl-9 pr-3 py-2 bg-[#0A0A0A] border border-[#333333]  rounded text-[#FAFAFA] text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-zinc-200 focus:border-[#3B82F6] duration-200" />
                                </div>
                            </div>

                            <div class="w-full h-px bg-[#111111] mb-4"></div>

                            <div
                                class="flex items-center justify-between w-full bg-[#111111] p-2.5  rounded border border-[#222222] mb-4">
                                <span class="text-[10px] font-bold text-[#A1A1A1] uppercase ml-1">No Shop</span>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" value="1" name="active" class="sr-only peer" <?= e($item->active ? 'checked' : '') ?>>
                                    <div class="w-9 h-5 bg-[#333333] rounded-full peer peer-checked:bg-emerald-500 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-[#FAFAFA] after:border-[#333333] after:border after:rounded-full after:h-4 after:w-4 after:transition-all relative transition-colors duration-200"></div>
                                </label>
                            </div>

                            <button type="submit"
                                class="w-full flex items-center justify-center gap-2 px-4 py-2.5  rounded bg-zinc-900 hover:bg-black text-white text-xs font-bold transition-all active:scale-95 shadow-lg shadow-zinc-200">
                                <i data-lucide="refresh-cw" class="size-3.5"></i>
                                Atualizar
                            </button>
                        </div>
                    </form>
                </div>
            <?php endforeach;
        else: ?>
            <div class="col-span-full text-center py-10 border-2 border-dashed border-[#222222]  rounded bg-[#111111]/50">
                <i data-lucide="package-x" class="size-10 text-zinc-300 mx-auto mb-4"></i>
                <p class="text-[#737373] font-medium italic">Nenhum item vinculado a esta categoria.</p>
            </div>
        <?php endif; ?>
    </div>

    <div x-show="open" class="fixed inset-0 z-[999] overflow-y-auto" style="display: none">
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-black/60 backdrop-blur-sm"></div>

        <div class="flex items-center justify-center min-h-screen p-4">
            <div x-show="open" x-transition.scale @click.away="open = false"
                class="bg-[#0A0A0A] border border-[#222222] w-full max-w-sm  rounded p-8 shadow-2xl relative text-center">
                <div class="flex flex-col items-center text-center">
                    <div class="size-14 rounded-lg bg-red-950/40 text-red-500 flex items-center justify-center mb-5 mx-auto border border-red-900/40 shadow-sm">
                        <i data-lucide="trash-2" class="size-6"></i>
                    </div>

                    <h3 class="text-[#FAFAFA] text-xl font-bold uppercase tracking-tight">Remover Item</h3>
                    <p class="text-[#A1A1A1] text-sm mt-3 leading-relaxed">Deseja realmente remover este item?</p>
                </div>

                <div class="grid grid-cols-2 gap-3 mt-5">
                    <button @click="open = false"
                        class="px-4 py-3 rounded-lg bg-[#111111] text-[#A1A1A1] text-sm font-bold hover:bg-[#333333] transition-all">
                        Cancelar
                    </button>
                    <button @click="formToSubmit.submit()"
                        class="px-4 py-3 rounded-lg bg-red-600 text-white text-sm font-bold hover:bg-red-700 shadow-lg shadow-red-200 transition-all">
                        Confirmar
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?= $items->links() ?>
</div>