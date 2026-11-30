<?= view('panels.admin._components.title', ['title' => 'Sorteios']) ?>

<div class="mt-5 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex items-start gap-3 rounded-lg border border-amber-900/50 bg-amber-950/30 px-4 py-3">
        <i data-lucide="triangle-alert" class="mt-0.5 size-4 shrink-0 text-amber-400"></i>
        <p class="text-sm text-amber-200/90">
            <span class="font-semibold text-amber-300">Atenção:</span>
            a data do site é só para exibição. No horário marcado, realize o sorteio
            <span class="font-medium text-amber-200">manualmente</span> (Sortear ou Bonificar todos).
        </p>
    </div>

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-[#A1A1A1]">
            Online agora:
            <span class="font-medium text-[#FAFAFA]"><?= e((int) $onlineCount) ?></span>
            conta(s)
        </p>
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.raffles.create',
            'label' => 'Novo sorteio',
            'icon'  => 'plus',
        ]) ?>
    </div>

    <section class="admin-list">
        <?php if (count($raffles) === 0): ?>
            <p class="rounded-lg border border-[#222222] px-3 py-10 text-center text-sm text-[#737373]">
                Nenhum sorteio cadastrado.
            </p>
        <?php else: ?>
            <div class="admin-list-head hidden grid-cols-[1.3fr_1.1fr_0.9fr_0.6fr_0.7fr_0.8fr_auto] gap-3 px-3 py-2 lg:grid">
                <div>Nome</div>
                <div>Prêmio</div>
                <div>Data no site</div>
                <div>Ganhadores</div>
                <div>Status</div>
                <div>Execução</div>
                <div class="text-right">Ações</div>
            </div>

            <?php foreach ($raffles as $row): ?>
                <div class="admin-list-row lg:grid lg:grid-cols-[1.3fr_1.1fr_0.9fr_0.6fr_0.7fr_0.8fr_auto] lg:items-center lg:gap-3 lg:px-3 lg:py-2.5">
                    <div class="admin-list-span min-w-0">
                        <span class="admin-list-label">Nome</span>
                        <p class="truncate font-medium text-[#FAFAFA]"><?= e($row->name) ?></p>
                    </div>
                    <div class="min-w-0">
                        <span class="admin-list-label">Prêmio</span>
                        <div class="flex items-center gap-2 min-w-0">
                            <?php if ($img = $row->prize_image()): ?>
                                <img src="<?= e($img) ?>" alt="" class="size-7 shrink-0 object-contain rounded bg-[#111111] border border-[#222222]">
                            <?php endif; ?>
                            <p class="truncate text-[#A1A1A1]"><?= e($row->prize_label()) ?></p>
                        </div>
                    </div>
                    <div>
                        <span class="admin-list-label">Data no site</span>
                        <p class="text-[#A1A1A1] text-xs">
                            <?= $row->scheduled_at ? e(date('d/m/Y H:i', strtotime((string) $row->scheduled_at))) : '—' ?>
                        </p>
                    </div>
                    <div>
                        <span class="admin-list-label">Ganhadores</span>
                        <p class="text-[#A1A1A1]"><?= e((int) $row->winners_count) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Status</span>
                        <span class="text-xs <?= $row->is_completed() ? 'text-emerald-400' : 'text-amber-400' ?>">
                            <?= e($row->status_label()) ?>
                        </span>
                    </div>
                    <div>
                        <span class="admin-list-label">Execução</span>
                        <p class="text-[#737373] text-xs">
                            <?= $row->executed_at ? e(date('d/m/Y H:i', strtotime((string) $row->executed_at))) : '—' ?>
                        </p>
                    </div>
                    <div class="admin-list-span admin-list-actions flex items-center gap-1.5 border-t border-[#222222] pt-2 lg:justify-end lg:border-0 lg:pt-0">
                        <a href="<?= e(to('admin.raffles.show', ['raffle' => $row->id])) ?>"
                            class="inline-flex size-7 items-center justify-center rounded-md border border-[#222222]"
                            title="Ver">
                            <i data-lucide="eye" class="size-3.5"></i>
                        </a>
                        <?php if ($row->is_pending()): ?>
                            <a href="<?= e(to('admin.raffles.edit', ['raffle' => $row->id])) ?>"
                                class="inline-flex size-7 items-center justify-center rounded-md border border-[#222222]"
                                title="Editar">
                                <i data-lucide="pencil" class="size-3.5"></i>
                            </a>
                            <form action="<?= e(to('admin.raffles.delete', ['raffle' => $row->id])) ?>" method="POST" class="m-0"
                                onsubmit="return confirm('Remover este sorteio?')">
                                <?= csrf() ?> <?= method('DELETE') ?>
                                <button type="submit" class="inline-flex size-7 items-center justify-center rounded-md border border-[#222222]" title="Remover">
                                    <i data-lucide="trash-2" class="size-3.5"></i>
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <div><?= $raffles->links() ?></div>
</div>
