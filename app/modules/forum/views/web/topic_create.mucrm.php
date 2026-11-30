<div x-data="forumTrixEditor({ editorId: 'forum_topic_trix' })">

    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-[var(--forum-text)] sm:text-3xl">Novo tópico</h1>
        <p class="mt-1.5 text-sm text-[var(--forum-muted)]">
            Publicando em <span class="font-semibold text-[var(--forum-accent)]"><?= e($category->name) ?></span>.
            Use um título que resuma o assunto.
        </p>
    </div>

    <form method="POST" action="<?= e(to('plugins.forum.topic.store', ['category' => $category->slug])) ?>"
        class="overflow-hidden rounded-md border border-[var(--forum-border)] bg-[var(--forum-panel)]">
        <?= csrf() ?>

        <div class="border-b border-[var(--forum-border)] bg-[var(--forum-elevated)] px-4 py-2.5 sm:px-5">
            <div class="forum-section-bar text-[11px] font-semibold uppercase tracking-wider text-[var(--forum-muted)]">
                Seu tópico
            </div>
        </div>

        <div class="space-y-5 p-4 sm:p-5">
            <div>
                <label class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-[var(--forum-muted)]">Título</label>
                <input type="text" name="title" value="<?= e(old('title', '')) ?>" maxlength="150" required
                    class="h-11 w-full rounded-md border border-[var(--forum-border)] bg-black/40 px-3 text-sm text-[var(--forum-text)] outline-none placeholder:text-[var(--forum-muted)] focus:border-[var(--forum-accent)]"
                    placeholder="Ex.: Como faço para resetar meu personagem?">
            </div>

            <?= view('forum.web._tag_picker', [
                'tags'     => $tags ?? [],
                'selected' => old('tag_id', ''),
            ]) ?>

            <div>
                <div class="mb-1.5 flex flex-wrap items-center justify-between gap-2">
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-[var(--forum-muted)]">Mensagem</label>
                    <?= view('forum.web._editor_tools') ?>
                </div>
                <input id="forum_topic_body" type="hidden" name="body" value="<?= e(old('body', '')) ?>">
                <trix-editor input="forum_topic_body" id="forum_topic_trix" class="rounded-md text-sm" placeholder="Descreva com detalhes…"></trix-editor>
                <p class="mt-1.5 text-[11px] text-red-400" x-show="error" x-text="error" x-cloak></p>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[var(--forum-border)] px-4 py-4 sm:px-5">
            <p class="text-[12px] text-[var(--forum-muted)]">
                Postando como <span class="font-semibold text-[var(--forum-text)]"><?= e((string) ($my_display ?? auth()->memb___id)) ?></span>
            </p>
            <div class="flex flex-wrap gap-2">
                <a href="<?= e(to('plugins.forum.category', ['category' => $category->slug])) ?>" class="forum-btn-ghost">
                    Cancelar
                </a>
                <button type="submit" class="forum-btn-primary">Publicar tópico</button>
            </div>
        </div>
    </form>
</div>
