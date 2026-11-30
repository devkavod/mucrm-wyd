<?= view('panels.admin._components.title', ['title' => 'Configurações de Usuário']) ?>

<div class="p-4 space-y-4" x-data="{
        tab: 'coins',
        coins: <?= e(json_encode(array_values(config('user.coins') ?? []))) ?>,
        modalOpen: false,
        formCoin: { name: '', table: '', column: '' },

        openModal() {
            this.formCoin = { name: '', table: '', column: '' };
            this.modalOpen = true;
            this.$nextTick(() => lucide.createIcons());
        },

        confirmAdd() {
            if (!this.formCoin.name || !this.formCoin.table || !this.formCoin.column) {
                alert('Preencha nome, tabela e coluna.');
                return;
            }
            this.coins.push({ ...this.formCoin });
            this.modalOpen = false;
            this.$nextTick(() => lucide.createIcons());
        },

        removeCoin(index) {
            this.coins.splice(index, 1);
        }
     }">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="border-b border-[#222222]">
        <nav class="flex gap-2 -mb-px">
            <button @click="tab = 'coins'"
                :class="tab === 'coins' ? 'border-[#FAFAFA] text-[#FAFAFA] bg-[#171717] font-semibold' : 'border-transparent text-[#A1A1A1] hover:text-[#FAFAFA] hover:bg-[#171717]'"
                class="pb-3 pt-2 px-4 rounded-t-lg border-b-2 text-sm transition-all">
                Mapeamento de Moedas
            </button>
            <button @click="tab = 'privileges'"
                :class="tab === 'privileges' ? 'border-[#FAFAFA] text-[#FAFAFA] bg-[#171717] font-semibold' : 'border-transparent text-[#A1A1A1] hover:text-[#FAFAFA] hover:bg-[#171717]'"
                class="pb-3 pt-2 px-4 rounded-t-lg border-b-2 text-sm transition-all">
                Privilégios & Perfis
            </button>
            <button @click="tab = 'exchange'"
                :class="tab === 'exchange' ? 'border-[#FAFAFA] text-[#FAFAFA] bg-[#171717] font-semibold' : 'border-transparent text-[#A1A1A1] hover:text-[#FAFAFA] hover:bg-[#171717]'"
                class="pb-3 pt-2 px-4 rounded-t-lg border-b-2 text-sm transition-all">
                Sistema de Trocas (Exchange)
            </button>
        </nav>
    </div>

    <div x-show="tab === 'coins'" class="bg-[#0A0A0A]  rounded border border-[#222222] p-4 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-sm font-bold text-[#FAFAFA]">Configurações das Moedas Virtuais</h3>
                <p class="text-xs text-[#A1A1A1]">Mapeie as tabelas e colunas das moedas do banco de dados.</p>
            </div>

            <button type="button" @click="openModal()"
                class="bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-medium px-3 py-1.5  rounded transition-all flex items-center gap-1 shadow-sm">
                <i data-lucide="plus" class="w-3.5 h-3.5"></i> Nova Moeda
            </button>
        </div>

        <form action="<?= e(to('admin.config.user.update', ['scope' => 'coins'])) ?>" method="POST" class="space-y-4">
            <?= csrf() ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <template x-for="(coin, index) in coins" :key="index">
                    <div class="border border-[#222222]  rounded bg-[#111111]/40 p-3 space-y-2 relative group hover:border-[#333333] transition-colors">
                        <button type="button" @click="removeCoin(index)"
                            class="absolute top-2 right-2 group/btn relative text-[#737373] hover:text-red-600 p-1  rounded hover:bg-red-950/40 opacity-0 group-hover:opacity-100 transition-opacity"
                            :class="coins.length <= 1 ? 'hidden' : ''"
                            :disabled="coins.length <= 1">
                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            <?= view('panels.admin._components.btn-tooltip', ['label' => 'Deletar', 'variant' => 'danger']) ?>
                        </button>
                        <div>
                            <label class="block text-[10px] font-bold text-[#737373] uppercase mb-0.5">Nome</label>
                            <input type="text" :name="'coins[' + index + '][name]'" x-model="coin.name"
                                class="w-full bg-[#0A0A0A] border border-[#222222] text-[#FAFAFA] text-xs  rounded px-2 py-1.5 outline-none focus:border-zinc-900" />
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-[#737373] uppercase mb-0.5">Tabela</label>
                            <input type="text" :name="'coins[' + index + '][table]'" x-model="coin.table"
                                class="w-full bg-[#0A0A0A] border border-[#222222] text-[#A1A1A1] text-xs  rounded px-2 py-1.5 font-mono outline-none focus:border-zinc-900" />
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-[#737373] uppercase mb-0.5">Coluna</label>
                            <input type="text" :name="'coins[' + index + '][column]'" x-model="coin.column"
                                class="w-full bg-[#0A0A0A] border border-[#222222] text-[#A1A1A1] text-xs  rounded px-2 py-1.5 font-mono outline-none focus:border-zinc-900" />
                        </div>
                    </div>
                </template>
                <div x-show="coins.length === 0" class="sm:col-span-2 lg:col-span-4 p-8 text-center text-xs text-[#737373] border border-dashed border-[#222222]  rounded">
                    Nenhuma moeda. Clique em <strong>Nova Moeda</strong>.
                </div>
            </div>

            <div class="pt-4 border-t border-[#222222] flex justify-end">
                <?= view('panels.admin._components.button-submit', ['title' => 'Salvar Moedas']) ?>
            </div>
        </form>
    </div>

    <div x-show="modalOpen" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4" x-cloak>
        <div @click.away="modalOpen = false" class="bg-[#0A0A0A] border border-[#222222]  rounded w-full max-w-md shadow-none overflow-hidden">
            <div class="px-6 py-4 border-b border-[#222222] flex justify-between items-center bg-[#111111]">
                <div>
                    <h3 class="text-sm font-bold text-[#FAFAFA] uppercase tracking-wide">Nova Moeda</h3>
                    <p class="text-xs text-[#A1A1A1] mt-0.5">Preencha e confirme para incluir no grid.</p>
                </div>
                <button type="button" @click="modalOpen = false" class="text-[#737373] hover:text-[#FAFAFA]">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div class="p-4 space-y-4">
                <div>
                    <label class="block text-[#FAFAFA] text-xs font-semibold mb-1.5">Nome Exibido</label>
                    <input type="text" x-model="formCoin.name" placeholder="Ex: WCoinC"
                        class="w-full bg-[#0A0A0A] text-[#FAFAFA] border border-[#222222]  rounded py-2 px-3 text-xs outline-none focus:border-[#FAFAFA] focus:ring-1 focus:ring-zinc-950" />
                </div>
                <div>
                    <label class="block text-[#FAFAFA] text-xs font-semibold mb-1.5">Tabela SQL</label>
                    <input type="text" x-model="formCoin.table" placeholder="Ex: CashShopData"
                        class="w-full bg-[#0A0A0A] text-[#FAFAFA] border border-[#222222]  rounded py-2 px-3 text-xs font-mono outline-none focus:border-[#FAFAFA] focus:ring-1 focus:ring-zinc-950" />
                </div>
                <div>
                    <label class="block text-[#FAFAFA] text-xs font-semibold mb-1.5">Coluna SQL</label>
                    <input type="text" x-model="formCoin.column" placeholder="Ex: WCoinC"
                        class="w-full bg-[#0A0A0A] text-[#FAFAFA] border border-[#222222]  rounded py-2 px-3 text-xs font-mono outline-none focus:border-[#FAFAFA] focus:ring-1 focus:ring-zinc-950" />
                </div>
            </div>
            <div class="px-6 py-4 border-t border-[#222222] bg-[#111111] flex justify-end gap-2">
                <button type="button" @click="modalOpen = false"
                    class="px-4 py-2 text-xs font-semibold text-[#A1A1A1] bg-[#0A0A0A] border border-[#222222]  rounded hover:bg-[#171717] transition">
                    Cancelar
                </button>
                <button type="button" @click="confirmAdd()"
                    class="px-4 py-2 text-xs font-semibold text-white bg-zinc-950  rounded hover:bg-zinc-800 transition">
                    Adicionar
                </button>
            </div>
        </div>
    </div>

    <div x-show="tab === 'privileges'" class="bg-[#0A0A0A]  rounded border border-[#222222] p-4 shadow-sm" x-cloak>
        <form action="<?= e(to('admin.config.user.update', ['scope' => 'privileges'])) ?>" method="POST"
            class="space-y-4">
            <?= csrf() ?>

            <div>
                <h3 class="text-sm font-bold text-[#FAFAFA] mb-4">Privilégios e Comandos de Personagem</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php foreach (config('user.character.previlegy') ?? [] as $key => $prev): ?>
                        <div class="p-4 bg-[#111111]/50 border border-[#222222]  rounded space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-[#FAFAFA] capitalize"><?= e($key) ?></span>
                                <label class="relative inline-flex items-center cursor-pointer select-none">
                                    <input type="hidden" name="privileges[<?= $key ?>][active]" value="false">
                                    <input type="checkbox" name="privileges[<?= $key ?>][active]" value="true" <?= e($prev['active'] ? 'checked' : '') ?> class="sr-only peer">
                                    <div
                                        class="w-9 h-5 bg-[#333333] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-[#FAFAFA] after:border-[#333333] after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-500">
                                    </div>
                                </label>
                            </div>

                            <?= view('panels.admin._components.select', [
                                'label'       => 'VIP Requerido',
                                'model'       => "privileges[{$key}][vip]",
                                'value'       => $prev['vip'],
                                'options'     => config('app.vip.types') ?? ['Free'],
                                'placeholder' => 'Selecione o VIP',
                            ]) ?>

                            <?php if (isset($prev['collect'])): ?>
                                <div class="bg-[#0A0A0A] border border-[#222222] p-3 rounded space-y-3 mt-2">
                                    <div class="flex items-center justify-between border-b border-[#222222] pb-2">
                                        <span class="text-[10px] font-bold text-[#737373] uppercase">Cobrar Alteração</span>
                                        <label class="relative inline-flex items-center cursor-pointer select-none">
                                            <input type="hidden" name="privileges[<?= $key ?>][collect][active]" value="false">
                                            <input type="checkbox" name="privileges[<?= $key ?>][collect][active]" value="true" <?= e($prev['collect']['active'] ? 'checked' : '') ?> class="sr-only peer">
                                            <div
                                                class="w-9 h-5 bg-[#333333] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-[#FAFAFA] after:border-[#333333] after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-500">
                                            </div>
                                        </label>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <?= view('panels.admin._components.select', [
                                            'label'       => 'Moeda Débito',
                                            'model'       => "privileges[$key][collect][coin]",
                                            'value'       => $prev['collect']['coin'],
                                            'options'     => array_column(config('user.coins') ?? [], 'name'),
                                            'placeholder' => 'Moeda',
                                        ]) ?>
                                        <?= view('panels.admin._components.input', [
                                            'label' => 'Preço',
                                            'model' => "privileges[$key][collect][price]",
                                            'value' => $prev['collect']['price'],
                                            'placeholder' => '50'
                                        ]) ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <hr class="border-[#222222]">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div
                    class="p-4 border border-[#222222]  rounded bg-[#0A0A0A] transition-all hover:border-[#333333] hover:shadow-sm">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-[#FAFAFA]">Alterar Email</h3>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="alter_email" value="true" <?= e(config('user.alter_email', true)
                                                                                        ? 'checked' : '') ?> class="sr-only peer">
                            <div
                                class="w-9 h-5 bg-[#333333] rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-[#FAFAFA] after:border-[#333333] after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-500">
                            </div>
                        </label>
                    </div>
                </div>

                <div
                    class="p-4 border border-[#222222]  rounded bg-[#0A0A0A] transition-all hover:border-[#333333] hover:shadow-sm">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-[#FAFAFA]">Alterar Senha</h3>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="alter_password" value="true" <?= e(config(
                                                                                            'user.alter_password',
                                                                                            true
                                                                                        ) ? 'checked' : '') ?> class="sr-only peer">
                            <div
                                class="w-9 h-5 bg-[#333333] rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-[#FAFAFA] after:border-[#333333] after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-500">
                            </div>
                        </label>
                    </div>
                </div>

                <div
                    class="p-4 border border-[#222222]  rounded bg-[#0A0A0A] transition-all hover:border-[#333333] hover:shadow-sm">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-[#FAFAFA]">Alterar PersonalID</h3>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="alter_personalid" value="true" <?= e(config('user.alter_personalid', true) ? 'checked' : '') ?> class="sr-only peer">
                            <div
                                class="w-9 h-5 bg-[#333333] rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-[#FAFAFA] after:border-[#333333] after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-500">
                            </div>
                        </label>
                    </div>
                </div>

            </div>

            <div>
                <h3 class="text-sm font-bold text-[#FAFAFA] mb-1">Mapeamento de Colunas do Perfil</h3>
                <p class="text-xs text-[#A1A1A1] mb-4">Indique os nomes exatos das colunas da tabela Character.</p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <?php foreach (config('user.character.columns_profile') ?? [] as $key => $columnValue): ?>
                        <?= view('panels.admin._components.input', ['label' => 'Coluna: ' . strtoupper($key), 'model' => "columns[{$key}]", 'value' => $columnValue, 'placeholder' => $columnValue]) ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="pt-4 border-t border-[#222222] flex justify-end">
                <?= view('panels.admin._components.button-submit', ['title' => 'Salvar Privilégios']) ?>
            </div>
        </form>
    </div>

    <div x-show="tab === 'exchange'" class="bg-[#0A0A0A]  rounded border border-[#222222] p-4 shadow-sm" x-cloak>
        <div class="mb-4">
            <h3 class="text-sm font-bold text-[#FAFAFA]">Mecanismo do Exchange</h3>
            <p class="text-xs text-[#A1A1A1]">Permita que os jogadores troquem quantidades específicas de moedas entre si
                direto no site.</p>
        </div>
        <form action="<?= e(to('admin.config.user.update', ['scope' => 'exchange'])) ?>" method="POST" class="space-y-4">
            <?= csrf() ?>

            <div class="">
                <?= view('panels.admin._components.select', [
                    'label'       => 'Status do Módulo Exchange',
                    'model'       => 'active',
                    'value'       => config('user.exchange.active') ? '1' : '0',
                    'options'     => ['1' => 'Sim', '0' => 'Não'],
                    'placeholder' => 'Selecione uma opção',
                ]) ?>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                <?= view('panels.admin._components.select', [
                    'label'       => 'Moeda Cobrada (Descontar)',
                    'model'       => 'coin_discount',
                    'value'       => config('user.exchange.coin_discount'),
                    'options'     => array_column(config('user.coins') ?? [], 'name'),
                    'placeholder' => 'Selecione a moeda',
                ]) ?>
                <?= view('panels.admin._components.select', [
                    'label'       => 'Moeda Entregue (Receber)',
                    'model'       => 'coin_receive',
                    'value'       => config('user.exchange.coin_receive'),
                    'options'     => array_column(config('user.coins') ?? [], 'name'),
                    'placeholder' => 'Selecione a moeda',
                ]) ?>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                <?= view('panels.admin._components.input', ['label' => 'Quantidade Removida na Troca', 'model' => 'quantity_remove', 'value' => config('user.exchange.quantity_remove'), 'placeholder' => '1']) ?>
                <?= view('panels.admin._components.input', ['label' => 'Quantidade Entregue na Troca', 'model' => 'quantity_receive', 'value' => config('user.exchange.quantity_receive'), 'placeholder' => '1']) ?>
            </div>

            <div class="pt-4 border-t border-[#222222] flex justify-end">
                <?= view('panels.admin._components.button-submit', ['title' => 'Salvar Trocas']) ?>
            </div>
        </form>
    </div>
</div>