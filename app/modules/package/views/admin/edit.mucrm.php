<?= view('panels.admin._components.title', ['title' => 'Editar Pacote de VIP & Moedas']) ?> 

<form action="<?= e(to('admin.packages.update', ['package' => $package->id])) ?>" method="POST" class="relative mt-6 space-y-8" enctype="multipart/form-data">
    <?= view('panels.admin._components.alert-message') ?>

    <?= csrf() ?>
    <?= method('PUT') ?> 
    
    <div class="bg-zinc-900 text-white rounded-lg p-4 shadow-md border border-zinc-800 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div class="space-y-1">
            <h4 class="text-sm font-bold text-white uppercase tracking-wide">Moeda Padrão de Desconto</h4>
            <p class="text-xs text-[#737373]">Esta é a moeda vinculada a este pacote para a aplicação de descontos na loja.</p>
        </div>
        
        <div class="flex items-center gap-3 w-full md:max-w-xs">
            <div class="flex-1 text-[#FAFAFA]">
                <?= view('panels.admin._components.select', [
                    'label'       => '',
                    'model'       => 'coin_discount',
                    'value'       => $package->coin_discount,
                    'options'     => $coinIds,
                    'placeholder' => 'Moeda vinculada',
                ]) ?>
            </div>
        </div>
    </div>

    <hr class="border-[#222222]">

    <div class="space-y-4">
        <div class="bg-[#0A0A0A] rounded-lg border border-[#222222] p-4 shadow-sm">
            <div class="mb-6 flex justify-between items-center">
                <div>
                    <h3 class="text-sm font-bold text-[#FAFAFA]">Modificar Detalhes do Pacote</h3>
                    <p class="text-xs text-[#A1A1A1]">Altere as quantidades, valores, tipos ou imagem do pacote selecionado.</p>
                </div>
                
                 <?= view('panels.admin._components.button-action', ['route' => 'admin.packages', 'label' => 'Voltar para a listagem', 'icon' => 'arrow-left']) ?>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 bg-[#111111]/50 p-4  rounded border border-[#222222]">
                <?= view('panels.admin._components.input', ['label' => 'Título do Pacote', 'model' => 'title', 'value' => $package->title, 'placeholder' => 'Ex: Combo 500 WCoins + VIP Mega']) ?>
                <?= view('panels.admin._components.input', ['label' => 'Descrição Curta', 'model' => 'description', 'value' => $package->description, 'placeholder' => 'Ex: Bônus de 10% incluso']) ?>
                <?= view('panels.admin._components.input', ['label' => 'Substituir Imagem (Deixe vazio para manter)', 'model' => 'image', 'value' => '', 'type' => 'file', 'placeholder' => 'Upload da Imagem']) ?>

                <?= view('panels.admin._components.select', [
                    'label'   => 'Tipo do Pacote',
                    'model'   => 'type',
                    'value'   => $package->type,
                    'options' => [
                        'gold'  => 'Moedas / Coins',
                        'vip'   => 'Plano VIP',
                        'combo' => 'Combo',
                    ],
                    'placeholder' => 'Selecione o tipo do pacote',
                ]) ?>

                <?= view('panels.admin._components.input', ['label' => 'Preço (R$)', 'model' => 'price', 'value' => $package->price, 'placeholder' => 'Digite o preço do pacote']) ?>
                
                <div class="grid grid-cols-2 gap-2">
                    <?= view('panels.admin._components.input', ['label' => 'Quantidade Moedas', 'model' => 'quantity_coin', 'value' => $package->quantity_coin, 'placeholder' => 'Digite a quantidade']) ?>
                    <?= view('panels.admin._components.input', ['label' => 'Quantidade Dias VIP', 'model' => 'quantity_vip', 'value' => $package->quantity_vip, 'placeholder' => 'Digite a quantidade']) ?> 
                </div>

                <?= view('panels.admin._components.select', ['label' => 'Moeda de Entrega (Se tipo Moeda)', 'model' => 'type_coin', 'value' => $package->type_coin, 'options' => $coinIds, 'placeholder' => '']) ?>
                <?= view('panels.admin._components.select', ['label' => 'Tipo de VIP (Se tipo VIP)', 'model' => 'type_vip', 'value' => $package->type_vip, 'options' => $vipIds, 'placeholder' => '']) ?>
                
                <?= view('panels.admin._components.select', [
                    'label'   => 'Status do Pacote',
                    'model'   => 'active',
                    'value'   => $package->active,
                    'options' => [
                        '1' => 'Ativo / Visível na Loja',
                        '0' => 'Inativo / Oculto',
                    ],
                    'placeholder' => 'Selecione o status do pacote',
                ]) ?>
            </div>
            
            <div class="pt-4 border-t border-[#222222] flex justify-end mt-4">
                <button type="submit" class="bg-zinc-900 hover:bg-black text-white flex items-center gap-2  rounded py-2.5 px-6 text-xs font-bold transition-all shadow-md active:scale-95">
                    Salvar Alterações
                </button>
            </div>
        </div>
    </div>
</form>