<?= view('panels.admin._components.title', ['title' => 'Prêmios dos Jogadores']) ?>

<div class="mt-5 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <form method="GET" action="<?= e(to('admin.prizes')) ?>" class="flex flex-wrap items-end gap-2 rounded-lg border border-[#222222] p-3">
        <div>
            <label class="mb-1 block text-xs font-medium text-[#A1A1A1]">Status</label>
            <select name="status" class="h-8 rounded-md border border-[#222222] bg-[#0A0A0A] px-2 text-sm text-[#FAFAFA]">
                <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pendentes</option>
                <option value="claimed" <?= $status === 'claimed' ? 'selected' : '' ?>>Resgatados</option>
                <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>Todos</option>
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs font-medium text-[#A1A1A1]">Conta</label>
            <input type="text" name="account" value="<?= e($accountFilter ?? '') ?>"
                class="h-8 rounded-md border border-[#222222] bg-[#0A0A0A] px-3 text-sm text-[#FAFAFA] placeholder:text-[#737373]" placeholder="memb___id">
        </div>
        <button type="submit" class="inline-flex h-8 items-center rounded-md border border-[#FAFAFA] bg-[#FAFAFA] px-3 text-xs font-medium text-[#000000]">Filtrar</button>
    </form>

    <section class="admin-list overflow-hidden rounded-lg border border-[#222222]">
        <?php if ($prizes->count() === 0): ?>
            <p class="px-3 py-10 text-center text-sm text-[#737373]">Nenhum prêmio encontrado.</p>
        <?php else: ?>
            <div class="admin-list-head hidden grid-cols-[1fr_1.4fr_0.8fr_0.8fr_1fr_1fr] gap-3 px-3 py-2 lg:grid">
                <div>Conta</div>
                <div>Item</div>
                <div>Attrs</div>
                <div>Status</div>
                <div>Recebido</div>
                <div>Resgatado</div>
            </div>

            <?php foreach ($prizes as $prize): ?>
                <div class="admin-list-row grid gap-3 px-3 py-2.5 lg:grid-cols-[1fr_1.4fr_0.8fr_0.8fr_1fr_1fr] lg:items-center">
                    <div class="min-w-0">
                        <span class="admin-list-label">Conta</span>
                        <p class="truncate font-medium text-[#FAFAFA]"><?= e($prize->account) ?></p>
                    </div>
                    <div class="min-w-0">
                        <span class="admin-list-label">Item</span>
                        <div class="flex items-center gap-2">
                            <?php if ($prize->proto): ?>
                                <img src="<?= e(item_image($prize->proto->image)) ?>" alt="" class="size-7 object-contain">
                                <span class="truncate text-[#A1A1A1]"><?= e($prize->proto->name) ?></span>
                            <?php else: ?>
                                <span class="text-[#A1A1A1]">#<?= e($prize->item_proto_id) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <span class="admin-list-label">Attrs</span>
                        <p class="text-xs text-[#A1A1A1]">
                            +<?= e($prize->item_level) ?>
                            <?= $prize->item_excellent ? ' · Exc ' . e($prize->item_excellent) : '' ?>
                        </p>
                    </div>
                    <div>
                        <span class="admin-list-label">Status</span>
                        <span class="text-xs <?= $prize->status === 'pending' ? 'text-amber-300' : 'text-emerald-300' ?>">
                            <?= e($prize->status === 'pending' ? 'Pendente' : ($prize->status === 'claimed' ? 'Resgatado' : $prize->status)) ?>
                        </span>
                    </div>
                    <div>
                        <span class="admin-list-label">Recebido</span>
                        <p class="text-[#A1A1A1]"><?= e(format_date($prize->received_at, 'd/m/Y H:i')) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Resgatado</span>
                        <p class="text-[#A1A1A1]"><?= e(format_date($prize->claimed_at, 'd/m/Y H:i') ?: '—') ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <?= $prizes->links() ?? '' ?>
</div>
