<?= view('panels.admin._components.title', ['title' => 'Novo Item']) ?>

<div class="p-4 space-y-4" x-data="{ currentTab: 'geral' }">
    <div class="flex items-center justify-between flex-wrap gap-4">
        <?= view('panels.admin._components.button-action', ['route' => 'admin.shoppings.items', 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>
    </div>

    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap gap-1 border-b border-[#222222] dark:border-zinc-800 pb-px">
        <button type="button" @click="currentTab = 'geral'"
            :class="currentTab === 'geral' ? 'border-zinc-900 text-[#FAFAFA] dark:border-[#222222] dark:text-zinc-100 font-bold bg-[#111111]/50 dark:bg-zinc-900/50' : 'border-transparent text-[#A1A1A1] hover:text-[#FAFAFA] dark:text-[#737373] dark:hover:text-zinc-200'"
            class="px-4 py-2.5 text-xs uppercase tracking-wider border-b-2 transition-all rounded-t-xl cursor-pointer">
            Dados Gerais
        </button>
        <button type="button" @click="currentTab = 'atributos'"
            :class="currentTab === 'atributos' ? 'border-zinc-900 text-[#FAFAFA] dark:border-[#222222] dark:text-zinc-100 font-bold bg-[#111111]/50 dark:bg-zinc-900/50' : 'border-transparent text-[#A1A1A1] hover:text-[#FAFAFA] dark:text-[#737373] dark:hover:text-zinc-200'"
            class="px-4 py-2.5 text-xs uppercase tracking-wider border-b-2 transition-all rounded-t-xl cursor-pointer">
            Atributos
        </button>
        <button type="button" @click="currentTab = 'requerimentos'"
            :class="currentTab === 'requerimentos' ? 'border-zinc-900 text-[#FAFAFA] dark:border-[#222222] dark:text-zinc-100 font-bold bg-[#111111]/50 dark:bg-zinc-900/50' : 'border-transparent text-[#A1A1A1] hover:text-[#FAFAFA] dark:text-[#737373] dark:hover:text-zinc-200'"
            class="px-4 py-2.5 text-xs uppercase tracking-wider border-b-2 transition-all rounded-t-xl cursor-pointer">
            Requerimentos
        </button>
        <button type="button" @click="currentTab = 'classes'"
            :class="currentTab === 'classes' ? 'border-zinc-900 text-[#FAFAFA] dark:border-[#222222] dark:text-zinc-100 font-bold bg-[#111111]/50 dark:bg-zinc-900/50' : 'border-transparent text-[#A1A1A1] hover:text-[#FAFAFA] dark:text-[#737373] dark:hover:text-zinc-200'"
            class="px-4 py-2.5 text-xs uppercase tracking-wider border-b-2 transition-all rounded-t-xl cursor-pointer">
            Classes (DW, DK...)
        </button>
    </div>

    <form action="<?= e(to('admin.shoppings.items.store')) ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
        <?= csrf() ?>

        <div x-show="currentTab === 'geral'" class="space-y-4 p-4 bg-[#111111]/50 dark:bg-zinc-900/10 border border-[#222222] dark:border-zinc-800 rounded-lg">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?= view('panels.admin._components.input', ['label' => 'Nome', 'model' => 'name', 'placeholder' => 'Nome']) ?>
                <?= view('panels.admin._components.input', ['type' => 'file', 'label' => 'Imagem', 'model' => 'image', 'placeholder' => 'Nome']) ?>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <?= view('panels.admin._components.input', ['label' => 'Seção', 'model' => 'section', 'placeholder' => '0']) ?>
                <?= view('panels.admin._components.input', ['label' => 'Index', 'model' => 'id_item', 'placeholder' => '0']) ?>
                <?= view('panels.admin._components.input', ['label' => 'Largura', 'model' => 'x', 'placeholder' => '0']) ?>
                <?= view('panels.admin._components.input', ['label' => 'Altura', 'model' => 'y', 'placeholder' => '0']) ?>
            </div>
        </div>

        <div x-show="currentTab === 'atributos'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-4 bg-[#111111]/50 dark:bg-zinc-900/10 border border-[#222222] dark:border-zinc-800 rounded-lg" style="display: none;">
            <?= view('panels.admin._components.input', ['placeholder' => 'Defensa', 'label' => 'Defensa', 'model' => 'defense']) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Velocidade de Ataque', 'label' => 'Velocidade de Ataque', 'model' => 'attackspeed']) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Dano Mínimo', 'label' => 'Dano Mínimo', 'model' => 'damage_min']) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Dano Máximo', 'label' => 'Dano Máximo', 'model' => 'damage_max']) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Durabilidade', 'label' => 'Durabilidade', 'model' => 'durability']) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Use Level', 'label' => 'Use Level', 'model' => 'use_level']) ?>
        </div>

        <div x-show="currentTab === 'requerimentos'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-4 bg-[#111111]/50 dark:bg-zinc-900/10 border border-[#222222] dark:border-zinc-800 rounded-lg" style="display: none;">
            <?= view('panels.admin._components.input', ['placeholder' => 'Força Requerida', 'label' => 'Força Requerida', 'model' => 'req_strength']) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Agilidade Requerida', 'label' => 'Agilidade Requerida', 'model' => 'req_dexterity']) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Energia Requerida', 'label' => 'Energia Requerida', 'model' => 'req_energy']) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Vitalidade Requerida', 'label' => 'Vitalidade Requerida', 'model' => 'req_vitality']) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Comando Requerido', 'label' => 'Comando Requerido', 'model' => 'req_leadership']) ?>
            <?= view('panels.admin._components.input', ['placeholder' => 'Nível Requerido', 'label' => 'Nível Requerido', 'model' => 'req_level']) ?>
        </div>

        <div x-show="currentTab === 'classes'" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 p-4 bg-[#111111]/50 dark:bg-zinc-900/10 border border-[#222222] dark:border-zinc-800 rounded-lg" style="display: none;">
            <?= view('panels.admin._components.select', ['options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Descrição', 'label' => 'DW', 'model' => 'dw', 'value' => '0']) ?>
            <?= view('panels.admin._components.select', ['options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Descrição', 'label' => 'DK', 'model' => 'dk', 'value' => '0']) ?>
            <?= view('panels.admin._components.select', ['options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Descrição', 'label' => 'FE', 'model' => 'fe', 'value' => '0']) ?>
            <?= view('panels.admin._components.select', ['options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Descrição', 'label' => 'MG', 'model' => 'mg', 'value' => '0']) ?>
            <?= view('panels.admin._components.select', ['options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Descrição', 'label' => 'DL', 'model' => 'dl', 'value' => '0']) ?>
            <?= view('panels.admin._components.select', ['options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Descrição', 'label' => 'SU', 'model' => 'su', 'value' => '0']) ?>
            <?= view('panels.admin._components.select', ['options' => ['1' => 'Sim', '0' => 'Não'], 'placeholder' => 'Descrição', 'label' => 'RF', 'model' => 'rf', 'value' => '0']) ?>
        </div>

        <div class="pt-4 border-t border-[#222222] dark:border-zinc-800 flex justify-end">
            <?= view('panels.admin._components.button-submit', ['title' => 'Registrar']) ?>
        </div>
    </form>
</div>