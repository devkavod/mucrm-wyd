<?= view('panels.admin._components.title', ['title' => 'Streamers']) ?>

<div class="mt-5 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form action="<?= e(to('admin.streamers')) ?>" method="GET" class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <input type="text" name="search" value="<?= e($search ?? '') ?>"
                placeholder="Buscar conta ou token..."
                class="h-8 w-full rounded-md border border-[#222222] bg-[#0A0A0A] px-3 text-sm text-[#FAFAFA] outline-none placeholder:text-[#737373] focus:border-[#3B82F6] sm:w-64" />
            <button type="submit" class="inline-flex h-8 items-center justify-center rounded-md border border-[#FAFAFA] bg-[#FAFAFA] px-3 text-sm font-medium text-[#000000]">
                Filtrar
            </button>
        </form>

        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.streamers.create',
            'label' => 'Novo streamer',
            'icon'  => 'plus',
        ]) ?>
    </div>

    <section class="admin-list">
        <?php if (count($streamers) === 0): ?>
            <p class="rounded-lg border border-[#222222] px-3 py-10 text-center text-sm text-[#737373]">
                Nenhum streamer cadastrado.
            </p>
        <?php else: ?>
            <div class="admin-list-head hidden grid-cols-[1.1fr_1.2fr_0.55fr_0.9fr_1fr_0.7fr_auto] gap-3 px-3 py-2 lg:grid">
                <div>Conta</div>
                <div>Token</div>
                <div>%</div>
                <div>Saldo</div>
                <div>Doações</div>
                <div>Status</div>
                <div class="text-right">Ações</div>
            </div>

            <?php foreach ($streamers as $row): ?>
                <?php
                    $acc = $accounts[$row->account] ?? null;
                    $isActive = (int) ($acc->streamer_active ?? 0) === 1;
                    $pct = (float) ($acc->streamer_percentage ?? 0);
                    $st = $stats[$row->id] ?? ['count' => 0, 'total' => 0];
                ?>
                <div class="admin-list-row lg:grid lg:grid-cols-[1.1fr_1.2fr_0.55fr_0.9fr_1fr_0.7fr_auto] lg:items-center lg:gap-3 lg:px-3 lg:py-2.5">
                    <div class="admin-list-span min-w-0">
                        <span class="admin-list-label">Conta</span>
                        <p class="truncate font-medium text-[#FAFAFA]"><?= e($row->account) ?></p>
                    </div>
                    <div class="min-w-0">
                        <span class="admin-list-label">Token</span>
                        <p class="truncate font-mono text-xs text-[#A1A1A1]"><?= e($row->token) ?></p>
                    </div>
                    <div class="min-w-0">
                        <span class="admin-list-label">%</span>
                        <p class="text-[#A1A1A1]"><?= e(number_format($pct, 2, ',', '.')) ?>%</p>
                    </div>
                    <div class="min-w-0">
                        <span class="admin-list-label">Saldo</span>
                        <p class="text-[#FAFAFA]">R$ <?= e(number_format((float) $row->balance, 2, ',', '.')) ?></p>
                    </div>
                    <div class="min-w-0">
                        <span class="admin-list-label">Doações</span>
                        <p class="text-[#A1A1A1]"><?= e((int) $st['count']) ?> · R$ <?= e(number_format((float) $st['total'], 2, ',', '.')) ?></p>
                    </div>
                    <div class="min-w-0">
                        <span class="admin-list-label">Status</span>
                        <span class="text-xs <?= $isActive ? 'text-emerald-400' : 'text-[#737373]' ?>">
                            <?= $isActive ? 'Ativo' : 'Inativo' ?>
                        </span>
                    </div>
                    <div class="admin-list-span admin-list-actions flex items-center gap-1.5 border-t border-[#222222] pt-2 lg:justify-end lg:border-0 lg:pt-0">
                        <form action="<?= e(to('admin.streamers.toggle', ['streamer' => $row->id])) ?>" method="POST" class="m-0">
                            <?= csrf() ?> <?= method('PATCH') ?>
                            <button type="submit" class="h-7 rounded-md border border-[#222222] px-2.5 text-xs text-[#A1A1A1] hover:bg-[#171717] hover:text-[#FAFAFA]">
                                <?= $isActive ? 'Desativar' : 'Ativar' ?>
                            </button>
                        </form>
                        <a href="<?= e(to('admin.streamers.edit', ['streamer' => $row->id])) ?>"
                            class="inline-flex size-7 items-center justify-center rounded-md border border-[#222222]">
                            <i data-lucide="pencil" class="size-3.5"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <div><?= $streamers->links() ?></div>
</div>
