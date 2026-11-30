<?= view('panels.admin._components.title', ['title' => 'Novo Sorteio']) ?>

<form action="<?= e(to('admin.raffles.store')) ?>" method="POST" class="mt-5 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>
    <?= csrf() ?>

    <div class="flex justify-end">
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.raffles',
            'label' => 'Voltar',
            'icon'  => 'arrow-left',
        ]) ?>
    </div>

    <?= view('Raffle.admin._form', [
        'coinOptions' => $coinOptions,
        'vipOptions'  => $vipOptions,
        'shopItems'   => $shopItems,
    ]) ?>

    <div class="flex justify-end">
        <?= view('panels.admin._components.button-submit', ['title' => 'Criar sorteio']) ?>
    </div>
</form>
