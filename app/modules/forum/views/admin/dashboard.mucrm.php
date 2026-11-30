<?= view('panels.admin._components.title', ['title' => 'Fórum']) ?>

<div class="mt-5 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap gap-2">
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.forum.categories',
            'label' => 'Categorias',
            'icon'  => 'folder-tree',
        ]) ?>
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.forum.roles',
            'label' => 'Cargos & permissões',
            'icon'  => 'shield',
        ]) ?>
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.forum.members',
            'label' => 'Membros / Ban',
            'icon'  => 'users',
        ]) ?>
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.forum.bans',
            'label' => 'Log de bans',
            'icon'  => 'scroll-text',
        ]) ?>
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.forum.tags',
            'label' => 'Tags',
            'icon'  => 'tags',
        ]) ?>
        <a href="<?= e(to('plugins.forum')) ?>" target="_blank"
            class="inline-flex h-10 items-center gap-2 rounded-md border border-[#222222] px-4 text-sm text-[#A1A1A1] hover:bg-[#171717] hover:text-[#FAFAFA]">
            <i data-lucide="external-link" class="size-4 shrink-0"></i> Ver fórum
        </a>
    </div>

    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        <?php
        $cards = [
            ['Membros', $stats['members'] ?? 0, 'users'],
            ['Tópicos', $stats['topics'] ?? 0, 'message-square'],
            ['Posts', $stats['posts'] ?? 0, 'messages-square'],
            ['Online', $stats['online'] ?? 0, 'radio'],
        ];
        foreach ($cards as [$label, $value, $icon]):
        ?>
            <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] px-4 py-4">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] uppercase tracking-wider text-[#737373]"><?= e($label) ?></p>
                    <i data-lucide="<?= e($icon) ?>" class="size-4 text-[#A1A1A1]"></i>
                </div>
                <p class="mt-2 text-2xl font-semibold text-[#FAFAFA]"><?= e((int) $value) ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <section class="admin-list">
        <div class="border-b border-[#222222] px-3 py-2">
            <h3 class="text-sm font-medium text-[#FAFAFA]">Tópicos recentes</h3>
        </div>
        <?php if (count($recent) === 0): ?>
            <p class="px-3 py-10 text-center text-sm text-[#737373]">Nenhum tópico ainda.</p>
        <?php else: ?>
            <?php foreach ($recent as $topic): ?>
                <div class="admin-list-row lg:grid lg:grid-cols-[1.4fr_0.7fr_0.8fr_auto] lg:items-center lg:gap-3 lg:px-3 lg:py-2.5">
                    <div>
                        <span class="admin-list-label">Título</span>
                        <p class="font-medium text-[#FAFAFA]"><?= e($topic->title) ?></p>
                        <p class="text-[11px] text-[#525252]">por <?= e($topic->account) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Respostas</span>
                        <p class="text-xs text-[#A1A1A1]"><?= e((int) $topic->replies_count) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Última atividade</span>
                        <p class="text-xs text-[#737373]">
                            <?= $topic->last_post_at ? e(date('d/m/Y H:i', strtotime((string) $topic->last_post_at))) : '—' ?>
                        </p>
                    </div>
                    <div class="admin-list-actions">
                        <a href="<?= e(to('plugins.forum.topic', ['slug' => $topic->slug])) ?>" target="_blank"
                            class="inline-flex h-8 items-center gap-1.5 rounded-md border border-[#222222] px-3 text-xs text-[#A1A1A1] hover:bg-[#171717] hover:text-[#FAFAFA]">
                            <i data-lucide="external-link" class="size-3.5 shrink-0"></i> Ver
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>
