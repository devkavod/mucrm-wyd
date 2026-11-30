<?= view('panels.admin._components.title', ['title' => 'Páginas do Guia']) ?>

<div class="mt-5 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap items-center justify-between gap-2">
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <a href="<?= e(to('admin.guide')) ?>"
                class="inline-flex h-8 items-center gap-1.5 rounded-md border border-[#222222] px-2.5 text-[#A1A1A1] transition-colors hover:bg-[#171717] hover:text-[#FAFAFA]">
                <i data-lucide="arrow-left" class="size-3.5 shrink-0"></i>
                Dashboard
            </a>
            <?php
            $filters = ['' => 'Todas', 'published' => 'Publicadas', 'draft' => 'Rascunhos', 'unpublished' => 'Despublicadas'];
            foreach ($filters as $key => $label):
                $url = to('admin.guide.pages') . ($key !== '' ? '?status=' . urlencode($key) : '');
            ?>
                <a href="<?= e($url) ?>"
                    class="inline-flex h-8 items-center rounded-md border px-2.5 <?= ($status ?? '') === $key ? 'border-sky-800 bg-sky-950/40 text-sky-300' : 'border-[#222222] text-[#A1A1A1] hover:bg-[#171717]' ?>">
                    <?= e($label) ?>
                </a>
            <?php endforeach; ?>
        </div>
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.guide.pages.create',
            'label' => 'Nova página',
            'icon'  => 'plus',
        ]) ?>
    </div>

    <section class="admin-list">
        <?php if (count($pages) === 0): ?>
            <p class="px-3 py-10 text-center text-sm text-[#737373]">Nenhuma página encontrada.</p>
        <?php else: ?>
            <?php foreach ($pages as $page): ?>
                <div class="admin-list-row lg:grid lg:grid-cols-[1.4fr_0.9fr_0.7fr_0.8fr_auto] lg:items-center lg:gap-3 lg:px-3 lg:py-2.5">
                    <div class="min-w-0">
                        <span class="admin-list-label">Título</span>
                        <p class="truncate font-medium text-[#FAFAFA]"><?= e($page->title) ?></p>
                        <p class="truncate text-[11px] text-[#525252]"><?= e($page->slug) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Categoria</span>
                        <p class="text-xs text-[#A1A1A1]"><?= e($page->category->name ?? '—') ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Status</span>
                        <p class="text-xs uppercase text-[#A1A1A1]"><?= e($page->status) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Atualizado</span>
                        <p class="text-xs text-[#737373]"><?= e($page->updated_at ? date('d/m/Y H:i', strtotime((string) $page->updated_at)) : '—') ?></p>
                    </div>
                    <div class="admin-list-actions flex flex-wrap gap-2">
                        <a href="<?= e(to('admin.guide.pages.edit', ['page' => $page->id])) ?>"
                            class="inline-flex h-8 items-center gap-1.5 rounded-md border border-[#222222] px-3 text-xs text-[#A1A1A1] hover:bg-[#171717] hover:text-[#FAFAFA]">
                            <i data-lucide="pencil" class="size-3.5 shrink-0"></i> Editar
                        </a>
                        <?php if ($page->status !== 'published'): ?>
                            <form method="POST" action="<?= e(to('admin.guide.pages.publish', ['page' => $page->id])) ?>">
                                <?= csrf() ?>
                                <button class="inline-flex h-8 items-center gap-1.5 rounded-md border border-emerald-900/50 px-3 text-xs text-emerald-300 hover:bg-emerald-950/40">
                                    <i data-lucide="check" class="size-3.5 shrink-0"></i> Publicar
                                </button>
                            </form>
                        <?php else: ?>
                            <form method="POST" action="<?= e(to('admin.guide.pages.unpublish', ['page' => $page->id])) ?>">
                                <?= csrf() ?>
                                <button class="inline-flex h-8 items-center gap-1.5 rounded-md border border-amber-900/50 px-3 text-xs text-amber-300 hover:bg-amber-950/40">
                                    <i data-lucide="eye-off" class="size-3.5 shrink-0"></i> Despublicar
                                </button>
                            </form>
                        <?php endif; ?>
                        <form method="POST" action="<?= e(to('admin.guide.pages.delete', ['page' => $page->id])) ?>"
                            onsubmit="return confirm('Excluir esta página?')">
                            <?= csrf() ?> <?= method('DELETE') ?>
                            <button class="inline-flex h-8 items-center gap-1.5 rounded-md border border-red-900/50 px-3 text-xs text-red-300 hover:bg-red-950/40">
                                <i data-lucide="trash-2" class="size-3.5 shrink-0"></i> Excluir
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <?php if (method_exists($pages, 'links')): ?>
        <div class="pt-2"><?= $pages->links() ?></div>
    <?php endif; ?>
</div>
