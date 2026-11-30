<?php $isEdit = (bool) $role; ?>
<?= view('panels.admin._components.title', ['title' => $isEdit ? 'Editar cargo' : 'Novo cargo']) ?>

<div class="mt-5 max-w-2xl space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap gap-2">
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.forum.roles',
            'label' => 'Voltar',
            'icon'  => 'arrow-left',
        ]) ?>
    </div>

    <form method="POST" enctype="multipart/form-data"
        action="<?= e(to($isEdit ? 'admin.forum.roles.update' : 'admin.forum.roles.store', $isEdit ? ['role' => $role->id] : [])) ?>"
        class="space-y-4 rounded-lg border border-[#222222] bg-[#0A0A0A] p-4">
        <?= csrf() ?>

        <?= view('panels.admin._components.input', [
            'label' => 'Nome', 'model' => 'name', 'value' => old('name', $role->name ?? ''), 'placeholder' => 'Ex: Moderador',
        ]) ?>

        <?= view('panels.admin._components.input', [
            'label' => 'Slug (opcional)', 'model' => 'slug', 'value' => old('slug', $role->slug ?? ''), 'placeholder' => 'gerado do nome se vazio',
        ]) ?>

        <?= view('panels.admin._components.input', [
            'label' => 'Texto do badge', 'model' => 'badge_label', 'value' => old('badge_label', $role->badge_label ?? ''), 'placeholder' => 'Mod, Admin, VIP…',
        ]) ?>

        <?= view('panels.admin._components.input', [
            'label' => 'Cor do badge', 'model' => 'color', 'value' => old('color', $role->color ?? '#60a5fa'), 'placeholder' => '#60a5fa',
        ]) ?>

        <div class="rounded-md border border-[#1a1a1a] bg-[#111111] p-3">
            <p class="mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#737373]">Imagem do cargo</p>
            <p class="mb-3 text-[11px] text-[#525252]">
                Aparece embaixo do perfil nos posts. PNG/WEBP com fundo transparente fica ótimo (até ~240×80, máx. 1MB).
            </p>
            <?php if ($isEdit && !empty($role->badge_image)): ?>
                <div class="mb-3 flex flex-wrap items-center gap-3">
                    <img loading="lazy" decoding="async" src="<?= e(src($role->badge_image)) ?>" alt="" class="max-h-12 max-w-[140px] object-contain rounded border border-[#222222] bg-[#0A0A0A] p-1">
                    <label class="inline-flex items-center gap-2 text-xs text-[#A1A1A1]">
                        <input type="checkbox" name="remove_badge_image" value="1" class="rounded border-[#333333] bg-[#0A0A0A]">
                        Remover imagem
                    </label>
                </div>
            <?php endif; ?>
            <input type="file" name="badge_image" accept="image/jpeg,image/png,image/gif,image/webp"
                class="block w-full text-xs text-[#A1A1A1] file:mr-3 file:rounded file:border-0 file:bg-[#1a1a1a] file:px-3 file:py-1.5 file:text-xs file:text-[#FAFAFA]">
        </div>

        <?= view('panels.admin._components.input', [
            'label' => 'Ordem', 'model' => 'sort_order', 'type' => 'number', 'value' => old('sort_order', $role->sort_order ?? 0),
        ]) ?>

        <div class="rounded-md border border-[#1a1a1a] bg-[#111111] p-3">
            <p class="mb-3 text-[11px] font-semibold uppercase tracking-wider text-[#737373]">Permissões do cargo</p>
            <div class="grid gap-2 sm:grid-cols-2">
                <?php foreach (\MUCRM\modules\forum\models\forum_role::PERM_FLAGS as $flag => $label): ?>
                    <label class="inline-flex items-center gap-2 rounded-md border border-[#222222] bg-[#0A0A0A] px-3 py-2 text-sm text-[#A1A1A1] hover:border-[#333333]">
                        <input type="checkbox" name="<?= e($flag) ?>" value="1"
                            <?= old($flag, $role->{$flag} ?? 0) ? 'checked' : '' ?>
                            class="size-4 rounded border-[#333333] bg-[#0A0A0A] text-blue-500 focus:ring-blue-500/40">
                        <span><?= e($label) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
            <p class="mt-3 text-[11px] text-[#525252]">
                Ver / Responder ficam na matriz de cada categoria.
                “Excluir e editar tópico” também cobre fixar e trancar.
            </p>
        </div>

        <div class="flex flex-wrap gap-4 text-sm text-[#A1A1A1]">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="is_default" value="1"
                    <?= old('is_default', $role->is_default ?? 0) ? 'checked' : '' ?>
                    class="rounded border-[#333333] bg-[#0A0A0A]">
                Cargo padrão (novos membros)
            </label>
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="is_staff" value="1"
                    <?= old('is_staff', $role->is_staff ?? 0) ? 'checked' : '' ?>
                    class="rounded border-[#333333] bg-[#0A0A0A]">
                Staff (bypass total)
            </label>
        </div>

        <div class="flex gap-2 pt-2">
            <?= view('panels.admin._components.button-submit', ['title' => $isEdit ? 'Salvar' : 'Criar']) ?>
            <a href="<?= e(to('admin.forum.roles')) ?>" class="inline-flex h-9 items-center rounded-md border border-[#222222] px-4 text-xs text-[#A1A1A1]">Cancelar</a>
        </div>
    </form>
</div>
