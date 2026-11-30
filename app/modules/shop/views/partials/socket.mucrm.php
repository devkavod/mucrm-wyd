<div class="my-6 space-y-4 bg-zinc-900/20 p-4 rounded border border-zinc-800/50">
    <div class="flex items-center justify-between px-1">
        <p class="text-[10px] font-semibold uppercase tracking-widest text-zinc-500">
            Socket System (máx. <?= e((int) $itemOptions['max_sockets']) ?>)
        </p>
        <?php if (!$category->repeat_socket): ?>
        <p class="flex items-center text-[10px] gap-2 text-amber-300 rounded-full bg-amber-400/20 px-2 py-1">
            <i data-lucide="info" class="w-4 h-4"></i>
            <span>Não é possível repetir sockets</span>
        </p>
        <?php endif; ?>
    </div>

    <div class="grid gap-2.5">
        <?php for ($i = 0; $i < (int) $itemOptions['max_sockets']; $i++): ?>
        <div
            class="group relative flex items-center bg-zinc-950/50 border border-zinc-800/80 rounded p-1.5 transition-all hover:border-zinc-500/30">
            <div
                class="flex-none w-8 h-8 flex items-center justify-center bg-zinc-900 rounded text-[10px] font-semibold text-zinc-600 group-hover:text-zinc-400 transition-colors">
                <?= e($i + 1) ?>
            </div>

            <select
                name="sockets[]"
                @change="changeSocket(<?= e($i) ?>, $event)"
                style="background-color: #09090b"
                class="w-full bg-transparent px-3 text-[11px] font-semibold text-zinc-400 focus:outline-none cursor-pointer appearance-none">
                <option value="255" class="bg-zinc-950 text-zinc-400">Slot Vazio</option>

                <?php foreach ($itemOptions['socket_seeds'] as $element => $seeds): ?>
                <optgroup label="— <?= e($element) ?> —" class="bg-zinc-950 text-zinc-500">
                    <?php foreach ($seeds as $id => $desc): ?>
                    <option value="<?= e($id) ?>" class="bg-zinc-950 text-zinc-300"><?= e($desc) ?></option>
                    <?php endforeach; ?>
                </optgroup>
                <?php endforeach; ?>
            </select>

            <div class="absolute right-4 pointer-events-none text-zinc-700">
                <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
            </div>
        </div>
        <?php endfor; ?>
    </div>
</div>
