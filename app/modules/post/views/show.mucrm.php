<div class="bg-zinc-950 text-zinc-400">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => $post->title]) ?>
    </div>

    <div class="flex flex-col gap-0 border-x border-zinc-900 bg-zinc-950">
        <?php if ($post->image): ?>
        <div class="w-full border-b border-zinc-900 p-6">
            <img
                src="<?= e(src('platform/posts/' . $post->image)) ?>"
                alt="<?= e($post->title) ?>"
                class="w-full h-80 lg:h-[450px] object-cover" />
        </div>
        <?php endif; ?>

        <div class="px-6 py-3 bg-zinc-900/20 border-b border-zinc-900 flex flex-wrap items-center gap-3 text-[11px]">
            <div class="flex items-center gap-1.5">
                <span class="text-zinc-600">Postado por</span>
                <span class="text-zinc-200 font-semibold hover:text-amber-500 transition-colors cursor-default">
                    <?= e(config('app.server.name')) ?>
                </span>
            </div>
            <span class="text-zinc-600">|</span>
            <div class="flex items-center gap-1.5">
                <span class="text-zinc-600">em</span>
                <span class="text-zinc-300 font-medium"><?= e($post->created_at->format('d/m/Y H:i')) ?></span>
            </div>
        </div>

        <article class="p-6 lg:p-10 prose prose-invert prose-zinc max-w-none leading-relaxed">
            <div class="text-zinc-300"><?= $post->content ?></div>
        </article>
    </div>

    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Comentários']) ?>
    </div>

    <div class="p-6 flex flex-col gap-4">
        <?php $_i = $comments;

    if (count($_i ?? []) > 0): foreach ($comments as $comment): ?>
        <div class="bg-zinc-900/30 p-5  rounded border border-zinc-900 hover:border-zinc-800 transition-all">
            <div class="flex items-center gap-2 mb-3 text-[11px]">
                <span class="text-zinc-600 font-medium">Por</span>
                <span class="text-zinc-200 font-semibold">Jogador</span>
                <span class="text-zinc-600">|</span>
                <span class="text-zinc-500"><?= e($comment->created_at->format('d/m/Y H:i')) ?></span>
            </div>
            <div class="text-sm text-zinc-400 whitespace-pre-wrap leading-relaxed"><?= e($comment->comment) ?></div>
        </div>
        <?php endforeach;
    else: ?>
        <div class="py-12 border border-dashed border-zinc-900  rounded">
            <p class="text-center text-zinc-600 text-sm">Nenhum comentário por aqui ainda.</p>
        </div>
        <?php endif; ?>
        <?= $comments->links() ?>
    </div>

    <div class="px-6 pb-12">
        <div class="py-4 bg-zinc-900/5 border border-zinc-900/50  rounded text-center">
            <p class="text-xs text-zinc-600 italic">Os comentários estão encerrados para esta publicação.</p>
        </div>
    </div>
</div>