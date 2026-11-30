<?= view('panels.admin._components.title', ['title' => 'Configurações de Plugins']) ?>

<div class="p-4 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 items-start">
        <form action="<?= e(to('admin.config.plugin.update')) ?>" method="POST" class="space-y-4">
            <?= csrf() ?>

            <div class="bg-[#0A0A0A]  rounded border border-[#222222] p-4 shadow-sm space-y-4">
                <div class="bg-[#111111]/50 p-4  rounded border border-[#222222] space-y-4">
                    <div>
                        <h3 class="text-sm font-bold text-[#FAFAFA]">Ativação de Módulos e Plugins</h3>
                        <p class="text-xs text-[#A1A1A1]">Ligue ou desligue as extensões globais do ecossistema do seu site.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?= view('panels.admin._components.select', [
                            'label'       => 'Plugin: Top Classe (Ranking Fixo)',
                            'model'       => 'top_class',
                            'value'       => config('app.top_class.active') ? '1' : '0',
                            'options'     => ['1' => 'Sim', '0' => 'Não'],
                            'placeholder' => 'Selecione uma opção',
                        ]) ?>

                        <?= view('panels.admin._components.select', [
                            'label'       => 'Plugin: Shop Guardian',
                            'model'       => 'shop_guardian',
                            'value'       => config('app.plugins.shop_guardian') ? '1' : '0',
                            'options'     => ['1' => 'Sim', '0' => 'Não'],
                            'placeholder' => 'Selecione uma opção',
                        ]) ?>

                        <?= view('panels.admin._components.select', [
                            'label'       => 'Plugin: Shopping (WebShop)',
                            'model'       => 'shopping',
                            'value'       => config('app.plugins.shopping') ? '1' : '0',
                            'options'     => ['1' => 'Sim', '0' => 'Não'],
                            'placeholder' => 'Selecione uma opção',
                        ]) ?>

                        <?= view('panels.admin._components.select', [
                            'label'       => 'Plugin: Shopping Combo',
                            'model'       => 'shopping_combo',
                            'value'       => config('app.plugins.shopping_combo') ? '1' : '0',
                            'options'     => ['1' => 'Sim', '0' => 'Não'],
                            'placeholder' => 'Selecione uma opção',
                        ]) ?>
                    </div>
                </div>

                <div class="bg-[#111111]/50 p-4  rounded border border-[#222222] space-y-4">
                    <div>
                        <h3 class="text-sm font-bold text-[#FAFAFA]">Configurações do Mercado de Personagens</h3>
                        <p class="text-xs text-[#A1A1A1]">Gerencie as regras do sistema de comércio e venda de personagens entre jogadores.</p>
                    </div>

                    <div class="grid grid-cols-1 gap-4">
                        <?= view('panels.admin._components.select', [
                            'label'       => 'Status do Mercado',
                            'model'       => 'market_character_active',
                            'value'       => config('app.plugins.market_character.active') ? '1' : '0',
                            'options'     => ['1' => 'Sim', '0' => 'Não'],
                            'placeholder' => 'Selecione uma opção',
                        ]) ?>

                        <?= view('panels.admin._components.input', [
                            'label'       => 'Porcentagem de Desconto (Taxa %)',
                            'model'       => 'market_character_discount',
                            'value'       => config('app.plugins.market_character.discount_percentage'),
                            'placeholder' => '10',
                        ]) ?>

                        <?= view('panels.admin._components.select', [
                            'label'       => 'Moeda Comercial padrão',
                            'model'       => 'market_character_coin',
                            'value'       => config('app.plugins.market_character.coin'),
                            'options'     => array_column(config('user.coins') ?? [], 'name'),
                            'placeholder' => 'Selecione a moeda',
                        ]) ?>
                    </div>
                </div>

                <div class="pt-6 border-t border-[#222222] flex justify-end">
                    <?= view('panels.admin._components.button-submit', ['title' => 'Salvar Configurações']) ?>
                </div>
            </div>
        </form>

        <form action="<?= e(to('admin.config.plugin.market.update')) ?>" method="POST" class="space-y-4">
            <?= csrf() ?>

            <div class="bg-[#0A0A0A]  rounded border border-[#222222] p-4 shadow-sm space-y-4">
                <div class="bg-[#111111]/50 p-4  rounded border border-[#222222] space-y-4">
                    <div>
                        <h3 class="text-sm font-bold text-[#FAFAFA]">Configurações do Mercado de Items</h3>
                        <p class="text-xs text-[#A1A1A1]">Gerencie as regras do sistema de comércio e venda de itens entre jogadores.</p>
                    </div>

                    <div class="grid grid-cols-1 gap-4">
                        <?= view('panels.admin._components.select', [
                            'label'       => 'Status do Mercado',
                            'model'       => 'market_items_active',
                            'value'       => config('app.plugins.market_items.active') ? '1' : '0',
                            'options'     => ['1' => 'Sim', '0' => 'Não'],
                            'placeholder' => 'Selecione uma opção',
                        ]) ?>

                        <?= view('panels.admin._components.input', [
                            'label'       => 'Preço mínimo de venda',
                            'model'       => 'market_items_price_min',
                            'value'       => config('app.plugins.market_items.price_min'),
                            'placeholder' => '10',
                        ]) ?>

                        <?= view('panels.admin._components.input', [
                            'label'       => 'Porcentagem de Desconto (Taxa %)',
                            'model'       => 'market_items_discount',
                            'value'       => config('app.plugins.market_items.discount_percentage'),
                            'placeholder' => '10',
                        ]) ?>

                        <?= view('panels.admin._components.select', [
                            'label'       => 'Moeda Comercial padrão',
                            'model'       => 'market_items_coin',
                            'value'       => config('app.plugins.market_items.coin'),
                            'options'     => array_column(config('user.coins') ?? [], 'name'),
                            'placeholder' => 'Selecione a moeda',
                        ]) ?>
                    </div>
                </div>

                <div class="bg-[#111111]/50 p-4  rounded border border-[#222222] space-y-4">
                    <div>
                        <h3 class="text-sm font-bold text-[#FAFAFA]">Itens permitidos para venda</h3>
                        <p class="text-xs text-[#A1A1A1]">Configuração única: o jogador só consegue anunciar o tipo de item que estiver liberado aqui.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?= view('panels.admin._components.select', [
                            'label'       => 'Permitir item sem Excellent',
                            'model'       => 'market_items_allow_normal',
                            'value'       => (config('app.plugins.market_items.sell.allow_normal', true) ? '1' : '0'),
                            'options'     => ['1' => 'Sim', '0' => 'Não'],
                            'placeholder' => 'Selecione uma opção',
                        ]) ?>

                        <?= view('panels.admin._components.select', [
                            'label'       => 'Permitir item Ancient',
                            'model'       => 'market_items_allow_ancient',
                            'value'       => (config('app.plugins.market_items.sell.allow_ancient', true) ? '1' : '0'),
                            'options'     => ['1' => 'Sim', '0' => 'Não'],
                            'placeholder' => 'Selecione uma opção',
                        ]) ?>

                        <?= view('panels.admin._components.select', [
                            'label'       => 'Permitir item Harmony',
                            'model'       => 'market_items_allow_harmony',
                            'value'       => (config('app.plugins.market_items.sell.allow_harmony', true) ? '1' : '0'),
                            'options'     => ['1' => 'Sim', '0' => 'Não'],
                            'placeholder' => 'Selecione uma opção',
                        ]) ?>

                        <?= view('panels.admin._components.select', [
                            'label'       => 'Permitir item 380',
                            'model'       => 'market_items_allow_380',
                            'value'       => (config('app.plugins.market_items.sell.allow_380', true) ? '1' : '0'),
                            'options'     => ['1' => 'Sim', '0' => 'Não'],
                            'placeholder' => 'Selecione uma opção',
                        ]) ?>

                        <?php if (config('webshop.sockets_enabled')): ?>
                        <?= view('panels.admin._components.select', [
                            'label'       => 'Permitir item com Socket',
                            'model'       => 'market_items_allow_socket',
                            'value'       => (config('app.plugins.market_items.sell.allow_socket', true) ? '1' : '0'),
                            'options'     => ['1' => 'Sim', '0' => 'Não'],
                            'placeholder' => 'Selecione uma opção',
                        ]) ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="pt-6 border-t border-[#222222] flex justify-end">
                    <?= view('panels.admin._components.button-submit', ['title' => 'Salvar Configurações']) ?>
                </div>
            </div>
        </form>
    </div>
</div>