<?php
$items = array_slice($rankings['rankings'] ?? [], 0, 5);
?>

<div class="grid grid-cols-2 gap-2 select-none sm:grid-cols-3 lg:grid-cols-5">

    <?php if (count($items) > 0): ?>

        <?php foreach ($items as $rank): ?>

            <div
                class="group flex min-w-0 flex-col items-center border border-[#4A1418] bg-[#1F080B] p-2 text-center transition-colors duration-200 hover:border-[#FF4B57] hover:bg-[#2D0D11]">

                <h3 class="mb-3 w-full truncate text-xs font-semibold uppercase text-[#868686]"
                    title="<?= e($rank['title']) ?>">
                    <?= e($rank['title']) ?>
                </h3>

                <div
                    class="mb-3 flex size-24 shrink-0 items-center justify-center overflow-hidden border border-[#4A1418] bg-[#351015]">

                    <?php if ($rank['type'] === 'char'): ?>

                        <img src="<?= e($rank['avatar']) ?>" alt="<?= e($rank['name']) ?>" class="size-full object-cover" />

                    <?php else: ?>

                        <div class="flex size-full items-center justify-center">
                            <?= mark($rank['gmark'], 72) ?>
                        </div>

                    <?php endif; ?>

                </div>

                <div class="flex w-full min-w-0 flex-1 flex-col items-center">

                    <?php if ($rank['type'] === 'char'): ?>

                        <a href="<?= e(to('profile.show', [
                            'type' => 'char',
                            'name' => $rank['name']
                        ])) ?>" title="<?= e($rank['name']) ?>"
                            class="block w-full truncate text-xs font-bold text-[#F3E3DC] transition-colors hover:text-[#FF4B57]">

                            <?= e($rank['name']) ?>

                        </a>

                        <?php if (!empty($rank['guild'])): ?>

                            <a href="<?= e(to('profile.show', [
                                'type' => 'guild',
                                'name' => $rank['guild']
                            ])) ?>" title="<?= e($rank['guild']) ?>"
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
                        ])) ?>" title="<?= e($rank['guild']) ?>"
                            class="block w-full truncate text-xs font-bold text-[#F3E3DC] transition-colors hover:text-[#FF4B57]">

                            <?= e($rank['guild']) ?>

                        </a>

                        <a href="<?= e(to('profile.show', [
                            'type' => 'char',
                            'name' => $rank['master']
                        ])) ?>" title="<?= e($rank['master']) ?>"
                            class="mt-2 flex max-w-full min-w-0 items-center justify-center gap-1.5 text-xs text-[#A8877F] transition-colors hover:text-[#FF4B57]">

                            <img src="<?= e($rank['avatar']) ?>" alt="<?= e($rank['master']) ?>"
                                class="size-4 shrink-0 object-cover" />

                            <span class="min-w-0 truncate">
                                <?= e($rank['master']) ?>
                            </span>

                        </a>

                    <?php endif; ?>

                </div>


                <div class="mt-3 flex max-w-full items-center justify-center">

                    <div
                        class="inline-flex max-w-full items-center justify-center gap-1.5 border border-[#3E1115] bg-[#22090C] px-3 py-2">

                        <span class="min-w-0 truncate text-sm font-bold tabular-nums text-[#F3E3DC]">
                            <?= e($rank['score']) ?>
                        </span>

                        <span class="shrink-0 text-xs font-semibold uppercase text-[#A8877F]">
                            <?= e($rank['tag']) ?>
                        </span>

                    </div>

                </div>


            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="col-span-full border border-[#4A1418] bg-[#1F080B] px-5 py-10 text-center">

            <p class="text-sm text-[#A8877F]">
                Nenhum ranking foi encontrado no momento.
            </p>

        </div>

    <?php endif; ?>

</div>