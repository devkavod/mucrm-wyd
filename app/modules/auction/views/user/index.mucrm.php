<div class="bg-zinc-950 text-zinc-400">
    <div class="flex min-h-[60px] items-center justify-between gap-3 border-b border-zinc-800/60 px-6">
        <?= view('_components.web.title', ['title' => 'Leilões']) ?>
    </div>

    <div class="p-4 space-y-4">
        <?= view('_components.web.alert-message') ?>

        <?php if ($auctions->count() === 0): ?>
            <p class="rounded border border-zinc-800 bg-zinc-900/50 p-6 text-center text-sm text-zinc-500">
                Nenhum leilão ativo no momento.
            </p>
        <?php endif; ?>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
            <?php foreach ($auctions as $row): ?>
                <?php $coinName = config('user.coins')[(int) $row->coin]['name'] ?? 'Moedas'; ?>
                <a href="<?= e(to('plugins.auction.show', ['auction' => $row->id])) ?>"
                    class="group overflow-hidden rounded border border-zinc-800 bg-zinc-900/40 transition hover:border-zinc-600">
                    <?php if ($row->image_url()): ?>
                        <img src="<?= e($row->image_url()) ?>" alt="" class="h-40 w-full object-cover">
                    <?php else: ?>
                        <div class="flex h-40 items-center justify-center bg-zinc-900 text-zinc-600">
                            <i data-lucide="gavel" class="h-10 w-10"></i>
                        </div>
                    <?php endif; ?>
                    <div class="space-y-2 p-4">
                        <h3 class="font-serif text-base font-bold text-zinc-100 group-hover:text-white"><?= e($row->name) ?></h3>
                        <p class="text-xs text-zinc-500">Lance mín.: <?= e(number_format((int) $row->min_bid, 0, ',', '.')) ?> <?= e($coinName) ?></p>
                        <p class="text-xs text-zinc-500">Encerra: <?= e(format_date($row->ends_at, 'd/m/Y H:i')) ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="pt-2"><?= $auctions->links() ?? '' ?></div>
    </div>
</div>
