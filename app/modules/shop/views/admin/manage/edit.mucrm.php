<?= view('panels.admin._components.title', ['title' => 'Editar Item ' . $item->name]) ?>

<div class="p-4 space-y-4 font-sans select-none" x-data="{ currentTab: 'geral', deleteModal: false, formToSubmit: null }">

    <div class="flex items-center justify-between flex-wrap gap-4">
        <div class="flex items-center gap-3">
            <?= view('panels.admin._components.button-action', ['route' => 'admin.shoppings.items', 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>

            <button type="button"
                @click="formToSubmit = $refs.deleteForm; deleteModal = true"
                class="flex items-center gap-2 px-4 py-2 bg-red-950/40 border border-red-900/50 hover:bg-red-950/40 text-red-300 font-semibold text-xs uppercase tracking-wider rounded-md transition-colors cursor-pointer">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
                <span>Excluir Item</span>
            </button>
        </div>

        <div class="w-14 h-14 rounded-md p-2 bg-[#0A0A0A] border border-[#222222] shadow-sm flex items-center justify-center">
            <img src="<?= e(item_image($item->image)) ?>" alt="<?= e($item->name) ?>" class="max-w-full max-h-full object-contain" />
        </div>
    </div>

    <div class="flex items-start gap-3 p-3.5 bg-amber-950/30 border border-amber-900/50 rounded-md">
        <i data-lucide="info" class="w-4 h-4 text-amber-400 shrink-0 mt-0.5"></i>
        <div class="text-xs text-amber-200 leading-relaxed space-y-0.5">
            <span class="font-bold uppercase tracking-wider block">Aviso Importante</span>
            <p class="text-amber-800">Ao excluir o item, certifique-se de que nenhum shopping esteja utilizando-o para evitar falhas ao entregar o item aos jogadores.</p>
        </div>
    </div>

    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap gap-1 border-b border-[#222222] pb-1">
        <button type="button" @click="currentTab = 'geral'"
            :class="currentTab === 'geral' ? 'border-zinc-900 text-[#FAFAFA] font-bold bg-[#111111]' : 'border-transparent text-[#A1A1A1] hover:text-[#FAFAFA] hover:bg-[#171717]'"
            class="px-3.5 py-2 text-xs uppercase tracking-wider border rounded-md transition-colors cursor-pointer">
            Dados Gerais
        </button>
        <button type="button" @click="currentTab = 'atributos'"
            :class="currentTab === 'atributos' ? 'border-zinc-900 text-[#FAFAFA] font-bold bg-[#111111]' : 'border-transparent text-[#A1A1A1] hover:text-[#FAFAFA] hover:bg-[#171717]'"
            class="px-3.5 py-2 text-xs uppercase tracking-wider border rounded-md transition-colors cursor-pointer">
            Atributos
        </button>
        <button type="button" @click="currentTab = 'requerimentos'"
            :class="currentTab === 'requerimentos' ? 'border-zinc-900 text-[#FAFAFA] font-bold bg-[#111111]' : 'border-transparent text-[#A1A1A1] hover:text-[#FAFAFA] hover:bg-[#171717]'"
            class="px-3.5 py-2 text-xs uppercase tracking-wider border rounded-md transition-colors cursor-pointer">
            Requerimentos
        </button>
        <button type="button" @click="currentTab = 'classes'"
            :class="currentTab === 'classes' ? 'border-zinc-900 text-[#FAFAFA] font-bold bg-[#111111]' : 'border-transparent text-[#A1A1A1] hover:text-[#FAFAFA] hover:bg-[#171717]'"
            class="px-3.5 py-2 text-xs uppercase tracking-wider border rounded-md transition-colors cursor-pointer">
            Classes (DW, DK...)
        </button>
    </div>

    <form action="<?= e(to('admin.shoppings.item.update', ['item' => $item->id])) ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
        <?= method('PUT') ?>
        <?= csrf() ?>

        <div x-show="currentTab === 'geral'" class="space-y-4 p-4 bg-[#0A0A0A] border border-[#222222] rounded-md shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?= view('panels.admin._components.input', ['label' => 'Nome', 'model' => 'name', 'placeholder' => 'Nome', 'value' => $item->name]) ?>
                <?= view('panels.admin._components.input', ['type' => 'file', 'label' => 'Imagem', 'model' => 'image', 'placeholder' => 'Imagem', 'value' => $item->name]) ?>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <?= view('panels.admin._components.input', ['label' => 'Seção', 'model' => 'section', 'placeholder' => 'Seção', 'value' => $item->section]) ?>
                <?= view('panels.admin._components.input', ['label' => 'Index', 'model' => 'id_item', 'placeholder' => 'Index', 'value' => $item->id_item]) ?>
                <?= view('panels.admin._components.input', ['label' => 'Largura', 'model' => 'x', 'placeholder' => 'Largura', 'value' => $item->x]) ?>
                <?= view('panels.admin._components.input', ['label' => 'Altura', 'model' => 'y', 'placeholder' => 'Altura', 'value' => $item->y]) ?>
            </div>
        </div>

        <div x-show="currentTab === 'atributos'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-4 bg-[#0A0A0A] border border-[#222222] rounded-md shadow-sm" style="display: none;">
            <?= view('panels.admin._components.input', ['placeholder' => 'Defesa', 'label' => 'Defesa', 'model' => 'defense', 'value' => $item->defense]) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Velocidade de Ataque', 'label' => 'Velocidade de Ataque', 'model' => 'attackspeed', 'value' => $item->attackspeed]) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Dano Mínimo', 'label' => 'Dano Mínimo', 'model' => 'damage_min', 'value' => $item->damage_min]) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Dano Máximo', 'label' => 'Dano Máximo', 'model' => 'damage_max', 'value' => $item->damage_max]) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Durabilidade', 'label' => 'Durabilidade', 'model' => 'durability', 'value' => $item->durability]) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Level de Uso', 'label' => 'Level de Uso', 'model' => 'use_level', 'value' => $item->use_level]) ?>
        </div>

        <div x-show="currentTab === 'requerimentos'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-4 bg-[#0A0A0A] border border-[#222222] rounded-md shadow-sm" style="display: none;">
            <?= view('panels.admin._components.input', ['placeholder' => 'Força Requerida', 'label' => 'Força Requerida', 'model' => 'req_strength', 'value' => $item->req_strength]) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Agilidade Requerida', 'label' => 'Agilidade Requerida', 'model' => 'req_dexterity', 'value' => $item->req_dexterity]) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Energia Requerida', 'label' => 'Energia Requerida', 'model' => 'req_energy', 'value' => $item->req_energy]) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Vitalidade Requerida', 'label' => 'Vitalidade Requerida', 'model' => 'req_vitality', 'value' => $item->req_vitality]) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Comando Requerido', 'label' => 'Comando Requerido', 'model' => 'req_leadership', 'value' => $item->req_leadership]) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Nível Requerido', 'label' => 'Nível Requerido', 'model' => 'req_level', 'value' => $item->req_level]) ?>
        </div>

        <div x-show="currentTab === 'classes'" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 p-4 bg-[#0A0A0A] border border-[#222222] rounded-md shadow-sm" style="display: none;">
            <?= view('panels.admin._components.select', ['options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecionar', 'label' => 'DW', 'model' => 'dw', 'value' => $item->dw]) ?>
            <?= view('panels.admin._components.select', ['options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecionar', 'label' => 'DK', 'model' => 'dk', 'value' => $item->dk]) ?>
            <?= view('panels.admin._components.select', ['options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecionar', 'label' => 'FE', 'model' => 'fe', 'value' => $item->fe]) ?>
            <?= view('panels.admin._components.select', ['options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecionar', 'label' => 'MG', 'model' => 'mg', 'value' => $item->mg]) ?>
            <?= view('panels.admin._components.select', ['options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecionar', 'label' => 'DL', 'model' => 'dl', 'value' => $item->dl]) ?>
            <?= view('panels.admin._components.select', ['options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecionar', 'label' => 'SU', 'model' => 'su', 'value' => $item->su]) ?>
            <?= view('panels.admin._components.select', ['options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Selecionar', 'label' => 'RF', 'model' => 'rf', 'value' => $item->rf]) ?>
        </div>

        <div class="pt-4 border-t border-[#222222] flex justify-end">
            <?= view('panels.admin._components.button-submit', ['title' => 'Atualizar']) ?>
        </div>
    </form>

    <form x-ref="deleteForm" action="<?= e(to('admin.shoppings.item.delete', ['item' => $item->id])) ?>" method="POST" class="hidden">
        <?= csrf() ?>
        <?= method('DELETE') ?>
    </form>

    <div x-show="deleteModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none">
        <div x-show="deleteModal"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-black/40 backdrop-blur-xs"
            @click="deleteModal = false"></div>

        <div class="flex items-center justify-center min-h-screen p-4">
            <div x-show="deleteModal"
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                @click.away="deleteModal = false"
                class="bg-[#0A0A0A] border border-[#222222] w-full max-w-sm rounded-md p-4 relative text-center space-y-4 shadow-none">

                <div class="w-12 h-12 rounded-full bg-red-950/40 text-red-600 flex items-center justify-center mx-auto border border-red-900/50">
                    <i data-lucide="alert-triangle" class="w-6 h-6"></i>
                </div>

                <div class="space-y-1">
                    <h3 class="text-[#FAFAFA] text-base font-bold uppercase tracking-wide">
                        Remover Item
                    </h3>
                    <p class="text-[#A1A1A1] text-xs leading-relaxed">
                        Deseja realmente remover este item?<br />
                        <span class="text-red-600 font-semibold text-xs uppercase tracking-wider block mt-1.5">
                            Garanta que nenhum shopping esteja utilizando este item.
                        </span>
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-2">
                    <button type="button"
                        @click="deleteModal = false"
                        class="px-4 py-2.5 rounded-md bg-[#111111] hover:bg-[#333333] text-[#A1A1A1] text-xs font-semibold uppercase tracking-wider transition-colors cursor-pointer border border-[#222222]">
                        Cancelar
                    </button>
                    <button type="button"
                        @click="if(formToSubmit) formToSubmit.submit()"
                        class="px-4 py-2.5 rounded-md bg-red-600 hover:bg-red-700 text-white text-xs font-semibold uppercase tracking-wider transition-colors cursor-pointer shadow-sm">
                        Confirmar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>