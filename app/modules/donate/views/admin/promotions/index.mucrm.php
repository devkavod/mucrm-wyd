<?= view('panels.admin._components.title', ['title' => 'Promoções de Doação']) ?>

<div class="mt-5 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-sm font-medium text-[#FAFAFA]">Faixas de multiplicador</h2>
            <p class="mt-1 text-xs text-[#737373]">
                Configure faixas de valor e multiplicadores. O crédito de moedas ainda não utiliza estas faixas nesta etapa.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <form action="<?= e(to('admin.donate.promotions.toggle_global')) ?>" method="POST" class="m-0">
                <?= csrf() ?>
                <?= method('PATCH') ?>
                <button type="submit"
                    class="inline-flex h-8 items-center rounded-md border px-3 text-xs font-medium transition-colors <?= $promotionsActive
                        ? 'border-emerald-900/50 text-emerald-300 hover:bg-emerald-950/40'
                        : 'border-[#222222] text-[#A1A1A1] hover:bg-[#171717] hover:text-[#FAFAFA]' ?>">
                    Global: <?= $promotionsActive ? 'Ativo' : 'Inativo' ?>
                </button>
            </form>

            <?= view('panels.admin._components.button-action', [
                'route' => 'admin.donate.promotions.create',
                'label' => 'Nova faixa',
                'icon'  => 'plus',
            ]) ?>
        </div>
    </div>

    <section class="admin-list">
        <?php if (count($promotions) === 0): ?>
            <p class="rounded-lg border border-[#222222] px-3 py-10 text-center text-sm text-[#737373]">
                Nenhuma faixa cadastrada.
            </p>
        <?php else: ?>
            <div class="admin-list-head hidden grid-cols-[1.2fr_1.2fr_0.8fr_0.7fr_auto] gap-3 px-3 py-2 lg:grid">
                <div>Mínimo</div>
                <div>Máximo</div>
                <div>Multiplicador</div>
                <div>Status</div>
                <div class="text-right">Ações</div>
            </div>

            <?php foreach ($promotions as $promo): ?>
                <div class="admin-list-row lg:grid lg:grid-cols-[1.2fr_1.2fr_0.8fr_0.7fr_auto] lg:items-center lg:gap-3 lg:px-3 lg:py-2.5">
                    <div>
                        <span class="admin-list-label">Mínimo</span>
                        <p class="font-medium text-[#FAFAFA]"><?= e(\MUCRM\modules\donate\support\promotion_validator::money((float) $promo->min_amount)) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Máximo</span>
                        <p class="text-[#A1A1A1]"><?= e(\MUCRM\modules\donate\support\promotion_validator::money((float) $promo->max_amount)) ?></p>
                    </div>
                    <div>
                        <span class="admin-list-label">Multiplicador</span>
                        <p class="text-[#FAFAFA]"><?= e(rtrim(rtrim(number_format((float) $promo->multiplier, 2, ',', '.'), '0'), ',')) ?>x</p>
                    </div>
                    <div>
                        <span class="admin-list-label">Status</span>
                        <span class="text-xs <?= $promo->active ? 'text-emerald-400' : 'text-[#737373]' ?>">
                            <?= $promo->active ? 'Ativo' : 'Inativo' ?>
                        </span>
                    </div>
                    <div class="admin-list-span flex items-center gap-1.5 border-t border-[#222222] pt-2 lg:justify-end lg:border-0 lg:pt-0">
                        <form action="<?= e(to('admin.donate.promotions.toggle', ['promotion' => $promo->id])) ?>" method="POST" class="m-0">
                            <?= csrf() ?> <?= method('PATCH') ?>
                            <button type="submit" class="h-7 rounded-md border border-[#222222] px-2.5 text-xs text-[#A1A1A1] hover:bg-[#171717] hover:text-[#FAFAFA]">
                                <?= $promo->active ? 'Desativar' : 'Ativar' ?>
                            </button>
                        </form>
                        <a href="<?= e(to('admin.donate.promotions.edit', ['promotion' => $promo->id])) ?>"
                            class="inline-flex size-7 items-center justify-center rounded-md border border-[#222222]">
                            <i data-lucide="pencil" class="size-3.5"></i>
                        </a>
                        <form action="<?= e(to('admin.donate.promotions.delete', ['promotion' => $promo->id])) ?>" method="POST" class="m-0"
                            onsubmit="return confirm('Remover esta faixa?')">
                            <?= csrf() ?> <?= method('DELETE') ?>
                            <button type="submit" class="inline-flex size-7 items-center justify-center rounded-md border border-[#222222]">
                                <i data-lucide="trash-2" class="size-3.5"></i>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>
