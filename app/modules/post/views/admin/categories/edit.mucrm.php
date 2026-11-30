<?= view('panels.admin._components.title', ['title' => 'Categorias']) ?>

<div class="p-4 space-y-4">
    <a
        href="<?= e(to('admin.posts')) ?>?tab=categories"
        class="flex capitalize size-max items-center gap-2 px-5 py-2.5  rounded text-white bg-zinc-800 hover:bg-zinc-950 text-sm font-medium duration-200">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        <span>Voltar</span>
    </a>
    <?= view('panels.admin._components.alert-message') ?>

    <form action="<?= e(to('admin.categories.update', ['category' => $category->id])) ?>" method="POST">
        <?= csrf() ?> <?= view('panels.admin._components.input', ['label' => 'Nome', 'model' => 'name', 'placeholder' => 'Nome', 'value' => $category->name]) ?>

        <div class="flex space-x-4">
            <div
                class="mb-4 flex-1"
                x-data="{ color: '', initColor(val) { return val ? '#' + val.replace('#', '') : '#000000'; } }"
                x-init="color = initColor('<?= e(old('color_tag', $category->color_tag)) ?>')">
                <label for="color_tag" class="block text-[#A1A1A1] text-xs font-medium tracking-wider mb-2">Cor da Categoria</label>

                <div class="flex items-center space-x-2">
                    <div class="relative w-10 h-10 overflow-hidden border border-[#333333]  rounded shadow-sm">
                        <input
                            type="color"
                            id="color_picker"
                            x-model="color"
                            class="absolute -top-2 -left-2 w-16 h-16 cursor-pointer border-none bg-transparent"
                        />
                    </div>

                    <div class="relative flex-1">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-[#A1A1A1] text-sm">#</span>
                        <input
                            type="text"
                            name="color_tag"
                            id="color_tag"
                            x-model="color.replace('#', '')"
                            @input="color = '#' + $event.target.value.replace('#', '')"
                            class="block w-full pl-7 pr-3 py-2 border border-[#333333]  rounded shadow-sm focus:ring-zinc-500 focus:border-zinc-500 text-sm uppercase font-mono text-[#A1A1A1]"
                            placeholder="000000"
                            maxlength="6"
                        />
                    </div>
                </div>

                <span class="text-[10px] text-red-500 mt-1 font-medium italic"> <?= e(error('color_tag')) ?> </span>
            </div>
        </div>

        <?= view('panels.admin._components.select', ['label' => 'Ativo', 'model' => 'active', 'options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecione o status', 'value' => $category->active]) ?>

        <div><?= view('panels.admin._components.button-submit', ['title' => 'Atualizar']) ?></div>
    </form>
</div>
