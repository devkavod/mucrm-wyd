<?= view('panels.admin._components.title', ['title' => 'Leilões']) ?>

<div class="mt-5 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-[#A1A1A1]">Gerencie leilões, premiações, lances e finalização.</p>
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.auction.create',
            'label' => 'Novo leilão',
            'icon'  => 'plus-circle',
        ]) ?>
    </div>

    <section class="admin-list overflow-hidden rounded-lg border border-[#222222]">
        <?php if ($auctions->count() === 0): ?>
            <p class="px-3 py-10 text-center text-sm text-[#737373]">Nenhum leilão cadastrado.</p>
        <?php else: ?>
            <div class="admin-list-head hidden grid-cols-[1.3fr_0.7fr_0.7fr_1fr_0.8fr_0.9fr_auto] gap-3 px-3 py-2 lg:grid">
                <div>Leilão</div>
                <div>Moeda</div>
                <div>Mínimo</div>
                <div>Encerramento</div>
                <div>Status</div>
                <div>Vencedor</div>
                <div class="text-right">Ações</div>
            </div>

            <?php foreach ($auctions as $row): ?>
                <?php
                    $coinName = config('user.coins')[(int) $row->coin]['name'] ?? ('#' . $row->coin);
                    $statusLabel = match ($row->status) {
                        'active' => 'Ativo',
                        'finished' => 'Finalizado',
                        'cancelled' => 'Cancelado',
                        'draft' => 'Rascunho',
                        default => $row->status,
                    };
                    $statusClass = match ($row->status) {
                        'active' => 'text-emerald-300',
                        'finished' => 'text-[#A1A1A1]',
                        'cancelled' => 'text-red-300',
                        default => 'text-amber-300',
                    };
                ?>
                <div class="admin-list-row lg:grid lg:grid-cols-[1.3fr_0.7fr_0.7fr_1fr_0.8fr_0.9fr_auto] lg:items-center lg:gap-3 lg:px-3 lg:py-2.5">
                    <div class="admin-list-span min-w-0 lg:col-span-1">
                        <span class="admin-list-label">Leilão</span>
                        <p class="truncate font-medium text-[#FAFAFA]"><?= e($row->name) ?></p>
                        <p class="mt-0.5 text-xs lg:hidden <?= e($statusClass) ?>"><?= e($statusLabel) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Moeda</span>
                        <p class="text-[#A1A1A1]"><?= e($coinName) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Mínimo</span>
                        <p class="text-[#A1A1A1]"><?= e(number_format((int) $row->min_bid, 0, ',', '.')) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Encerramento</span>
                        <p class="text-[#A1A1A1]"><?= e(format_date($row->ends_at, 'd/m/Y H:i')) ?></p>
                    </div>
                    <div class="hidden lg:block">
                        <span class="text-xs <?= e($statusClass) ?>"><?= e($statusLabel) ?></span>
                    </div>
                    <div class="min-w-0">
                        <span class="admin-list-label">Vencedor</span>
                        <p class="truncate text-[#A1A1A1]"><?= e($row->winner_account ?: '—') ?></p>
                    </div>
                    <div class="admin-list-span flex flex-wrap items-center gap-1.5 border-t border-[#222222] pt-2 lg:justify-end lg:border-0 lg:pt-0">
                        <a href="<?= e(to('admin.auction.edit', ['auction' => $row->id])) ?>"
                            class="btn-edit inline-flex h-7 items-center rounded-md border px-2.5 text-xs font-medium transition-colors">Editar</a>
                        <a href="<?= e(to('admin.auction.items', ['auction' => $row->id])) ?>"
                            class="inline-flex h-7 items-center rounded-md border border-[#222222] px-2.5 text-xs text-[#A1A1A1] transition-colors hover:bg-[#171717] hover:text-[#FAFAFA]">Itens</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <?= $auctions->links() ?? '' ?>
</div>
