<?php if (($sliders = plug('slider::slider@sliders')) && $sliders->is_not_empty()): ?>
<div
    x-data="MUCRMSlider(<?= e(count($sliders)) ?>)"
    class="relative w-full h-72 bg-zinc-900 overflow-hidden border border-zinc-800 group">
    <div class="relative w-full h-full">
        <?php foreach ($sliders as $index => $slider): ?>
        <div x-show="active === <?= e($index) ?>" x-transition.opacity.duration.1000ms class="absolute inset-0 z-0">
            <img src="<?= e(src('platform/sliders/' . $slider->image)) ?>" class="w-full h-full object-fit opacity-60" />

            <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-transparent to-transparent p-8 flex flex-col justify-end">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-zinc-400 text-sm mt-2 max-w-md"><?= e($slider->description) ?></p>
                    <?php if ($slider->url): ?>
                    <a
                        href="<?= e($slider->url) ?>"
                        class="inline-flex items-center justify-center gap-1.5 px-3 py-1 text-xs rounded-full bg-white/90 text-zinc-900 font-semibold hover:bg-white transition-colors">
                        <i data-lucide="external-link" class="w-3 h-3"></i>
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
        <?php foreach ($sliders as $index => $slider): ?>
        <button
            @click="jump(<?= e($index) ?>)"
            :class="active === <?= e($index) ?> ? 'bg-zinc-100 w-6' : 'bg-zinc-600 w-2'"
            class="h-1.5 rounded-full transition-all duration-300"></button>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>