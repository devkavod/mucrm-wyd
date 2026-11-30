<section>
    <h1 class="text-2xl font-semibold tracking-tight">Pesquisa</h1>
    <form action="<?= e(to('plugins.guide.search')) ?>" method="GET" class="mt-4">
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="Buscar no guia…"
            class="w-full rounded-md border border-[var(--guide-border)] bg-[var(--guide-panel)] px-4 py-3 text-sm outline-none focus:border-[var(--guide-accent)]">
    </form>

    <?php if ($q === ''): ?>
        <p class="mt-8 text-sm text-[var(--guide-muted)]">Digite um termo para encontrar páginas e categorias.</p>
    <?php elseif (count($results) === 0): ?>
        <div class="mt-8 rounded-lg border border-dashed border-[var(--guide-border)] px-6 py-10 text-center text-sm text-[var(--guide-muted)]">
            Nenhum resultado para “<?= e($q) ?>”.
        </div>
    <?php else: ?>
        <p class="mt-4 text-xs text-[var(--guide-muted)]"><?= e(count($results)) ?> resultado(s)</p>
        <ul class="mt-4 space-y-3">
            <?php foreach ($results as $row): ?>
                <li class="rounded-lg border border-[var(--guide-border)] bg-[var(--guide-panel)] px-4 py-3">
                    <a href="<?= e($row['url']) ?>" class="font-medium text-[var(--guide-accent)] hover:underline"><?= e($row['title']) ?></a>
                    <p class="mt-0.5 text-[11px] uppercase tracking-wider text-[var(--guide-muted)]"><?= e($row['category']) ?></p>
                    <?php if (!empty($row['excerpt'])): ?>
                        <p class="mt-2 text-sm text-[var(--guide-muted)]"><?= e($row['excerpt']) ?></p>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
