<?php
$newTopicUrl = $first_creatable
    ? to('plugins.forum.topic.create', ['category' => $first_creatable->slug])
    : '#';
$avatarUrl = ($member && $member->avatar_path) ? src($member->avatar_path) : null;

$forumMonth = static function (?string $dt): string {
    if (!$dt) {
        return '—';
    }
    $ts = strtotime($dt);
    if (!$ts) {
        return '—';
    }
    $months = [
        1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril',
        5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto',
        9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro',
    ];
    $m = (int) date('n', $ts);

    return date('j', $ts) . ' de ' . ($months[$m] ?? date('m', $ts));
};
?>

<div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_280px]">
    <div class="min-w-0 space-y-5">
        <?php if (count($tree) === 0): ?>
            <div class="rounded-md border border-[var(--forum-border)] bg-[var(--forum-panel)] px-6 py-14 text-center">
                <p class="text-sm text-[var(--forum-muted)]">Nenhuma categoria pública disponível.</p>
                <p class="mt-1 text-xs text-[var(--forum-muted)]">O admin precisa criar seções e subcategorias no painel.</p>
            </div>
        <?php else: ?>
            <?php foreach ($tree as $block): ?>
                <?php $section = $block['section']; ?>
                <section class="overflow-hidden rounded-md border border-[var(--forum-border)] bg-[var(--forum-panel)]">
                    <div class="forum-lorencia">
                        <h2 class="forum-lorencia__title min-w-0">
                            <span class="truncate"><?= e($section->name) ?></span>
                        </h2>
                        <div class="flex min-w-0 items-center gap-3">
                            <?php if ($section->description): ?>
                                <p class="forum-lorencia__desc hidden md:block"><?= e($section->description) ?></p>
                            <?php endif; ?>
                            <i data-lucide="chevron-down" class="forum-lorencia__chevron size-4"></i>
                        </div>
                    </div>

                    <?php if (count($block['children']) === 0): ?>
                        <p class="px-4 py-8 text-center text-xs text-[var(--forum-muted)]">Nenhuma subcategoria.</p>
                    <?php else: ?>
                        <?php foreach ($block['children'] as $row): ?>
                            <?php
                            $cat = $row['category'];
                            $last = $row['last_topic'];
                            $staffOnly = !empty($row['staff_only']);
                            ?>
                            <a href="<?= e(to('plugins.forum.category', ['category' => $cat->slug])) ?>"
                                class="forum-row-divider grid gap-3 px-4 py-4 transition-colors last:border-b-0 hover:bg-[var(--forum-elevated)]/60 sm:grid-cols-[minmax(0,1.55fr)_72px_minmax(11rem,1fr)] sm:items-center">
                                <div class="flex min-w-0 items-start gap-3.5">
                                    <span class="relative mt-0.5 shrink-0">
                                        <?= view('forum.web._category_icon', ['category' => $cat, 'size' => 'md']) ?>
                                        <?php if ($staffOnly): ?>
                                            <span class="absolute -bottom-0.5 -right-0.5 flex size-4 items-center justify-center rounded-full border border-[var(--forum-border)] bg-[var(--forum-elevated)] text-[var(--forum-muted)]"
                                                title="Somente a equipe pode postar">
                                                <i data-lucide="lock" class="size-2.5"></i>
                                            </span>
                                        <?php endif; ?>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="flex min-w-0 items-center gap-1.5 text-[15px] font-semibold text-[var(--forum-text)]">
                                            <span class="truncate"><?= e($cat->name) ?></span>
                                            <?php if ($staffOnly): ?>
                                                <i data-lucide="lock" class="size-3.5 shrink-0 text-[var(--forum-muted)]" title="Somente a equipe pode postar"></i>
                                            <?php endif; ?>
                                        </p>
                                        <?php if ($cat->description): ?>
                                            <p class="mt-1 line-clamp-2 text-[12px] leading-relaxed text-[var(--forum-muted)]"><?= e($cat->description) ?></p>
                                        <?php elseif ($staffOnly): ?>
                                            <p class="mt-1 text-[11px] text-[var(--forum-muted)]">Área restrita — só a equipe posta aqui.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="text-center sm:px-1">
                                    <p class="text-base font-semibold tabular-nums text-[var(--forum-text)]"><?= e((int) $row['topics_count']) ?></p>
                                    <p class="text-[10px] font-medium uppercase tracking-wider text-[var(--forum-muted)]">Posts</p>
                                </div>

                                <div class="min-w-0">
                                    <?php if ($last): ?>
                                        <div class="forum-last-card">
                                            <p class="truncate text-[12px] font-semibold text-[var(--forum-text)]"><?= e($last['title']) ?></p>
                                            <p class="mt-0.5 truncate text-[11px] text-[var(--forum-muted)]">
                                                <?php $lastAcc = (string) ($last['last_post_account'] ?? ''); ?>
                                                Por <?= e($display_names[$lastAcc] ?? $lastAcc) ?>,
                                                <?= e($forumMonth($last['last_post_at'] ?? null)) ?>
                                            </p>
                                        </div>
                                    <?php else: ?>
                                        <div class="forum-last-card text-[12px] text-[var(--forum-muted)]">Sem atividade</div>
                                    <?php endif; ?>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </section>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <aside class="space-y-4 lg:sticky lg:top-20 lg:self-start">
        <div class="space-y-2">
            <a href="<?= e((string) $newTopicUrl) ?>"
                class="forum-btn-primary w-full <?= $first_creatable ? '' : 'pointer-events-none opacity-40' ?>">
                <i data-lucide="plus" class="size-4"></i>
                Novo tópico
            </a>
            <?php if (auth_check()): ?>
                <a href="<?= e(to('user.forum.profile')) ?>" class="forum-btn-ghost w-full">
                    <?php if ($avatarUrl): ?>
                        <img loading="lazy" decoding="async" src="<?= e($avatarUrl) ?>" alt="" class="size-5 rounded object-cover">
                    <?php else: ?>
                        <i data-lucide="user-round" class="size-4"></i>
                    <?php endif; ?>
                    Meu avatar e assinatura
                </a>
            <?php else: ?>
                <a href="<?= e(to('home')) ?>" class="forum-btn-ghost w-full">
                    <i data-lucide="log-in" class="size-4"></i>
                    Entrar para participar
                </a>
            <?php endif; ?>
        </div>

        <section class="rounded-md border border-[var(--forum-border)] bg-[var(--forum-panel)] p-4">
            <h3 class="forum-section-bar mb-3 text-[11px] font-semibold uppercase tracking-wider text-[var(--forum-muted)]">
                Tópicos recentes
            </h3>
            <?php if (count($recent) === 0): ?>
                <p class="text-xs text-[var(--forum-muted)]">Nenhum tópico ainda.</p>
            <?php else: ?>
                <ul class="space-y-3">
                    <?php foreach ($recent as $t): ?>
                        <li>
                            <?= view('forum.web._topic_tag', [
                                'tag'   => ($tags_map[(string) ($t->tag_id ?? '')] ?? null),
                                'label' => $t->label ?? null,
                                'class' => 'mb-1',
                            ]) ?>
                            <a href="<?= e(to('plugins.forum.topic', ['slug' => $t->slug])) ?>"
                                class="block text-[13px] font-medium leading-snug text-[var(--forum-text)] hover:text-[var(--forum-link)]">
                                <?= e($t->title) ?>
                            </a>
                            <?php $recentAcc = (string) ($t->last_post_account ?: $t->account); ?>
                            <p class="mt-0.5 text-[11px] text-[var(--forum-muted)]">
                                <?= e($display_names[$recentAcc] ?? $recentAcc) ?>
                                · <?= $t->last_post_at ? e(date('d/m H:i', strtotime((string) $t->last_post_at))) : '—' ?>
                            </p>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="rounded-md border border-[var(--forum-border)] bg-[var(--forum-panel)] p-4">
            <h3 class="forum-section-bar mb-3 text-[11px] font-semibold uppercase tracking-wider text-[var(--forum-muted)]">
                Estatísticas
            </h3>
            <dl class="space-y-2.5 text-[13px]">
                <?php
                $statRows = [
                    ['Membros', $stats['members'] ?? 0],
                    ['Online no jogo', $stats['online'] ?? 0],
                    ['Tópicos', $stats['topics'] ?? 0],
                    ['Posts', $stats['posts'] ?? 0],
                ];
                foreach ($statRows as [$label, $value]):
                ?>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-[var(--forum-muted)]"><?= e($label) ?></dt>
                        <dd class="font-semibold text-[var(--forum-text)]"><?= e(number_format((int) $value, 0, ',', '.')) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </section>
    </aside>
</div>
