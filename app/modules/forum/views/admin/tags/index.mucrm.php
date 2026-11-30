<?= view('panels.admin._components.title', ['title' => 'Tags do fórum']) ?>

<div class="mt-5 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap gap-2">
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.forum',
            'label' => 'Voltar',
            'icon'  => 'arrow-left',
        ]) ?>
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.forum.tags.create',
            'label' => 'Nova tag',
            'icon'  => 'plus',
        ]) ?>
    </div>

    <p class="text-xs text-[#737373]">
        Tags aparecem nos tópicos e o jogador escolhe uma ao criar. Ex.: Aviso, Evento, Tutorial…
    </p>

    <section class="admin-list">
        <?php if (count($tags) === 0): ?>
            <p class="px-3 py-10 text-center text-sm text-[#737373]">Nenhuma tag ainda.</p>
        <?php else: ?>
            <?php foreach ($tags as $tag): ?>
                <?php $color = $tag->css_color(); ?>
                <div class="admin-list-row lg:grid lg:grid-cols-[1.2fr_0.8fr_0.5fr_0.5fr_auto] lg:items-center lg:gap-3 lg:px-3 lg:py-2.5">
                    <div>
                        <span class="admin-list-label">Tag</span>
                        <p class="flex items-center gap-2">
                            <span class="inline-flex rounded-full border px-2 py-0.5 text-[11px] font-semibold"
                                style="color: <?= e($color) ?>; border-color: color-mix(in srgb, <?= e($color) ?> 45%, #2a2a30); background: color-mix(in srgb, <?= e($color) ?> 12%, #0a0a0a);">
                                <?= e($tag->name) ?>
                            </span>
                        </p>
                        <p class="text-[11px] text-[#525252]">/<?= e($tag->slug) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Cor</span>
                        <p class="flex items-center gap-2 text-xs text-[#A1A1A1]">
                            <span class="inline-block size-3 rounded-full border border-[#333]" style="background: <?= e($color) ?>"></span>
                            <?= e($color) ?>
                        </p>
                    </div>
                    <div>
                        <span class="admin-list-label">Ordem</span>
                        <p class="text-xs text-[#A1A1A1]"><?= e((int) $tag->sort_order) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Ativa</span>
                        <p class="text-xs <?= (int) $tag->is_active === 1 ? 'text-emerald-300' : 'text-[#737373]' ?>">
                            <?= (int) $tag->is_active === 1 ? 'Sim' : 'Não' ?>
                        </p>
                    </div>
                    <div class="admin-list-actions flex flex-wrap gap-2">
                        <a href="<?= e(to('admin.forum.tags.edit', ['tag' => $tag->id])) ?>"
                            class="inline-flex h-8 items-center gap-1.5 rounded-md border border-[#222222] px-3 text-xs text-[#A1A1A1] hover:bg-[#171717] hover:text-[#FAFAFA]">
                            <i data-lucide="pencil" class="size-3.5 shrink-0"></i> Editar
                        </a>
                        <form method="POST" action="<?= e(to('admin.forum.tags.delete', ['tag' => $tag->id])) ?>"
                            onsubmit="return confirm('Excluir ou desativar esta tag?')">
                            <?= csrf() ?> <?= method('DELETE') ?>
                            <button type="submit"
                                class="inline-flex h-8 items-center gap-1.5 rounded-md border border-[#222222] px-3 text-xs text-red-300 hover:bg-[#171717]">
                                <i data-lucide="trash-2" class="size-3.5 shrink-0"></i> Excluir
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>
