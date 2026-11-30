<?= view('panels.admin._components.title', ['title' => 'Editar Sorteio']) ?>

<form action="<?= e(to('admin.raffles.update', ['raffle' => $raffle->id])) ?>" method="POST" class="mt-5 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>
    <?= csrf() ?>
    <?= method('PUT') ?>

    <div class="flex justify-end gap-2">
        <?= view('panels.admin._components.button-action', [
            'route'  => 'admin.raffles.show',
            'params' => ['raffle' => $raffle->id],
            'label'  => 'Voltar',
            'icon'   => 'arrow-left',
        ]) ?>
    </div>

    <?= view('Raffle.admin._form', [
        'raffle'      => $raffle,
        'coinOptions' => $coinOptions,
        'vipOptions'  => $vipOptions,
        'shopItems'   => $shopItems,
    ]) ?>

    <div class="flex justify-end">
        <?= view('panels.admin._components.button-submit', ['title' => 'Salvar alterações']) ?>
    </div>
</form>
