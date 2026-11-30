<div x-data="forumTrixEditor({ editorId: 'forum_edit_trix' })">

    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-[var(--forum-text)] sm:text-3xl">Editar mensagem</h1>
        <p class="mt-1.5 text-sm text-[var(--forum-muted)]">
            Em <span class="font-medium text-[var(--forum-text)]"><?= e($topic->title) ?></span>
        </p>
    </div>

    <form method="POST" action="<?= e(to('plugins.forum.post.update', ['post' => $post->id])) ?>"
        class="rounded-md border border-[var(--forum-border)] bg-[var(--forum-panel)] p-4 sm:p-5">
        <?= csrf() ?>
        <div class="mb-2 flex flex-wrap gap-2">
            <?= view('forum.web._editor_tools') ?>
        </div>
        <input id="forum_edit_body" type="hidden" name="body" value="<?= e(old('body', \MUCRM\modules\forum\support\forum_html::for_editor($post->body_html ?? ''))) ?>">
        <trix-editor input="forum_edit_body" id="forum_edit_trix" class="rounded-md text-sm"></trix-editor>
        <p class="mt-1.5 text-[11px] text-red-400" x-show="error" x-text="error" x-cloak></p>

        <div class="mt-4 flex flex-wrap gap-2">
            <a href="<?= e(to('plugins.forum.topic', ['slug' => $topic->slug])) ?>" class="forum-btn-ghost">Cancelar</a>
            <button type="submit" class="forum-btn-primary">Salvar</button>
        </div>
    </form>
</div>
