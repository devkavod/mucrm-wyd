<div class="my-4 space-y-3">
    <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-zinc-500 group-hover/harmony:text-zinc-400">
        Ancient
    </p>

    <?php if ($category->ancient_mode == 1): ?>
        <?php if (!empty($itemOptions['ancient_tiers'][0]) || !empty($itemOptions['ancient_tiers'][1])): ?>
            <?= view('shop._components.shop.option-check-ancient', [
                'name'  => 'ancient_1',
                'label' => 'Ativar Atributos Ancestrais',
                'attr'  => 'x-model="ancient_1" @change="if(ancient_1) ancient_2 = false"',
            ]) ?>
        <?php endif; ?>
    <?php else: ?>
    <div class="grid grid-cols-1 gap-2">
        <?php if (!empty($itemOptions['ancient_tiers'][0])): ?>
            <?= view('shop._components.shop.option-check-ancient', [
                'name'  => 'ancient_1',
                'label' => 'Ancient Tier 1 (Pequeno)',
            ]) ?>
        <?php endif; ?>
        <?php if (!empty($itemOptions['ancient_tiers'][1])): ?>
            <?= view('shop._components.shop.option-check-ancient', [
                'name'  => 'ancient_2',
                'label' => 'Ancient Tier 2 (Grande)',
            ]) ?>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>
