<div class="bg-zinc-950 text-zinc-400" x-data="deleteConfirm()">
    <div class="flex min-h-[60px] items-center justify-between gap-3 border-b border-zinc-800/60 px-6">
        <?= view('_components.web.title', ['title' => 'Meus Prêmios']) ?>
    </div>

    <div class="space-y-6 p-4">
        <?= view('_components.web.alert-message') ?>

        <section class="space-y-3">
            <h3 class="text-sm font-bold uppercase tracking-wide text-zinc-200">Pendentes de resgate</h3>

            <?php if ($pending->count() === 0): ?>
                <p class="rounded border border-zinc-800 bg-zinc-900/40 p-4 text-sm text-zinc-500">Você não possui prêmios pendentes.</p>
            <?php endif; ?>

            <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                <?php foreach ($pending as $prize): ?>
                    <div class="flex items-start gap-3 rounded border border-zinc-800 bg-zinc-900/40 p-4">
                        <?php if ($prize->proto): ?>
                            <img src="<?= e(item_image($prize->proto->image)) ?>" alt="" class="h-14 w-14 object-contain">
                            <div class="min-w-0 flex-1 space-y-2">
                                <p class="truncate text-sm font-semibold text-zinc-100"><?= e($prize->proto->name) ?></p>
                                <p class="text-[11px] text-zinc-500">
                                    +<?= e($prize->item_level) ?>
                                    <?= $prize->item_luck ? ' · Luck' : '' ?>
                                    <?= $prize->item_skill ? ' · Skill' : '' ?>
                                    <?= $prize->item_excellent ? ' · Exc ' . e($prize->item_excellent) : '' ?>
                                    <?= $prize->item_ancient_opt ? ' · Anc ' . e($prize->item_ancient_opt) : '' ?>
                                </p>
                                <p class="text-[11px] text-zinc-600">Recebido em <?= e(format_date($prize->received_at, 'd/m/Y H:i')) ?></p>
                                <form action="<?= e(to('plugins.prizes.claim', ['prize' => $prize->id])) ?>" method="POST">
                                    <?= csrf() ?>
                                    <button type="submit" @click="confirm($event)"
                                        data-confirm-title="Resgatar prêmio"
                                        data-confirm-message="O item será enviado ao baú. Sua conta precisa estar offline no jogo. Deseja continuar?"
                                        data-confirm-label="Resgatar"
                                        class="rounded bg-emerald-600 px-3 py-1.5 text-[11px] font-bold uppercase tracking-wide text-white hover:bg-emerald-500">
                                        Resgatar prêmio
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="space-y-3">
            <h3 class="text-sm font-bold uppercase tracking-wide text-zinc-200">Já resgatados</h3>
            <div class="overflow-hidden rounded border border-zinc-800">
                <table class="min-w-full text-sm">
                    <thead class="bg-zinc-900 text-left text-[11px] uppercase tracking-wide text-zinc-500">
                        <tr>
                            <th class="px-3 py-2">Item</th>
                            <th class="px-3 py-2">Recebido</th>
                            <th class="px-3 py-2">Resgatado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800 bg-zinc-950/40">
                        <?php foreach ($claimed as $prize): ?>
                            <tr>
                                <td class="px-3 py-2 text-zinc-300"><?= e($prize->proto->name ?? ('#' . $prize->item_proto_id)) ?></td>
                                <td class="px-3 py-2 text-zinc-500"><?= e(format_date($prize->received_at, 'd/m/Y H:i')) ?></td>
                                <td class="px-3 py-2 text-zinc-500"><?= e(format_date($prize->claimed_at, 'd/m/Y H:i') ?: '—') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if ($claimed->count() === 0): ?>
                            <tr><td colspan="3" class="px-3 py-4 text-zinc-600">Nenhum resgate ainda.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div x-show="open" class="fixed inset-0 z-[999] overflow-y-auto" style="display: none" x-cloak>
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-zinc-950/80 backdrop-blur-sm"></div>
        <div class="flex min-h-screen items-center justify-center p-4">
            <div x-show="open" x-transition.scale @click.away="cancel()"
                class="relative w-full max-w-sm rounded border border-zinc-700 bg-zinc-900 p-8 shadow-2xl">
                <div class="flex flex-col items-center text-center">
                    <div class="mb-5 flex size-14 items-center justify-center rounded-2xl border border-emerald-500/30 bg-emerald-500/10 text-emerald-400 shadow-sm">
                        <i data-lucide="gift" class="size-7"></i>
                    </div>
                    <h3 class="text-lg font-bold uppercase tracking-tight text-zinc-100" x-text="title">Confirmar ação</h3>
                    <p class="mt-2 text-sm text-zinc-400" x-text="message">Deseja continuar?</p>
                </div>
                <div class="mt-8 grid grid-cols-2 gap-3">
                    <button type="button" @click="cancel()"
                        class="rounded bg-zinc-800 px-4 py-3 text-sm font-bold text-zinc-300 transition-all hover:bg-zinc-700">
                        Voltar
                    </button>
                    <button type="button" @click="submit()"
                        class="rounded bg-emerald-600 px-4 py-3 text-sm font-bold text-white transition-all hover:bg-emerald-500"
                        x-text="confirmLabel">
                        Confirmar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
