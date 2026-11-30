<?= view('panels.admin._components.title', ['title' => 'Gerenciar conta' . ' ' . $account->memb___id]) ?>

<div class="py-4 flex justify-end">
    <?= view('panels.admin._components.button-action', ['route' => 'admin.accounts', 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>
</div>

<?= view('panels.admin._components.alert-message') ?>

<div class="grid grid-cols-1 items-start lg:grid-cols-3 gap-3 mt-6">
    <div class="bg-[#0A0A0A] border border-[#333333] p-4  rounded shadow-sm">
        <h3 class="font-bold mb-5 text-[#FAFAFA] flex items-center gap-2">
            <i data-lucide="user" class="size-4 text-[#A1A1A1]"></i>
            Informações da conta
        </h3>

        <form
            action="<?= e(to('admin.accounts.update', ['account' => $account->memb___id])) ?>"
            method="POST"
            class="space-y-4">
            <?= method('PUT') ?> <?= csrf() ?>
            <div class="mt-6">
                <label class="text-[#A1A1A1] text-[10px] uppercase font-bold mb-2 block">Login</label>
                <input
                    type="text"
                    disabled
                    value="<?= e($account->memb___id) ?>"
                    class="w-full bg-[#111111] text-[#737373] px-3 py-2 rounded  text-sm" />
            </div>
            <?= view('panels.admin._components.input', ['type' => 'text', 'label' => 'Email', 'model' => 'mail_addr', 'value' => $account->mail_addr, 'placeholder' => 'Email']) ?>

            <?= view('panels.admin._components.input', ['type' => 'text', 'label' => 'Senha', 'model' => 'memb__pwd', 'value' => $account->memb__pwd, 'placeholder' => 'Senha']) ?>

            <?= view('panels.admin._components.select', ['label' => 'Status', 'model' => 'bloc_code', 'placeholder' => 'Selecione um bloco', 'value' => $account->bloc_code, 'options' => [0 => 'Desbanido', 1 => 'Banido']]) ?>

            <?= view('panels.admin._components.button-submit', ['title' => 'Atualizar']) ?>
        </form>

    </div>

    <div class="bg-[#0A0A0A] border border-[#333333] p-4  rounded shadow-sm">
        <h3 class="font-bold mb-5 text-[#FAFAFA] flex items-center gap-2">
            <i data-lucide="user" class="size-4 text-[#A1A1A1]"></i>
            Gerenciar Plano
        </h3>
        <form
            action="<?= e(to('admin.accounts.update_vip', ['account' => $account->memb___id])) ?>"
            method="POST"
            class="space-y-4">
            <?= method('PUT') ?>
            <?= csrf() ?>

            <p>
                <span class="text-xs p-1 rounded-full bg-[#111111] px-2">Tipo: <?= e($vips[$account->account_plan()]) ?></span>
                <span class="text-xs p-1 rounded-full bg-[#111111] px-2">Data de expiração: <?= e($account->AccountExpireDate->format('Y-m-d')) ?></span>
            </p>

            <?= view('panels.admin._components.input', ['type' => 'number', 'label' => 'Quantidade', 'model' => 'quantity', 'value' => '', 'placeholder' => '0']) ?>

            <?= view('panels.admin._components.select', [
                'label' => 'Status',
                'model'                                         => 'type_vip',
                'placeholder'                                   => 'Selecionar tipo',
                'value'                                         => $account->account_plan(),
                'options'                                       => $vips
            ]) ?>

            <?= view('panels.admin._components.select', ['label' => 'Ação', 'model' => 'action', 'placeholder' => 'Selecionar ação', 'value' => $account->action, 'options' => ['add' => 'Adicionar', 'remove' => 'Remover']]) ?>

            <?= view('panels.admin._components.button-submit', ['title' => 'Atualizar Plano VIP']) ?>
        </form>
    </div>

    <div class="bg-[#0A0A0A] border border-[#333333] p-4  rounded shadow-sm">
        <h3 class="font-bold mb-5 text-[#FAFAFA] flex items-center gap-2">
            <i data-lucide="coins" class="size-4 text-[#A1A1A1]"></i>
            Gerenciar Moedas
        </h3>

        <div class="grid gap-4">
            <?php if (count($account->get_coins() ?? []) > 0): foreach ($account->get_coins() as $coin): ?>
                    <div class="bg-[#111111] border border-[#222222]  rounded p-4">
                        <form
                            action="<?= e(to('admin.accounts.update_coin', ['account' => $account->memb___id, 'coin' => $coin['coin']])) ?>"
                            method="POST"
                            class="m-0">
                            <?= csrf() ?> <?= method('PATCH') ?>

                            <label class="text-[#A1A1A1] text-[10px] uppercase font-bold mb-2 block"><?= e($coin['name']) ?></label>

                            <div class="flex gap-2">
                                <input
                                    type="number"
                                    name="value"
                                    value="<?= e($coin['value']) ?>"
                                    class="w-full bg-[#0A0A0A] border border-[#333333] text-[#FAFAFA] px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-zinc-200  text-sm" />

                                <button
                                    type="submit"
                                    class="bg-zinc-900 hover:bg-black text-white p-2 rounded transition-colors"
                                    title="Atualizar Valor">
                                    <i data-lucide="refresh-cw" class="size-4"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                <?php endforeach;
            else: ?>
                <div class="text-center py-10 border border-dashed border-[#333333]  rounded">
                    <p class="text-[#737373] text-sm italic">Nenhuma moeda encontrada.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="bg-[#0A0A0A] border border-[#333333] p-4  rounded shadow-sm">
        <h3 class="font-bold mb-5 text-[#FAFAFA] flex items-center gap-2">
            <i data-lucide="users" class="size-4 text-[#A1A1A1]"></i>
            Personagens
        </h3>

        <div class="grid gap-3">
            <?php $_i = $account->characters;

            if (count($_i ?? []) > 0): foreach ($account->characters as $character): ?>
                    <div
                        class="flex items-center justify-between bg-[#111111] border border-[#222222] p-4  rounded hover:border-[#333333] transition-colors">
                        <div class="flex items-center gap-3">
                            <div
                                class="size-8 bg-[#0A0A0A] rounded-full flex items-center justify-center border border-[#333333] text-[#737373]">
                                <i data-lucide="shield" class="size-4"></i>
                            </div>
                            <span class="text-[#FAFAFA] font-semibold text-sm"><?= e($character->Name) ?></span>
                        </div>

                        <a
                            href="<?= e(to('admin.characters.edit', ['character' => $character->Name])) ?>"
                            class="p-2 group relative bg-[#111111] text-zinc-50 hover:bg-zinc-900 hover:border-zinc-900 rounded border border-[#333333] transition-all">
                            <span
                                class="absolute bottom-full mb-3 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover:block bg-zinc-950 text-[10px] text-zinc-300 px-2 py-1 rounded shadow-none whitespace-nowrap z-10">
                                Editar
                            </span>

                            <span
                                class="absolute bottom-full z-10 -mb-1 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover:block border-8 border-transparent border-t-zinc-900"></span>
                            <a
                                href="<?= e(to('admin.characters.edit', ['character' => $character->Name])) ?>"
                                aria-label="<?= e('Editar personagem ' . $character->Name) ?>"
                                class="group/btn relative inline-flex size-8 shrink-0 items-center justify-center rounded-md border border-[#333333] bg-[#111111] text-[#A1A1A1] transition-colors hover:border-[#444444] hover:bg-[#171717] hover:text-[#FAFAFA]">
                                <?= view('panels.admin._components.btn-tooltip', ['label' => 'Editar']) ?>
                                <i data-lucide="pencil" class="size-3.5"></i>
                            </a>
                            <i data-lucide="pencil" class="size-4"></i>
                        </a>
                    </div>
                <?php endforeach;
            else: ?>
                <div class="text-center py-10 border border-dashed border-[#333333]  rounded">
                    <p class="text-[#737373] text-sm italic">Nenhum personagem.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>