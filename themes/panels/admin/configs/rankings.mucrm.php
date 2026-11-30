<?= view('panels.admin._components.title', ['title' => 'Configurações de Ranking']) ?>

<div class="p-4 space-y-4" x-data="{
    currentTab: 'home',
    modalOpen: false,
    modalTarget: 'home',
    formItem: { title: '', table: '', column: '', tag: '' },
    homeItems: <?= e(json_encode(config('rankings.home_stats.rankings') ?? [])) ?>,
    eventsItems: <?= e(json_encode(config('rankings.home_stats_events.rankings') ?? [])) ?>,
    geralItems: <?= e(json_encode(config('rankings.geral_stats.rankings') ?? [])) ?>,

    openModal(target) {
        this.modalTarget = target;
        this.formItem = { title: '', table: '', column: '', tag: '' };
        this.modalOpen = true;
        this.$nextTick(() => lucide.createIcons());
    },

    confirmAdd() {
        if (!this.formItem.title || !this.formItem.table || !this.formItem.column) {
            alert('Preencha título, tabela e coluna.');
            return;
        }
        const list = this.modalTarget === 'home' ? this.homeItems
            : (this.modalTarget === 'home_events' ? this.eventsItems : this.geralItems);
        list.push({ ...this.formItem });
        this.modalOpen = false;
        this.$nextTick(() => lucide.createIcons());
    },

    removeItem(target, index) {
        if (target === 'home') this.homeItems.splice(index, 1);
        else if (target === 'home_events') this.eventsItems.splice(index, 1);
        else this.geralItems.splice(index, 1);
    }
}">
    <?= view('panels.admin._components.alert-message') ?>

    <p class="text-xs text-[#A1A1A1]">No WYD a tabela de personagem é <strong class="text-[#FAFAFA]">characteres</strong> e a de guilda é <strong class="text-[#FAFAFA]">guilds</strong>. O título do ranking geral vira o endereço: Kefra abre em /ranking/kefra.</p>

    <div class="border-b border-[#222222]">
        <nav class="flex gap-2 -mb-px">
            <button type="button" @click="currentTab = 'home'" :class="currentTab === 'home' ? 'border-[#FAFAFA] text-[#FAFAFA] bg-[#171717] font-semibold' : 'border-transparent text-[#A1A1A1] hover:text-[#FAFAFA] hover:bg-[#171717]'" class="pb-3 pt-2 px-4 rounded-t-lg border-b-2 text-sm transition-all">
                Melhores (Home)
            </button>
            <button type="button" @click="currentTab = 'home_events'" :class="currentTab === 'home_events' ? 'border-[#FAFAFA] text-[#FAFAFA] bg-[#171717] font-semibold' : 'border-transparent text-[#A1A1A1] hover:text-[#FAFAFA] hover:bg-[#171717]'" class="pb-3 pt-2 px-4 rounded-t-lg border-b-2 text-sm transition-all">
                Melhores Eventos (Home)
            </button>
            <button type="button" @click="currentTab = 'geral'" :class="currentTab === 'geral' ? 'border-[#FAFAFA] text-[#FAFAFA] bg-[#171717] font-semibold' : 'border-transparent text-[#A1A1A1] hover:text-[#FAFAFA] hover:bg-[#171717]'" class="pb-3 pt-2 px-4 rounded-t-lg border-b-2 text-sm transition-all">
                Geral (Página Interna)
            </button>
        </nav>
    </div>

    <!-- TAB HOME -->
    <div x-show="currentTab === 'home'" class="bg-[#0A0A0A]  rounded border border-[#222222] p-4 shadow-sm">
        <div class="mb-6">
            <h3 class="text-sm font-bold text-[#FAFAFA]">Rankings em Destaque (Home)</h3>
            <p class="text-xs text-[#A1A1A1]">Configure os mini-rankings rápidos exibidos na página inicial do site.</p>
        </div>

        <form action="<?= e(to('admin.config.rankings.update', ['scope' => 'home'])) ?>" method="POST" class="space-y-4">
            <?= csrf() ?>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-[#111111]/50 p-4  rounded border border-[#222222]">
                <?= view('panels.admin._components.select', [
                    'label'       => 'Ativar Rankings na Home',
                    'model'       => 'enable',
                    'value'       => config('rankings.home_stats.enable') ? '1' : '0',
                    'options'     => ['1' => 'Sim', '0' => 'Não'],
                    'placeholder' => 'Selecione uma opção',
                ]) ?>
                <?= view('panels.admin._components.input', ['label' => 'Limite de Linhas (Top X)', 'model' => 'limit', 'value' => config('rankings.home_stats.limit'), 'placeholder' => '5']) ?>
                <?= view('panels.admin._components.select', [
                    'label'       => 'Estilo Visual',
                    'model'       => 'style',
                    'value'       => config('rankings.home_stats.style'),
                    'options'     => ['compact' => 'Compacto (Lista)', 'box' => 'Caixas Individuais', 'table' => 'Tabela Inteira'],
                    'placeholder' => 'Selecione um estilo',
                ]) ?>
            </div>

            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#737373]">Tabelas de Exibição</span>
                    <button type="button" @click="openModal('home')" class="bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-medium px-3 py-1.5  rounded transition-all flex items-center gap-1">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i> Novo Ranking
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                    <template x-for="(item, index) in homeItems" :key="index">
                        <div class="border border-[#222222]  rounded bg-[#111111]/40 p-3 space-y-2 relative group hover:border-[#333333] transition-colors">
                            <button type="button" @click="removeItem('home', index)"
                                class="absolute top-2 right-2 group/btn relative text-[#737373] hover:text-red-600 p-1  rounded hover:bg-red-950/40 opacity-0 group-hover:opacity-100 transition-opacity">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                <?= view('panels.admin._components.btn-tooltip', ['label' => 'Deletar', 'variant' => 'danger']) ?>
                            </button>
                            <div>
                                <span class="block text-[10px] font-bold text-[#737373] uppercase mb-0.5">Título</span>
                                <input type="text" :name="'rankings['+index+'][title]'" x-model="item.title"
                                    class="w-full bg-[#0A0A0A] border border-[#222222] text-[#FAFAFA] text-xs  rounded px-2 py-1.5 outline-none focus:border-zinc-900" />
                            </div>
                            <div>
                                <span class="block text-[10px] font-bold text-[#737373] uppercase mb-0.5">Tabela</span>
                                <input type="text" :name="'rankings['+index+'][table]'" x-model="item.table"
                                    class="w-full bg-[#0A0A0A] border border-[#222222] text-[#A1A1A1] text-xs  rounded px-2 py-1.5 font-mono outline-none focus:border-zinc-900" />
                            </div>
                            <div>
                                <span class="block text-[10px] font-bold text-[#737373] uppercase mb-0.5">Coluna</span>
                                <input type="text" :name="'rankings['+index+'][column]'" x-model="item.column"
                                    class="w-full bg-[#0A0A0A] border border-[#222222] text-[#A1A1A1] text-xs  rounded px-2 py-1.5 font-mono outline-none focus:border-zinc-900" />
                            </div>
                            <div>
                                <span class="block text-[10px] font-bold text-[#737373] uppercase mb-0.5">Tag</span>
                                <input type="text" :name="'rankings['+index+'][tag]'" x-model="item.tag"
                                    class="w-full bg-[#0A0A0A] border border-[#222222] text-[#A1A1A1] text-xs  rounded px-2 py-1.5 text-center outline-none focus:border-zinc-900" />
                            </div>
                        </div>
                    </template>
                    <div x-show="homeItems.length === 0" class="sm:col-span-2 lg:col-span-4 p-8 text-center text-xs text-[#737373] border border-dashed border-[#222222]  rounded">
                        Nenhum ranking. Clique em <strong>Novo Ranking</strong>.
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-[#222222] flex justify-end">
                <?= view('panels.admin._components.button-submit', ['title' => 'Salvar Ranking Home']) ?>
            </div>
        </form>
    </div>

    <!-- TAB HOME EVENTOS -->
    <div x-show="currentTab === 'home_events'" class="bg-[#0A0A0A]  rounded border border-[#222222] p-4 shadow-sm" x-cloak>
        <div class="mb-6">
            <h3 class="text-sm font-bold text-[#FAFAFA]">Rankings Home (Eventos)</h3>
            <p class="text-xs text-[#A1A1A1]">Configure os mini-rankings de eventos exibidos na home.</p>
        </div>

        <form action="<?= e(to('admin.config.rankings.update', ['scope' => 'home_events'])) ?>" method="POST" class="space-y-4">
            <?= csrf() ?>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-[#111111]/50 p-4  rounded border border-[#222222]">
                <?= view('panels.admin._components.select', [
                    'label'       => 'Ativar Rankings de Eventos',
                    'model'       => 'enable',
                    'value'       => config('rankings.home_stats_events.enable') ? '1' : '0',
                    'options'     => ['1' => 'Sim', '0' => 'Não'],
                    'placeholder' => 'Selecione uma opção',
                ]) ?>
                <?= view('panels.admin._components.input', ['label' => 'Limite de Linhas (Top X)', 'model' => 'limit', 'value' => config('rankings.home_stats_events.limit'), 'placeholder' => '5']) ?>
                <?= view('panels.admin._components.select', [
                    'label'       => 'Estilo Visual',
                    'model'       => 'style',
                    'value'       => config('rankings.home_stats_events.style'),
                    'options'     => ['compact' => 'Compacto (Lista)', 'box' => 'Caixas Individuais', 'table' => 'Tabela Inteira'],
                    'placeholder' => 'Selecione um estilo',
                ]) ?>
            </div>

            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#737373]">Tabelas de Exibição</span>
                    <button type="button" @click="openModal('home_events')" class="bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-medium px-3 py-1.5  rounded transition-all flex items-center gap-1">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i> Novo Ranking
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                    <template x-for="(item, index) in eventsItems" :key="index">
                        <div class="border border-[#222222]  rounded bg-[#111111]/40 p-3 space-y-2 relative group hover:border-[#333333] transition-colors">
                            <button type="button" @click="removeItem('home_events', index)"
                                class="absolute top-2 right-2 group/btn relative text-[#737373] hover:text-red-600 p-1  rounded hover:bg-red-950/40 opacity-0 group-hover:opacity-100 transition-opacity">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                <?= view('panels.admin._components.btn-tooltip', ['label' => 'Deletar', 'variant' => 'danger']) ?>
                            </button>
                            <div>
                                <span class="block text-[10px] font-bold text-[#737373] uppercase mb-0.5">Título</span>
                                <input type="text" :name="'rankings['+index+'][title]'" x-model="item.title"
                                    class="w-full bg-[#0A0A0A] border border-[#222222] text-[#FAFAFA] text-xs  rounded px-2 py-1.5 outline-none focus:border-zinc-900" />
                            </div>
                            <div>
                                <span class="block text-[10px] font-bold text-[#737373] uppercase mb-0.5">Tabela</span>
                                <input type="text" :name="'rankings['+index+'][table]'" x-model="item.table"
                                    class="w-full bg-[#0A0A0A] border border-[#222222] text-[#A1A1A1] text-xs  rounded px-2 py-1.5 font-mono outline-none focus:border-zinc-900" />
                            </div>
                            <div>
                                <span class="block text-[10px] font-bold text-[#737373] uppercase mb-0.5">Coluna</span>
                                <input type="text" :name="'rankings['+index+'][column]'" x-model="item.column"
                                    class="w-full bg-[#0A0A0A] border border-[#222222] text-[#A1A1A1] text-xs  rounded px-2 py-1.5 font-mono outline-none focus:border-zinc-900" />
                            </div>
                            <div>
                                <span class="block text-[10px] font-bold text-[#737373] uppercase mb-0.5">Tag</span>
                                <input type="text" :name="'rankings['+index+'][tag]'" x-model="item.tag"
                                    class="w-full bg-[#0A0A0A] border border-[#222222] text-[#A1A1A1] text-xs  rounded px-2 py-1.5 text-center outline-none focus:border-zinc-900" />
                            </div>
                        </div>
                    </template>
                    <div x-show="eventsItems.length === 0" class="sm:col-span-2 lg:col-span-4 p-8 text-center text-xs text-[#737373] border border-dashed border-[#222222]  rounded">
                        Nenhum ranking. Clique em <strong>Novo Ranking</strong>.
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-[#222222] flex justify-end">
                <?= view('panels.admin._components.button-submit', ['title' => 'Salvar Ranking Eventos']) ?>
            </div>
        </form>
    </div>

    <!-- TAB GERAL -->
    <div x-show="currentTab === 'geral'" class="bg-[#0A0A0A]  rounded border border-[#222222] p-4 shadow-sm" x-cloak>
        <div class="mb-6">
            <h3 class="text-sm font-bold text-[#FAFAFA]">Rankings Gerais (Página Interna)</h3>
            <p class="text-xs text-[#A1A1A1]">Cada título vira uma aba em /ranking/slug. Kefra abre em /ranking/kefra. Use as tabelas characteres e guilds.</p>
        </div>

        <form action="<?= e(to('admin.config.rankings.update', ['scope' => 'geral'])) ?>" method="POST" class="space-y-4">
            <?= csrf() ?>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-[#111111]/50 p-4  rounded border border-[#222222]">
                <?= view('panels.admin._components.select', [
                    'label'       => 'Ativar Página de Rankings',
                    'model'       => 'enable',
                    'value'       => config('rankings.geral_stats.enable') ? '1' : '0',
                    'options'     => ['1' => 'Sim', '0' => 'Não'],
                    'placeholder' => 'Selecione uma opção',
                ]) ?>
                <?= view('panels.admin._components.input', ['label' => 'Resultados por Página', 'model' => 'limit', 'value' => config('rankings.geral_stats.limit'), 'placeholder' => '25']) ?>
                <?= view('panels.admin._components.select', [
                    'label'       => 'Estilo Visual Geral',
                    'model'       => 'style',
                    'value'       => config('rankings.geral_stats.style'),
                    'options'     => ['box' => 'Caixas Individuais', 'table' => 'Tabela Inteira'],
                    'placeholder' => 'Selecione um estilo',
                ]) ?>
            </div>

            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#737373]">Abas e Mapeamentos</span>
                    <button type="button" @click="openModal('geral')" class="bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-medium px-3 py-1.5  rounded transition-all flex items-center gap-1">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i> Nova Categoria
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                    <template x-for="(item, index) in geralItems" :key="index">
                        <div class="border border-[#222222]  rounded bg-[#111111]/40 p-3 space-y-2 relative group hover:border-[#333333] transition-colors">
                            <button type="button" @click="removeItem('geral', index)"
                                class="absolute top-2 right-2 group/btn relative text-[#737373] hover:text-red-600 p-1  rounded hover:bg-red-950/40 opacity-0 group-hover:opacity-100 transition-opacity">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                <?= view('panels.admin._components.btn-tooltip', ['label' => 'Deletar', 'variant' => 'danger']) ?>
                            </button>
                            <div>
                                <span class="block text-[10px] font-bold text-[#737373] uppercase mb-0.5">Título</span>
                                <input type="text" :name="'rankings['+index+'][title]'" x-model="item.title"
                                    class="w-full bg-[#0A0A0A] border border-[#222222] text-[#FAFAFA] text-xs  rounded px-2 py-1.5 outline-none focus:border-zinc-900" />
                            </div>
                            <div>
                                <span class="block text-[10px] font-bold text-[#737373] uppercase mb-0.5">Tabela</span>
                                <input type="text" :name="'rankings['+index+'][table]'" x-model="item.table"
                                    class="w-full bg-[#0A0A0A] border border-[#222222] text-[#A1A1A1] text-xs  rounded px-2 py-1.5 font-mono outline-none focus:border-zinc-900" />
                            </div>
                            <div>
                                <span class="block text-[10px] font-bold text-[#737373] uppercase mb-0.5">Coluna</span>
                                <input type="text" :name="'rankings['+index+'][column]'" x-model="item.column"
                                    class="w-full bg-[#0A0A0A] border border-[#222222] text-[#A1A1A1] text-xs  rounded px-2 py-1.5 font-mono outline-none focus:border-zinc-900" />
                            </div>
                            <div>
                                <span class="block text-[10px] font-bold text-[#737373] uppercase mb-0.5">Tag</span>
                                <input type="text" :name="'rankings['+index+'][tag]'" x-model="item.tag"
                                    class="w-full bg-[#0A0A0A] border border-[#222222] text-[#A1A1A1] text-xs  rounded px-2 py-1.5 text-center outline-none focus:border-zinc-900" />
                            </div>
                        </div>
                    </template>
                    <div x-show="geralItems.length === 0" class="sm:col-span-2 lg:col-span-4 p-8 text-center text-xs text-[#737373] border border-dashed border-[#222222]  rounded">
                        Nenhuma categoria. Clique em <strong>Nova Categoria</strong>.
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-[#222222] flex justify-end">
                <?= view('panels.admin._components.button-submit', ['title' => 'Salvar Ranking Geral']) ?>
            </div>
        </form>
    </div>

    <!-- MODAL -->
    <div x-show="modalOpen" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4" x-cloak>
        <div @click.away="modalOpen = false" class="bg-[#0A0A0A] border border-[#222222]  rounded w-full max-w-lg shadow-none overflow-hidden">
            <div class="px-6 py-4 border-b border-[#222222] flex justify-between items-center bg-[#111111]">
                <div>
                    <h3 class="text-sm font-bold text-[#FAFAFA] uppercase tracking-wide">Adicionar Ranking</h3>
                    <p class="text-xs text-[#A1A1A1] mt-0.5">Preencha os dados e confirme para incluir no grid.</p>
                </div>
                <button type="button" @click="modalOpen = false" class="text-[#737373] hover:text-[#FAFAFA]">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="p-4 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[#FAFAFA] text-xs font-semibold mb-1.5">Título Exibido</label>
                        <input type="text" x-model="formItem.title" placeholder="Ex: Resets Semanal"
                            class="w-full bg-[#0A0A0A] text-[#FAFAFA] border border-[#222222]  rounded py-2 px-3 text-xs outline-none focus:border-[#FAFAFA] focus:ring-1 focus:ring-zinc-950" />
                    </div>
                    <div>
                        <label class="block text-[#FAFAFA] text-xs font-semibold mb-1.5">Tag (Abrev.)</label>
                        <input type="text" x-model="formItem.tag" placeholder="Ex: RR, Wins"
                            class="w-full bg-[#0A0A0A] text-[#FAFAFA] border border-[#222222]  rounded py-2 px-3 text-xs outline-none focus:border-[#FAFAFA] focus:ring-1 focus:ring-zinc-950" />
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[#FAFAFA] text-xs font-semibold mb-1.5">Tabela DB</label>
                        <input type="text" x-model="formItem.table" placeholder="Ex: Character"
                            class="w-full bg-[#0A0A0A] text-[#FAFAFA] border border-[#222222]  rounded py-2 px-3 text-xs font-mono outline-none focus:border-[#FAFAFA] focus:ring-1 focus:ring-zinc-950" />
                    </div>
                    <div>
                        <label class="block text-[#FAFAFA] text-xs font-semibold mb-1.5">Coluna DB</label>
                        <input type="text" x-model="formItem.column" placeholder="Ex: Resets"
                            class="w-full bg-[#0A0A0A] text-[#FAFAFA] border border-[#222222]  rounded py-2 px-3 text-xs font-mono outline-none focus:border-[#FAFAFA] focus:ring-1 focus:ring-zinc-950" />
                    </div>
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
</div>
