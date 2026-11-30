<?php
$canRun = $raffle->is_pending();
$modeLabel = str_contains((string) ($raffle->error_message ?? ''), 'mode:all')
    ? 'Bonificou todos'
    : (str_contains((string) ($raffle->error_message ?? ''), 'mode:draw') ? 'Sorteio' : null);
?>

<?= view('panels.admin._components.title', ['title' => $raffle->name]) ?>

<div class="mt-5 space-y-4" x-data="{ confirmMode: null }">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap items-center justify-end gap-2">
        <?php if ($canRun): ?>
            <a href="<?= e(to('admin.raffles.edit', ['raffle' => $raffle->id])) ?>"
                class="inline-flex h-8 items-center gap-1.5 rounded-md border border-[#222222] px-3 text-xs text-[#A1A1A1] hover:bg-[#171717] hover:text-[#FAFAFA]">
                <i data-lucide="pencil" class="size-3.5"></i> Editar
            </a>
            <button type="button" @click="confirmMode = 'draw'"
                class="inline-flex h-8 items-center gap-1.5 rounded-md border border-sky-800/60 bg-sky-950/40 px-3 text-xs font-medium text-sky-300 hover:bg-sky-900/40">
                <i data-lucide="dices" class="size-3.5"></i> Sortear
            </button>
            <button type="button" @click="confirmMode = 'all'"
                class="inline-flex h-8 items-center gap-1.5 rounded-md border border-emerald-800/60 bg-emerald-950/40 px-3 text-xs font-medium text-emerald-300 hover:bg-emerald-900/40">
                <i data-lucide="users" class="size-3.5"></i> Bonificar todos os online
            </button>
        <?php endif; ?>
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.raffles',
            'label' => 'Voltar',
            'icon'  => 'arrow-left',
        ]) ?>
    </div>

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4">
            <p class="text-[10px] uppercase tracking-wider text-[#737373]">Status</p>
            <p class="mt-1 text-sm font-medium <?= $raffle->is_completed() ? 'text-emerald-400' : 'text-amber-400' ?>">
                <?= e($raffle->status_label()) ?>
                <?php if ($modeLabel): ?>
                    <span class="text-[#737373] font-normal">· <?= e($modeLabel) ?></span>
                <?php endif; ?>
            </p>
        </div>
        <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4">
            <p class="text-[10px] uppercase tracking-wider text-[#737373]">Prêmio</p>
            <div class="mt-1 flex items-center gap-2.5 min-w-0">
                <?php if ($img = $raffle->prize_image()): ?>
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-md border border-[#222222] bg-[#111111] p-1">
                        <img src="<?= e($img) ?>" alt="<?= e($raffle->prize_label()) ?>" class="max-h-full max-w-full object-contain">
                    </div>
                <?php endif; ?>
                <p class="text-sm font-medium text-[#FAFAFA] truncate"><?= e($raffle->prize_label()) ?></p>
            </div>
        </div>
        <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4">
            <p class="text-[10px] uppercase tracking-wider text-[#737373]">
                <?= $raffle->is_completed() ? 'Premiados' : 'Ganhadores (sorteio)' ?>
            </p>
            <p class="mt-1 text-sm font-medium text-[#FAFAFA]"><?= e((int) $raffle->winners_count) ?></p>
        </div>
        <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4">
            <p class="text-[10px] uppercase tracking-wider text-[#737373]">
                <?= $raffle->is_completed() ? 'Online na execução' : 'Online agora' ?>
            </p>
            <p class="mt-1 text-sm font-medium text-[#FAFAFA]">
                <?= $raffle->is_completed()
                    ? e((int) $raffle->participants_count)
                    : e((int) $onlineCount) ?>
            </p>
        </div>
    </div>

    <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4 grid grid-cols-1 gap-3 sm:grid-cols-3 text-sm">
        <div>
            <p class="text-[10px] uppercase tracking-wider text-[#737373]">Data no site</p>
            <p class="mt-1 text-[#FAFAFA]">
                <?= $raffle->scheduled_at ? e(date('d/m/Y H:i', strtotime((string) $raffle->scheduled_at))) : '—' ?>
            </p>
        </div>
        <div>
            <p class="text-[10px] uppercase tracking-wider text-[#737373]">Executado em</p>
            <p class="mt-1 text-[#A1A1A1]">
                <?= $raffle->executed_at ? e(date('d/m/Y H:i', strtotime((string) $raffle->executed_at))) : '—' ?>
            </p>
        </div>
        <div>
            <p class="text-[10px] uppercase tracking-wider text-[#737373]">Executado por</p>
            <p class="mt-1 text-[#A1A1A1]"><?= e($raffle->executed_by ?: '—') ?></p>
        </div>
    </div>

    <?php if ($raffle->description): ?>
        <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4">
            <p class="text-[10px] uppercase tracking-wider text-[#737373]">Descrição</p>
            <p class="mt-2 text-sm text-[#A1A1A1] whitespace-pre-wrap"><?= e($raffle->description) ?></p>
        </div>
    <?php endif; ?>

    <section class="admin-list">
        <div class="border-b border-[#222222] px-3 py-2">
            <h3 class="text-sm font-medium text-[#FAFAFA]">Premiados</h3>
        </div>
        <?php if (count($winners) === 0): ?>
            <p class="px-3 py-8 text-center text-sm text-[#737373]">
                <?= $canRun ? 'Ainda não executado — use Sortear ou Bonificar todos os online.' : 'Nenhum premiado.' ?>
            </p>
        <?php else: ?>
            <div class="admin-list-head hidden grid-cols-[1fr_1fr_0.9fr_1.2fr_1fr] gap-3 px-3 py-2 lg:grid">
                <div>Conta</div>
                <div>Personagem</div>
                <div>Servidor</div>
                <div>Entrega</div>
                <div>Detalhe</div>
            </div>
            <?php foreach ($winners as $w): ?>
                <div class="admin-list-row lg:grid lg:grid-cols-[1fr_1fr_0.9fr_1.2fr_1fr] lg:items-center lg:gap-3 lg:px-3 lg:py-2.5">
                    <div>
                        <span class="admin-list-label">Conta</span>
                        <p class="font-medium text-[#FAFAFA]"><?= e($w->account) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Personagem</span>
                        <p class="text-[#A1A1A1]"><?= e($w->character_name ?: '—') ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Servidor</span>
                        <p class="text-[#A1A1A1]"><?= e($w->server_name ?: '—') ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Entrega</span>
                        <span class="text-xs <?= $w->delivery_status === 'delivered' ? 'text-emerald-400' : ($w->delivery_status === 'failed' ? 'text-red-400' : 'text-amber-400') ?>">
                            <?= e($w->delivery_label()) ?>
                        </span>
                    </div>
                    <div class="min-w-0">
                        <span class="admin-list-label">Detalhe</span>
                        <p class="truncate text-xs text-[#737373]" title="<?= e($w->delivery_error ?: '') ?>">
                            <?= e($w->delivery_error ?: ($w->delivered_at ? date('d/m/Y H:i', strtotime((string) $w->delivered_at)) : '—')) ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <?php if ($raffle->is_completed() && count($participants) > 0): ?>
        <section class="admin-list">
            <div class="border-b border-[#222222] px-3 py-2 flex items-center justify-between gap-2">
                <h3 class="text-sm font-medium text-[#FAFAFA]">Online no momento</h3>
                <span class="text-xs text-[#737373]"><?= e(count($participants)) ?> conta(s)</span>
            </div>
            <div class="admin-list-head hidden grid-cols-[1fr_1fr_1fr] gap-3 px-3 py-2 lg:grid">
                <div>Conta</div>
                <div>Personagem</div>
                <div>Servidor</div>
            </div>
            <?php foreach ($participants as $p): ?>
                <div class="admin-list-row lg:grid lg:grid-cols-[1fr_1fr_1fr] lg:items-center lg:gap-3 lg:px-3 lg:py-2.5">
                    <div>
                        <span class="admin-list-label">Conta</span>
                        <p class="text-[#FAFAFA]"><?= e($p->account) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Personagem</span>
                        <p class="text-[#A1A1A1]"><?= e($p->character_name ?: '—') ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Servidor</span>
                        <p class="text-[#A1A1A1]"><?= e($p->server_name ?: '—') ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <?php if ($canRun): ?>
        <div x-show="confirmMode" x-cloak class="fixed inset-0 z-[999] overflow-y-auto" style="display: none">
            <div class="fixed inset-0 bg-zinc-900/50 backdrop-blur-sm" @click="confirmMode = null"></div>
            <div class="flex min-h-screen items-center justify-center p-4">
                <div @click.away="confirmMode = null"
                    class="relative w-full max-w-md rounded-lg border border-[#222222] bg-[#0A0A0A] p-6 shadow-2xl space-y-4">
                    <h3 class="text-lg font-semibold text-[#FAFAFA]"
                        x-text="confirmMode === 'all' ? 'Bonificar todos os online' : 'Sortear ganhadores'"></h3>

                    <div class="space-y-2 text-sm text-[#A1A1A1]">
                        <p><span class="text-[#737373]">Prêmio:</span> <?= e($raffle->prize_label()) ?></p>
                        <p><span class="text-[#737373]">Online agora:</span> <?= e((int) $onlineCount) ?></p>
                        <template x-if="confirmMode === 'draw'">
                            <p><span class="text-[#737373]">Ganhadores:</span> <?= e((int) $raffle->winners_count) ?></p>
                        </template>
                        <template x-if="confirmMode === 'all'">
                            <p class="text-emerald-400">Todos os <?= e((int) $onlineCount) ?> online receberão o prêmio.</p>
                        </template>
                    </div>

                    <div class="flex gap-2 pt-2">
                        <button type="button" @click="confirmMode = null"
                            class="flex-1 rounded-md border border-[#222222] px-3 py-2 text-sm text-[#A1A1A1] hover:bg-[#171717]">
                            Cancelar
                        </button>
                        <form action="<?= e(to('admin.raffles.execute', ['raffle' => $raffle->id])) ?>" method="POST" class="flex-1 m-0">
                            <?= csrf() ?>
                            <input type="hidden" name="mode" :value="confirmMode">
                            <button type="submit"
                                class="w-full rounded-md border border-emerald-800/60 bg-emerald-950/50 px-3 py-2 text-sm font-medium text-emerald-300 hover:bg-emerald-900/50"
                                x-text="confirmMode === 'all' ? 'Confirmar bonificação' : 'Confirmar sorteio'">
                                Confirmar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
