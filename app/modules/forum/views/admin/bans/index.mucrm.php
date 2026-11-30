<?= view('panels.admin._components.title', ['title' => 'Log de banimentos']) ?>

<div class="mt-5 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap gap-2">
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.forum',
            'label' => 'Voltar',
            'icon'  => 'arrow-left',
        ]) ?>
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.forum.members',
            'label' => 'Membros',
            'icon'  => 'users',
        ]) ?>
    </div>

    <section class="admin-list">
        <div class="border-b border-[#222222] px-3 py-2">
            <h3 class="text-sm font-medium text-[#FAFAFA]">Histórico de ban / unban</h3>
            <p class="text-[11px] text-[#737373]">Inclui ações feitas no perfil do fórum e no painel.</p>
        </div>

        <?php if (count($logs) === 0): ?>
            <p class="px-3 py-10 text-center text-sm text-[#737373]">Nenhum registro ainda.</p>
        <?php else: ?>
            <?php foreach ($logs as $log): ?>
                <?php
                $isBan = ($log->action ?? '') === 'ban';
                $target = (string) $log->target_account;
                $mod = (string) $log->moderator_account;
                ?>
                <div class="admin-list-row lg:grid lg:grid-cols-[0.7fr_1fr_1fr_0.8fr_1.4fr] lg:items-start lg:gap-3 lg:px-3 lg:py-3">
                    <div>
                        <span class="admin-list-label">Ação</span>
                        <p class="text-xs font-semibold <?= $isBan ? 'text-red-300' : 'text-emerald-300' ?>">
                            <?= $isBan ? 'BAN' : 'UNBAN' ?>
                        </p>
                        <p class="text-[11px] text-[#525252]">
                            <?= $log->created_at ? e(date('d/m/Y H:i', strtotime((string) $log->created_at))) : '—' ?>
                        </p>
                    </div>
                    <div>
                        <span class="admin-list-label">Alvo</span>
                        <p class="text-sm text-[#FAFAFA]"><?= e($names[$target] ?? $target) ?></p>
                        <p class="text-[11px] text-[#525252]">
                            <a href="<?= e(to('plugins.forum.member', ['account' => $target])) ?>" target="_blank" class="hover:underline">
                                <?= e($target) ?>
                            </a>
                        </p>
                    </div>
                    <div>
                        <span class="admin-list-label">Moderador</span>
                        <p class="text-sm text-[#A1A1A1]"><?= e($names[$mod] ?? $mod) ?></p>
                        <p class="text-[11px] text-[#525252]"><?= e($mod) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Duração</span>
                        <p class="text-xs text-[#A1A1A1]">
                            <?php if ($isBan): ?>
                                <?php if ($log->duration_days === null && $log->banned_until): ?>
                                    Permanente / até <?= e(date('d/m/Y', strtotime((string) $log->banned_until))) ?>
                                <?php elseif ($log->duration_days): ?>
                                    <?= e((int) $log->duration_days) ?> dia(s)
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </p>
                    </div>
                    <div>
                        <span class="admin-list-label">Motivo</span>
                        <p class="text-xs text-[#A1A1A1]"><?= e($log->reason ?: '—') ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <?php if (method_exists($logs, 'links')): ?>
        <div class="pt-2"><?= $logs->links() ?></div>
    <?php endif; ?>
</div>
