<section>
    <p class="text-[12px] font-semibold uppercase tracking-[0.16em] text-[var(--guide-accent)]">Documentação</p>
    <h1 class="mt-2 text-3xl font-semibold tracking-tight text-[var(--guide-text)] sm:text-4xl">Guia do Jogo</h1>
    <p class="mt-3 text-base leading-relaxed text-[var(--guide-muted)]">
        Tutoriais, classes, eventos e regras do servidor — organizados para leitura rápida, no padrão de uma documentação profissional.
    </p>

    <div class="mt-8 grid gap-3 sm:grid-cols-2">
        <div class="rounded-lg border border-[var(--guide-border)] bg-[var(--guide-panel)] px-4 py-4">
            <p class="text-[11px] uppercase tracking-wider text-[var(--guide-muted)]">Categorias</p>
            <p class="mt-1 text-2xl font-semibold"><?= e((int) ($stats['categories'] ?? 0)) ?></p>
        </div>
        <div class="rounded-lg border border-[var(--guide-border)] bg-[var(--guide-panel)] px-4 py-4">
            <p class="text-[11px] uppercase tracking-wider text-[var(--guide-muted)]">Páginas publicadas</p>
            <p class="mt-1 text-2xl font-semibold"><?= e((int) ($stats['pages'] ?? 0)) ?></p>
        </div>
    </div>

    <?php if (!empty($nav)): ?>
        <h2 class="mt-10 text-lg font-semibold">Comece por aqui</h2>
        <div class="mt-4 grid gap-3 sm:grid-cols-2">
            <?php foreach (array_slice($nav, 0, 6) as $node): ?>
                <a href="<?= e($node['url']) ?>"
                    class="rounded-lg border border-[var(--guide-border)] bg-[var(--guide-panel)] px-4 py-4 transition hover:border-[var(--guide-accent)]">
                    <p class="font-medium text-[var(--guide-text)]"><?= e($node['name']) ?></p>
                    <?php if (!empty($node['description'])): ?>
                        <p class="mt-1 line-clamp-2 text-sm text-[var(--guide-muted)]"><?= e($node['description']) ?></p>
                    <?php endif; ?>
                    <p class="mt-2 text-[11px] text-[var(--guide-muted)]">
                        <?= e(count($node['pages'])) ?> página(s)
                        <?php if (!empty($node['children'])): ?>
                            · <?= e(count($node['children'])) ?> subcategoria(s)
                        <?php endif; ?>
                    </p>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="mt-10 rounded-lg border border-dashed border-[var(--guide-border)] px-6 py-12 text-center">
            <p class="text-sm text-[var(--guide-muted)]">O guia ainda não possui conteúdo publicado.</p>
            <p class="mt-1 text-xs text-[var(--guide-muted)]">Publique páginas no painel administrativo para começar.</p>
        </div>
    <?php endif; ?>
</section>
