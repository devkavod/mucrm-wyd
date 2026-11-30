<?= view('panels.admin._components.title', ['title' => 'Guia do Jogo']) ?>

<div class="mt-5 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap gap-2">
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.guide.categories',
            'label' => 'Categorias',
            'icon'  => 'folder-tree',
        ]) ?>
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.guide.pages',
            'label' => 'Páginas',
            'icon'  => 'file-text',
        ]) ?>
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.guide.pages.create',
            'label' => 'Nova página',
            'icon'  => 'plus',
        ]) ?>
        <a href="<?= e(to('plugins.guide')) ?>" target="_blank"
            class="inline-flex h-10 items-center gap-2 rounded-md border border-[#222222] px-4 text-sm text-[#A1A1A1] hover:bg-[#171717] hover:text-[#FAFAFA]">
            <i data-lucide="external-link" class="size-4 shrink-0"></i> Ver portal
        </a>
    </div>

    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        <?php
        $cards = [
            ['Categorias', $stats['categories'], 'folder'],
            ['Páginas', $stats['pages'], 'files'],
            ['Publicadas', $stats['published'], 'circle-check'],
            ['Rascunhos', $stats['drafts'], 'pencil'],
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
            <h3 class="text-sm font-medium text-[#FAFAFA]">Últimas páginas editadas</h3>
        </div>
        <?php if (count($stats['recent']) === 0): ?>
            <p class="px-3 py-10 text-center text-sm text-[#737373]">Nenhuma página ainda. Crie a primeira.</p>
        <?php else: ?>
            <?php foreach ($stats['recent'] as $page): ?>
                <div class="admin-list-row lg:grid lg:grid-cols-[1.4fr_0.7fr_0.8fr_auto] lg:items-center lg:gap-3 lg:px-3 lg:py-2.5">
                    <div>
                        <span class="admin-list-label">Título</span>
                        <p class="font-medium text-[#FAFAFA]"><?= e($page->title) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Status</span>
                        <p class="text-xs uppercase text-[#A1A1A1]"><?= e($page->status) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Atualizado</span>
                        <p class="text-xs text-[#737373]"><?= e($page->updated_at ? date('d/m/Y H:i', strtotime((string) $page->updated_at)) : '—') ?></p>
                    </div>
                    <div class="admin-list-actions">
                        <a href="<?= e(to('admin.guide.pages.edit', ['page' => $page->id])) ?>"
                            class="inline-flex h-8 items-center gap-1.5 rounded-md border border-[#222222] px-3 text-xs text-[#A1A1A1] hover:bg-[#171717] hover:text-[#FAFAFA]">
                            <i data-lucide="pencil" class="size-3.5 shrink-0"></i> Editar
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>
