<?= view('panels.admin._components.title', ['title' => 'Personagens']) ?>
<?= view('panels.admin._components.alert-message') ?>

<div class="relative mt-5">
    <form action="<?= e(to('admin.characters')) ?>" method="GET" class="mb-4">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <div class="relative w-full max-w-sm">
                <i data-lucide="search" class="absolute left-2.5 top-1/2 size-3.5 -translate-y-1/2 text-[#737373]"></i>
                <input type="text" name="search" value="<?= e(request()->search) ?>"
                    class="h-8 w-full rounded-md border border-[#222222] bg-[#0A0A0A] pl-8 pr-3 text-sm text-[#FAFAFA] outline-none transition-colors placeholder:text-[#737373] focus:border-[#3B82F6]"
                    placeholder="Buscar por nome ou conta" />
            </div>
            <button type="submit"
                class="inline-flex h-8 items-center justify-center rounded-md border border-[#FAFAFA] bg-[#FAFAFA] px-3 text-sm font-medium text-[#000000] transition-colors hover:bg-[#E4E4E7]">
                Filtrar
            </button>
        </div>
    </form>

    <section class="admin-list">
        <?php if (count($characters ?? []) > 0): ?>
            <div class="admin-list-head hidden grid-cols-[1.2fr_1fr_0.8fr_auto] gap-3 px-3 py-2 lg:grid">
                <div>Personagem</div>
                <div>Conta</div>
                <div>Situação</div>
                <div class="text-right">Ações</div>
            </div>

            <?php foreach ($characters as $character): ?>
                <?php $isBlocked = (int) $character->CtlCode === 1; ?>
                <div class="admin-list-row lg:grid lg:grid-cols-[1.2fr_1fr_0.8fr_auto] lg:items-center lg:gap-3 lg:px-3 lg:py-2.5">
                    <div class="admin-list-span min-w-0 lg:col-span-1">
                        <span class="admin-list-label">Personagem</span>
                        <p class="truncate font-medium text-[#FAFAFA]"><?= e($character->Name) ?></p>
                        <p class="mt-0.5 text-xs lg:hidden <?= $isBlocked ? 'text-red-400' : 'text-emerald-400' ?>">
                            <?= $isBlocked ? 'Bloqueado' : 'Ativo' ?>
                        </p>
                    </div>

                    <div class="min-w-0">
                        <span class="admin-list-label">Conta</span>
                        <a href="<?= e(to('admin.accounts.edit', ['account' => $character->AccountID])) ?>"
                            class="truncate text-[#A1A1A1] hover:text-[#FAFAFA]"><?= e($character->AccountID) ?></a>
                    </div>

                    <div class="hidden lg:block">
                        <span class="text-xs <?= $isBlocked ? 'text-red-400' : 'text-emerald-400' ?>">
                            <?= $isBlocked ? 'Bloqueado' : 'Ativo' ?>
                        </span>
                    </div>

                    <div class="admin-list-span flex items-center gap-1.5 border-t border-[#222222] pt-2 lg:justify-end lg:border-0 lg:pt-0">
                        <form action="<?= e(to('admin.characters.toggle_block', ['character' => $character->Name])) ?>" method="POST" class="m-0">
                            <?= csrf() ?> <?= method('PATCH') ?>
                            <button type="submit" class="inline-flex h-7 items-center rounded-md border px-2.5 text-xs font-medium transition-colors <?= $isBlocked ? 'btn-unblock' : 'btn-block' ?>">
                                <?= $isBlocked ? 'Desbloquear' : 'Bloquear' ?>
                            </button>
                        </form>
                        <a href="<?= e(to('admin.characters.edit', ['character' => $character->Name])) ?>"
                            class="inline-flex size-7 items-center justify-center rounded-md border border-[#222222] text-[#A1A1A1] transition-colors hover:bg-[#171717] hover:text-[#FAFAFA]">
                            <i data-lucide="pencil" class="size-3.5"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="rounded-lg border border-[#222222] px-3 py-10 text-center text-sm text-[#737373]">Nenhum personagem encontrado no sistema.</p>
        <?php endif; ?>
    </section>

    <div class="mt-5"><?= $characters->links() ?></div>
</div>
