<?= view('panels.admin._components.title', ['title' => 'Membros do fórum']) ?>

<div class="mt-5 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap items-center justify-between gap-2">
        <a href="<?= e(to('admin.forum')) ?>"
            class="inline-flex h-8 items-center gap-1.5 rounded-md border border-[#222222] px-2.5 text-xs text-[#A1A1A1] transition-colors hover:bg-[#171717] hover:text-[#FAFAFA]">
            <i data-lucide="arrow-left" class="size-3.5 shrink-0"></i>
            Dashboard
        </a>
        <form method="GET" action="<?= e(to('admin.forum.members')) ?>" class="flex gap-2">
            <input type="text" name="search" value="<?= e($search ?? '') ?>" placeholder="Buscar conta…"
                class="h-9 w-48 rounded-md border border-[#222222] bg-[#0A0A0A] px-3 text-sm text-[#FAFAFA] outline-none placeholder:text-[#737373] focus:border-[#3B82F6]">
            <button type="submit" class="inline-flex h-9 items-center rounded-md border border-[#222222] px-3 text-xs text-[#A1A1A1] hover:bg-[#171717] hover:text-[#FAFAFA]">
                Buscar
            </button>
        </form>
    </div>

    <section class="admin-list">
        <?php if (count($members) === 0): ?>
            <p class="px-3 py-10 text-center text-sm text-[#737373]">Nenhum membro encontrado.</p>
        <?php else: ?>
            <?php foreach ($members as $m): ?>
                <?php
                $role = $roles[$m->role_id] ?? null;
                $banned = false;
                if ($m->banned_until) {
                    try {
                        $banned = (new DateTimeImmutable((string) $m->banned_until)) > new DateTimeImmutable('now');
                    } catch (Throwable) {
                        $banned = false;
                    }
                }
                ?>
                <div class="admin-list-row lg:grid lg:grid-cols-[1fr_0.8fr_0.6fr_0.6fr_0.9fr_auto] lg:items-center lg:gap-3 lg:px-3 lg:py-2.5">
                    <div>
                        <span class="admin-list-label">Conta</span>
                        <p class="font-medium text-[#FAFAFA]">
                            <a href="<?= e(to('plugins.forum.member', ['account' => $m->account])) ?>" target="_blank" class="hover:underline">
                                <?= e($m->nickname ?: $m->account) ?>
                            </a>
                        </p>
                        <?php if ($m->nickname): ?>
                            <p class="text-[10px] text-[#737373]"><?= e($m->account) ?></p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <span class="admin-list-label">Cargo</span>
                        <p class="text-xs text-[#A1A1A1]"><?= e($role?->name ?? '—') ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Tópicos</span>
                        <p class="text-xs text-[#A1A1A1]"><?= e((int) $m->topics_count) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Posts</span>
                        <p class="text-xs text-[#A1A1A1]"><?= e((int) $m->posts_count) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Status</span>
                        <p class="text-xs <?= $banned ? 'text-red-300' : 'text-[#A1A1A1]' ?>">
                            <?= $banned ? 'Banido até ' . e(date('d/m/Y H:i', strtotime((string) $m->banned_until))) : 'Ativo' ?>
                        </p>
                    </div>
                    <div class="admin-list-actions">
                        <a href="<?= e(to('admin.forum.members.edit', ['member' => $m->id])) ?>"
                            class="inline-flex h-8 items-center gap-1.5 rounded-md border border-[#222222] px-3 text-xs text-[#A1A1A1] hover:bg-[#171717] hover:text-[#FAFAFA]">
                            <i data-lucide="pencil" class="size-3.5 shrink-0"></i> Editar
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <?php if (method_exists($members, 'links')): ?>
        <div class="pt-2"><?= $members->links() ?></div>
    <?php endif; ?>
</div>
