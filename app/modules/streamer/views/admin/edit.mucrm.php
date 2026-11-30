<?= view('panels.admin._components.title', ['title' => 'Editar Streamer: ' . $streamer->account]) ?>

<div class="mt-5 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex justify-end gap-2">
        <form action="<?= e(to('admin.streamers.regenerate_token', ['streamer' => $streamer->id])) ?>" method="POST" class="m-0"
            onsubmit="return confirm('Gerar um novo token? O token atual deixará de identificar novas doações.')">
            <?= csrf() ?> <?= method('PATCH') ?>
            <button type="submit" class="inline-flex h-8 items-center rounded-md border border-[#222222] px-3 text-xs text-[#A1A1A1] hover:bg-[#171717] hover:text-[#FAFAFA]">
                Gerar novo token
            </button>
        </form>
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.streamers',
            'label' => 'Voltar',
            'icon'  => 'arrow-left',
        ]) ?>
    </div>

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4">
            <p class="text-[10px] uppercase tracking-wider text-[#737373]">Saldo</p>
            <p class="mt-1 text-lg font-medium text-[#FAFAFA]">R$ <?= e(number_format((float) $streamer->balance, 2, ',', '.')) ?></p>
        </div>
        <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4">
            <p class="text-[10px] uppercase tracking-wider text-[#737373]">Doações aprovadas</p>
            <p class="mt-1 text-lg font-medium text-[#FAFAFA]"><?= e((int) $donationsCount) ?></p>
        </div>
        <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4">
            <p class="text-[10px] uppercase tracking-wider text-[#737373]">Total doado</p>
            <p class="mt-1 text-lg font-medium text-[#FAFAFA]">R$ <?= e(number_format((float) $donationsTotal, 2, ',', '.')) ?></p>
        </div>
        <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4">
            <p class="text-[10px] uppercase tracking-wider text-[#737373]">Percentual atual</p>
            <p class="mt-1 text-lg font-medium text-[#FAFAFA]"><?= e(number_format((float) ($account->streamer_percentage ?? 0), 2, ',', '.')) ?>%</p>
        </div>
    </div>

    <form action="<?= e(to('admin.streamers.update', ['streamer' => $streamer->id])) ?>" method="POST" class="space-y-4">
        <?= csrf() ?>
        <?= method('PUT') ?>

        <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <?= view('panels.admin._components.input', [
                    'label'       => 'Token de indicação',
                    'model'       => 'token',
                    'value'       => old('token', $streamer->token),
                    'placeholder' => 'TOKEN',
                ]) ?>
                <?= view('panels.admin._components.input', [
                    'label'       => 'Percentual de comissão (%)',
                    'model'       => 'streamer_percentage',
                    'type'        => 'number',
                    'value'       => old('streamer_percentage', $account->streamer_percentage ?? 0),
                    'placeholder' => '10',
                ]) ?>
                <?= view('panels.admin._components.select', [
                    'label'       => 'Acesso streamer',
                    'model'       => 'streamer_active',
                    'value'       => old('streamer_active', ($account->streamer_active ?? 0) ? '1' : '0'),
                    'options'     => ['1' => 'Ativo', '0' => 'Inativo'],
                    'placeholder' => 'Status',
                ]) ?>
            </div>
            <p class="mt-3 text-xs text-[#737373]">
                Alterar o percentual não recalcula comissões já registradas nas doações.
            </p>
        </div>

        <div class="flex justify-end">
            <?= view('panels.admin._components.button-submit', ['title' => 'Salvar alterações']) ?>
        </div>
    </form>

    <section class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4 space-y-4">
        <div>
            <h3 class="text-sm font-medium text-[#FAFAFA]">Registrar saque enviado</h3>
            <p class="mt-1 text-xs text-[#737373]">
                Debita o saldo e grava o comprovante. O streamer vê esse log no painel dele.
            </p>
        </div>

        <form action="<?= e(to('admin.streamers.withdrawal', ['streamer' => $streamer->id])) ?>"
            method="POST" enctype="multipart/form-data" class="space-y-4"
            onsubmit="return confirm('Confirmar saque? O valor será debitado do saldo agora.')">
            <?= csrf() ?>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <?= view('panels.admin._components.input', [
                    'label'       => 'Valor do saque (R$)',
                    'model'       => 'amount',
                    'type'        => 'number',
                    'value'       => old('amount', ''),
                    'placeholder' => '0,00',
                ]) ?>
                <?= view('panels.admin._components.input', [
                    'label'       => 'Observação (opcional)',
                    'model'       => 'note',
                    'value'       => old('note', ''),
                    'placeholder' => 'PIX enviado, etc.',
                ]) ?>
                <div>
                    <label for="receipt" class="block text-[#A1A1A1] text-xs font-medium tracking-wider mb-2">Comprovante</label>
                    <input type="file" name="receipt" id="receipt" accept=".jpg,.jpeg,.png,.webp,.pdf,image/*,application/pdf"
                        class="block w-full text-sm text-[#A1A1A1] file:mr-3 file:rounded-md file:border-0 file:bg-[#171717] file:px-3 file:py-2 file:text-xs file:text-[#FAFAFA] hover:file:bg-[#222222]" required>
                    <span class="text-xs text-red-500"><?= e(error('receipt')) ?></span>
                </div>
            </div>

            <div class="flex justify-end">
                <?= view('panels.admin._components.button-submit', ['title' => 'Registrar saque']) ?>
            </div>
        </form>
    </section>

    <section class="admin-list">
        <div class="border-b border-[#222222] px-3 py-2">
            <h3 class="text-sm font-medium text-[#FAFAFA]">Log de saques</h3>
        </div>
        <?php if (count($withdrawals) === 0): ?>
            <p class="px-3 py-8 text-center text-sm text-[#737373]">Nenhum saque registrado.</p>
        <?php else: ?>
            <div class="admin-list-head hidden grid-cols-[0.8fr_0.8fr_0.8fr_1fr_0.9fr_0.7fr] gap-3 px-3 py-2 lg:grid">
                <div>Valor</div>
                <div>Antes</div>
                <div>Depois</div>
                <div>Obs.</div>
                <div>Data</div>
                <div>Comprovante</div>
            </div>
            <?php foreach ($withdrawals as $row): ?>
                <?php $receiptUrl = $row->receipt_url(); ?>
                <div class="admin-list-row lg:grid lg:grid-cols-[0.8fr_0.8fr_0.8fr_1fr_0.9fr_0.7fr] lg:items-center lg:gap-3 lg:px-3 lg:py-2.5">
                    <div>
                        <span class="admin-list-label">Valor</span>
                        <p class="text-emerald-400">R$ <?= e(number_format((float) $row->amount, 2, ',', '.')) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Antes</span>
                        <p class="text-[#A1A1A1]">R$ <?= e(number_format((float) $row->balance_before, 2, ',', '.')) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Depois</span>
                        <p class="text-[#A1A1A1]">R$ <?= e(number_format((float) $row->balance_after, 2, ',', '.')) ?></p>
                    </div>
                    <div class="min-w-0">
                        <span class="admin-list-label">Obs.</span>
                        <p class="truncate text-[#A1A1A1]"><?= e($row->note ?: '—') ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Data</span>
                        <p class="text-[#737373]"><?= e($row->created_at ? date('d/m/Y H:i', strtotime((string) $row->created_at)) : '—') ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Comprovante</span>
                        <?php if ($receiptUrl): ?>
                            <a href="<?= e($receiptUrl) ?>" target="_blank" rel="noopener"
                                class="inline-flex items-center gap-1 text-xs text-sky-400 hover:text-sky-300">
                                <i data-lucide="paperclip" class="h-3.5 w-3.5"></i> Ver
                            </a>
                        <?php else: ?>
                            <p class="text-[#737373]">—</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <section class="admin-list">
        <div class="border-b border-[#222222] px-3 py-2">
            <h3 class="text-sm font-medium text-[#FAFAFA]">Doações aprovadas atribuídas</h3>
        </div>
        <?php if (count($donations) === 0): ?>
            <p class="px-3 py-8 text-center text-sm text-[#737373]">Nenhuma doação aprovada vinculada.</p>
        <?php else: ?>
            <div class="admin-list-head hidden grid-cols-[1fr_0.8fr_0.7fr_0.8fr_0.9fr] gap-3 px-3 py-2 lg:grid">
                <div>Doador</div>
                <div>Valor</div>
                <div>%</div>
                <div>Comissão</div>
                <div>Data</div>
            </div>
            <?php foreach ($donations as $donate): ?>
                <div class="admin-list-row lg:grid lg:grid-cols-[1fr_0.8fr_0.7fr_0.8fr_0.9fr] lg:items-center lg:gap-3 lg:px-3 lg:py-2.5">
                    <div class="min-w-0">
                        <span class="admin-list-label">Doador</span>
                        <p class="truncate text-[#FAFAFA]"><?= e($donate->account ?: '—') ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Valor</span>
                        <p class="text-[#A1A1A1]">R$ <?= e(number_format((float) $donate->price, 2, ',', '.')) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">%</span>
                        <p class="text-[#A1A1A1]"><?= e(number_format((float) ($donate->streamer_percentage ?? 0), 2, ',', '.')) ?>%</p>
                    </div>
                    <div>
                        <span class="admin-list-label">Comissão</span>
                        <p class="text-emerald-400">R$ <?= e(number_format((float) ($donate->streamer_commission ?? 0), 2, ',', '.')) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Data</span>
                        <p class="text-[#737373]"><?= e($donate->created_at ? date('d/m/Y H:i', strtotime((string) $donate->created_at)) : '—') ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <div><?= $donations->links() ?></div>
</div>
