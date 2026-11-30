<?php $isEdit = (bool) $category; ?>
<?= view('panels.admin._components.title', ['title' => $isEdit ? 'Editar categoria' : 'Nova categoria']) ?>

<div class="mt-5 max-w-2xl space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap gap-2">
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.guide.categories',
            'label' => 'Voltar',
            'icon'  => 'arrow-left',
        ]) ?>
    </div>

    <form method="POST" action="<?= e(to($isEdit ? 'admin.guide.categories.update' : 'admin.guide.categories.store', $isEdit ? ['category' => $category->id] : [])) ?>"
        class="space-y-4 rounded-lg border border-[#222222] bg-[#0A0A0A] p-4">
        <?= csrf() ?>

        <?= view('panels.admin._components.input', [
            'label' => 'Nome', 'model' => 'name', 'value' => old('name', $category->name ?? ''), 'placeholder' => 'Ex: Classes',
        ]) ?>

        <?= view('panels.admin._components.input', [
            'label' => 'Slug (opcional)', 'model' => 'slug', 'value' => old('slug', $category->slug ?? ''), 'placeholder' => 'gerado do nome se vazio',
        ]) ?>

        <?= view('panels.admin._components.input', [
            'label' => 'Descrição', 'model' => 'description', 'value' => old('description', $category->description ?? ''), 'placeholder' => 'Resumo curto',
        ]) ?>

        <?= view('panels.admin._components.input', [
            'label' => 'Ícone (Lucide)', 'model' => 'icon', 'value' => old('icon', $category->icon ?? ''), 'placeholder' => 'book-open, swords, scroll…',
        ]) ?>

        <?= view('panels.admin._components.select', [
            'label'       => 'Categoria pai',
            'model'       => 'parent_id',
            'value'       => old('parent_id', $category->parent_id ?? ''),
            'options'     => array_merge(['' => 'Nenhuma (raiz)'], $parents),
            'placeholder' => 'Pai',
        ]) ?>

        <?= view('panels.admin._components.input', [
            'label' => 'Ordem', 'model' => 'sort_order', 'type' => 'number', 'value' => old('sort_order', $category->sort_order ?? 0),
        ]) ?>

        <div class="flex gap-2 pt-2">
            <?= view('panels.admin._components.button-submit', ['title' => $isEdit ? 'Salvar' : 'Criar']) ?>
            <a href="<?= e(to('admin.guide.categories')) ?>" class="inline-flex h-9 items-center rounded-md border border-[#222222] px-4 text-xs text-[#A1A1A1]">Cancelar</a>
        </div>
    </form>
</div>
