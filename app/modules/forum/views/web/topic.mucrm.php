<div
    <?php if (!empty($can_reply)): ?>
    x-data="forumTrixEditor({ editorId: 'forum_reply_trix' })"
    <?php endif; ?>>

    <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-[var(--forum-border)] pb-5">
        <div class="min-w-0 flex-1">
            <div class="mb-2 flex flex-wrap items-center gap-2">
                <?php if ((int) $topic->is_pinned === 1): ?>
                    <span class="forum-tag bg-[var(--forum-accent-soft)] text-[var(--forum-accent)]">Fixado</span>
                <?php endif; ?>
                <?php if ((int) $topic->is_locked === 1): ?>
                    <span class="forum-tag bg-[#1a1a1a] text-[var(--forum-muted)]">Trancado</span>
                <?php endif; ?>
                <?= view('forum.web._topic_tag', [
                    'tag'   => $topic_tag ?? null,
                    'label' => $topic->label ?? null,
                ]) ?>
            </div>
            <h1 class="text-2xl font-semibold tracking-tight text-[var(--forum-text)] sm:text-3xl"><?= e($topic->title) ?></h1>
            <p class="mt-2 text-[13px] text-[var(--forum-muted)]">
                em
                <a href="<?= e(to('plugins.forum.category', ['category' => $category->slug])) ?>"
                    class="font-medium text-[var(--forum-link)] hover:underline"><?= e($category->name) ?></a>
                · <?= e((int) $topic->views_count) ?> views
                · <?= e((int) $topic->replies_count) ?> respostas
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="<?= e(to('plugins.forum.category', ['category' => $category->slug])) ?>" class="forum-btn-ghost !min-h-9 !px-3">
                <i data-lucide="arrow-left" class="size-3.5"></i> Voltar
            </a>
            <?php if (!empty($can_edit_topic)): ?>
                <a href="<?= e(to('plugins.forum.topic.edit', ['topic' => $topic->id])) ?>" class="forum-btn-ghost !min-h-9 !px-3">
                    Editar
                </a>
            <?php endif; ?>
            <?php if (!empty($can_lock)): ?>
                <form method="POST" action="<?= e(to('plugins.forum.lock', ['topic' => $topic->id])) ?>">
                    <?= csrf() ?>
                    <button type="submit" class="forum-btn-ghost !min-h-9 !px-3">
                        <i data-lucide="lock" class="size-3.5"></i> Fechar tópico
                    </button>
                </form>
            <?php endif; ?>
            <?php if (!empty($can_unlock)): ?>
                <form method="POST" action="<?= e(to('plugins.forum.unlock', ['topic' => $topic->id])) ?>">
                    <?= csrf() ?>
                    <button type="submit" class="forum-btn-ghost !min-h-9 !px-3">
                        <i data-lucide="unlock" class="size-3.5"></i> Reabrir
                    </button>
                </form>
            <?php elseif ((int) $topic->is_locked === 1 && (int) ($topic->staff_locked ?? 0) === 1): ?>
                <span class="inline-flex h-9 items-center gap-1.5 rounded-md border border-[var(--forum-border)] px-3 text-[11px] text-[var(--forum-muted)]"
                    title="Trancado pela equipe">
                    <i data-lucide="lock" class="size-3.5"></i> Fechado pela equipe
                </span>
            <?php endif; ?>
            <?php if (!empty($can_manage)): ?>
                <form method="POST" action="<?= e(to('plugins.forum.pin', ['topic' => $topic->id])) ?>">
                    <?= csrf() ?>
                    <button type="submit" class="forum-btn-ghost !min-h-9 !px-3">
                        <?= (int) $topic->is_pinned === 1 ? 'Desafixar' : 'Fixar' ?>
                    </button>
                </form>
                <form method="POST" action="<?= e(to('plugins.forum.topic.delete', ['topic' => $topic->id])) ?>"
                    data-forum-confirm="O tópico e todas as respostas serão apagados. Essa ação não pode ser desfeita."
                    data-confirm-title="Excluir tópico?"
                    data-confirm-ok="Excluir tópico"
                    data-confirm-variant="danger">
                    <?= csrf() ?> <?= method('DELETE') ?>
                    <button type="submit" class="forum-btn-ghost !min-h-9 !border-red-900/50 !px-3 !text-red-300">Excluir</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <div class="space-y-4">
        <?php foreach ($posts as $i => $post): ?>
            <?php
            $author = $members[$post->account] ?? null;
            $role   = $author?->role;
            $avatar = ($author && $author->avatar_path) ? src($author->avatar_path) : null;
            $likedPost = !empty($liked[$post->id]);
            $canEditThis = $account
                ? \MUCRM\modules\forum\support\forum_permission_service::can_edit_post($post, $account)
                : false;
            $canBanAuthor = !empty($can_ban)
                && $account
                && strcasecmp((string) $post->account, (string) $account) !== 0
                && !($role && (int) $role->is_staff === 1);
            ?>
            <article id="p-<?= e($post->id) ?>" class="overflow-hidden rounded-md border border-[var(--forum-border)] bg-[var(--forum-panel)]">
                <div class="grid sm:grid-cols-[180px_minmax(0,1fr)]">
                    <aside class="border-b border-[var(--forum-border)] bg-black/30 p-4 sm:border-b-0 sm:border-r">
                        <div class="flex flex-row items-center gap-3 sm:flex-col sm:items-center sm:text-center">
                            <div class="flex size-14 shrink-0 items-center justify-center overflow-hidden rounded border border-[var(--forum-border)] bg-[var(--forum-elevated)] sm:size-16">
                                <?php if ($avatar): ?>
                                    <img loading="lazy" decoding="async" src="<?= e($avatar) ?>" alt="" class="size-full object-cover">
                                <?php else: ?>
                                    <i data-lucide="user" class="size-6 text-[var(--forum-muted)]"></i>
                                <?php endif; ?>
                            </div>

                            <div class="min-w-0 sm:w-full sm:flex sm:flex-col sm:items-center">
                                <a href="<?= e(to('plugins.forum.member', ['account' => $post->account])) ?>"
                                    class="truncate text-[13px] font-semibold text-[var(--forum-text)] hover:text-[var(--forum-link)] hover:underline">
                                    <?= e($display_names[$post->account] ?? $post->account) ?>
                                </a>
                                <?= view('forum.web._role_badge', ['role' => $role, 'size' => 'md']) ?>
                                <?php
                                $mainChar = $main_characters[(string) $post->account] ?? null;
                                if ($mainChar):
                                ?>
                                    <a href="<?= e($mainChar['url']) ?>" class="forum-char-chip" title="Ver personagem">
                                        <span class="forum-char-chip__v">
                                            <span class="forum-char-chip__name"><?= e($mainChar['name']) ?></span>
                                            <span class="forum-char-chip__class"><?= e($mainChar['class_name']) ?></span>
                                        </span>
                                    </a>
                                <?php endif; ?>
                                <?php if ($canBanAuthor): ?>
                                    <a href="<?= e(to('plugins.forum.member', ['account' => $post->account])) ?>"
                                        class="mt-3 text-[10px] font-semibold uppercase tracking-wide text-red-400 hover:underline">
                                        Banir no perfil
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </aside>

                    <div class="flex min-w-0 flex-col">
                        <div class="flex items-center justify-between gap-2 border-b border-[var(--forum-border)] px-4 py-2 text-[11px] text-[var(--forum-muted)]">
                            <span>#<?= e($i + 1) ?> · <?= $post->created_at ? e(date('d/m/Y H:i', strtotime((string) $post->created_at))) : '—' ?></span>
                            <div class="flex items-center gap-3">
                                <?php if ($canEditThis): ?>
                                    <a href="<?= e(to('plugins.forum.post.edit', ['post' => $post->id])) ?>" class="hover:text-[var(--forum-link)] hover:underline">Editar</a>
                                <?php endif; ?>
                                <?php if (!empty($can_delete_post) && (int) $post->is_first !== 1): ?>
                                    <form method="POST" action="<?= e(to('plugins.forum.post.delete', ['post' => $post->id])) ?>"
                                        data-forum-confirm="Esta mensagem será apagada. Essa ação não pode ser desfeita."
                                        data-confirm-title="Excluir mensagem?"
                                        data-confirm-ok="Excluir"
                                        data-confirm-variant="danger">
                                        <?= csrf() ?> <?= method('DELETE') ?>
                                        <button type="submit" class="text-red-400 hover:underline">Excluir</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="forum-post-body flex-1 px-4 py-4">
                            <?= \MUCRM\modules\forum\support\forum_html::display($post->body_html ?? '') ?>
                        </div>

                        <?php if ($author && $author->signature_html): ?>
                            <div class="border-t border-[var(--forum-border)] px-4 py-3 text-[12px] text-[var(--forum-muted)]">
                                <?= $author->signature_html ?>
                            </div>
                        <?php endif; ?>

                        <div class="flex items-center gap-2 px-4 pb-3 pt-1">
                            <?php if (auth_check()): ?>
                                <form method="POST" action="<?= e(to('plugins.forum.like', ['post' => $post->id])) ?>"
                                    x-data="{ liked: <?= $likedPost ? 'true' : 'false' ?>, count: <?= (int) $post->likes_count ?>, busy: false }"
                                    @submit.prevent="
                                        if (liked || busy) return;
                                        busy = true;
                                        fetch($el.action, {
                                            method: 'POST',
                                            headers: {
                                                'X-Requested-With': 'XMLHttpRequest',
                                                'Accept': 'application/json',
                                                'X-CSRF-TOKEN': <?= e(json_encode((string) csrf_token())) ?>
                                            },
                                            body: new FormData($el)
                                        }).then(r => r.json()).then(j => {
                                            if (j.ok) { liked = true; count = j.likes_count; }
                                        }).finally(() => { busy = false; })
                                    ">
                                    <?= csrf() ?>
                                    <button type="submit"
                                        class="inline-flex items-center gap-1.5 text-[12px] transition-colors"
                                        :disabled="liked || busy"
                                        :class="liked
                                            ? 'cursor-default text-[var(--forum-accent)]'
                                            : 'text-[var(--forum-muted)] hover:text-[var(--forum-text)]'"
                                        :title="liked ? 'Você já curtiu' : 'Gostei'">
                                        <i data-lucide="heart" class="size-3.5" :fill="liked ? 'currentColor' : 'none'"></i>
                                        <span x-text="count"></span>
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1.5 text-[12px] text-[var(--forum-muted)]">
                                    <i data-lucide="heart" class="size-3.5"></i>
                                    <?= e((int) $post->likes_count) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>

        <?php if (!empty($can_reply)): ?>
            <section class="rounded-md border border-[var(--forum-border)] bg-[var(--forum-panel)] p-4 sm:p-5">
                <div class="forum-section-bar mb-4 text-[11px] font-semibold uppercase tracking-wider text-[var(--forum-muted)]">
                    Responder
                </div>
                <form method="POST" action="<?= e(to('plugins.forum.reply', ['topic' => $topic->id])) ?>" class="space-y-4">
                    <?= csrf() ?>
                    <div>
                        <div class="mb-2 flex flex-wrap gap-2">
                            <?= view('forum.web._editor_tools') ?>
                        </div>
                        <input id="forum_reply_body" type="hidden" name="body" value="<?= e(old('body', '')) ?>">
                        <trix-editor input="forum_reply_body" id="forum_reply_trix" class="rounded-md text-sm"></trix-editor>
                        <p class="mt-1.5 text-[11px] text-red-400" x-show="error" x-text="error" x-cloak></p>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <p class="text-[12px] text-[var(--forum-muted)]">
                            Postando como <span class="font-semibold text-[var(--forum-text)]"><?= e((string) ($my_display ?? $account ?? '')) ?></span>
                        </p>
                        <button type="submit" class="forum-btn-primary">Publicar resposta</button>
                    </div>
                </form>
            </section>
        <?php elseif ((int) $topic->is_locked === 1): ?>
            <p class="rounded-md border border-amber-900/40 bg-amber-950/20 px-4 py-3 text-sm text-amber-200">
                <?php if ((int) ($topic->staff_locked ?? 0) === 1): ?>
                    Este tópico foi fechado pela equipe. Novas respostas estão bloqueadas.
                <?php else: ?>
                    Este tópico está fechado pelo autor. Novas respostas estão bloqueadas.
                <?php endif; ?>
            </p>
        <?php elseif (!auth_check()): ?>
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-md border border-[var(--forum-border)] bg-[var(--forum-panel)] px-4 py-4">
                <p class="text-sm text-[var(--forum-muted)]">Faça login para responder neste tópico.</p>
                <a href="<?= e(to('login')) ?>" class="forum-btn-primary">Entrar</a>
            </div>
        <?php endif; ?>
    </div>
</div>
