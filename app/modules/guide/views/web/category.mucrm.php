<section>
    <h1 class="text-3xl font-semibold tracking-tight"><?= e($category->name) ?></h1>
    <?php if (!empty($category->description)): ?>
        <p class="mt-3 text-base text-[var(--guide-muted)]"><?= e($category->description) ?></p>
    <?php endif; ?>

    <?php if (count($children) > 0): ?>
        <h2 class="mt-10 text-lg font-semibold">Subcategorias</h2>
        <div class="mt-3 grid gap-3 sm:grid-cols-2">
            <?php foreach ($children as $child): ?>
                <a href="<?= e(\MUCRM\modules\guide\support\guide_service::category_url($child)) ?>"
                    class="rounded-lg border border-[var(--guide-border)] bg-[var(--guide-panel)] px-4 py-3 hover:border-[var(--guide-accent)]">
                    <p class="font-medium"><?= e($child->name) ?></p>
                    <?php if ($child->description): ?>
                        <p class="mt-1 text-sm text-[var(--guide-muted)]"><?= e($child->description) ?></p>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (count($pages) > 0): ?>
        <h2 class="mt-10 text-lg font-semibold">Páginas</h2>
        <ul class="mt-3 divide-y divide-[var(--guide-border)] rounded-lg border border-[var(--guide-border)] bg-[var(--guide-panel)]">
            <?php foreach ($pages as $p): ?>
                <li>
                    <a href="<?= e(\MUCRM\modules\guide\support\guide_service::page_url($p)) ?>"
                        class="flex items-start justify-between gap-3 px-4 py-3 hover:bg-[#161b26]">
                        <span>
                            <span class="block font-medium text-[var(--guide-text)]"><?= e($p->title) ?></span>
                            <?php if ($p->description): ?>
                                <span class="mt-0.5 block text-sm text-[var(--guide-muted)]"><?= e($p->description) ?></span>
                            <?php endif; ?>
                        </span>
                        <i data-lucide="chevron-right" class="mt-1 size-4 shrink-0 text-[var(--guide-muted)]"></i>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if (count($children) === 0 && count($pages) === 0): ?>
        <div class="mt-10 rounded-lg border border-dashed border-[var(--guide-border)] px-6 py-10 text-center text-sm text-[var(--guide-muted)]">
            Esta categoria ainda não tem conteúdo publicado.
        </div>
    <?php endif; ?>
</section>
