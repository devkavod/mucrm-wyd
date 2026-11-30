
<?php
$rankingItems = $ranking['rankings'] ?? [];
?>

<section class="min-w-0 border border-[#4A1418] bg-[#1A0709] p-3 text-[#E2CFC8] sm:p-4">

    <div class="border border-[#4A1418] bg-[#22090C] px-4 py-3">

        <?= view('_components.web.title', ['title' => $ranking['title'] ?? 'Ranking']) ?>

        <p class="mt-2 text-xs leading-5 text-[#A8877F]">
            Confira os melhores jogadores e guilds de <?= e(config('app.server.name')) ?>.
        </p>

    </div>

    <div class="mt-3 space-y-3">

        <div class="border border-[#4A1418] bg-[#1A0709] p-3">
            <?= view('ranking.links') ?>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border border-[#4A1418] bg-[#22090C] px-4 py-3">

            <div class="min-w-0">

                <h2 class="text-xs font-bold uppercase tracking-wide text-[#FF4B57]">
                    Classificação
                </h2>

                <p class="mt-1 text-xs text-[#A8877F]">
                    <?= e($ranking['title'] ?? 'Ranking') ?>
                </p>

            </div>

            <span class="shrink-0 border border-[#6B2228] bg-[#3A0F14] px-3 py-1.5 text-xs font-semibold text-[#FF4B57]">
                <?= e(count($rankingItems)) ?> classificados
            </span>

        </div>

        <?php if (count($rankingItems) > 0): ?>

            <div class="grid min-w-0 grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">

                <?php foreach ($rankingItems as $rank): ?>

                    <article class="group flex min-w-0 flex-col items-center border border-[#4A1418] bg-[#1A0709] p-3 text-center transition-colors hover:border-[#FF4B57] hover:bg-[#260A0E]">

                        <div class="mb-3 flex size-20 shrink-0 items-center justify-center border border-[#4A1418] bg-[#22090C] p-1 transition-colors group-hover:border-[#FF4B57] sm:size-24">

                            <div class="flex size-full items-center justify-center overflow-hidden bg-[#260A0E]">

                                <?php if ($rank['type'] === 'char'): ?>

                                    <img
                                        src="<?= e($rank['avatar']) ?>"
                                        alt="<?= e($rank['name']) ?>"
                                        class="size-full object-cover" />

                                <?php else: ?>

                                    <div class="flex size-full items-center justify-center">

                                        <?= mark($rank['gmark'], 48) ?>

                                    </div>

                                <?php endif; ?>

                            </div>

                        </div>

                        <div class="flex w-full min-w-0 flex-1 flex-col items-center">

                            <?php if ($rank['type'] === 'char'): ?>

                                <a href="<?= e(to('profile.show', [
                                    'type' => 'char',
                                    'name' => $rank['name']
                                ])) ?>"
                                    title="<?= e($rank['name']) ?>"
                                    class="block w-full truncate text-sm font-bold text-[#F3E3DC] transition-colors hover:text-[#FF4B57]">

                                    <?= e($rank['name']) ?>

                                </a>

                                <?php if (!is_null($rank['guild'])): ?>

                                    <a href="<?= e(to('profile.show', [
                                        'type' => 'guild',
                                        'name' => $rank['guild']
                                    ])) ?>"
                                        title="<?= e($rank['guild']) ?>"
                                        class="mt-2 flex max-w-full min-w-0 items-center justify-center gap-1.5 text-xs text-[#A8877F] transition-colors hover:text-[#FF4B57]">

                                        <span class="flex size-4 shrink-0 items-center justify-center">
                                            <?= mark($rank['gmark'], 14) ?>
                                        </span>

                                        <span class="min-w-0 truncate">
                                            <?= e($rank['guild']) ?>
                                        </span>

                                    </a>

                                <?php else: ?>

                                    <span class="mt-2 text-xs text-[#9A7A73]">
                                        Sem guild
                                    </span>

                                <?php endif; ?>

                            <?php else: ?>

                                <a href="<?= e(to('profile.show', [
                                    'type' => 'guild',
                                    'name' => $rank['guild']
                                ])) ?>"
                                    title="<?= e($rank['guild']) ?>"
                                    class="block w-full truncate text-sm font-bold text-[#F3E3DC] transition-colors hover:text-[#FF4B57]">

                                    <?= e($rank['guild']) ?>

                                </a>

                                <a href="<?= e(to('profile.show', [
                                    'type' => 'char',
                                    'name' => $rank['master']
                                ])) ?>"
                                    title="<?= e($rank['master']) ?>"
                                    class="mt-2 flex max-w-full min-w-0 items-center justify-center gap-1.5 text-xs text-[#A8877F] transition-colors hover:text-[#FF4B57]">

                                    <img
                                        src="<?= e($rank['avatar']) ?>"
                                        alt="<?= e($rank['master']) ?>"
                                        class="size-4 shrink-0 object-cover" />

                                    <span class="min-w-0 truncate">
                                        <?= e($rank['master']) ?>
                                    </span>

                                </a>

                            <?php endif; ?>

                        </div>

                        <div class="mt-4 inline-flex max-w-full items-center justify-center gap-1.5 border border-[#6B2228] bg-[#3A0F14] px-3 py-1.5">

                            <span class="min-w-0 truncate text-sm font-bold tabular-nums text-[#F3E3DC]">
                                <?= e($rank['score']) ?>
                            </span>

                            <span class="shrink-0 text-xs font-semibold uppercase text-[#FF4B57]">
                                <?= e($ranking['tag'] ?? '') ?>
                            </span>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="border border-[#4A1418] bg-[#1A0709] px-5 py-12 text-center">

                <h3 class="text-sm font-semibold text-[#F3E3DC]">
                    Nenhum ranking encontrado
                </h3>

                <p class="mt-3 text-xs leading-5 text-[#A8877F]">
                    Ainda não existem jogadores ou guilds classificados nesta categoria.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
