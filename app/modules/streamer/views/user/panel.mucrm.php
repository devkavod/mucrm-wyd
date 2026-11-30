<div class="bg-zinc-950 text-zinc-400 pb-8">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Painel Streamer']) ?>
    </div>

    <div class="flex items-center gap-2 justify-center my-6">
        <a href="<?= e(to('user.panel')) ?>"
            class="flex items-center gap-2 px-4 py-2 rounded border border-zinc-800 text-xs font-bold uppercase tracking-widest text-zinc-500 hover:text-zinc-100 hover:bg-zinc-900 transition-all">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Voltar
        </a>
    </div>

    <div class="px-4 mb-4"><?= view('_components.web.alert-message') ?></div>

    <div class="max-w-4xl mx-auto px-4 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="bg-zinc-900/60 border border-zinc-800 rounded p-4">
                <p class="text-[10px] uppercase font-black text-zinc-500 tracking-widest">Token</p>
                <p class="mt-1 font-mono text-sm font-bold text-zinc-100 break-all"><?= e($streamer->token) ?></p>
            </div>
            <div class="bg-zinc-900/60 border border-zinc-800 rounded p-4">
                <p class="text-[10px] uppercase font-black text-zinc-500 tracking-widest">Saldo</p>
                <p class="mt-1 text-lg font-bold text-emerald-400">R$ <?= e(number_format((float) $streamer->balance, 2, ',', '.')) ?></p>
            </div>
            <div class="bg-zinc-900/60 border border-zinc-800 rounded p-4">
                <p class="text-[10px] uppercase font-black text-zinc-500 tracking-widest">Comissão</p>
                <p class="mt-1 text-lg font-bold text-zinc-100"><?= e(number_format((float) $percentage, 2, ',', '.')) ?>%</p>
            </div>
            <div class="bg-zinc-900/60 border border-zinc-800 rounded p-4">
                <p class="text-[10px] uppercase font-black text-zinc-500 tracking-widest">Doações</p>
                <p class="mt-1 text-lg font-bold text-zinc-100"><?= e((int) $donationsCount) ?></p>
                <p class="text-xs text-zinc-500 mt-0.5">R$ <?= e(number_format((float) $donationsTotal, 2, ',', '.')) ?></p>
            </div>
        </div>

        <div class="bg-zinc-900/40 border border-zinc-800 rounded p-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[10px] uppercase font-black text-zinc-500 tracking-widest">Comissões geradas</p>
                <p class="text-sm text-zinc-300 mt-1">Total acumulado nas doações aprovadas (histórico preservado).</p>
            </div>
            <p class="text-xl font-bold text-emerald-400">R$ <?= e(number_format((float) $commissionTotal, 2, ',', '.')) ?></p>
        </div>

        <div class="bg-zinc-900/40 border border-emerald-900/40 rounded p-4">
            <p class="text-[10px] uppercase font-black text-zinc-500 tracking-widest">Solicitar saque</p>
            <p class="text-sm text-zinc-300 mt-1">
                Para solicitar o saque, chame o administrador no WhatsApp. Após o pagamento, o comprovante aparece neste painel.
            </p>
        </div>

        <div class="bg-zinc-950 border border-zinc-800 rounded overflow-hidden">
            <div class="p-3 border-b border-zinc-800 bg-gradient-to-r from-emerald-900/20 via-transparent to-transparent">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-white">Saques enviados</h3>
            </div>

            <?php if (count($withdrawals) === 0): ?>
                <p class="p-8 text-center text-sm text-zinc-500 italic">Nenhum saque registrado ainda.</p>
            <?php else: ?>
                <div class="divide-y divide-zinc-900">
                    <?php foreach ($withdrawals as $row): ?>
                        <?php $receiptUrl = $row->receipt_url(); ?>
                        <div class="p-3 grid grid-cols-2 md:grid-cols-5 gap-2 text-xs">
                            <div>
                                <p class="text-zinc-500 uppercase tracking-wider text-[10px]">Valor</p>
                                <p class="text-emerald-400 font-semibold">R$ <?= e(number_format((float) $row->amount, 2, ',', '.')) ?></p>
                            </div>
                            <div>
                                <p class="text-zinc-500 uppercase tracking-wider text-[10px]">Status</p>
                                <p class="text-zinc-200"><?= e($row->status_label()) ?></p>
                            </div>
                            <div>
                                <p class="text-zinc-500 uppercase tracking-wider text-[10px]">Obs.</p>
                                <p class="text-zinc-300"><?= e($row->note ?: '—') ?></p>
                            </div>
                            <div>
                                <p class="text-zinc-500 uppercase tracking-wider text-[10px]">Data</p>
                                <p class="text-zinc-400"><?= e($row->created_at ? date('d/m/Y H:i', strtotime((string) $row->created_at)) : '—') ?></p>
                            </div>
                            <div>
                                <p class="text-zinc-500 uppercase tracking-wider text-[10px]">Comprovante</p>
                                <?php if ($receiptUrl): ?>
                                    <a href="<?= e($receiptUrl) ?>" target="_blank" rel="noopener"
                                        class="inline-flex items-center gap-1 text-sky-400 hover:text-sky-300 font-medium">
                                        <i data-lucide="paperclip" class="w-3.5 h-3.5"></i> Ver comprovante
                                    </a>
                                <?php else: ?>
                                    <p class="text-zinc-500">—</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="bg-zinc-950 border border-zinc-800 rounded overflow-hidden">
            <div class="p-3 border-b border-zinc-800 bg-gradient-to-r from-blue-900/20 via-transparent to-transparent">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-white">Histórico de doações</h3>
            </div>

            <?php if (count($donations) === 0): ?>
                <p class="p-8 text-center text-sm text-zinc-500 italic">Nenhuma doação aprovada vinculada ao seu token.</p>
            <?php else: ?>
                <div class="divide-y divide-zinc-900">
                    <?php foreach ($donations as $donate): ?>
                        <div class="p-3 grid grid-cols-2 md:grid-cols-5 gap-2 text-xs">
                            <div>
                                <p class="text-zinc-500 uppercase tracking-wider text-[10px]">Doador</p>
                                <p class="text-zinc-200 font-medium"><?= e($donate->account ?: '—') ?></p>
                            </div>
                            <div>
                                <p class="text-zinc-500 uppercase tracking-wider text-[10px]">Valor</p>
                                <p class="text-zinc-200">R$ <?= e(number_format((float) $donate->price, 2, ',', '.')) ?></p>
                            </div>
                            <div>
                                <p class="text-zinc-500 uppercase tracking-wider text-[10px]">%</p>
                                <p class="text-zinc-200"><?= e(number_format((float) ($donate->streamer_percentage ?? 0), 2, ',', '.')) ?>%</p>
                            </div>
                            <div>
                                <p class="text-zinc-500 uppercase tracking-wider text-[10px]">Comissão</p>
                                <p class="text-emerald-400 font-semibold">R$ <?= e(number_format((float) ($donate->streamer_commission ?? 0), 2, ',', '.')) ?></p>
                            </div>
                            <div>
                                <p class="text-zinc-500 uppercase tracking-wider text-[10px]">Data</p>
                                <p class="text-zinc-400"><?= e($donate->created_at ? date('d/m/Y H:i', strtotime((string) $donate->created_at)) : '—') ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="pt-2"><?= $donations->links() ?></div>
    </div>
</div>
