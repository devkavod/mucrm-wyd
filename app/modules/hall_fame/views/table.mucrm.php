<div class="grid grid-cols-1 sm:grid-cols-2 gap-3 font-sans select-none">
    <?php if (count($rankings ?? []) > 0): foreach ($rankings as $group): ?>
        <div class=" rounded border border-zinc-900 bg-zinc-950 overflow-hidden">
            <div class="px-3.5 py-2.5 border-b border-zinc-800 bg-zinc-900/40 flex items-center justify-between">
                <h2 class="text-white font-semibold text-xs uppercase tracking-wider">
                    <?= e($group['title']) ?>
                </h2>
                <span class="text-xs font-semibold text-blue-400 uppercase tracking-wider">Top <?= config('rankings.home_stats.limit') ?></span>
            </div>

            <div class="p-2 space-y-1.5">
                <?php if (count($group['rankings'] ?? []) > 0): foreach ($group['rankings'] as $index => $ranking): ?>
                    <div class="flex items-center justify-between gap-3 px-2.5 py-2 rounded bg-zinc-900/90 border border-zinc-900 hover:border-zinc-800 transition-colors">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="text-xs font-semibold w-4 text-center shrink-0 <?= $index === 0 ? 'text-blue-400' : 'text-zinc-500' ?>">
                                <?= $index + 1 ?>
                            </span>

                            <div class="w-7 h-7 flex items-center justify-center shrink-0">
                                <?php if ($ranking['type'] == 'char'): ?>
                                    <img
                                        src="<?= e($ranking['avatar']) ?>"
                                        alt="<?= e($ranking['name']) ?>"
                                        class="w-7 h-7 object-contain" />
                                <?php else: ?>
                                    <?= mark($ranking['gmark'], 24) ?>
                                <?php endif; ?>
                            </div>

                            <div class="truncate">
                                <?php if ($ranking['type'] == 'char'): ?>
                                    <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $ranking['name']])) ?>" 
                                       class="text-xs font-semibold text-zinc-200 hover:text-white transition-colors truncate block">
                                        <?= e($ranking['name']) ?>
                                    </a>
                                <?php else: ?>
                                    <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $ranking['guild']])) ?>" 
                                       class="text-xs font-semibold text-zinc-200 hover:text-white transition-colors truncate block">
                                        <?= e($ranking['guild']) ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="flex items-center gap-1.5 px-2 py-1 rounded bg-zinc-950 border border-zinc-800 shrink-0">
                            <span class="text-xs font-semibold text-white"><?= e($ranking['score']) ?></span>
                            <span class="text-xs font-semibold text-blue-400 uppercase tracking-wider"><?= e($ranking['tag']) ?></span>
                        </div>
                    </div>
                <?php endforeach; else: ?>
                    <div class="py-6 text-center">
                        <p class="text-xs font-semibold uppercase tracking-wider text-zinc-600">Vazio</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; else: ?>
        <div class="col-span-full py-8 text-center  rounded border border-dashed border-zinc-900">
            <p class="text-xs font-semibold uppercase tracking-wider text-zinc-600">Nenhum ranking foi encontrado no momento</p>
        </div>
    <?php endif; ?>
</div>