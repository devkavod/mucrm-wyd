<?= view('panels.admin._components.title', ['title' => 'Posts']) ?>

<div class="p-4 space-y-4">
    <?= view('panels.admin._components.button-action', ['route' => 'admin.posts', 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>
    <?= view('panels.admin._components.alert-message') ?>

    <form action="<?= e(to('admin.posts.update', ['post' => $post->id])) ?>" method="POST" enctype="multipart/form-data">
        <?= csrf() ?> <?= view('panels.admin._components.input', ['type' => 'text', 'label' => 'Título', 'model' => 'title',
            'placeholder'                                               => 'Título', 'value' => $post->title]) ?>
        <div class="grid md:grid-cols-3 grid-cols-1 gap-4">
            <div class="mb-5">
                <label for="category_id" class="block text-[#A1A1A1] text-xs font-medium tracking-wider mb-2">
                    Categoria
                </label>

                <select
                    name="category_id"
                    id="category_id"
                    autocomplete="off"
                    class="w-full bg-[#111111] border border-[#333333]  rounded py-2.5 px-4 transition-all duration-200 placeholder:text-[#A1A1A1] outline-none focus:outline-none text-sm focus:bg-zinc-150 focus:ring-1 focus:ring-zinc-200">
                    <option value="" disabled selected>Selecione a categoria</option>
                    <?php foreach ($categories as $category): ?>
                    <option value="<?= e($category->id) ?>" <?= e($category->
                        id == $post->category_id ? 'selected' : '') ?>> <?= e($category->name) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <span class="text-red-500 text-xs"><?= e(error('category_id')) ?></span>
            </div>
            <?= view('panels.admin._components.input', ['type' => 'file', 'label' => 'Thumbnail', 'model' => 'image',
                'placeholder'                                 => 'Thumbnail', 'value' => $post->image]) ?> 
            <?= view('panels.admin._components.input', [
                'label'       => 'Descrição',
                'model'       => 'description',
                'placeholder' => 'Descrição',
                'value'       => $post->description,
            ]) ?>
        </div>
        <div class="mb-5 grid md:grid-cols-2 grid-cols-1 gap-4">
            <?= view('panels.admin._components.select', [
                'label'       => 'Ativo',
                'model'       => 'active',
                'options'     => ['1' => 'Sim', '0' => 'Não'],
                'placeholder' => 'Selecione o status',
                'value'       => $post->active,
            ]) ?>
            <?= view('panels.admin._components.select', [
                'label'       => 'Ativar comentários',
                'model'       => 'active_comment',
                'options'     => ['1' => 'Sim', '0' => 'Não'],
                'placeholder' => 'Selecione o status',
                'value'       => $post->active_comment,
            ]) ?>
        </div>

        <input id="x" type="hidden" name="content" value="<?= e($post->content) ?>" />

        <div class="space-y-2 mb-5">
            <label class="text-xs font-bold text-[#A1A1A1] uppercase">Conteúdo do Post</label>
            <trix-editor input="x" class="custom-scrollbar"></trix-editor>
            <span class="text-red-500 text-xs"><?= e(error('content')) ?></span>
        </div>

        <div><?= view('panels.admin._components.button-submit', ['title' => 'Atualizar']) ?></div>
    </form>
</div>