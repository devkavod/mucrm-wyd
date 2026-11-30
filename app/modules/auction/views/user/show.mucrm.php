<?php
$highestAmount = $highest ? (int) $highest->amount : 0;
$minNext = max((int) $auction->min_bid, $highestAmount + 1);
$coinName = $coin['name'] ?? 'Moedas';
$open = $auction->is_open_for_bids();
?>
<div class="bg-zinc-950 text-zinc-400">
    <div class="flex min-h-[60px] items-center justify-between gap-3 border-b border-zinc-800/60 px-6">
        <?= view('_components.web.title', ['title' => $auction->name]) ?>
        <a href="<?= e(to('plugins.auction')) ?>" class="text-xs font-semibold uppercase tracking-wide text-zinc-500 hover:text-white">Voltar</a>
    </div>

    <div class="space-y-6 p-4">
        <?= view('_components.web.alert-message') ?>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="space-y-4 lg:col-span-2">
                <?php if ($auction->image_url()): ?>
                    <img src="<?= e($auction->image_url()) ?>" alt="" class="w-full rounded border border-zinc-800 object-cover">
                <?php endif; ?>

                <div class="rounded border border-zinc-800 bg-zinc-900/40 p-4">
                    <h3 class="mb-2 text-sm font-bold uppercase tracking-wide text-zinc-200">Descrição</h3>
                    <p class="whitespace-pre-wrap text-sm text-zinc-400"><?= e((string) $auction->description) ?></p>
                </div>

                <div class="rounded border border-zinc-800 bg-zinc-900/40 p-4">
                    <h3 class="mb-3 text-sm font-bold uppercase tracking-wide text-zinc-200">Premiação</h3>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <?php foreach ($auction->items as $item): ?>
                            <div class="flex items-start gap-3 rounded border border-zinc-800 bg-zinc-950/50 p-3">
                                <?php if ($item->proto): ?>
                                    <img src="<?= e(item_image($item->proto->image)) ?>" alt="" class="h-12 w-12 object-contain">
                                    <div>
                                        <p class="text-sm font-semibold text-zinc-100"><?= e($item->proto->name) ?></p>
                                        <p class="text-[11px] text-zinc-500">
                                            +<?= e($item->item_level) ?>
                                            <?= $item->item_luck ? ' · Luck' : '' ?>
                                            <?= $item->item_skill ? ' · Skill' : '' ?>
                                            <?= $item->item_excellent ? ' · Exc ' . e($item->item_excellent) : '' ?>
                                            <?= $item->item_ancient_opt ? ' · Anc ' . e($item->item_ancient_opt) : '' ?>
                                            <?= $item->item_harmony_opt ? ' · Harmony' : '' ?>
                                        </p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                        <?php if ($auction->items->count() === 0): ?>
                            <p class="text-sm text-zinc-500">Nenhum item configurado.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="rounded border border-zinc-800 bg-zinc-900/40 p-4 space-y-3">
                    <p class="text-xs uppercase tracking-wide text-zinc-500">Lance mínimo</p>
                    <p class="text-xl font-bold text-zinc-100"><?= e(number_format((int) $auction->min_bid, 0, ',', '.')) ?> <span class="text-sm font-medium text-zinc-500"><?= e($coinName) ?></span></p>
                    <p class="text-xs uppercase tracking-wide text-zinc-500">Maior lance</p>
                    <p class="text-xl font-bold text-emerald-400"><?= e(number_format($highestAmount, 0, ',', '.')) ?> <span class="text-sm font-medium text-zinc-500"><?= e($coinName) ?></span></p>
                    <p class="text-xs text-zinc-500">Encerra em: <span class="text-zinc-300"><?= e(format_date($auction->ends_at, 'd/m/Y H:i')) ?></span></p>
                    <p class="text-xs text-zinc-500">Status: <span class="text-zinc-300"><?= e($auction->status) ?></span></p>
                    <?php if ($myBid): ?>
                        <p class="text-xs text-amber-300">Seu lance atual: <?= e(number_format((int) $myBid->amount, 0, ',', '.')) ?> <?= e($coinName) ?></p>
                    <?php endif; ?>
                    <?php if (logged()): ?>
                        <p class="text-xs text-zinc-500">Disponível para lance: <span class="text-zinc-200"><?= e(number_format((int) $available, 0, ',', '.')) ?> <?= e($coinName) ?></span></p>
                    <?php endif; ?>
                </div>

                <?php if ($open && logged()): ?>
                    <form action="<?= e(to('plugins.auction.bid', ['auction' => $auction->id])) ?>" method="POST"
                        class="rounded border border-zinc-800 bg-zinc-900/40 p-4 space-y-3">
                        <?= csrf() ?>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-zinc-500">Seu lance</label>
                        <input type="number" name="amount" min="<?= e($minNext) ?>" value="<?= e(old('amount', (string) $minNext)) ?>"
                            class="w-full rounded border border-zinc-700 bg-zinc-950 px-3 py-2.5 text-sm text-white outline-none focus:border-brand-500">
                        <button type="submit" class="w-full rounded bg-brand-600 px-4 py-2.5 text-xs font-bold uppercase tracking-wide text-white hover:bg-brand-500">
                            Confirmar lance
                        </button>
                        <p class="text-[11px] text-zinc-500">As moedas não são debitadas agora — ficam comprometidas até o fim do leilão.</p>
                    </form>
                <?php elseif (!$open): ?>
                    <div class="rounded border border-zinc-800 bg-zinc-900/40 p-4 text-sm text-zinc-500">
                        Este leilão não está aberto para novos lances.
                    </div>
                <?php else: ?>
                    <div class="rounded border border-zinc-800 bg-zinc-900/40 p-4 text-sm text-zinc-500">
                        Faça login para participar.
                    </div>
                <?php endif; ?>

                <div class="rounded border border-zinc-800 bg-zinc-900/40 p-4">
                    <h3 class="mb-3 text-sm font-bold uppercase tracking-wide text-zinc-200">Histórico</h3>
                    <div class="max-h-72 space-y-2 overflow-y-auto">
                        <?php foreach ($logs as $log): ?>
                            <div class="flex items-center justify-between gap-2 border-b border-zinc-800/80 py-2 text-xs">
                                <span class="text-zinc-400"><?= e($log->account) ?></span>
                                <span class="font-semibold text-zinc-200"><?= e(number_format((int) $log->amount, 0, ',', '.')) ?></span>
                            </div>
                        <?php endforeach; ?>
                        <?php if (count($logs) === 0): ?>
                            <p class="text-xs text-zinc-500">Nenhum lance ainda.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
