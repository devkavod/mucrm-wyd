<?= view('panels.admin._components.title', ['title' => 'Todos os Itens']) ?>

<div class="flex items-center justify-between gap-4 py-4">
    <?= view('panels.admin._components.button-action', ['route' => 'admin.shoppings', 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>
    <?= view('panels.admin._components.button-action', ['route' => 'admin.shoppings.items.create', 'label' => 'Novo Item', 'icon' => 'plus']) ?>
</div>

<?= view('panels.admin._components.alert-message') ?>

<div class="mt-3 space-y-2 max-w-fit">
    <?php foreach (validation_errors() as $error): ?><div class="p-3 flex items-center gap-2  rounded text-xs text-red-300 bg-red-950/40 border border-red-900/40 mt-1">
            <i data-lucide="alert-triangle" class="size-4"></i>
            <?= e($error) ?>
        </div><?php endforeach; ?>
</div>

<div class="relative mt-6">
    <form action="<?= e(to('admin.shoppings.items')) ?>" class="mb-6">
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
                        <option value="<?= e($key) ?>" <?= e(request()->section == $key ? 'selected' : '') ?>><?= e($key) ?> - <?= e($value) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <input type="text" name="id_item" id="id_item" class="border border-[#333333]  rounded py-2 px-4 outline-none focus:ring-2 focus:ring-zinc-200 focus:border-[#3B82F6] transition-all text-sm" placeholder="ID do Item">
            </div>
            <button
                type="submit"
                class="bg-[#0A0A0A] border border-[#333333] hover:bg-[#171717] text-[#A1A1A1] font-bold py-2 px-6  rounded transition-all text-sm flex items-center gap-2">
                Buscar
            </button>
        </div>
    </form>

    <div class="grid md:grid-cols-4 grid-cols-2 gap-3">
        <?php $_i = $items;

        if (count($_i ?? []) > 0): foreach ($items as $item): ?>
                <div
                    class="group relative border-[#222222] bg-[#0A0A0A] hover:border-[#333333] hover:shadow-none hover:shadow-none duration-300 border rounded-lg p-4 flex flex-col">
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



                        <div class="w-full h-px bg-[#111111] mb-4"></div>

                        <div class="w-full space-y-3 mb-3">
                            <form action="<?= e(to('admin.shoppings.item.release_marketing', ['item' => $item->id])) ?>" method="post" class="flex flex-col items-center gap-1.5">
                                <?= method('PATCH') ?>
                                <?= csrf() ?>

                                <span class="text-xs font-medium <?= e(!$item->active_in_market ? 'text-red-500' : 'text-emerald-400') ?> tracking-tighter text-center">
                                    <?= e(!$item->active_in_market ? 'Este item não pode ser comercializado no mercado' : 'Item liberado para comercializar no mercado') ?>
                                </span>
                                <?php if ($item->active_in_market): ?>
                                    <button
                                        type="submit"
                                        class="relative inline-flex h-5 w-10 items-center rounded-full bg-emerald-500 transition-colors focus:outline-none">
                                        <span class="inline-block h-3 w-3 translate-x-6 transform rounded-full bg-[#0A0A0A] transition-transform"></span>
                                    </button>
                                <?php else: ?>
                                    <button
                                        type="submit"
                                        class="relative inline-flex h-5 w-10 items-center rounded-full bg-[#333333] transition-colors focus:outline-none">
                                        <span class="inline-block h-3 w-3 translate-x-1 transform rounded-full bg-[#0A0A0A] transition-transform"></span>
                                    </button>
                                <?php endif; ?>
                            </form>

                            <form action="<?= e(to('admin.shoppings.item.release_workshop', ['item' => $item->id])) ?>" method="post" class="flex flex-col items-center gap-1.5">
                                <?= method('PATCH') ?>
                                <?= csrf() ?>

                                <span class="text-xs font-medium <?= e(!$item->active_in_workshop ? 'text-red-500' : 'text-emerald-400') ?> tracking-tighter text-center">
                                    <?= e(!$item->active_in_workshop ? 'Este item não pode ser melhorado no Workshop' : 'Item liberado para o Workshop') ?>
                                </span>
                                <?php if ($item->active_in_workshop): ?>
                                    <button
                                        type="submit"
                                        class="relative inline-flex h-5 w-10 items-center rounded-full bg-emerald-500 transition-colors focus:outline-none">
                                        <span class="inline-block h-3 w-3 translate-x-6 transform rounded-full bg-[#0A0A0A] transition-transform"></span>
                                    </button>
                                <?php else: ?>
                                    <button
                                        type="submit"
                                        class="relative inline-flex h-5 w-10 items-center rounded-full bg-[#333333] transition-colors focus:outline-none">
                                        <span class="inline-block h-3 w-3 translate-x-1 transform rounded-full bg-[#0A0A0A] transition-transform"></span>
                                    </button>
                                <?php endif; ?>
                            </form>
                        </div>

                        <a href="<?= e(to('admin.shoppings.items.edit', ['item' => $item->id])) ?>"
                            class="w-full flex items-center justify-center gap-2 mt-2 px-4 py-2.5 text-center rounded-md bg-zinc-300 hover:bg-zinc-400 text-zinc-800 text-xs font-bold transition-all active:scale-95">
                            Editar
                        </a>
                    </div>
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