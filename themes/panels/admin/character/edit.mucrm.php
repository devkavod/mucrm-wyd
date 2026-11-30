<?= view('panels.admin._components.title', ['title' => 'Editando personagem: ' . $character->Name]) ?>

<div class="mx-auto space-y-4 p-4">
    <div class="flex items-center justify-between">
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.characters',
            'label' => 'Voltar',
            'icon' => 'arrow-left'
        ]) ?>
    </div>

    <?= view('panels.admin._components.alert-message') ?>

    <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4">
        <div class="mb-4 border-b border-[#222222] pb-3">
            <h3 class="text-sm font-medium tracking-wide text-[#FAFAFA] uppercase">Nickname</h3>
            <p class="mt-1 text-xs text-[#737373]">Alteração isolada do nome. Conta precisa estar offline no jogo.</p>
        </div>

        <form action="<?= e(to('admin.characters.update_nickname', ['character' => $character->Name])) ?>" method="POST"
            class="grid grid-cols-1 items-end gap-4 md:grid-cols-[1fr_auto]">
            <?= csrf() ?>
            <?= method('PUT') ?>

            <div>
                <?= view('panels.admin._components.input', [
                    'type' => 'text',
                    'label' => 'Novo nickname',
                    'model' => 'nickname',
                    'placeholder' => $character->Name,
                    'value' => old('nickname', ''),
                ]) ?>
                <p class="mt-1 text-xs text-[#737373]">Atual: <span class="text-[#FAFAFA]"><?= e($character->Name) ?></span></p>
                <span class="mt-1 block text-xs text-red-400"><?= e(error('nickname')) ?></span>
            </div>

            <?= view('panels.admin._components.button-submit', ['title' => 'Alterar nickname']) ?>
        </form>
    </div>

    <form action="<?= e(to('admin.characters.update', ['character' => $character->Name])) ?>" method="POST" class="space-y-4">
        <?= csrf() ?>
        <?= method('PUT') ?>

        <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4">
            <div class="mb-4 border-b border-[#222222] pb-3">
                <h3 class="text-sm font-medium tracking-wide text-[#FAFAFA] uppercase">Identificação & Acesso</h3>
                <p class="mt-1 text-xs text-[#737373]">Configurações de conta, level e classe do personagem.</p>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <?= view('panels.admin._components.input', [
                    'type' => 'number',
                    'label' => 'Level',
                    'model' => 'c_level',
                    'placeholder' => 'Level atual',
                    'min' => '1',
                    'value' => $character->cLevel
                ]) ?>

                <?= view('panels.admin._components.select', [
                    'label' => 'Status',
                    'model' => 'ctl_code',
                    'placeholder' => 'Selecione um bloco',
                    'value' => $character->CtlCode,
                    'options' => [0 => 'Desbanido', 1 => 'Banido', config('user.code_staff') => 'Staff']
                ]) ?>

                <div class="mb-4">
                    <label for="class" class="mb-2 block text-xs font-medium text-[#A1A1A1]">
                        Classe
                    </label>
                    <select name="class" id="class" autocomplete="off"
                        class="block h-9 w-full cursor-pointer rounded-md border border-[#222222] bg-[#0A0A0A] px-3 text-sm text-[#FAFAFA] outline-none transition-colors hover:border-[#333333] focus:border-[#3B82F6] focus:ring-2 focus:ring-[#3B82F6]/20">
                        <option value="" disabled selected>Selecione uma classe</option>
                        <?php foreach (config('character.classes') as $key => $val): ?>
                            <?php if ($val['active'] === true): ?>
                                <option value="<?= e($key) ?>" <?= e(old('Class', $character->Class ?? '') == $key ? 'selected' : '') ?>>
                                    <?= e($val['name']) ?>
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                    <span class="mt-1 block text-xs text-red-400"><?= e(error('Class')) ?></span>
                </div>
            </div>
        </div>

        <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4">
            <div class="mb-4 border-b border-[#222222] pb-3">
                <h3 class="text-sm font-medium tracking-wide text-[#FAFAFA] uppercase">Atributos Básicos</h3>
                <p class="mt-1 text-xs text-[#737373]">Pontos de status distribuídos nos atributos do personagem.</p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <?= view('panels.admin._components.input', ['type' => 'number', 'label' => 'Força', 'model' => 'strength', 'placeholder' => 'Força', 'min' => '0', 'value' => $character->Strength]) ?>
                <?= view('panels.admin._components.input', ['type' => 'number', 'label' => 'Agilidade', 'model' => 'dexterity', 'placeholder' => 'Agilidade', 'min' => '0', 'value' => $character->Dexterity]) ?>
                <?= view('panels.admin._components.input', ['type' => 'number', 'label' => 'Vitalidade', 'model' => 'vitality', 'placeholder' => 'Vitalidade', 'min' => '0', 'value' => $character->Vitality]) ?>
                <?= view('panels.admin._components.input', ['type' => 'number', 'label' => 'Energia', 'model' => 'energy', 'placeholder' => 'Energia', 'min' => '0', 'value' => $character->Energy]) ?>

                <?php if ($character->Class == 64 || $character->Class == 65): ?>
                    <div class="border-t border-[#222222] pt-4 sm:col-span-2 lg:col-span-4">
                        <?= view('panels.admin._components.input', ['type' => 'number', 'label' => 'Comando', 'model' => 'command', 'placeholder' => 'Comando', 'min' => '0', 'value' => $character->Command]) ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="rounded-lg border border-[#222222] bg-[#0A0A0A] p-4">
            <div class="mb-4 border-b border-[#222222] pb-3">
                <h3 class="text-sm font-medium tracking-wide text-[#FAFAFA] uppercase">Resets & Progressão</h3>
                <p class="mt-1 text-xs text-[#737373]">Histórico de pontuação de ranking acumulado e temporal.</p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <?= view('panels.admin._components.input', ['type' => 'number', 'label' => 'Resets', 'model' => 'resets', 'placeholder' => 'Resets', 'min' => '0', 'value' => $character->{config('user.character.columns_profile.resets')}]) ?>
                <?= view('panels.admin._components.input', ['type' => 'number', 'label' => 'Resets Diário', 'model' => 'resets_daily', 'placeholder' => 'Resets Diários', 'min' => '0', 'value' => $character->{config('user.character.columns_profile.resets_daily')}]) ?>
                <?= view('panels.admin._components.input', ['type' => 'number', 'label' => 'Resets Semanal', 'model' => 'resets_weekly', 'placeholder' => 'Resets Semanais', 'min' => '0', 'value' => $character->{config('user.character.columns_profile.resets_weekly')}]) ?>
                <?= view('panels.admin._components.input', ['type' => 'number', 'label' => 'Resets Mensal', 'model' => 'resets_monthly', 'placeholder' => 'Resets Mensais', 'min' => '0', 'value' => $character->{config('user.character.columns_profile.resets_monthly')}]) ?>
                <?= view('panels.admin._components.input', ['type' => 'number', 'label' => 'M.Resets', 'model' => 'mresets', 'placeholder' => 'Master Resets', 'min' => '0', 'value' => $character->{config('user.character.columns_profile.mresets')}]) ?>
            </div>
        </div>

        <div class="flex justify-end pt-2">
            <?= view('panels.admin._components.button-submit', ['title' => 'Atualizar']) ?>
        </div>
    </form>
</div>
