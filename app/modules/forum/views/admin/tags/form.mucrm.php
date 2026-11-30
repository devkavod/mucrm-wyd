<?php $isEdit = (bool) $tag; ?>
<?= view('panels.admin._components.title', ['title' => $isEdit ? 'Editar tag' : 'Nova tag']) ?>

<div class="mt-5 max-w-xl space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap gap-2">
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.forum.tags',
            'label' => 'Voltar',
            'icon'  => 'arrow-left',
        ]) ?>
    </div>

    <form method="POST"
        action="<?= e(to($isEdit ? 'admin.forum.tags.update' : 'admin.forum.tags.store', $isEdit ? ['tag' => $tag->id] : [])) ?>"
        class="space-y-4 rounded-lg border border-[#222222] bg-[#0A0A0A] p-4">
        <?= csrf() ?>

        <?= view('panels.admin._components.input', [
            'label' => 'Nome', 'model' => 'name', 'value' => old('name', $tag->name ?? ''), 'placeholder' => 'Ex: Aviso, Evento, Tutorial',
        ]) ?>

        <?= view('panels.admin._components.input', [
            'label' => 'Slug (opcional)', 'model' => 'slug', 'value' => old('slug', $tag->slug ?? ''), 'placeholder' => 'gerado do nome se vazio',
        ]) ?>

        <?= view('panels.admin._components.input', [
            'label' => 'Cor', 'model' => 'color', 'value' => old('color', $tag->color ?? '#4ade80'), 'placeholder' => '#4ade80',
        ]) ?>

        <?= view('panels.admin._components.input', [
            'label' => 'Ordem', 'model' => 'sort_order', 'type' => 'number', 'value' => old('sort_order', $tag->sort_order ?? 0),
        ]) ?>

        <label class="inline-flex items-center gap-2 text-sm text-[#A1A1A1]">
            <input type="checkbox" name="is_active" value="1"
                <?= old('is_active', $tag->is_active ?? 1) ? 'checked' : '' ?>
                class="rounded border-[#333333] bg-[#0A0A0A]">
            Tag ativa (aparece na criação de tópico)
        </label>

        <div class="flex gap-2 border-t border-[#222222] pt-4">
            <?= view('panels.admin._components.button-submit', ['title' => $isEdit ? 'Salvar' : 'Criar']) ?>
            <a href="<?= e(to('admin.forum.tags')) ?>" class="inline-flex h-9 items-center rounded-md border border-[#222222] px-4 text-xs text-[#A1A1A1]">Cancelar</a>
        </div>
    </form>
</div>
