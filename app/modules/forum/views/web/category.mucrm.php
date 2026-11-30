<div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_280px]">
    <div class="min-w-0">
        <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
            <div class="min-w-0">
                <h1 class="flex flex-wrap items-center gap-2.5 text-2xl font-semibold tracking-tight text-[var(--forum-text)]">
                    <?= view('forum.web._category_icon', ['category' => $category, 'size' => 'lg']) ?>
                    <span><?= e($category->name) ?></span>
                    <?php if (empty($can_create)): ?>
                        <i data-lucide="lock" class="size-4 text-[var(--forum-muted)]" title="Somente a equipe pode postar"></i>
                    <?php endif; ?>
                </h1>
                <?php if ($category->description): ?>
                    <p class="mt-1 text-sm text-[var(--forum-muted)]"><?= e($category->description) ?></p>
                <?php elseif (empty($can_create)): ?>
                    <p class="mt-1 text-sm text-[var(--forum-muted)]">Área restrita — só a equipe posta aqui.</p>
                <?php endif; ?>
            </div>
            <?php if (!empty($can_create)): ?>
                <a href="<?= e(to('plugins.forum.topic.create', ['category' => $category->slug])) ?>" class="forum-btn-primary">
                    <i data-lucide="plus" class="size-4"></i>
                    Novo tópico
                </a>
            <?php endif; ?>
        </div>

        <section class="overflow-hidden rounded-md border border-[var(--forum-border)] bg-[var(--forum-panel)]">
            <div class="forum-lorencia !py-2.5">
                <div class="forum-lorencia__title text-[11px]">
                    Tópicos
                </div>
                <span class="text-[11px] text-[var(--forum-muted)]">
                    <?= e(method_exists($topics, 'total') ? (int) $topics->total() : count($topics)) ?>
                </span>
            </div>

            <?php if (count($topics) === 0): ?>
                <p class="px-4 py-12 text-center text-sm text-[var(--forum-muted)]">Nenhum tópico nesta categoria.</p>
            <?php else: ?>
                <?php foreach ($topics as $topic): ?>
                    <?php
                    $authorAcc = (string) $topic->account;
                    $lastAcc = (string) ($topic->last_post_account ?: $topic->account);
                    ?>
                    <a href="<?= e(to('plugins.forum.topic', ['slug' => $topic->slug])) ?>"
                        class="forum-row-divider grid gap-2 px-4 py-3.5 transition-colors last:border-b-0 hover:bg-[var(--forum-elevated)]/70 sm:grid-cols-[minmax(0,1.5fr)_64px_64px_140px] sm:items-center sm:gap-3">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <?php if ((int) $topic->is_pinned === 1): ?>
                                    <i data-lucide="pin" class="size-3.5 text-[var(--forum-accent)]"></i>
                                <?php endif; ?>
                                <?php if ((int) $topic->is_locked === 1): ?>
                                    <i data-lucide="lock" class="size-3.5 text-[var(--forum-muted)]"></i>
                                <?php endif; ?>
                                <?= view('forum.web._topic_tag', [
                                    'tag'   => ($tags_map[(string) ($topic->tag_id ?? '')] ?? null),
                                    'label' => $topic->label ?? null,
                                ]) ?>
                                <span class="truncate text-[15px] font-semibold text-[var(--forum-text)]"><?= e($topic->title) ?></span>
                            </div>
                            <p class="mt-1 text-[12px] text-[var(--forum-muted)]">
                                por <span class="text-[var(--forum-subtle)]"><?= e($display_names[$authorAcc] ?? $authorAcc) ?></span>
                                · <?= $topic->created_at ? e(date('d/m/Y', strtotime((string) $topic->created_at))) : '' ?>
                            </p>
                        </div>
                        <div class="text-center text-[13px]">
                            <p class="font-semibold text-[var(--forum-text)]"><?= e((int) $topic->replies_count) ?></p>
                            <p class="text-[10px] uppercase text-[var(--forum-muted)]">Resp.</p>
                        </div>
                        <div class="text-center text-[13px]">
                            <p class="font-semibold text-[var(--forum-text)]"><?= e((int) $topic->views_count) ?></p>
                            <p class="text-[10px] uppercase text-[var(--forum-muted)]">Views</p>
                        </div>
                        <div class="min-w-0 text-[12px] text-[var(--forum-muted)]">
                            <p class="truncate text-[var(--forum-subtle)]"><?= e($display_names[$lastAcc] ?? $lastAcc) ?></p>
                            <p><?= $topic->last_post_at ? e(date('d/m/Y H:i', strtotime((string) $topic->last_post_at))) : '—' ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <?php if (method_exists($topics, 'links')): ?>
            <div class="pt-4"><?= $topics->links() ?></div>
        <?php endif; ?>
    </div>

    <aside class="space-y-3 lg:sticky lg:top-20 lg:self-start">
        <?php if (!empty($can_create)): ?>
            <a href="<?= e(to('plugins.forum.topic.create', ['category' => $category->slug])) ?>" class="forum-btn-primary w-full">
                <i data-lucide="plus" class="size-4"></i>
                Novo tópico
            </a>
        <?php endif; ?>
        <?php if (auth_check()): ?>
            <a href="<?= e(to('user.forum.profile')) ?>" class="forum-btn-ghost w-full">
                <i data-lucide="user-round" class="size-4"></i>
                Meu avatar e assinatura
            </a>
        <?php endif; ?>
        <a href="<?= e(to('plugins.forum')) ?>" class="forum-btn-ghost w-full">
            <i data-lucide="arrow-left" class="size-4"></i>
            Voltar ao fórum
        </a>
    </aside>
</div>
