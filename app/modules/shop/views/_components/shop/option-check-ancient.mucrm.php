<div
    class="group flex items-center px-2 py-2 bg-zinc-900/40 border border-zinc-800 rounded transition-all duration-300 hover:border-zinc-500/30 hover:bg-zinc-900/80 shadow-sm">
    <div class="relative flex items-center">
        <input
            id="<?= e($name) ?>"
            type="checkbox"
            name="<?= e($name) ?>"
            value="1"
            x-model="<?= e($name) ?>"
            @change="toggleAncient('<?= e($name) ?>')"
            class="peer w-4 h-4 rounded border-zinc-700 bg-zinc-800 text-zinc-500 transition-all focus:ring-zinc-500/20 focus:ring-offset-0 checked:bg-zinc-500 checked:border-zinc-500 cursor-pointer"
        />

        <div
            class="absolute inset-0 pointer-events-none hidden peer-checked:flex items-center justify-center text-white">
            <i data-lucide="check" class="w-3 h-3 stroke-[4px]"></i>
        </div>
    </div>

    <label
        for="<?= e($name) ?>"
        class="w-full ml-4 text-[11px] font-bold uppercase tracking-wide text-zinc-400 group-hover:text-zinc-200 transition-colors cursor-pointer select-none">
        <?= e($label) ?>
    </label>
</div>
