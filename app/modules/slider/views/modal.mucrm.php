<?php if (($modals = plug('slider::slider@modals')) && $modals->is_not_empty()): ?>
<div
    x-data="MUCRMModal(<?= e(count($modals)) ?>)"
    x-show="open"
    x-transition.opacity.duration.500ms
    class="fixed inset-0 z-[999] flex items-center -top-6 justify-center p-4 bg-black/80 backdrop-blur-sm"
    x-cloak>
    <div
        @click.away="closeModal()"
        class="relative w-full h-full bg-zinc-900 overflow-hidden rounded-2xl border border-zinc-800 group shadow-2xl flex items-center justify-center"
		style="max-width: <?= e(config('system.images.modal.width', 800)) ?>px; max-height: <?= e(config('system.images.modal.height', 800)) ?>px;"
		>
        <button
            @click="closeModal()"
            class="absolute top-4 right-4 z-[60] p-2 rounded-full bg-zinc-950/50 text-white hover:bg-zinc-800 transition-colors">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>

        <div class="relative w-full h-full">
            <?php foreach ($modals as $index => $modal): ?>
            <div x-show="active === <?= e($index) ?>" x-transition.opacity.duration.1000ms class="absolute inset-0 z-0">
                <img
                    src="<?= e(src('platform/sliders/' . $modal->image)) ?>"
                    class="w-full h-full object-cover opacity-60"
                />

                <div
                    class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-transparent p-8 flex flex-col justify-end">
                    <div class="flex items-end justify-between gap-4">
                        <p class="text-zinc-300 text-sm max-w-md leading-relaxed"><?= e($modal->description) ?></p>
                        <?php if ($modal->url): ?>
                        <a
                            href="<?= e($modal->url) ?>"
                            class="shrink-0 inline-flex items-center justify-center gap-1.5 px-4 py-2 text-xs  rounded bg-white text-zinc-900 font-semibold hover:bg-zinc-200 transition-all active:scale-95">
                            <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                            Saiba Mais
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <button
            @click="prev()"
            class="absolute left-4 top-1/2 -translate-y-1/2 p-2 rounded-full bg-zinc-950/80 border border-zinc-800 text-zinc-100 opacity-0 group-hover:opacity-100 transition-all z-50 hover:bg-zinc-800">
            <i data-lucide="chevron-left" class="w-5 h-5"></i>
        </button>

        <button
            @click="next()"
            class="absolute right-4 top-1/2 -translate-y-1/2 p-2 rounded-full bg-zinc-950/80 border border-zinc-800 text-zinc-100 opacity-0 group-hover:opacity-100 transition-all z-50 hover:bg-zinc-800">
            <i data-lucide="chevron-right" class="w-5 h-5"></i>
        </button>

        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-50">
            <?php foreach ($modals as $index => $modal): ?>
            <button
                @click="jump(<?= e($index) ?>)"
                :class="active === <?= e($index) ?> ? 'bg-white w-6' : 'bg-white/20 w-2'"
                class="h-1.5 rounded-full transition-all duration-300"></button>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>