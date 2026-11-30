<?php
$selectedValue = old($model, $value ?? '');
$fieldError = error($model);
?>

<div class="mb-4">

    <label
        for="<?= e($model) ?>"
        class="mb-2 block text-xs font-medium text-[#A1A1A1]">

        <?= e($label) ?>

    </label>

    <select
        name="<?= e($model) ?>"
        id="<?= e($model) ?>"
        autocomplete="off"
        class="block h-9 w-full cursor-pointer rounded-md border bg-[#0A0A0A] px-3 text-sm text-[#FAFAFA] outline-none transition-colors hover:border-[#333333] focus:border-[#3B82F6] focus:ring-2 focus:ring-[#3B82F6]/20 <?= $fieldError ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20' : 'border-[#222222]' ?>">

        <option
            value=""
            disabled
            <?= (string) $selectedValue === '' ? 'selected' : '' ?>>

            <?= e($placeholder ?? 'Selecione uma opção') ?>

        </option>

        <?php foreach ($options as $key => $val): ?>

            <option
                value="<?= e($key) ?>"
                <?= (string) $selectedValue === (string) $key ? 'selected' : '' ?>>

                <?= e($val) ?>

            </option>

        <?php endforeach; ?>

    </select>

    <?php if ($fieldError): ?>

        <p class="mt-2 text-xs font-medium text-red-400">
            <?= e($fieldError) ?>
        </p>

    <?php endif; ?>

</div>
