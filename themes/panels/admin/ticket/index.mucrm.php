<?= view('panels.admin._components.title', ['title' => 'Suporte']) ?>

<div class="flex flex-col gap-2 pt-4 sm:flex-row sm:items-center sm:justify-between">
    <form action="<?= e(to('admin.tickets.index')) ?>" method="GET" class="m-0 flex flex-wrap items-center gap-2">
        <input name="search" type="text" value="<?= e(request('search')) ?>" placeholder="Buscar ticket ou conta" class="h-8 min-w-0 flex-1 rounded-md border border-[#222222] bg-[#0A0A0A] px-3 text-sm text-[#FAFAFA] outline-none placeholder:text-[#737373] focus:border-[#3B82F6] sm:flex-none sm:w-56">
        <select name="status" onchange="this.form.submit()" class="h-8 rounded-md border border-[#222222] bg-[#0A0A0A] px-2 text-sm text-[#A1A1A1] outline-none focus:border-[#3B82F6]">
            <option value="">Todos</option>
            <?php foreach ([
                'open'     => 'Aberto',
                'answered' => 'Respondido',
                'closed'   => 'Fechado',
            ] as $key => $value): ?>
                <option value="<?= e($key) ?>" <?= e($statusFilter === $key ? 'selected' : '') ?>><?= e($value) ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="inline-flex h-8 items-center rounded-md border border-[#FAFAFA] bg-[#FAFAFA] px-3 text-sm font-medium text-[#000000]"><i data-lucide="search" class="size-3.5"></i></button>
    </form>
</div>

<?= view('panels.admin._components.alert-message') ?>

<div x-data="deleteConfirm()" class="relative mt-4">
    <section class="admin-list">
        <?php if (count($tickets ?? []) > 0): ?>
            <div class="admin-list-head hidden grid-cols-[1.4fr_0.9fr_0.8fr_0.8fr_0.6fr_0.9fr_auto] gap-3 px-3 py-2 lg:grid">
                <div>Assunto</div>
                <div>Departamento</div>
                <div>Conta</div>
                <div>Status</div>
                <div>Msgs</div>
                <div>Criado em</div>
                <div class="text-right">Ações</div>
            </div>

            <?php foreach ($tickets as $ticket): ?>
                <?php
                    $statusLabel = ['open' => 'Aberto', 'answered' => 'Respondido', 'closed' => 'Fechado'][$ticket->status] ?? $ticket->status;
                    $statusClass = match ($ticket->status) {
                        'open' => 'text-emerald-400',
                        'answered' => 'text-amber-400',
                        default => 'text-[#737373]',
                    };
                    $dept = ['financial' => 'Financeiro', 'technical' => 'Técnico', 'bugs' => 'Bugs', 'complaints' => 'Denúncias'][$ticket->department] ?? $ticket->department;
                ?>
                <div class="admin-list-row lg:grid lg:grid-cols-[1.4fr_0.9fr_0.8fr_0.8fr_0.6fr_0.9fr_auto] lg:items-center lg:gap-3 lg:px-3 lg:py-2.5">
                    <div class="admin-list-span min-w-0 lg:col-span-1">
                        <span class="admin-list-label">Assunto</span>
                        <p class="truncate font-medium text-[#FAFAFA]" title="<?= e($ticket->subject) ?>"><?= e($ticket->subject) ?></p>
                        <p class="mt-0.5 text-xs lg:hidden <?= e($statusClass) ?>"><?= e($statusLabel) ?></p>
                    </div>

                    <div class="min-w-0">
                        <span class="admin-list-label">Departamento</span>
                        <p class="truncate text-[#A1A1A1]"><?= e($dept) ?></p>
                    </div>

                    <div class="min-w-0">
                        <span class="admin-list-label">Conta</span>
                        <p class="truncate text-[#A1A1A1]"><?= e($ticket->memb___id) ?></p>
                    </div>

                    <div class="hidden lg:block">
                        <span class="text-xs <?= e($statusClass) ?>"><?= e($statusLabel) ?></span>
                    </div>

                    <div>
                        <span class="admin-list-label">Mensagens</span>
                        <p class="text-[#A1A1A1]"><?= e($ticket->messages_count) ?></p>
                    </div>

                    <div>
                        <span class="admin-list-label">Criado em</span>
                        <p class="text-[#737373]"><?= e($ticket->created_at->format('d/m/Y H:i')) ?></p>
                    </div>

                    <div class="admin-list-span flex items-center gap-1.5 border-t border-[#222222] pt-2 lg:justify-end lg:border-0 lg:pt-0">
                        <a href="<?= e(to('admin.tickets.show', ['ticket' => $ticket->id])) ?>"
                           class="inline-flex size-7 items-center justify-center rounded-md border border-[#222222] text-[#A1A1A1] transition-colors hover:bg-[#171717] hover:text-[#FAFAFA]">
                            <i data-lucide="eye" class="size-3.5"></i>
                        </a>
                        <form action="<?= e(to('admin.tickets.delete', ['ticket' => $ticket->id])) ?>" method="POST" class="m-0">
                            <?= csrf() ?> <?= method('DELETE') ?>
                            <button type="submit" @click="confirm($event)"
                                    class="inline-flex size-7 items-center justify-center rounded-md border border-[#222222] text-[#A1A1A1] transition-colors hover:border-red-900/50 hover:text-red-400">
                                <i data-lucide="trash-2" class="size-3.5"></i>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="rounded-lg border border-[#222222] px-3 py-10 text-center text-sm text-[#737373]">Nenhum chamado de suporte encontrado para o filtro selecionado.</p>
        <?php endif; ?>
    </section>

    <div x-show="open" class="fixed inset-0 z-[999] overflow-y-auto" style="display: none">
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-zinc-900/40 backdrop-blur-sm"></div>
        <div class="flex min-h-screen items-center justify-center p-4">
            <div x-show="open" x-transition.scale @click.away="open = false"
                class="relative w-full max-w-sm rounded-lg border border-[#222222] bg-[#0A0A0A] p-6">
                <div class="flex flex-col items-center text-center">
                    <div class="mb-4 flex size-12 items-center justify-center rounded-lg border border-red-900/40 bg-red-950/40 text-red-500">
                        <i data-lucide="trash-2" class="size-6"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-[#FAFAFA]">Deseja remover este ticket?</h3>
                    <p class="mt-2 text-sm text-[#A1A1A1]">Este ticket e todo o histórico serão excluídos permanentemente.</p>
                </div>
                <div class="mt-5 grid grid-cols-2 gap-2">
                    <button @click="open = false" class="h-9 rounded-md bg-[#111111] text-sm font-medium text-[#A1A1A1] transition-colors hover:bg-[#171717]">Cancelar</button>
                    <button @click="formToSubmit.submit()" class="h-9 rounded-md bg-red-600 text-sm font-medium text-white transition-colors hover:bg-red-700">Confirmar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5"><?= $tickets->links() ?></div>
</div>
