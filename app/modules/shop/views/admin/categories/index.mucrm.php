<?= view('panels.admin._components.title', ['title' => 'Categorias do Shop']) ?>

<div x-data="sortableComponents()" class="w-full">
    <div class="flex items-center justify-between gap-4 py-4">
        <div class="flex items-center gap-2">
            <?= view('panels.admin._components.button-action', ['route' => 'admin.shoppings', 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>
            
            <button 
                x-show="hasChanges" 
                @click="submitNewOrder()"
                type="button"
                class="flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5  rounded font-bold text-sm transition-all shadow-lg shadow-emerald-100"
                x-transition
                style="display: none;">
                <i data-lucide="save" class="size-4"></i>
                Salvar Ordem
            </button>
        </div>
        
        <?= view('panels.admin._components.button-action', ['route' => 'admin.shoppings.categories.create', 'params' => ['shopping' => $shopping->id], 'label' => 'adicionar', 'icon' => 'plus']) ?>
    </div>

    <?= view('panels.admin._components.alert-message') ?>

    <div x-data="deleteConfirm()" class="relative mt-6">
        <div x-init="initSortable($el)" class="grid lg:grid-cols-4 md:grid-cols-2 grid-cols-1 gap-3">
            <?php $_i = $categories;

if (count($_i ?? []) > 0): foreach ($categories as $category): ?>
            <div
                data-id="<?= e($category->id) ?>"
                class="group relative border-[#222222] bg-[#0A0A0A] hover:border-[#333333] hover:shadow-none hover:shadow-none duration-300 border rounded-lg p-4 flex flex-col justify-between cursor-move select-none">
                <div class="mb-4">
                    <div class="flex justify-between items-start">
                        <div class="flex flex-col">
                            <h3 class="text-[#FAFAFA] font-bold text-base leading-tight mb-1"><?= e($category->name) ?></h3>

                            <?php if ($category->active): ?>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-400">ativo</span>
                            <?php else: ?>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#737373]">inativo</span>
                            <?php endif; ?>

                            <form
                                action="<?= e(to('admin.shoppings.categories.toggle_active', ['shopping' => $shopping->id, 'category' => $category->id])) ?>"
                                method="POST"
                                class="mt-3 m-0">
                                <?= csrf() ?> <?= method('PUT') ?>
                                <button
                                    type="submit"
                                    class="relative inline-flex h-5 w-9 items-center rounded-full transition-colors focus:outline-none <?= e($category->active ? 'bg-emerald-500' : 'bg-[#333333]') ?>">
                                    <span class="inline-block h-3 w-3 transform rounded-full bg-[#0A0A0A] transition-transform <?= e($category->active ? 'translate-x-5' : 'translate-x-1') ?>"></span>
                                </button>
                            </form>
                        </div>

                        <div class="flex items-center space-x-1">
                            <div class="p-2 text-zinc-300 group-hover:text-[#737373] cursor-move transition-colors">
                                <i data-lucide="grip-vertical" class="size-4"></i>
                            </div>

                            <a
                                href="<?= e(to('admin.shoppings.categories.edit', ['shopping' => $shopping->id, 'category' => $category->id])) ?>"
                                class="p-2 group/btn relative bg-[#111111] text-[#A1A1A1] hover:bg-[#FAFAFA] hover:text-[#000000] rounded transition-all border border-[#222222]">
                                <i data-lucide="pencil" class="size-3.5"></i>
                                <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block bg-zinc-900 text-[10px] text-white px-2 py-1 rounded shadow-none z-50">Editar</span>
                            </a>

                            <a
                                href="<?= e(to('admin.shoppings.categories.items', ['category' => $category->id])) ?>"
                                class="p-2 group/btn relative bg-[#111111] text-[#A1A1A1] hover:bg-[#FAFAFA] hover:text-[#000000] rounded transition-all border border-[#222222]">
                                <i data-lucide="swords" class="size-3.5"></i>
                                <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block bg-zinc-900 text-[10px] text-white px-2 py-1 rounded shadow-none z-50">Itens</span>
                            </a>

                            <form
                                action="<?= e(to('admin.shoppings.categories.delete', ['shopping' => $shopping->id, 'category' => $category->id])) ?>"
                                method="POST"
                                class="m-0">
                                <?= csrf() ?> <?= method('DELETE') ?>
                                <button
                                    type="submit"
                                    @click="confirm($event)"
                                    class="p-2 group/btn relative bg-red-950/40 text-red-500 hover:bg-red-500 hover:text-white rounded transition-all border border-red-900/40">
                                    <i data-lucide="trash-2" class="size-3.5"></i>
                                    <span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block bg-red-600 text-[10px] text-white px-2 py-1 rounded shadow-none z-50">Deletar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="space-y-3 pt-4 border-t border-[#222222]">
                    <div class="flex justify-between items-center bg-[#111111] px-3 py-2  rounded border border-[#222222]">
                        <span class="text-[10px] font-bold text-[#737373] uppercase tracking-tight">Total de Itens</span>
                        <span class="text-xs font-bold text-[#FAFAFA]"><?= e($category->items_count) ?></span>
                    </div>

                    <div class="grid grid-cols-1 gap-1 text-[10px] font-medium text-[#A1A1A1] leading-relaxed">
                        <div class="flex justify-between border-b border-zinc-50 pb-1">
                            <span>Level / Luck / Skill</span>
                            <span class="text-[#FAFAFA] font-bold"><?= e($category->level) ?> / <?= e($category->luck ? 'Sim' : 'Não') ?> / <?= e($category->skill ? 'Sim' : 'Não') ?></span>
                        </div>
                        <div class="flex justify-between border-b border-zinc-50 pb-1">
                            <span>Excelente (Qtd / Taxa)</span>
                            <span class="text-[#FAFAFA] font-bold"><?= e($category->excellent_count) ?> / <?= e($category->tax_excellent) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Taxas (L / S / Lv)</span>
                            <span class="text-[#FAFAFA] font-bold"><?= e($category->tax_luck) ?> / <?= e($category->tax_skill) ?> / <?= e($category->tax_level) ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach;
else: ?>
            <div class="col-span-full text-center py-10 border-2 border-dashed border-[#222222]  rounded bg-[#111111]/50">
                <i data-lucide="layout-grid" class="size-10 text-zinc-300 mx-auto mb-4"></i>
                <p class="text-[#737373] font-medium italic">Nenhuma categoria encontrada.</p>
            </div>
            <?php endif; ?>
        </div>
        
        <div x-show="open" class="fixed inset-0 z-[999] overflow-y-auto" style="display: none">
            <div x-show="open" x-transition.opacity class="fixed inset-0 bg-zinc-900/40 backdrop-blur-sm"></div>
            <div class="flex items-center justify-center min-h-screen p-4">
                <div x-show="open" x-transition.scale @click.away="cancel()" class="bg-[#0A0A0A] border border-[#222222] w-full max-w-sm  rounded p-8 shadow-2xl relative text-center">
                    <div class="size-14 rounded-lg bg-red-950/40 text-red-500 flex items-center justify-center mb-5 mx-auto border border-red-900/40 shadow-sm">
                        <i data-lucide="alert-triangle" class="size-7"></i>
                    </div>
                    <h3 class="text-[#FAFAFA] text-xl font-bold uppercase tracking-tight">Remover Categoria</h3>
                    <p class="text-[#A1A1A1] text-sm mt-3 leading-relaxed">
                        Deseja realmente apagar esta categoria? Itens vinculados a ela não serão removidos.<br />
                        <span class="text-red-500 font-bold text-[10px] uppercase">Aviso:</span> Isso pode afetar os itens vinculados a ela.
                    </p>
                    <div class="grid grid-cols-2 gap-3 mt-5">
                        <button type="button" @click="cancel()" class="px-4 py-3 rounded-lg bg-[#111111] text-[#A1A1A1] text-sm font-bold hover:bg-[#333333] transition-all">
                            Cancelar
                        </button>
                        <button type="button" @click="submit()" class="px-4 py-3 rounded-lg bg-red-600 text-white text-sm font-bold hover:bg-red-700 shadow-lg shadow-red-200 transition-all">
                            Confirmar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form 
    id="hidden-reorder-form" 
    action="<?= e(to('admin.shoppings.categories.reorder', ['shopping' => $shopping->id])) ?>" 
    method="POST" 
    style="display: none;">
    <?= csrf() ?>
    <div id="hidden-inputs-container"></div>
</form>