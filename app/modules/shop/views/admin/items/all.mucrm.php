<?= view('panels.admin._components.title', ['title' => 'Todos os Itens']) ?>

<div class="flex items-center justify-between gap-4 py-4">
    <?= view('panels.admin._components.button-action', ['route' => 'admin.shoppings.categories', 'params' => ['shopping' => $category->category->id], 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>
    <div class="flex items-center justify-end gap-2">
        <?= view('panels.admin._components.button-action', ['route' => 'admin.shoppings.categories.items', 'params' => ['category' => $category->id], 'label' => 'Minha Loja', 'icon' => 'sword']) ?> <?= view('panels.admin._components.button-action', ['route' => 'admin.shoppings.items.all', 'params' => ['category' => $category->id], 'label' => 'Todos os Itens', 'icon' => 'swords']) ?>
    </div>

</div>

<?= view('panels.admin._components.alert-message') ?>

<div class="mt-3 space-y-2 max-w-fit">
    <?php foreach (validation_errors() as $error): ?><div class="p-3 flex items-center gap-2  rounded text-xs text-red-300 bg-red-950/40 border border-red-900/40 mt-1">
            <i data-lucide="alert-triangle" class="size-4"></i>
            <?= e($error) ?>
        </div><?php endforeach; ?>
</div>

<div class="relative mt-6">
    <form action="<?= e(to('admin.shoppings.items.all', ['category' => $category->id])) ?>" class="mb-6">
        <div class="flex items-center gap-3">
            <div class="relative">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 size-4 text-[#737373]"></i>
                <input
                    type="text"
                    name="search"
                    value="<?= e(request()->search) ?>"
                    class="border border-[#333333]  rounded py-2 pl-10 pr-4 outline-none focus:ring-2 focus:ring-zinc-200 focus:border-[#3B82F6] transition-all text-sm w-80"
                    placeholder="Filtrar itens..." />
            </div>
            <div>
                <select name="section" id="section" class="border border-[#333333]  rounded py-2 px-4 outline-none focus:ring-2 focus:ring-zinc-200 focus:border-[#3B82F6] transition-all text-sm">
                    <option value="">Todas as Categorias</option>
                    <?php foreach (config('webshop.categories_items') as $key => $value): ?>
                        <option value="<?= e($key) ?>" <?= e(request()->section == $key ? 'selected' : '') ?>><?= e($value) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button
                type="submit"
                class="bg-[#0A0A0A] border border-[#333333] hover:bg-[#171717] text-[#A1A1A1] font-bold py-2 px-6  rounded transition-all text-sm flex items-center gap-2">
                Buscar
            </button>
        </div>
    </form>

    <div class="grid lg:grid-cols-6 md:grid-cols-4 grid-cols-2 gap-3">
        <?php $_i = $items;

        if (count($_i ?? []) > 0): foreach ($items as $item): ?>
                <div
                    class="group relative border-[#222222] bg-[#0A0A0A] hover:border-[#333333] hover:shadow-none hover:shadow-none duration-300 border rounded-lg p-4 flex flex-col">
                    <form
                        action="<?= e(to('admin.shoppings.categories.items.add', ['category' => $category->id, 'item' => $item->id])) ?>"
                        method="POST"
                        class="m-0 flex flex-col h-full">
                        <?= csrf() ?>
                        <input type="hidden" name="item_id" value="<?= e($item->id) ?>" />

                        <div class="flex flex-col items-center w-full flex-grow">
                            <div class="relative mb-4">
                                <div
                                    class="absolute inset-0 bg-[#333333] blur-2xl rounded-full opacity-0 group-hover:opacity-100 duration-500"></div>
                                <img
                                    src="<?= e(item_image($item->image)) ?>"
                                    alt="<?= e($item->name) ?>"
                                    class="relative w-20 h-20 rounded-lg p-3 bg-[#111111] border border-[#222222] object-contain shadow-sm group-hover:scale-110 duration-300" />
                            </div>

                            <h3
                                class="text-[#FAFAFA] font-bold text-sm leading-tight mb-4 text-center min-h-[2.5rem] flex items-center">
                                <?= e($item->name) ?>
                            </h3>

                            <div class="w-full space-y-1.5 mb-4">
                                <label class="text-[10px] uppercase font-bold text-[#737373] ml-1 tracking-wider">Definir Preço</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[#737373]">
                                        <i data-lucide="coins" class="size-4"></i>
                                    </span>
                                    <input
                                        type="number"
                                        name="price"
                                        placeholder="0"
                                        required
                                        class="w-full pl-9 pr-3 py-2 bg-[#0A0A0A] border border-[#333333]  rounded text-[#FAFAFA] text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-zinc-200 focus:border-[#3B82F6] duration-200" />
                                </div>
                            </div>

                            <div class="w-full h-px bg-[#111111] mb-4"></div>

                            <div
                                class="flex items-center justify-between w-full bg-[#111111] p-2.5  rounded border border-[#222222] mb-4">
                                <span class="text-[10px] font-bold text-[#A1A1A1] uppercase ml-1">Ativo no Shop?</span>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" value="1" name="active" class="sr-only peer" />
                                    <div class="w-9 h-5 bg-[#333333] rounded-full peer peer-checked:bg-emerald-500 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-[#FAFAFA] after:border-[#333333] after:border after:rounded-full after:h-4 after:w-4 after:transition-all relative transition-colors duration-200"></div>
                                </label>
                            </div>

                            <button
                                type="submit"
                                class="w-full flex items-center justify-center gap-2 px-4 py-2.5  rounded bg-zinc-900 hover:bg-black text-white text-xs font-bold transition-all active:scale-95 shadow-lg shadow-zinc-200">
                                <i data-lucide="plus" class="size-3.5"></i>
                                Adicionar Item
                            </button>
                        </div>
                    </form>
                </div>
            <?php endforeach;
        else: ?>
            <div class="col-span-full text-center py-10 border-2 border-dashed border-[#222222]  rounded bg-[#111111]/50">
                <i data-lucide="package-search" class="size-10 text-zinc-300 mx-auto mb-4"></i>
                <p class="text-[#737373] font-medium italic">Nenhum item disponível.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-5"><?= $items->links() ?></div>
</div>