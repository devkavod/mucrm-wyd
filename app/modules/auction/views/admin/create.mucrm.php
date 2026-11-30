<?= view('panels.admin._components.title', ['title' => 'Novo Leilão']) ?>

<form action="<?= e(to('admin.auction.store')) ?>" method="POST" enctype="multipart/form-data" class="mt-6 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>
    <?= csrf() ?>

    <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4 shadow-sm space-y-4">
        <div class="flex items-center justify-between gap-3">
            <p class="text-sm text-[#A1A1A1]">Cadastre o leilão e depois adicione os itens da premiação.</p>
            <?= view('panels.admin._components.button-action', ['route' => 'admin.auction', 'label' => 'Voltar', 'icon' => 'arrow-left']) ?>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <?= view('panels.admin._components.input', [
                'label' => 'Nome', 'model' => 'name', 'value' => old('name', ''), 'placeholder' => 'Ex: Set Completo +15',
            ]) ?>
            <?= view('panels.admin._components.input', [
                'label' => 'Imagem', 'model' => 'image', 'type' => 'file', 'value' => '',
            ]) ?>
            <?= view('panels.admin._components.select', [
                'label' => 'Moeda dos lances', 'model' => 'coin', 'value' => old('coin', '0'),
                'options' => $coinIds, 'placeholder' => 'Moeda',
            ]) ?>
            <?= view('panels.admin._components.input', [
                'label' => 'Lance mínimo', 'model' => 'min_bid', 'value' => old('min_bid', '1'), 'placeholder' => '1',
            ]) ?>
            <?= view('panels.admin._components.input', [
                'label' => 'Encerramento', 'model' => 'ends_at', 'type' => 'datetime-local',
                'value' => old('ends_at', ''),
            ]) ?>
            <?= view('panels.admin._components.select', [
                'label' => 'Status', 'model' => 'status', 'value' => old('status', 'draft'),
                'options' => ['draft' => 'Rascunho', 'active' => 'Ativo'], 'placeholder' => 'Status',
            ]) ?>
        </div>

        <div>
            <label class="mb-1 block text-xs font-semibold text-[#A1A1A1]">Descrição</label>
            <textarea name="description" rows="5"
                class="w-full rounded border border-[#222222] px-3 py-2.5 text-sm text-[#FAFAFA] outline-none focus:border-[#3B82F6]"
                placeholder="Informações do leilão"><?= e(old('description', '')) ?></textarea>
        </div>

        <div class="flex justify-end border-t border-[#222222] pt-4">
            <button type="submit" class="rounded bg-zinc-900 px-6 py-2 text-xs font-bold text-white hover:bg-black">
                Criar leilão
            </button>
        </div>
    </div>
</form>
