<div class="border border-zinc-900 rounded overflow-hidden bg-zinc-950">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => $title]) ?>
    </div>
    <div class="p-3">
        <?= $content ?? '' ?>
    </div>
</div>
