<?= view('panels.admin._components.title', ['title' => 'Editar membro']) ?>

<div class="mt-5 max-w-2xl space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap gap-2">
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.forum.members',
            'label' => 'Voltar',
            'icon'  => 'arrow-left',
        ]) ?>
    </div>

    <form method="POST" action="<?= e(to('admin.forum.members.update', ['member' => $member->id])) ?>"
        class="space-y-4 rounded-lg border border-[#222222] bg-[#0A0A0A] p-4">
        <?= csrf() ?>

        <div class="rounded-md border border-[#1a1a1a] bg-[#111111] px-3 py-2 text-sm">
            <p class="text-[#FAFAFA] font-medium"><?= e($member->nickname ?: $member->account) ?></p>
            <p class="text-[11px] text-[#737373]">
                conta <?= e($member->account) ?>
                · <?= e((int) $member->topics_count) ?> tópicos
                · <?= e((int) $member->posts_count) ?> posts
            </p>
        </div>

        <?= view('panels.admin._components.select', [
            'label'       => 'Cargo',
            'model'       => 'role_id',
            'value'       => old('role_id', $member->role_id),
            'options'     => $roles,
            'placeholder' => 'Cargo',
        ]) ?>

        <?php
        $bannedUntilVal = old('banned_until', '');
        if ($bannedUntilVal === '' && $member->banned_until) {
            try {
                $bannedUntilVal = (new DateTimeImmutable((string) $member->banned_until))->format('Y-m-d\TH:i');
            } catch (Throwable) {
                $bannedUntilVal = '';
            }
        }
        ?>

        <div class="mb-4">
            <label for="banned_until" class="mb-2 block text-xs font-medium text-[#A1A1A1]">Banido até</label>
            <input type="datetime-local" name="banned_until" id="banned_until"
                value="<?= e($bannedUntilVal) ?>"
                class="block h-9 w-full rounded-md border border-[#222222] bg-[#0A0A0A] px-3 text-sm text-[#FAFAFA] outline-none focus:border-[#3B82F6]">
            <p class="mt-1.5 text-[11px] text-[#737373]">Deixe vazio (e motivo vazio) para desbanir.</p>
        </div>

        <?= view('panels.admin._components.input', [
            'label'       => 'Motivo do ban',
            'model'       => 'ban_reason',
            'value'       => old('ban_reason', $member->ban_reason ?? ''),
            'placeholder' => 'Opcional — vazio + data vazia = unban',
        ]) ?>

        <div class="flex gap-2 pt-2">
            <?= view('panels.admin._components.button-submit', ['title' => 'Salvar']) ?>
            <a href="<?= e(to('admin.forum.members')) ?>" class="inline-flex h-9 items-center rounded-md border border-[#222222] px-4 text-xs text-[#A1A1A1]">Cancelar</a>
        </div>
    </form>
</div>
