<div class="space-y-3 group/harmony">
    <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-zinc-500 group-hover/harmony:text-zinc-400">
        Adicional de Harmony
    </p>

    <div class="relative">
        <select
            name="harmony"
            id="harmony"
            class="w-full text-xs group flex items-center px-2 py-2 bg-zinc-900/40 border border-zinc-800 rounded transition-all duration-300 hover:border-zinc-500/30 hover:bg-zinc-900/80 shadow-sm">
            <option value="0">Nenhum (Item Limpo)</option>

            <?php foreach ($itemOptions['harmony_options'] as $opt): ?>
            <option value="<?= e($opt['value']) ?>" class="bg-zinc-800">
                <?= e($opt['label']) ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>
