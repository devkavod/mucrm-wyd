<div x-data="forumTrixEditor({ editorId: 'forum_topic_edit_trix' })">

    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-[var(--forum-text)] sm:text-3xl">Editar tópico</h1>
        <p class="mt-1.5 text-sm text-[var(--forum-muted)]">
            Em <span class="font-semibold text-[var(--forum-accent)]"><?= e($category->name) ?></span>
        </p>
    </div>

    <form method="POST" action="<?= e(to('plugins.forum.topic.update', ['topic' => $topic->id])) ?>"
        class="overflow-hidden rounded-md border border-[var(--forum-border)] bg-[var(--forum-panel)]">
        <?= csrf() ?>

        <div class="space-y-5 p-4 sm:p-5">
            <div>
                <label class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-[var(--forum-muted)]">Título</label>
                <input type="text" name="title" value="<?= e(old('title', $topic->title)) ?>" maxlength="150" required
                    class="h-11 w-full rounded-md border border-[var(--forum-border)] bg-black/40 px-3 text-sm text-[var(--forum-text)] outline-none focus:border-[var(--forum-accent)]">
            </div>

            <?= view('forum.web._tag_picker', [
                'tags'     => $tags ?? [],
                'selected' => old('tag_id', $topic->tag_id ?? ''),
            ]) ?>

            <?php if ($first): ?>
                <div>
                    <div class="mb-1.5 flex flex-wrap items-center justify-between gap-2">
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-[var(--forum-muted)]">Mensagem inicial</label>
                        <?= view('forum.web._editor_tools') ?>
                    </div>
                    <input id="forum_topic_edit_body" type="hidden" name="body" value="<?= e(old('body', \MUCRM\modules\forum\support\forum_html::for_editor($first->body_html ?? ''))) ?>">
                    <trix-editor input="forum_topic_edit_body" id="forum_topic_edit_trix" class="rounded-md text-sm"></trix-editor>
                    <p class="mt-1.5 text-[11px] text-red-400" x-show="error" x-text="error" x-cloak></p>
                </div>
            <?php endif; ?>
        </div>

        <div class="flex flex-wrap gap-2 border-t border-[var(--forum-border)] px-4 py-4 sm:px-5">
            <a href="<?= e(to('plugins.forum.topic', ['slug' => $topic->slug])) ?>" class="forum-btn-ghost">Cancelar</a>
            <button type="submit" class="forum-btn-primary">Salvar</button>
        </div>
    </form>
</div>
