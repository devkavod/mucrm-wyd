<div x-data="{ activeRanking: 0 }" class="font-sans select-none">
    <div class="flex flex-wrap gap-1.5 mb-4 border-b border-zinc-900 pb-3">
        <?php if (count($rankings ?? []) > 0): foreach ($rankings as $key => $ranking): ?>
                <button
                    type="button"
                    @click="activeRanking = <?= e($key) ?>"
                    :class="activeRanking === <?= e($key) ?> 
                ? 'text-white border-blue-500/10 bg-blue-950/30' 
                : 'text-zinc-500 border-zinc-900 bg-zinc-950 hover:text-zinc-300 hover:border-zinc-800'"
                    class="text-xs font-semibold px-3 py-1.5 border border-zinc-800 rounded uppercase transition-colors"
                    view="<?= e($key) ?>">
                    <?= e($ranking['title']) ?>
                </button>
        <?php endforeach;
        endif; ?>
    </div>

    <div class="relative">
        <?php if (count($rankings ?? []) > 0): foreach ($rankings as $key => $group): ?>
                <div
                    x-show="activeRanking === <?= e($key) ?>"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-<?= e(config('rankings.home_stats.limit')) ?> gap-2">
                    <?php $_i = $group['rankings'];
                    if (count($_i ?? []) > 0): foreach ($group['rankings'] as $rank): ?>
                            <div class="group relative bg-zinc-950 border border-zinc-900  rounded p-3.5 flex flex-col items-center justify-between transition-colors hover:border-zinc-800">
                                <div class="relative mb-5 w-full flex justify-center">
                                    <div class="relative flex items-center justify-center">
                                        <?php if ($rank['type'] == 'char'): ?>
                                            <img src="<?= e($rank['avatar']) ?>" class="w-16 h-16 object-contain" />
                                            <?php if (!is_null($rank['guild'])): ?>
                                                <a
                                                    href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $rank['guild']])) ?>"
                                                    class="absolute left-1/2 -translate-x-1/2 -bottom-2.5 flex items-center gap-1.5 px-2 py-0.5 bg-zinc-900 border border-zinc-800 rounded text-xs text-zinc-300 hover:text-white transition-colors whitespace-nowrap">
                                                    <?= mark($rank['gmark'], 14) ?>
                                                    <span class="font-medium"><?= e($rank['guild']) ?></span>
                                                </a>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <div class="flex flex-col items-center gap-1.5">
                                                <div class="w-16 h-16 flex items-center justify-center">
                                                    <?= mark($rank['gmark'], 64) ?>
                                                </div>
                                                <a
                                                    href="<?= e(to('profile.show', ['type' => 'char', 'name' => $rank['master']])) ?>"
                                                    class="flex items-center gap-1.5 px-2 py-0.5 bg-zinc-900 border border-zinc-800 rounded text-xs text-zinc-300 hover:text-white transition-colors whitespace-nowrap">
                                                    <img src="<?= e($rank['avatar']) ?>" alt="<?= e($rank['master']) ?>" class="w-3.5 h-3.5 object-contain" />
                                                    <span class="font-medium"><?= e($rank['master']) ?></span>
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="w-full text-center space-y-2">
                                    <h3 class="text-white font-semibold text-xs truncate w-full">
                                        <?php if ($rank['type'] == 'char'): ?>
                                            <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $rank['name']])) ?>" class="hover:text-blue-400 transition-colors">
                                                <?= e($rank['name']) ?>
                                            </a>
                                        <?php else: ?>
                                            <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $rank['guild']])) ?>" class="hover:text-blue-400 transition-colors">
                                                <?= e($rank['guild']) ?>
                                            </a>
                                        <?php endif; ?>
                                    </h3>

                                    <div class="flex items-center justify-center gap-1.5 px-2.5 py-1 bg-zinc-900/90 border border-zinc-800 rounded">
                                        <span class="text-xs font-semibold text-white"><?= e($rank['score']) ?></span>
                                        <span class="text-xs font-semibold text-blue-400 uppercase tracking-wider"><?= e($rank['tag']) ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach;
                    else: ?>
                        <div class="col-span-full py-8 text-center border border-dashed border-zinc-900  rounded">
                            <p class="text-xs font-semibold uppercase tracking-wider text-zinc-600">Vazio</p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach;
        else: ?>
            <div class="py-8 text-center border border-dashed border-zinc-900  rounded">
                <p class="text-xs font-semibold uppercase tracking-wider text-zinc-600">Nenhum ranking foi encontrado no momento</p>
            </div>
        <?php endif; ?>
    </div>
</div>