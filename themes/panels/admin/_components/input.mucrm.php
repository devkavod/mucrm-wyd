<div class="mb-4">

    <label
        for="<?= e($model) ?>"
        class="mb-2 block text-xs font-medium text-[#A1A1A1]">

        <?= e($label) ?>

    </label>

    <input
        type="<?= e($type ?? 'text') ?>"
        name="<?= e($model) ?>"
        id="<?= e($model) ?>"
        value="<?= e(old($model, $value ?? '')) ?>"
        placeholder="<?= e($placeholder ?? '') ?>"
        autocomplete="off"
        class="block h-9 w-full rounded-md border border-[#222222] bg-[#0A0A0A] px-3 text-sm text-[#FAFAFA] outline-none transition-colors placeholder:text-[#737373] hover:border-[#333333] focus:border-[#3B82F6] focus:ring-2 focus:ring-[#3B82F6]/20 file:mr-3 file:cursor-pointer file:rounded-md file:border-0 file:bg-[#171717] file:px-2 file:py-1 file:text-xs file:font-medium file:text-[#FAFAFA] <?= error($model) ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20' : '' ?>"
    />

    <?php if (error($model)): ?>

        <p class="mt-2 text-xs font-medium text-red-400">
            <?= e(error($model)) ?>
        </p>

    <?php endif; ?>

</div>
