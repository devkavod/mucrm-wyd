<?php $excellent_labels = $itemOptions['excellent'] ?? [];
?>

<?php if ($subCategory->luck || $subCategory->skill): ?>
    <div class="grid grid-cols-1 gap-4 my-6">
        <?php if ($subCategory->luck): ?>
            <div class="group flex items-center px-2 py-2 bg-zinc-900/40 border border-zinc-800 rounded transition-all duration-300 hover:border-zinc-500/30 hover:bg-zinc-900/80 shadow-sm">
                <input
                    @change="toggleLuck($event)"
                    id="luck"
                    type="checkbox"
                    name="luck"
                    value="1"
                    class="peer w-5 h-5 rounded border-zinc-700 bg-zinc-800 text-zinc-500 transition-all focus:ring-zinc-500/20 focus:ring-offset-0 checked:bg-zinc-500 checked:border-zinc-500 cursor-pointer" />
                <label for="luck" class="w-full ml-3 text-xs font-semibold text-zinc-300 cursor-pointer">
                    Luck (Jewel of Soul +25% / Critical +5%)
                </label>
            </div>
        <?php endif; ?>

        <?php if ($subCategory->skill): ?>
            <div class="group flex items-center px-2 py-2 bg-zinc-900/40 border border-zinc-800 rounded transition-all duration-300 hover:border-zinc-500/30 hover:bg-zinc-900/80 shadow-sm">
                <input
                    @change="toggleLuck($event)"
                    id="skill"
                    type="checkbox"
                    name="skill"
                    value="1"
                    class="peer w-5 h-5 rounded border-zinc-700 bg-zinc-800 text-zinc-500 transition-all focus:ring-zinc-500/20 focus:ring-offset-0 checked:bg-zinc-500 checked:border-zinc-500 cursor-pointer" />
                <label for="skill" class="w-full ml-3 text-xs font-semibold text-zinc-300 cursor-pointer">
                    Weapon skill
                </label>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php if ($subCategory->excellent_count > 0 && !empty($excellent_labels)): ?>
    <div class="space-y-3">
        <div class="grid grid-cols-1 gap-2">
            <?php foreach ($excellent_labels as $optionKey => $label): ?>
                <?php $optionNumber = (int) str_replace('option_', '', $optionKey); ?>
                <?= view('shop._components.shop.option-check', ['name' => 'excellent_' . $optionNumber, 'label' => $label]) ?>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>