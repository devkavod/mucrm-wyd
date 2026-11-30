<?php
    $king_mu = \DB::table('Character')->select('Name, Avatar')->desc('ResetCount')->first();

    $posts = plug('post::web@index');
    $hasPosts = $posts && $posts->is_not_empty();
?>
<?= module('slider.modal') ?>
<?= module('slider.home'); ?>

<div class="space-y-6 pb-6 text-[#E2CFC8]">

    <!-- Últimas notícias: lista -->
    <section id="noticias" class="cs-news scroll-mt-24">

        <div class="cs-news__head">
            <div class="cs-title cs-title--bare">
                <span class="cs-title__mark" aria-hidden="true"></span>
                <h2 class="cs-title__text">Últimas notícias</h2>
            </div>
            <a href="<?= e(to('posts.all')) ?>" class="cs-news__all">Todas as notícias</a>
        </div>

        <?php if ($hasPosts): ?>

            <ul class="cs-news__rows">

                <?php foreach ($posts as $post): ?>

                    <li>
                        <a href="<?= e(to('posts.show', ['post' => $post->slug])) ?>" class="cs-news__row">
                            <span class="cs-news__caret" aria-hidden="true">›</span>
                            <span class="cs-news__cat" style="--chip: #<?= e($post->category->color_tag) ?>;"><?= e($post->category->name) ?></span>
                            <span class="cs-news__name">
                                <strong><?= e($post->title) ?></strong>
                                <?php if ($post->description): ?>
                                    <small><?= e($post->description) ?></small>
                                <?php endif; ?>
                            </span>
                            <time class="cs-news__when" datetime="<?= e($post->created_at->format('Y-m-d')) ?>"><?= e($post->created_at->format('d/m/Y')) ?></time>
                        </a>
                    </li>

                <?php endforeach; ?>

            </ul>

        <?php else: ?>

            <p class="cs-empty">Nenhuma notícia publicada até o momento.</p>

        <?php endif; ?>

    </section>

    <?php if (config('rankings.home_stats.enable') || config('rankings.home_stats_events.enable')): ?>

        <div class="cs-divider"><span>Top dos Rankings</span></div>

    <?php endif; ?>

    <?php if (config('rankings.home_stats.enable')): ?>

        <section id="rankings" class="scroll-mt-24 border border-[#4A1418] bg-[#1A0709] p-4">

            <div class="border border-[#4A1418] bg-[#22090C] px-4 py-3">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#A8877F]">
                    Os melhores do servidor
                </h2>

            </div>

            <div class="mt-4 min-w-0 overflow-x-auto border border-[#3E1115] bg-[#1A0709] p-3">

                <?= view('hall_fame.' . config('rankings.home_stats.style'), [
                    'rankings' => plug('hall_fame::home@rankings')
                ]) ?>

            </div>

        </section>

    <?php endif; ?>

    <?php if (config('rankings.home_stats_events.enable')): ?>

        <section class="border border-[#4A1418] bg-[#1A0709] p-4">

            <div class="border border-[#4A1418] bg-[#22090C] px-4 py-3">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#A8877F]">
                    Rankings de eventos
                </h2>

            </div>

            <div class="mt-4 min-w-0 overflow-x-auto border border-[#3E1115] bg-[#1A0709] p-3">

                <?= view('hall_fame.' . config('rankings.home_stats_events.style'), [
                    'rankings' => plug('hall_fame::home@rankings_events')
                ]) ?>

            </div>

        </section>

    <?php endif; ?>

    <?php if ($king_mu): ?>

        <!-- Rei do servidor -->
        <section class="cs-feature" style="--cs-feature: url('<?= e(theme_src('images/bg-king.jpg')) ?>');">

            <div class="cs-feature__emblem">
                <img src="<?= e(avatar($king_mu->Avatar)) ?>" alt="<?= e($king_mu->Name) ?>" />
            </div>

            <div class="cs-feature__body">
                <p class="cs-feature__kicker">Rei do <?= e(config('app.server.name')) ?></p>
                <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $king_mu->Name])) ?>" class="cs-feature__title"><?= e($king_mu->Name) ?></a>
                <p class="cs-feature__text">Domingo às 20:30</p>
            </div>

        </section>

    <?php endif; ?>

    <?= module('market.item.home') ?>

    <?php if (config('app.castle_siege.active')): ?>

        <section id="castle-siege" class="scroll-mt-24 border border-[#4A1418] bg-[#1A0709] p-4">

            <div class="border border-[#4A1418] bg-[#22090C] px-4 py-3">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#A8877F]">
                    Castle Siege
                </h2>

            </div>

            <div class="relative isolate mt-4 overflow-hidden border border-[#3E1115] bg-[#1A0709]">

                <div class="absolute inset-0 bg-cover bg-center opacity-30"
                    style="background-image: url('<?= e(theme_src('images/castle-siege.jpg')) ?>')">
                </div>

                <div class="absolute inset-0 bg-gradient-to-r from-[#1A0709]/95 via-[#1A0709]/80 to-[#1A0709]/50"></div>

                <?php if ($castle = plug('castle_siege::home@index')): ?>

                    <div class="relative flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">

                        <div class="flex min-w-0 items-center gap-4">

                            <div class="flex size-20 shrink-0 items-center justify-center border border-[#4A1418] bg-[#22090C]">

                                <?= mark($castle->G_Mark, 64) ?>

                            </div>

                            <div class="min-w-0">

                                <p class="text-xs font-semibold uppercase text-[#A8877F]">
                                    Guild dominante
                                </p>

                                <div class="mt-3 flex min-w-0 items-center gap-3">

                                    <img src="<?= e(avatar($castle->Avatar)) ?>" alt="<?= e($castle->OWNER_GUILD) ?>"
                                        class="size-10 shrink-0 border border-[#4A1418] bg-[#1A0709] object-cover" />

                                    <a href="<?= e(to('profile.show', [
                                        'type' => 'guild',
                                        'name' => $castle->OWNER_GUILD
                                    ])) ?>"
                                        class="min-w-0 break-words text-base font-bold text-[#FF4B57] transition-colors hover:text-[#F3E3DC]">

                                        <?= e($castle->OWNER_GUILD) ?>

                                    </a>

                                </div>

                                <p class="mt-3 text-xs text-[#A8877F]">

                                    Guild Master:

                                    <a href="<?= e(to('profile.show', [
                                        'type' => 'char',
                                        'name' => $castle->G_Master
                                    ])) ?>" class="font-semibold text-[#F3E3DC] transition-colors hover:text-[#FF4B57]">

                                        <?= e($castle->G_Master) ?>

                                    </a>

                                </p>

                            </div>

                        </div>

                        <div class="border-t border-[#4A1418] pt-4 sm:border-l sm:border-t-0 sm:py-3 sm:pl-5">

                            <p class="text-xs font-semibold uppercase text-[#A8877F]">
                                Próxima batalha
                            </p>

                            <p class="mt-2 text-sm font-bold text-[#E8B04A]">
                                <?= e(config('app.castle_siege.next_battle')) ?>
                            </p>

                        </div>

                    </div>

                <?php else: ?>

                    <div class="relative flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">

                        <div class="min-w-0">

                            <h3 class="text-sm font-semibold text-[#F3E3DC]">
                                O trono de Lorencia está vago
                            </h3>

                            <p class="mt-2 text-xs leading-5 text-[#A8877F]">
                                Nenhuma guild domina o castelo neste momento.
                            </p>

                        </div>

                        <div class="border-t border-[#4A1418] pt-4 sm:border-l sm:border-t-0 sm:py-2 sm:pl-5">

                            <p class="text-xs font-semibold uppercase text-[#A8877F]">
                                Próxima batalha
                            </p>

                            <p class="mt-2 text-sm font-bold text-[#E8B04A]">
                                <?= e(config('app.castle_siege.next_battle')) ?>
                            </p>

                        </div>

                    </div>

                <?php endif; ?>

            </div>

        </section>

    <?php endif; ?>

    <?php if (config('app.top_class.active')): ?>

        <section x-data="{ selectClass: 0 }" class="border border-[#4A1418] bg-[#1A0709] p-4">

            <div class="border border-[#4A1418] bg-[#22090C] px-4 py-3">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#A8877F]">
                    Top Class
                </h2>

            </div>

            <div class="relative isolate mt-4 min-h-80 overflow-hidden border border-[#3E1115] bg-[#22090C]">

                <div class="absolute inset-0 bg-cover bg-center opacity-50"
                    style="background-image: url('<?= e(src('images/top_class/background.jpg')) ?>')">
                </div>

                <div class="pointer-events-none absolute inset-0 overflow-hidden">

                    <?php for ($i = 0; $i < 5; $i++): ?>

                        <img src="<?= e(src('images/top_class/' . $i . '.png')) ?>" alt="" x-show="selectClass === <?= $i ?>"
                            x-transition.opacity.duration.200ms x-cloak
                            class="absolute bottom-0 left-0 h-full w-auto max-w-none object-contain object-bottom" />

                    <?php endfor; ?>

                </div>

                <div
                    class="pointer-events-none absolute inset-0 bg-gradient-to-r from-transparent via-[#140906]/45 to-[#140906]/90">
                </div>

                <div class="relative z-10 flex min-h-80 flex-col items-end justify-between gap-5 p-4 sm:p-5">

                    <div class="flex flex-wrap justify-end gap-1 sm:gap-2">

                        <?php for ($i = 0; $i < 5; $i++): ?>

                            <button type="button" @click="selectClass = <?= $i ?>" :aria-pressed="selectClass === <?= $i ?>"
                                :class="selectClass === <?= $i ?>
                                    ? 'border-[#FF4B57] bg-[#7A1820]'
                                    : 'border-[#4A1418] bg-[#1A0709] hover:border-[#FF4B57] hover:bg-[#2D0D11]'"
                                class="group relative size-10 shrink-0 cursor-pointer overflow-hidden border transition-colors sm:size-12"
                                aria-label="Selecionar classe <?= $i + 1 ?>">

                                <img src="<?= e(src('images/top_class/' . $i . '-icon.png')) ?>" alt=""
                                    class="h-full w-full object-contain transition-transform duration-200 group-hover:scale-110" />

                                <span x-show="selectClass === <?= $i ?>"
                                    class="pointer-events-none absolute inset-x-0 bottom-0 h-0.5 bg-[#FF4B57]">
                                </span>

                            </button>

                        <?php endfor; ?>

                    </div>

                    <div class="relative h-36 w-full sm:max-w-xs">

                        <?php foreach (($top_class ?? []) as $key => $class): ?>

                            <div x-show="selectClass === <?= (int) $key ?>" x-cloak class="absolute inset-0">

                                <?php if ($class): ?>

                                    <div class="flex h-full flex-col justify-center border border-[#4A1418] bg-[#1A0709]/95 p-4">

                                        <div class="flex items-center justify-between gap-3">

                                            <span class="min-w-0 truncate text-xs font-bold uppercase text-[#FF4B57]">

                                                <?= e(config('character.classes.' . $class->Class . '.name')) ?>

                                            </span>

                                            <span class="shrink-0 text-xs text-[#A8877F]">

                                                <?= e(number_format((float) ($class->resets ?? 0), 0, ',', '.')) ?>
                                                resets

                                            </span>

                                        </div>

                                        <div class="mt-3 flex items-center gap-3 border-t border-[#4A1418] pt-3">

                                            <img src="<?= e(avatar($class->Avatar)) ?>" alt="<?= e($class->Name) ?>"
                                                class="size-12 shrink-0 border border-[#4A1418] bg-[#2D0D11] object-cover" />

                                            <div class="min-w-0">

                                                <p class="text-xs text-[#A8877F]">
                                                    Líder da categoria
                                                </p>

                                                <a href="<?= e(to('profile.show', [
                                                    'type' => 'char',
                                                    'name' => $class->Name
                                                ])) ?>"
                                                    class="mt-1 block truncate text-sm font-bold text-[#F3E3DC] transition-colors hover:text-[#FF4B57]">

                                                    <?= e($class->Name) ?>

                                                </a>

                                            </div>

                                        </div>

                                    </div>

                                <?php else: ?>

                                    <div
                                        class="flex h-full items-center justify-center border border-[#4A1418] bg-[#1A0709]/95 p-4 text-center">

                                        <p class="text-xs text-[#A8877F]">
                                            Sem registros para esta classe.
                                        </p>

                                    </div>

                                <?php endif; ?>

                            </div>

                        <?php endforeach; ?>

                    </div>

                </div>

            </div>

        </section>

    <?php endif; ?>

</div>
