<article>
    <?php if (!empty($isPreview)): ?>
        <div class="mb-5 rounded-md border border-amber-700/50 bg-amber-950/40 px-3 py-2 text-sm text-amber-200">
            Preview administrativo — esta página pode estar em rascunho.
            <a href="<?= e(to('admin.guide.pages.edit', ['page' => $page->id])) ?>" class="underline">Voltar à edição</a>
        </div>
    <?php endif; ?>

    <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl"><?= e($page->title) ?></h1>
    <?php if (!empty($page->description)): ?>
        <p class="mt-3 text-lg text-[var(--guide-muted)]"><?= e($page->description) ?></p>
    <?php endif; ?>

    <?php if (!empty($toc)): ?>
        <details class="mt-6 rounded-lg border border-[var(--guide-border)] bg-[var(--guide-panel)] xl:hidden">
            <summary class="cursor-pointer px-4 py-3 text-sm font-medium">Nesta página</summary>
            <ul class="space-y-1 border-t border-[var(--guide-border)] px-4 py-3">
                <?php foreach ($toc as $item): ?>
                    <li class="<?= $item['level'] > 2 ? 'pl-3' : '' ?>">
                        <a href="#<?= e($item['id']) ?>" class="text-sm text-[var(--guide-muted)] hover:text-[var(--guide-accent)]"><?= e($item['text']) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </details>
    <?php endif; ?>

    <div class="guide-prose mt-8">
        <?= $contentHtml ?>
    </div>

    <?php if (!empty($adjacent['prev']) || !empty($adjacent['next'])): ?>
        <div class="mt-12 grid gap-3 border-t border-[var(--guide-border)] pt-6 sm:grid-cols-2">
            <?php if (!empty($adjacent['prev'])): ?>
                <a href="<?= e($adjacent['prev']['url']) ?>"
                    class="rounded-lg border border-[var(--guide-border)] bg-[var(--guide-panel)] px-4 py-3 hover:border-[var(--guide-accent)]">
                    <span class="block text-[11px] uppercase tracking-wider text-[var(--guide-muted)]">Anterior</span>
                    <span class="mt-1 block font-medium"><?= e($adjacent['prev']['title']) ?></span>
                </a>
            <?php else: ?>
                <div></div>
            <?php endif; ?>
            <?php if (!empty($adjacent['next'])): ?>
                <a href="<?= e($adjacent['next']['url']) ?>"
                    class="rounded-lg border border-[var(--guide-border)] bg-[var(--guide-panel)] px-4 py-3 text-right hover:border-[var(--guide-accent)]">
                    <span class="block text-[11px] uppercase tracking-wider text-[var(--guide-muted)]">Próxima</span>
                    <span class="mt-1 block font-medium"><?= e($adjacent['next']['title']) ?></span>
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</article>
