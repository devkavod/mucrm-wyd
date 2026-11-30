<?php
$isEdit = (bool) $category;
$isSystem = $isEdit && $category->is_system_category();
$currentIcon = old('icon', $category->icon ?? '');
$iconOptions = \MUCRM\modules\forum\support\forum_lucide_icons::options($currentIcon ?: null);
?>
<?= view('panels.admin._components.title', [
    'title' => $isSystem
        ? 'Lorencia (sistema)'
        : ($isEdit ? 'Editar categoria' : 'Nova categoria'),
]) ?>

<div class="mt-5 space-y-4"
    x-data="forumIconPicker(<?= e(json_encode([
        'value'   => (string) $currentIcon,
        'seed'    => array_keys($iconOptions),
    ])) ?>)"
    x-init="boot()">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap gap-2">
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.forum.categories',
            'label' => 'Voltar',
            'icon'  => 'arrow-left',
        ]) ?>
    </div>

    <form method="POST" enctype="multipart/form-data"
        action="<?= e(to($isEdit ? 'admin.forum.categories.update' : 'admin.forum.categories.store', $isEdit ? ['category' => $category->id] : [])) ?>"
        class="space-y-4 rounded-lg border border-[#222222] bg-[#0A0A0A] p-4">
        <?= csrf() ?>

        <?php if ($isSystem): ?>
            <div class="rounded-md border border-blue-900/40 bg-blue-950/20 px-3 py-2.5 text-xs text-blue-200">
                Barzinho de <strong>Lorencia</strong> é fixo do sistema. Qualquer um pode postar.
                Você só pode ativar/desativar e ajustar ícone (Lucide ou upload), descrição e ordem.
            </div>
            <div class="rounded-md border border-[#1a1a1a] bg-[#111111] px-3 py-2 text-sm">
                <p class="font-medium text-[#FAFAFA]"><?= e($category->name) ?></p>
                <p class="text-[11px] text-[#737373]">/<?= e($category->slug) ?> · sistema</p>
            </div>
        <?php else: ?>
            <div class="grid gap-4 lg:grid-cols-2">
                <?= view('panels.admin._components.input', [
                    'label' => 'Nome', 'model' => 'name', 'value' => old('name', $category->name ?? ''), 'placeholder' => 'Ex: Geral',
                ]) ?>
                <?= view('panels.admin._components.input', [
                    'label' => 'Slug (opcional)', 'model' => 'slug', 'value' => old('slug', $category->slug ?? ''), 'placeholder' => 'gerado do nome se vazio',
                ]) ?>
            </div>
        <?php endif; ?>

        <?= view('panels.admin._components.input', [
            'label' => 'Descrição', 'model' => 'description', 'value' => old('description', $category->description ?? ''), 'placeholder' => 'Resumo curto',
        ]) ?>

        <div class="grid gap-4 lg:grid-cols-3">
            <div class="mb-4">
                <label class="mb-2 block text-xs font-medium text-[#A1A1A1]">Ícone (Lucide)</label>
                <p class="mb-2 text-[11px] text-[#525252]">Usado se não houver ícone personalizado.</p>
                <input type="hidden" name="icon" :value="value">
                <div class="flex items-center gap-2">
                    <span class="flex size-9 shrink-0 items-center justify-center rounded-md border border-[#222222] bg-[#111111] text-[#60a5fa]">
                        <template x-if="value">
                            <i :data-lucide="value" class="size-4"></i>
                        </template>
                        <template x-if="!value">
                            <span class="text-[10px] text-[#525252]">—</span>
                        </template>
                    </span>
                    <input type="text" x-model="q" @input="filter()" placeholder="Buscar ícone…"
                        class="block h-9 w-full rounded-md border border-[#222222] bg-[#0A0A0A] px-3 text-sm text-[#FAFAFA] outline-none focus:border-[#3B82F6]">
                </div>
                <div class="mt-2 max-h-48 overflow-y-auto rounded-md border border-[#222222] bg-[#0A0A0A] p-1.5">
                    <button type="button" @click="pick('')"
                        class="mb-1 flex w-full items-center gap-2 rounded px-2 py-1.5 text-left text-xs text-[#A1A1A1] hover:bg-[#171717]"
                        :class="!value ? 'bg-[#171717] text-[#FAFAFA]' : ''">
                        Sem ícone
                    </button>
                    <template x-for="name in filtered" :key="name">
                        <button type="button" @click="pick(name)"
                            class="flex w-full items-center gap-2 rounded px-2 py-1.5 text-left text-xs text-[#A1A1A1] hover:bg-[#171717]"
                            :class="value === name ? 'bg-[#171717] text-[#FAFAFA]' : ''">
                            <i :data-lucide="name" class="size-3.5 shrink-0 text-[#60a5fa]"></i>
                            <span x-text="name" class="truncate font-mono"></span>
                        </button>
                    </template>
                    <p x-show="filtered.length === 0" class="px-2 py-3 text-center text-[11px] text-[#525252]">Nenhum ícone</p>
                </div>
            </div>

            <div class="mb-4 lg:col-span-2">
                <label class="mb-2 block text-xs font-medium text-[#A1A1A1]">Ícone personalizado (upload)</label>
                <div class="rounded-md border border-[#1a1a1a] bg-[#111111] p-3">
                    <p class="mb-3 text-[11px] text-[#525252]">
                        PNG/WEBP quadrado fica ótimo no círculo da listagem (recomendado 128×128 ou 256×256, máx. 1MB).
                        Se enviar, ele sobrescreve o Lucide na home.
                    </p>
                    <?php if ($isEdit && !empty($category->icon_image)): ?>
                        <div class="mb-3 flex flex-wrap items-center gap-3">
                            <span class="flex size-12 items-center justify-center overflow-hidden rounded-full border border-[#222222] bg-[#0A0A0A]">
                                <img loading="lazy" decoding="async" src="<?= e(src($category->icon_image)) ?>" alt="" class="size-full object-cover">
                            </span>
                            <label class="inline-flex items-center gap-2 text-xs text-[#A1A1A1]">
                                <input type="checkbox" name="remove_icon_image" value="1" class="rounded border-[#333333] bg-[#0A0A0A]">
                                Remover ícone personalizado
                            </label>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="icon_image" accept="image/jpeg,image/png,image/gif,image/webp"
                        class="block w-full text-xs text-[#A1A1A1] file:mr-3 file:rounded file:border-0 file:bg-[#1a1a1a] file:px-3 file:py-1.5 file:text-xs file:text-[#FAFAFA]">
                </div>
            </div>

            <?php if (!$isSystem): ?>
                <div class="mb-4">
                    <?= view('panels.admin._components.select', [
                        'label'       => 'Tipo / seção pai',
                        'model'       => 'parent_id',
                        'value'       => old('parent_id', $category->parent_id ?? ''),
                        'options'     => array_merge(
                            ['' => '— É uma SEÇÃO (barra do fórum) —'],
                            $parents
                        ),
                        'placeholder' => 'Pai',
                    ]) ?>
                    <p class="mt-1.5 text-[11px] text-[#525252]">
                        Sem pai = seção (cabeçalho). Com pai = categoria dentro da seção.
                    </p>
                </div>
            <?php endif; ?>
            <?= view('panels.admin._components.input', [
                'label' => 'Ordem', 'model' => 'sort_order', 'type' => 'number', 'value' => old('sort_order', $category->sort_order ?? 0),
            ]) ?>
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-[#A1A1A1]">
            <input type="checkbox" name="is_active" value="1"
                <?= old('is_active', $category->is_active ?? 1) ? 'checked' : '' ?>
                class="rounded border-[#333333] bg-[#0A0A0A]">
            <?= $isSystem ? 'Lorencia ativa (desmarque para ocultar do fórum)' : 'Categoria ativa' ?>
        </label>

        <?php if ($isEdit && !$isSystem && count($roles) > 0): ?>
            <div class="border-t border-[#222222] pt-4">
                <h3 class="mb-3 text-sm font-medium text-[#FAFAFA]">Permissões por cargo</h3>
                <p class="mb-3 text-[11px] text-[#737373]">
                    Se o cargo <strong class="text-[#A1A1A1]">Membro</strong> não tiver “Criar”, a categoria aparece com cadeado (só equipe posta).
                </p>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[520px] text-left text-xs">
                        <thead>
                            <tr class="border-b border-[#222222] text-[10px] uppercase tracking-wider text-[#737373]">
                                <th class="px-2 py-2 font-medium">Cargo</th>
                                <th class="px-2 py-2 font-medium text-center">Ver</th>
                                <th class="px-2 py-2 font-medium text-center">Criar</th>
                                <th class="px-2 py-2 font-medium text-center">Responder</th>
                                <th class="px-2 py-2 font-medium text-center" title="Permite usar Banir / Gerenciar tópico / Excluir msgs nesta categoria">Zona mod</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($roles as $role): ?>
                                <?php
                                $perm = $permissions[$role->id] ?? null;
                                $flags = [
                                    'can_view'         => $perm ? (int) $perm->can_view : 1,
                                    'can_create_topic' => $perm ? (int) $perm->can_create_topic : 0,
                                    'can_reply'        => $perm ? (int) $perm->can_reply : 0,
                                    'can_moderate'     => $perm ? (int) $perm->can_moderate : 0,
                                ];
                                ?>
                                <tr class="border-b border-[#1a1a1a]">
                                    <td class="px-2 py-2 text-[#FAFAFA]">
                                        <?= e($role->name) ?>
                                        <?php if ((int) $role->is_staff === 1): ?>
                                            <span class="text-[10px] text-[#525252]">(staff)</span>
                                        <?php endif; ?>
                                    </td>
                                    <?php foreach (['can_view', 'can_create_topic', 'can_reply', 'can_moderate'] as $flag): ?>
                                        <td class="px-2 py-2 text-center">
                                            <input type="checkbox"
                                                name="perms[<?= e($role->id) ?>][<?= e($flag) ?>]"
                                                value="1"
                                                <?= $flags[$flag] ? 'checked' : '' ?>
                                                class="rounded border-[#333333] bg-[#0A0A0A]">
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <div class="flex gap-2 border-t border-[#222222] pt-4">
            <?= view('panels.admin._components.button-submit', ['title' => $isEdit ? 'Salvar' : 'Criar']) ?>
            <a href="<?= e(to('admin.forum.categories')) ?>" class="inline-flex h-9 items-center rounded-md border border-[#222222] px-4 text-xs text-[#A1A1A1]">Cancelar</a>
        </div>
    </form>
</div>

<script>
function forumIconPicker(cfg) {
    const camelToKebab = (s) => s
        .replace(/([a-z0-9])([A-Z])/g, '$1-$2')
        .replace(/([A-Z])([A-Z][a-z])/g, '$1-$2')
        .toLowerCase();

    return {
        value: cfg.value || '',
        q: '',
        all: [],
        filtered: [],
        boot() {
            const seed = (cfg.seed || []).filter(Boolean);
            let fromLucide = [];
            try {
                if (window.lucide && lucide.icons) {
                    fromLucide = Object.keys(lucide.icons).map(camelToKebab);
                }
            } catch (e) {}
            this.all = Array.from(new Set([...seed, ...fromLucide])).filter(Boolean).sort();
            this.filter();
            this.$nextTick(() => this.refreshIcons());
        },
        filter() {
            const q = (this.q || '').trim().toLowerCase();
            this.filtered = !q
                ? this.all.slice(0, 120)
                : this.all.filter((n) => n.includes(q)).slice(0, 120);
            this.$nextTick(() => this.refreshIcons());
        },
        pick(name) {
            this.value = name || '';
            this.$nextTick(() => this.refreshIcons());
        },
        refreshIcons() {
            if (window.lucide && typeof lucide.createIcons === 'function') {
                lucide.createIcons();
            }
        }
    };
}
</script>
