<?php
$nowTs = time();
?>

<div class="bg-zinc-950 text-zinc-400 pb-8">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Sorteios']) ?>
    </div>

    <div class="p-4 space-y-6">
        <p class="text-sm text-zinc-500">
            Acompanhe os próximos sorteios online e o histórico dos já realizados.
        </p>

        <section class="space-y-3">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-white">Próximos sorteios</h2>

            <?php if (count($upcoming) === 0): ?>
                <p class="rounded border border-zinc-800 bg-zinc-900/40 p-6 text-center text-sm text-zinc-500">
                    Nenhum sorteio agendado no momento.
                </p>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($upcoming as $row): ?>
                        <?php
                            $targetTs = $row->scheduled_at ? strtotime((string) $row->scheduled_at) : 0;
                            $targetMs = $targetTs > 0 ? ($targetTs * 1000) : 0;
                        ?>
                        <div class="rounded border border-zinc-800 bg-zinc-900/50 p-4"
                            x-data="{
                                target: <?= (int) $targetMs ?>,
                                now: <?= (int) $serverNow ?>,
                                skew: <?= (int) $serverNow ?> - Date.now(),
                                get remaining() { return Math.max(0, this.target - this.now); },
                                get ended() { return this.target > 0 && this.remaining <= 0; },
                                get days() { return Math.floor(this.remaining / 86400000); },
                                get hours() { return Math.floor((this.remaining % 86400000) / 3600000); },
                                get minutes() { return Math.floor((this.remaining % 3600000) / 60000); },
                                get seconds() { return Math.floor((this.remaining % 60000) / 1000); },
                                pad(n) { return String(n).padStart(2, '0'); }
                            }"
                            x-init="setInterval(() => { now = Date.now() + skew }, 1000)">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div class="flex min-w-0 gap-3">
                                    <?php if ($img = $row->prize_image()): ?>
                                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-zinc-800 bg-black/40 p-1.5">
                                            <img src="<?= e($img) ?>" alt="<?= e($row->prize_label()) ?>" class="h-full w-full object-contain">
                                        </div>
                                    <?php endif; ?>
                                    <div class="min-w-0 space-y-1">
                                        <h3 class="text-sm font-bold text-zinc-100"><?= e($row->name) ?></h3>
                                        <p class="text-xs text-zinc-500">Prêmio: <span class="text-zinc-300"><?= e($row->prize_label()) ?></span></p>
                                        <p class="text-xs text-zinc-500">
                                            Data:
                                            <span class="text-zinc-300">
                                                <?= $targetTs ? e(date('d/m/Y H:i', $targetTs)) : '—' ?>
                                            </span>
                                        </p>
                                        <?php if ($row->description): ?>
                                            <p class="text-xs text-zinc-600 pt-1"><?= e($row->description) ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="shrink-0 text-center sm:text-right">
                                    <template x-if="!ended">
                                        <div>
                                            <p class="text-[10px] uppercase tracking-widest text-zinc-500 mb-1">Começa em</p>
                                            <div class="inline-flex items-center gap-1.5 font-mono text-sm font-bold text-sky-300">
                                                <span x-text="pad(days) + 'd'"></span>
                                                <span class="text-zinc-600">:</span>
                                                <span x-text="pad(hours)"></span>
                                                <span class="text-zinc-600">:</span>
                                                <span x-text="pad(minutes)"></span>
                                                <span class="text-zinc-600">:</span>
                                                <span x-text="pad(seconds)"></span>
                                            </div>
                                        </div>
                                    </template>
                                    <template x-if="ended">
                                        <p class="text-sm font-semibold text-amber-300">O sorteio vai iniciar</p>
                                    </template>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="space-y-3">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-white">Histórico</h2>

            <?php if (count($history) === 0): ?>
                <p class="rounded border border-zinc-800 bg-zinc-900/40 p-6 text-center text-sm text-zinc-500">
                    Nenhum sorteio realizado ainda.
                </p>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($history as $row): ?>
                        <div class="rounded border border-zinc-800 bg-zinc-900/40 p-4 flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                            <div class="flex min-w-0 gap-3">
                                <?php if ($img = $row->prize_image()): ?>
                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-zinc-800 bg-black/40 p-1.5">
                                        <img src="<?= e($img) ?>" alt="<?= e($row->prize_label()) ?>" class="h-full w-full object-contain">
                                    </div>
                                <?php endif; ?>
                                <div class="space-y-1 min-w-0">
                                    <h3 class="text-sm font-bold text-zinc-100"><?= e($row->name) ?></h3>
                                    <p class="text-xs text-zinc-500">Prêmio: <span class="text-zinc-300"><?= e($row->prize_label()) ?></span></p>
                                    <p class="text-xs text-zinc-500">
                                        Realizado:
                                        <span class="text-zinc-300">
                                            <?= $row->executed_at ? e(date('d/m/Y H:i', strtotime((string) $row->executed_at))) : '—' ?>
                                        </span>
                                    </p>
                                </div>
                            </div>
                            <p class="shrink-0 text-sm font-semibold text-emerald-400">Sorteio realizado</p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</div>
