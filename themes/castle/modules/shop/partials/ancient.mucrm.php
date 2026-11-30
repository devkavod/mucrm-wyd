
<div class="my-4 border border-[#4A1418] bg-[#1A0709] p-3 sm:p-4">

    <div class="mb-4 border-b border-[#4A1418] pb-3">

        <h3 class="text-xs font-bold uppercase tracking-wide text-[#FF4B57]">
            Atributos Ancient
        </h3>

        <p class="mt-2 text-xs leading-5 text-[#A8877F]">
            Selecione os atributos ancestrais disponíveis para este item.
        </p>

    </div>

    <?php if ($category->ancient_mode == 1): ?>

        <?php if (!empty($itemOptions['ancient_tiers'][0]) || !empty($itemOptions['ancient_tiers'][1])): ?>

            <div class="space-y-2">

                <?= view('shop._components.shop.option-check-ancient', [
                    'name' => 'ancient_1',
                    'label' => 'Ativar Atributos Ancestrais',
                    'attr' => 'x-model="ancient_1" @change="if(ancient_1) ancient_2 = false"',
                ]) ?>

            </div>

        <?php endif; ?>

    <?php else: ?>

        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">

            <?php if (!empty($itemOptions['ancient_tiers'][0])): ?>

                <?= view('shop._components.shop.option-check-ancient', [
                    'name' => 'ancient_1',
                    'label' => 'Ancient Tier 1 (Pequeno)',
                ]) ?>

            <?php endif; ?>

            <?php if (!empty($itemOptions['ancient_tiers'][1])): ?>

                <?= view('shop._components.shop.option-check-ancient', [
                    'name' => 'ancient_2',
                    'label' => 'Ancient Tier 2 (Grande)',
                ]) ?>

            <?php endif; ?>

        </div>

    <?php endif; ?>

</div>
