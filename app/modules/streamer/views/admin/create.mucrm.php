<?= view('panels.admin._components.title', ['title' => 'Novo Streamer']) ?>

<form action="<?= e(to('admin.streamers.store')) ?>" method="POST" class="relative mt-5 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>
    <?= csrf() ?>

    <div class="flex justify-end">
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.streamers',
            'label' => 'Voltar',
            'icon'  => 'arrow-left',
        ]) ?>
    </div>

    <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4 space-y-4">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <?= view('panels.admin._components.input', [
                'label'       => 'Conta (memb___id)',
                'model'       => 'account',
                'value'       => old('account', ''),
                'placeholder' => 'login',
            ]) ?>
            <?= view('panels.admin._components.input', [
                'label'       => 'Percentual de comissão (%)',
                'model'       => 'streamer_percentage',
                'type'        => 'number',
                'value'       => old('streamer_percentage', '10'),
                'placeholder' => '10',
            ]) ?>
            <?= view('panels.admin._components.input', [
                'label'       => 'Token de indicação',
                'model'       => 'token',
                'value'       => old('token', $generatedToken ?? ''),
                'placeholder' => 'TOKEN',
            ]) ?>
            <?= view('panels.admin._components.select', [
                'label'       => 'Acesso streamer',
                'model'       => 'streamer_active',
                'value'       => old('streamer_active', '1'),
                'options'     => ['1' => 'Ativo', '0' => 'Inativo'],
                'placeholder' => 'Status',
            ]) ?>
        </div>
        <p class="text-xs text-[#737373]">
            O percentual fica na conta do usuário. O token é único e identifica as doações atribuídas a este streamer.
        </p>
    </div>

    <div class="flex justify-end">
        <?= view('panels.admin._components.button-submit', ['title' => 'Cadastrar streamer']) ?>
    </div>
</form>
