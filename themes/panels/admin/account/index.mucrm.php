<?= view('panels.admin._components.title', ['title' => 'Contas']) ?>

<div class="mt-5 space-y-4">

    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-sm font-medium text-[#FAFAFA]">Gerenciamento de contas</h2>
            <p class="mt-1 text-xs leading-5 text-[#737373]">
                Consulte, edite e controle o acesso das contas cadastradas.
            </p>
        </div>
    </div>

    <form
        action="<?= e(to('admin.accounts')) ?>"
        method="GET"
        class="flex flex-col gap-2 sm:flex-row sm:items-center">

        <div class="relative w-full sm:max-w-md">
            <i data-lucide="search" class="pointer-events-none absolute left-2.5 top-1/2 size-3.5 -translate-y-1/2 text-[#737373]"></i>
            <input
                type="text"
                name="search"
                value="<?= e(request()->search ?? '') ?>"
                placeholder="Buscar por login ou email..."
                aria-label="Buscar por login ou email"
                class="h-8 w-full rounded-md border border-[#222222] bg-[#0A0A0A] pl-8 pr-3 text-sm text-[#FAFAFA] outline-none transition-colors placeholder:text-[#737373] hover:border-[#333333] focus:border-[#3B82F6]" />
        </div>

        <button
            type="submit"
            class="inline-flex h-8 cursor-pointer items-center justify-center rounded-md border border-[#FAFAFA] bg-[#FAFAFA] px-3 text-sm font-medium text-[#000000] transition-colors hover:bg-[#E4E4E7]">
            Filtrar
        </button>
    </form>

    <section class="admin-list">

        <?php if (count($accounts ?? []) > 0): ?>

            <div class="admin-list-head hidden grid-cols-[1.1fr_1.4fr_0.9fr_0.9fr_0.8fr_auto] gap-3 px-3 py-2 lg:grid">
                <div>Login</div>
                <div>Email</div>
                <div>IP</div>
                <div>Servidor</div>
                <div>Situação</div>
                <div class="text-right">Ações</div>
            </div>

            <?php foreach ($accounts as $account): ?>
                <?php $isBlocked = (int) $account->bloc_code === 1; ?>

                <div class="admin-list-row lg:grid lg:grid-cols-[1.1fr_1.4fr_0.9fr_0.9fr_0.8fr_auto] lg:items-center lg:gap-3 lg:px-3 lg:py-2.5">

                    <div class="admin-list-span min-w-0 lg:col-span-1">
                        <span class="admin-list-label">Login</span>
                        <p class="truncate font-medium text-[#FAFAFA]" title="<?= e($account->memb___id) ?>">
                            <?= e($account->memb___id) ?>
                        </p>
                        <p class="mt-0.5 text-xs lg:hidden <?= $isBlocked ? 'text-red-400' : 'text-emerald-400' ?>">
                            <?= $isBlocked ? 'Bloqueada' : 'Ativa' ?>
                        </p>
                    </div>

                    <div class="min-w-0">
                        <span class="admin-list-label">Email</span>
                        <p class="truncate text-[#A1A1A1]" title="<?= e($account->mail_addr) ?>">
                            <?= e($account->mail_addr) ?>
                        </p>
                    </div>

                    <div class="min-w-0">
                        <span class="admin-list-label">IP</span>
                        <p class="truncate text-[#A1A1A1]">
                            <?= e($account->memb_stat->ip_address) ?>
                        </p>
                    </div>

                    <div class="min-w-0">
                        <span class="admin-list-label">Servidor</span>
                        <p class="truncate text-[#A1A1A1]">
                            <?= e($account->memb_stat->server_name) ?>
                        </p>
                    </div>

                    <div class="hidden lg:block">
                        <span class="text-xs <?= $isBlocked ? 'text-red-400' : 'text-emerald-400' ?>">
                            <?= $isBlocked ? 'Bloqueada' : 'Ativa' ?>
                        </span>
                    </div>

                    <div class="admin-list-span flex items-center gap-1.5 border-t border-[#222222] pt-2 lg:justify-end lg:border-0 lg:pt-0">
                        <form
                            action="<?= e(to('admin.accounts.toggle_block', ['account' => $account->memb___id])) ?>"
                            method="POST"
                            class="m-0">
                            <?= csrf() ?>
                            <?= method('PATCH') ?>
                            <button
                                type="submit"
                                aria-label="<?= e(($isBlocked ? 'Desbloquear' : 'Bloquear') . ' conta ' . $account->memb___id) ?>"
                                class="inline-flex h-7 cursor-pointer items-center justify-center rounded-md border px-2.5 text-xs font-medium transition-colors <?= $isBlocked ? 'btn-unblock' : 'btn-block' ?>">
                                <?= $isBlocked ? 'Desbloquear' : 'Bloquear' ?>
                            </button>
                        </form>

                        <a
                            href="<?= e(to('admin.accounts.edit', ['account' => $account->memb___id])) ?>"
                            title="Editar conta"
                            aria-label="<?= e('Editar conta ' . $account->memb___id) ?>"
                            class="inline-flex size-7 shrink-0 items-center justify-center rounded-md border border-[#222222] text-[#A1A1A1] transition-colors hover:bg-[#171717] hover:text-[#FAFAFA]">
                            <i data-lucide="pencil" class="size-3.5"></i>
                        </a>
                    </div>

                </div>
            <?php endforeach; ?>

        <?php else: ?>

            <div class="rounded-lg border border-[#222222] px-3 py-10 text-center">
                <p class="text-sm text-[#737373]">Nenhuma conta encontrada.</p>
                <?php if (request()->search): ?>
                    <a
                        href="<?= e(to('admin.accounts')) ?>"
                        class="mt-3 inline-flex h-8 items-center rounded-md border border-[#222222] px-3 text-xs text-[#A1A1A1] transition-colors hover:bg-[#171717] hover:text-[#FAFAFA]">
                        Limpar busca
                    </a>
                <?php endif; ?>
            </div>

        <?php endif; ?>

    </section>

    <?php if (count($accounts ?? []) > 0): ?>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-xs text-[#737373]">Gerenciamento de contas do servidor</p>
            <div><?= $accounts->links() ?></div>
        </div>
    <?php endif; ?>

</div>
