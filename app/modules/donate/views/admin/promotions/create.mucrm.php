<?= view('panels.admin._components.title', ['title' => 'Nova Faixa de Promoção']) ?>

<form action="<?= e(to('admin.donate.promotions.store')) ?>" method="POST" class="relative mt-5 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>
    <?= csrf() ?>

    <div class="flex justify-end">
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.donate.promotions',
            'label' => 'Voltar',
            'icon'  => 'arrow-left',
        ]) ?>
    </div>

    <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4 space-y-4">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
            <?= view('panels.admin._components.input', [
                'label'       => 'Valor mínimo (R$)',
                'model'       => 'min_amount',
                'type'        => 'number',
                'value'       => old('min_amount', ''),
                'placeholder' => '1.00',
            ]) ?>
            <?= view('panels.admin._components.input', [
                'label'       => 'Valor máximo (R$)',
                'model'       => 'max_amount',
                'type'        => 'number',
                'value'       => old('max_amount', ''),
                'placeholder' => '5.00',
            ]) ?>
            <?= view('panels.admin._components.input', [
                'label'       => 'Multiplicador',
                'model'       => 'multiplier',
                'type'        => 'number',
                'value'       => old('multiplier', ''),
                'placeholder' => '5',
            ]) ?>
            <?= view('panels.admin._components.select', [
                'label'       => 'Status',
                'model'       => 'active',
                'value'       => old('active', '1'),
                'options'     => ['1' => 'Ativo', '0' => 'Inativo'],
                'placeholder' => 'Status',
            ]) ?>
        </div>

        <?= view('panels.admin._components.input', [
            'label'       => 'Ordem (opcional)',
            'model'       => 'sort_order',
            'type'        => 'number',
            'value'       => old('sort_order', '0'),
            'placeholder' => '0',
        ]) ?>
    </div>

    <div class="flex justify-end">
        <?= view('panels.admin._components.button-submit', ['title' => 'Salvar faixa']) ?>
    </div>
</form>
