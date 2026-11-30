<?php if (!empty($not_found)): ?>
    <div class="rounded-md border border-[var(--forum-border)] bg-[var(--forum-panel)] px-6 py-14 text-center">
        <p class="text-sm text-[var(--forum-muted)]">Perfil não encontrado.</p>
        <a href="<?= e(to('plugins.forum')) ?>" class="forum-btn-ghost mt-4 inline-flex">Voltar ao fórum</a>
    </div>
<?php
    return;
endif;

$avatarUrl = $member->avatar_path ? src($member->avatar_path) : null;
$role = $member->role ?? null;
$bio = trim((string) ($member->bio ?? ''));
?>

<div
    class="mx-auto max-w-3xl space-y-5"
    <?php if (!empty($can_ban)): ?>
    x-data="{ banOpen: false, duration: '7' }"
    <?php endif; ?>
>
    <section class="overflow-hidden rounded-md border border-[var(--forum-border)] bg-[var(--forum-panel)]">
        <div class="forum-lorencia">
            <h1 class="forum-lorencia__title">Perfil</h1>
        </div>

        <div class="flex flex-col gap-5 p-5 sm:flex-row sm:items-start">
            <div class="flex shrink-0 flex-col items-center gap-3 sm:w-40">
                <div class="flex size-24 items-center justify-center overflow-hidden rounded-md border border-[var(--forum-border)] bg-[var(--forum-elevated)]">
                    <?php if ($avatarUrl): ?>
                        <img loading="lazy" decoding="async" src="<?= e($avatarUrl) ?>" alt="" class="size-full object-cover">
                    <?php else: ?>
                        <i data-lucide="user" class="size-10 text-[var(--forum-muted)]"></i>
                    <?php endif; ?>
                </div>
                <?= view('forum.web._role_badge', ['role' => $role, 'size' => 'md']) ?>
            </div>

            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h2 class="truncate text-2xl font-semibold tracking-tight text-[var(--forum-text)]"><?= e($display) ?></h2>
                        <p class="mt-1 text-[12px] text-[var(--forum-muted)]">
                            Conta <span class="text-[var(--forum-subtle)]"><?= e($account) ?></span>
                            <?php if (!empty($memb_name) && strcasecmp((string) $memb_name, (string) $display) !== 0): ?>
                                · <?= e($memb_name) ?>
                            <?php endif; ?>
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <?php if (!empty($is_own)): ?>
                            <a href="<?= e(to('user.forum.profile')) ?>" class="forum-btn-ghost !min-h-9 !text-[11px]">
                                <i data-lucide="pencil" class="size-3.5"></i> Editar perfil
                            </a>
                        <?php endif; ?>
                        <?php if (!empty($can_ban)): ?>
                            <?php if (!empty($is_banned)): ?>
                                <form method="POST" action="<?= e(to('plugins.forum.unban')) ?>"
                                    data-forum-confirm="O membro voltará a poder postar e responder no fórum."
                                    data-confirm-title="Desbanir membro?"
                                    data-confirm-ok="Desbanir"
                                    data-confirm-variant="success">
                                    <?= csrf() ?>
                                    <input type="hidden" name="account" value="<?= e($account) ?>">
                                    <button type="submit" class="forum-btn-ghost !min-h-9 !border-emerald-800/50 !text-[11px] !text-emerald-300">
                                        <i data-lucide="shield-off" class="size-3.5"></i> Desbanir
                                    </button>
                                </form>
                            <?php else: ?>
                                <button type="button" @click="banOpen = true"
                                    class="forum-btn-ghost !min-h-9 !border-red-900/50 !text-[11px] !text-red-300">
                                    <i data-lucide="ban" class="size-3.5"></i> Banir
                                </button>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (!empty($is_banned)): ?>
                    <div class="mt-4 rounded-md border border-red-900/40 bg-red-950/25 px-3 py-2.5 text-sm text-red-200">
                        <p class="font-semibold">Banido do fórum</p>
                        <p class="mt-0.5 text-[12px] text-red-300/90">
                            Até <?= $member->banned_until ? e(date('d/m/Y H:i', strtotime((string) $member->banned_until))) : '—' ?>
                            <?php if ($member->ban_reason): ?>
                                · <?= e($member->ban_reason) ?>
                            <?php endif; ?>
                        </p>
                    </div>
                <?php endif; ?>

                <div class="mt-4 grid grid-cols-2 gap-3 sm:max-w-xs">
                    <div class="rounded-md border border-[var(--forum-border)] bg-black/25 px-3 py-2.5 text-center">
                        <p class="text-lg font-semibold tabular-nums text-[var(--forum-text)]"><?= e((int) $member->topics_count) ?></p>
                        <p class="text-[10px] uppercase tracking-wider text-[var(--forum-muted)]">Tópicos</p>
                    </div>
                    <div class="rounded-md border border-[var(--forum-border)] bg-black/25 px-3 py-2.5 text-center">
                        <p class="text-lg font-semibold tabular-nums text-[var(--forum-text)]"><?= e((int) $member->posts_count) ?></p>
                        <p class="text-[10px] uppercase tracking-wider text-[var(--forum-muted)]">Posts</p>
                    </div>
                </div>

                <?php if (!empty($main_character)): ?>
                    <a href="<?= e($main_character['url']) ?>" class="forum-char-chip mt-4 !max-w-xs">
                        <span class="forum-char-chip__v">
                            <span class="forum-char-chip__name"><?= e($main_character['name']) ?></span>
                            <span class="forum-char-chip__class"><?= e($main_character['class_name']) ?></span>
                        </span>
                    </a>
                <?php endif; ?>

                <div class="mt-5">
                    <p class="forum-section-bar mb-2 text-[11px] font-semibold uppercase tracking-wider text-[var(--forum-muted)]">Bio</p>
                    <?php if ($bio !== ''): ?>
                        <p class="whitespace-pre-wrap text-sm leading-relaxed text-[var(--forum-subtle)]"><?= e($bio) ?></p>
                    <?php else: ?>
                        <p class="text-sm text-[var(--forum-muted)]">Nenhuma bio ainda.</p>
                    <?php endif; ?>
                </div>

                <?php if (!empty($member->signature_html)): ?>
                    <div class="mt-5 border-t border-[var(--forum-border)] pt-4">
                        <p class="forum-section-bar mb-2 text-[11px] font-semibold uppercase tracking-wider text-[var(--forum-muted)]">Assinatura</p>
                        <div class="forum-post-body text-sm text-[var(--forum-subtle)]">
                            <?= $member->signature_html ?>
                        </div>
                    </div>
                <?php endif; ?>

                <p class="mt-4 text-[11px] text-[var(--forum-muted)]">
                    No fórum desde
                    <?= $member->created_at ? e(date('d/m/Y', strtotime((string) $member->created_at))) : '—' ?>
                </p>
            </div>
        </div>
    </section>

    <div class="grid gap-5 md:grid-cols-2">
        <section class="rounded-md border border-[var(--forum-border)] bg-[var(--forum-panel)] p-4">
            <h3 class="forum-section-bar mb-3 text-[11px] font-semibold uppercase tracking-wider text-[var(--forum-muted)]">
                Tópicos recentes
            </h3>
            <?php if (count($recent_topics) === 0): ?>
                <p class="text-xs text-[var(--forum-muted)]">Nenhum tópico.</p>
            <?php else: ?>
                <ul class="space-y-2.5">
                    <?php foreach ($recent_topics as $t): ?>
                        <li>
                            <a href="<?= e(to('plugins.forum.topic', ['slug' => $t->slug])) ?>"
                                class="block text-[13px] font-medium text-[var(--forum-text)] hover:text-[var(--forum-link)]">
                                <?= e($t->title) ?>
                            </a>
                            <p class="text-[11px] text-[var(--forum-muted)]">
                                <?= $t->created_at ? e(date('d/m/Y H:i', strtotime((string) $t->created_at))) : '—' ?>
                            </p>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="rounded-md border border-[var(--forum-border)] bg-[var(--forum-panel)] p-4">
            <h3 class="forum-section-bar mb-3 text-[11px] font-semibold uppercase tracking-wider text-[var(--forum-muted)]">
                Posts recentes
            </h3>
            <?php if (count($recent_posts) === 0): ?>
                <p class="text-xs text-[var(--forum-muted)]">Nenhum post.</p>
            <?php else: ?>
                <ul class="space-y-2.5">
                    <?php foreach ($recent_posts as $p): ?>
                        <?php $pSlug = $post_topic_slugs[strtolower((string) $p->topic_id)] ?? null; ?>
                        <?php if ($pSlug === null) continue; // tópico removido ?>
                        <li>
                            <a href="<?= e(to('plugins.forum.topic', ['slug' => $pSlug])) ?>#p-<?= e($p->id) ?>"
                                class="block text-[13px] text-[var(--forum-subtle)] hover:text-[var(--forum-link)]">
                                <?= e(\MUCRM\modules\forum\support\forum_html::truncate_plain($p->body_html ?? '', 90)) ?>
                            </a>
                            <p class="text-[11px] text-[var(--forum-muted)]">
                                <?= $p->created_at ? e(date('d/m/Y H:i', strtotime((string) $p->created_at))) : '—' ?>
                            </p>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>

    <?php if (!empty($can_ban) && empty($is_banned)): ?>
        <div x-show="banOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm"
            @keydown.escape.window="banOpen = false">
            <div class="w-full max-w-md rounded-md border border-[var(--forum-border)] bg-[var(--forum-panel)] p-5 shadow-2xl"
                @click.outside="banOpen = false">
                <div class="mb-4 flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-base font-semibold text-[var(--forum-text)]">Banir do fórum</h3>
                        <p class="mt-1 text-[12px] text-[var(--forum-muted)]">
                            <?= e($display) ?> · conta <?= e($account) ?>
                        </p>
                    </div>
                    <button type="button" @click="banOpen = false" class="text-[var(--forum-muted)] hover:text-[var(--forum-text)]">
                        <i data-lucide="x" class="size-4"></i>
                    </button>
                </div>

                <form method="POST" action="<?= e(to('plugins.forum.ban')) ?>" class="space-y-4">
                    <?= csrf() ?>
                    <input type="hidden" name="account" value="<?= e($account) ?>">
                    <input type="hidden" name="return_to" value="profile">
                    <input type="hidden" name="duration" :value="duration">

                    <div>
                        <label class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-[var(--forum-muted)]">Tempo</label>
                        <div class="grid grid-cols-3 gap-2">
                            <?php
                            $opts = [
                                '1' => '1 dia',
                                '3' => '3 dias',
                                '7' => '7 dias',
                                '30' => '30 dias',
                                '90' => '90 dias',
                                'permanent' => 'Permanente',
                            ];
                            foreach ($opts as $val => $label):
                            ?>
                                <button type="button"
                                    @click="duration = '<?= e($val) ?>'"
                                    class="rounded-md border px-2 py-2 text-[11px] font-medium transition-colors"
                                    :class="duration === '<?= e($val) ?>'
                                        ? 'border-[var(--forum-accent)] bg-[var(--forum-accent-soft)] text-[var(--forum-accent)]'
                                        : 'border-[var(--forum-border)] text-[var(--forum-subtle)] hover:bg-[var(--forum-elevated)]'">
                                    <?= e($label) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-[var(--forum-muted)]">
                            Motivo <span class="text-red-400">*</span>
                        </label>
                        <textarea name="reason" required maxlength="500" rows="3"
                            placeholder="Ex.: flood, ofensas, spam…"
                            class="w-full rounded-md border border-[var(--forum-border)] bg-black/40 px-3 py-2 text-sm text-[var(--forum-text)] outline-none placeholder:text-[var(--forum-muted)] focus:border-[var(--forum-accent)]"></textarea>
                        <p class="mt-1 text-[11px] text-[var(--forum-muted)]">Fica registrado no log do painel admin.</p>
                    </div>

                    <div class="flex justify-end gap-2 pt-1">
                        <button type="button" @click="banOpen = false" class="forum-btn-ghost !min-h-9 !text-[11px]">Cancelar</button>
                        <button type="submit" class="forum-btn-primary !min-h-9 !border-red-800/50 !bg-red-950/40 !text-red-200 !text-[11px]">
                            Confirmar ban
                        </button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>
