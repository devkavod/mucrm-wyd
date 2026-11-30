<?= view('panels.admin._components.title', ['title' => 'Jogadores Online']) ?>

<section class="admin-list mt-5">

    <?php if (count($contas ?? []) > 0): ?>

        <div class="admin-list-head hidden grid-cols-2 gap-3 px-3 py-2 lg:grid">
            <div>Conta</div>
            <div>Status</div>
        </div>

        <?php foreach ($contas as $conta): ?>
            <div class="admin-list-row lg:grid lg:grid-cols-2 lg:items-center lg:gap-3 lg:px-3 lg:py-2.5">
                <div class="min-w-0">
                    <span class="admin-list-label">Conta</span>
                    <p class="truncate font-medium text-[#FAFAFA]"><?= e($conta->username) ?></p>
                </div>
                <div>
                    <span class="admin-list-label">Status</span>
                    <p class="text-[#A1A1A1]">Online</p>
                </div>
            </div>
        <?php endforeach; ?>

    <?php else: ?>

        <p class="rounded-lg border border-[#222222] px-3 py-10 text-center text-sm text-[#737373]">Nenhum jogador online</p>

    <?php endif; ?>

</section>
