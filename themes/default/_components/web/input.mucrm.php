<div class="mb-5 space-y-2">
    <label for="<?= e($model) ?>" class="block text-zinc-400 text-xs font-medium tracking-wider mb-2"> <?= e($label) ?> </label>

    <input
        type="<?= e($type) ?>"
        name="<?= e($model) ?>"
        id="<?= e($model) ?>"
        value="<?= e(old($model)) ?>"
        placeholder="<?= e($placeholder) ?>"
        autocomplete="off"
        class="w-full p-2.5 rounded bg-zinc-900/90 border border-zinc-800 text-white text-xs outline-none transition-colors focus:border-blue-500/70 focus:bg-zinc-900 placeholder:text-zinc-600"
    />

    <span class="text-red-500 text-xs"><?= e(error($model)) ?></span>
</div>
