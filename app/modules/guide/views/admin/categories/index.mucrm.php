<?= view('panels.admin._components.title', ['title' => 'Categorias do Guia']) ?>

<div class="mt-5 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap items-center justify-between gap-2">
        <a href="<?= e(to('admin.guide')) ?>"
            class="inline-flex h-8 items-center gap-1.5 rounded-md border border-[#222222] px-2.5 text-xs text-[#A1A1A1] transition-colors hover:bg-[#171717] hover:text-[#FAFAFA]">
            <i data-lucide="arrow-left" class="size-3.5 shrink-0"></i>
            Dashboard
        </a>
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.guide.categories.create',
            'label' => 'Nova categoria',
            'icon'  => 'plus',
        ]) ?>
    </div>

    <section class="admin-list">
        <?php if (count($categories) === 0): ?>
            <p class="px-3 py-10 text-center text-sm text-[#737373]">Nenhuma categoria cadastrada.</p>
        <?php else: ?>
            <?php
            $byId = [];
            foreach ($categories as $c) {
                $byId[$c->id] = $c;
            }
            foreach ($categories as $c):
                $parentName = $c->parent_id && isset($byId[$c->parent_id]) ? $byId[$c->parent_id]->name : '—';
            ?>
                <div class="admin-list-row lg:grid lg:grid-cols-[1.2fr_1fr_0.6fr_0.5fr_auto] lg:items-center lg:gap-3 lg:px-3 lg:py-2.5">
                    <div>
                        <span class="admin-list-label">Nome</span>
                        <p class="font-medium text-[#FAFAFA]">
                            <?php if ($c->icon): ?><i data-lucide="<?= e($c->icon) ?>" class="mr-1 inline size-3.5"></i><?php endif; ?>
                            <?= e($c->name) ?>
                        </p>
                        <p class="text-[11px] text-[#525252]">/<?= e($c->slug) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Pai</span>
                        <p class="text-xs text-[#A1A1A1]"><?= e($parentName) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Ordem</span>
                        <p class="text-xs text-[#A1A1A1]"><?= e((int) $c->sort_order) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Páginas</span>
                        <p class="text-xs text-[#A1A1A1]"><?= e($c->pages()->count()) ?></p>
                    </div>
                    <div class="admin-list-actions flex gap-2">
                        <a href="<?= e(to('admin.guide.categories.edit', ['category' => $c->id])) ?>"
                            class="inline-flex h-8 items-center gap-1.5 rounded-md border border-[#222222] px-3 text-xs text-[#A1A1A1] hover:bg-[#171717] hover:text-[#FAFAFA]">
                            <i data-lucide="pencil" class="size-3.5 shrink-0"></i> Editar
                        </a>
                        <form method="POST" action="<?= e(to('admin.guide.categories.delete', ['category' => $c->id])) ?>"
                            onsubmit="return confirm('Excluir esta categoria?')">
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
