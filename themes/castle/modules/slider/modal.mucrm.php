
<?php if (($modals = plug('slider::slider@modals')) && $modals->is_not_empty()): ?>

    <div
        x-data="MUCRMModal(<?= e(count($modals)) ?>)"
        x-show="open"
        x-transition.opacity.duration.300ms
        x-cloak
        @keydown.escape.window="if (open) closeModal()"
        @click.self="closeModal()"
        class="fixed inset-0 z-[999] flex items-center justify-center bg-black/85 p-3 sm:p-5">

        <div
            role="dialog"
            aria-modal="true"
            aria-label="Anúncios do servidor"
            class="relative flex h-full w-full flex-col overflow-hidden border border-[#4A1418] bg-[#22090C] shadow-2xl"
            style="max-width: <?= e((int) config('system.images.modal.width', 800)) ?>px; max-height: min(calc(100dvh - 1.5rem), <?= e((int) config('system.images.modal.height', 800)) ?>px);">

            <div class="relative h-full w-full min-h-0">

                <?php foreach ($modals as $index => $modal): ?>

                    <?php
                    $hasDescription = trim((string) ($modal->description ?? '')) !== '';
                    ?>

                    <div
                        x-show="active === <?= e($index) ?>"
                        x-transition.opacity.duration.500ms
                        x-cloak
                        class="absolute inset-0">

                        <img
                            src="<?= e(src('platform/sliders/' . $modal->image)) ?>"
                            alt="<?= e($hasDescription ? $modal->description : 'Anúncio do servidor') ?>"
                            class="h-full w-full object-contain object-center" />

                        <?php if ($hasDescription): ?>

                            <div class="absolute inset-x-0 bottom-0 border-t border-[#4A1418] bg-[#22090C]/95 px-4 py-3 sm:px-5 sm:py-4">

                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                                    <p class="min-w-0 flex-1 text-xs leading-5 text-[#E2CFC8] sm:text-sm sm:leading-6">
                                        <?= e($modal->description) ?>
                                    </p>

                                    <?php if ($modal->url): ?>

                                        <a
                                            href="<?= e($modal->url) ?>"
                                            class="inline-flex min-h-10 shrink-0 items-center justify-center self-start bg-[#B0202C] px-5 py-2.5 text-xs font-bold uppercase text-[#FFF1EC] transition-colors hover:bg-[#D4303C] sm:self-auto">

                                            Saiba mais

                                        </a>

                                    <?php endif; ?>

                                </div>

                            </div>

                        <?php elseif ($modal->url): ?>

                            <div class="absolute bottom-4 right-4 sm:bottom-5 sm:right-5">

                                <a
                                    href="<?= e($modal->url) ?>"
                                    class="inline-flex min-h-10 items-center justify-center bg-[#B0202C] px-5 py-2.5 text-xs font-bold uppercase text-[#FFF1EC] transition-colors hover:bg-[#D4303C]">

                                    Saiba mais

                                </a>

                            </div>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            </div>

            <button
                type="button"
                @click="closeModal()"
                aria-label="Fechar anúncio"
                class="absolute right-3 top-3 z-50 inline-flex min-h-10 cursor-pointer items-center justify-center border border-[#4A1418] bg-[#1A0709]/95 px-4 text-xs font-semibold text-[#E2CFC8] transition-colors hover:border-[#FF4B57] hover:bg-[#3A0F14] hover:text-[#F3E3DC] sm:right-4 sm:top-4">

                Fechar

            </button>

            <?php if (count($modals) > 1): ?>

                <div class="absolute left-3 top-3 z-50 flex items-center gap-1.5 sm:left-4 sm:top-4">

                    <button
                        type="button"
                        @click="prev()"
                        aria-label="Anúncio anterior"
                        class="inline-flex min-h-10 cursor-pointer items-center justify-center border border-[#4A1418] bg-[#1A0709]/95 px-3 text-xs font-semibold text-[#E2CFC8] transition-colors hover:border-[#FF4B57] hover:bg-[#3A0F14] hover:text-[#FF4B57]">

                        Anterior

                    </button>

                    <button
                        type="button"
                        @click="next()"
                        aria-label="Próximo anúncio"
                        class="inline-flex min-h-10 cursor-pointer items-center justify-center border border-[#4A1418] bg-[#1A0709]/95 px-3 text-xs font-semibold text-[#E2CFC8] transition-colors hover:border-[#FF4B57] hover:bg-[#3A0F14] hover:text-[#FF4B57]">

                        Próximo

                    </button>

                </div>

                <div class="absolute left-1/2 top-16 z-50 flex -translate-x-1/2 items-center gap-1.5 border border-[#4A1418] bg-[#1A0709]/95 px-3 py-3 sm:top-4">

                    <?php foreach ($modals as $index => $modal): ?>

                        <button
                            type="button"
                            @click="jump(<?= e($index) ?>)"
                            aria-label="Ir para o anúncio <?= e($index + 1) ?>"
                            :aria-current="active === <?= e($index) ?> ? 'true' : 'false'"
                            :class="active === <?= e($index) ?>
                                ? 'w-6 bg-[#0D96F1]'
                                : 'w-2 bg-[#555555] hover:bg-[#FF4B57]'"
                            class="h-1.5 cursor-pointer transition-all duration-300">
                        </button>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>

    </div>

<?php endif; ?>
