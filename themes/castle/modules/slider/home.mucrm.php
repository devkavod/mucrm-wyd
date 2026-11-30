
<?php if (($sliders = plug('slider::slider@sliders')) && $sliders->is_not_empty()): ?>

    <div
        x-data="MUCRMSlider(<?= e(count($sliders)) ?>)"
        class="group relative h-64 w-full overflow-hidden border border-[#4A1418] bg-[#22090C] sm:h-72 lg:h-80">

        <?php foreach ($sliders as $index => $slider): ?>

            <?php
            $hasDescription = trim((string) ($slider->description ?? '')) !== '';
            ?>

            <div
                x-show="active === <?= e($index) ?>"
                x-transition.opacity.duration.500ms
                x-cloak
                class="absolute inset-0">

                <img
                    src="<?= e(src('platform/sliders/' . $slider->image)) ?>"
                    alt="<?= e($hasDescription ? $slider->description : 'Banner do servidor') ?>"
                    class="absolute inset-0 h-full w-full object-cover object-center" />

                <?php if ($hasDescription): ?>

                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/90 via-black/65 to-transparent pt-10 px-4 py-3 sm:px-5 sm:py-4">

                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                            <p class="line-clamp-3 min-w-0 max-w-2xl flex-1 text-xs font-medium leading-5 text-[#F3E9DA] sm:text-sm sm:leading-6">
                                <?= e($slider->description) ?>
                            </p>

                            <?php if ($slider->url): ?>

                                <a
                                    href="<?= e($slider->url) ?>"
                                    class="inline-flex min-h-10 shrink-0 items-center justify-center self-start bg-[#B0202C] px-5 py-2.5 text-xs font-bold uppercase text-[#FFF1EC] transition-colors hover:bg-[#D4303C] sm:self-auto">

                                    Saiba mais

                                </a>

                            <?php endif; ?>

                        </div>

                    </div>

                <?php elseif ($slider->url): ?>

                    <div class="absolute bottom-4 right-4 sm:bottom-5 sm:right-5">

                        <a
                            href="<?= e($slider->url) ?>"
                            class="inline-flex min-h-10 items-center justify-center bg-[#B0202C] px-5 py-2.5 text-xs font-bold uppercase text-[#FFF1EC] transition-colors hover:bg-[#D4303C]">

                            Saiba mais

                        </a>

                    </div>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

        <?php if (count($sliders) > 1): ?>

            <div class="absolute right-3 top-3 z-20 flex items-center gap-1.5 sm:right-4 sm:top-4">

                <button
                    type="button"
                    @click="prev()"
                    aria-label="Slide anterior"
                    class="inline-flex min-h-9 cursor-pointer items-center justify-center border border-[#4A1418] bg-[#1A0709]/95 px-3 text-xs font-semibold text-[#E2CFC8] transition-colors hover:border-[#FF4B57] hover:bg-[#3A0F14] hover:text-[#FF4B57]">

                    Anterior

                </button>

                <button
                    type="button"
                    @click="next()"
                    aria-label="Próximo slide"
                    class="inline-flex min-h-9 cursor-pointer items-center justify-center border border-[#4A1418] bg-[#1A0709]/95 px-3 text-xs font-semibold text-[#E2CFC8] transition-colors hover:border-[#FF4B57] hover:bg-[#3A0F14] hover:text-[#FF4B57]">

                    Próximo

                </button>

            </div>

            <div class="absolute left-3 top-3 z-20 flex items-center gap-1.5 border border-[#4A1418] bg-[#1A0709]/95 px-3 py-3 sm:left-4 sm:top-4">

                <?php foreach ($sliders as $index => $slider): ?>

                    <button
                        type="button"
                        @click="jump(<?= e($index) ?>)"
                        aria-label="Ir para o slide <?= e($index + 1) ?>"
                        :aria-current="active === <?= e($index) ?> ? 'true' : 'false'"
                        :class="active === <?= e($index) ?> ? 'w-6 bg-[#D4303C]' : 'w-2 bg-[#5A1A1F] hover:bg-[#FF4B57]'"
                        class="h-1.5 cursor-pointer transition-all duration-300">
                    </button>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>

<?php endif; ?>
