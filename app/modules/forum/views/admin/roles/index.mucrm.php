<?= view('panels.admin._components.title', ['title' => 'Cargos do fórum']) ?>

<div class="mt-5 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap items-center justify-between gap-2">
        <a href="<?= e(to('admin.forum')) ?>"
            class="inline-flex h-8 items-center gap-1.5 rounded-md border border-[#222222] px-2.5 text-xs text-[#A1A1A1] transition-colors hover:bg-[#171717] hover:text-[#FAFAFA]">
            <i data-lucide="arrow-left" class="size-3.5 shrink-0"></i>
            Dashboard
        </a>
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.forum.roles.create',
            'label' => 'Novo cargo',
            'icon'  => 'plus',
        ]) ?>
    </div>

    <section class="admin-list">
        <?php if (count($roles) === 0): ?>
            <p class="px-3 py-10 text-center text-sm text-[#737373]">Nenhum cargo cadastrado.</p>
        <?php else: ?>
            <?php foreach ($roles as $role): ?>
                <?php
                $permShort = [
                    'perm_edit'         => 'Editar',
                    'perm_ban'          => 'Banir',
                    'perm_create_topic' => 'Criar',
                    'perm_manage_topic' => 'Tópico',
                    'perm_delete_post'  => 'Msgs',
                ];
                ?>
                <div class="admin-list-row lg:grid lg:grid-cols-[1.1fr_1.4fr_0.5fr_auto] lg:items-center lg:gap-3 lg:px-3 lg:py-2.5">
                    <div>
                        <span class="admin-list-label">Nome</span>
                        <p class="font-medium text-[#FAFAFA] flex items-center gap-2">
                            <?php if (!empty($role->badge_image)): ?>
                                <img loading="lazy" decoding="async" src="<?= e(src($role->badge_image)) ?>" alt="" class="max-h-6 max-w-[72px] object-contain">
                            <?php else: ?>
                                <span class="inline-block size-2.5 shrink-0 rounded-full" style="background: <?= e($role->color ?: '#737373') ?>"></span>
                            <?php endif; ?>
                            <?= e($role->name) ?>
                        </p>
                        <p class="text-[11px] text-[#525252]">
                            /<?= e($role->slug) ?>
                            <?= (int) $role->is_default === 1 ? ' · padrão' : '' ?>
                            <?= (int) $role->is_staff === 1 ? ' · staff' : '' ?>
                            · <?= e((int) $role->members()->count()) ?> membros
                        </p>
                    </div>
                    <div>
                        <span class="admin-list-label">Permissões</span>
                        <div class="mt-0.5 flex flex-wrap gap-1">
                            <?php if ((int) $role->is_staff === 1): ?>
                                <span class="rounded border border-blue-800/40 bg-blue-950/30 px-1.5 py-0.5 text-[10px] text-blue-300">tudo</span>
                            <?php else: ?>
                                <?php foreach ($permShort as $flag => $label): ?>
                                    <?php if ((int) ($role->{$flag} ?? 0) === 1): ?>
                                        <span class="rounded border border-[#222222] bg-[#111111] px-1.5 py-0.5 text-[10px] text-[#A1A1A1]"><?= e($label) ?></span>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                <?php if (!array_filter(array_map(fn ($f) => (int) ($role->{$f} ?? 0), array_keys($permShort)))): ?>
                                    <span class="text-[11px] text-[#525252]">nenhuma</span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <span class="admin-list-label">Ordem</span>
                        <p class="text-xs text-[#A1A1A1]"><?= e((int) $role->sort_order) ?></p>
                    </div>
                    <div class="admin-list-actions flex gap-2">
                        <a href="<?= e(to('admin.forum.roles.edit', ['role' => $role->id])) ?>"
                            class="inline-flex h-8 items-center gap-1.5 rounded-md border border-[#222222] px-3 text-xs text-[#A1A1A1] hover:bg-[#171717] hover:text-[#FAFAFA]">
                            <i data-lucide="pencil" class="size-3.5 shrink-0"></i> Editar
                        </a>
                        <form method="POST" action="<?= e(to('admin.forum.roles.delete', ['role' => $role->id])) ?>"
                            onsubmit="return confirm('Excluir este cargo?')">
                            <?= csrf() ?> <?= method('DELETE') ?>
                            <button type="submit" class="inline-flex h-8 items-center gap-1.5 rounded-md border border-red-900/50 px-3 text-xs text-red-300 hover:bg-red-950/40">
                                <i data-lucide="trash-2" class="size-3.5 shrink-0"></i> Excluir
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>
