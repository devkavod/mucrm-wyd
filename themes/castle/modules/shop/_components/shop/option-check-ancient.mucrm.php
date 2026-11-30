
<div class="group flex min-h-11 items-center gap-3 border border-[#4A1418] bg-[#1F080B] px-3 py-2.5 transition-colors hover:border-[#FF4B57] hover:bg-[#1A0709] focus-within:border-[#FF4B57]">

    <input
        id="<?= e($name) ?>"
        type="checkbox"
        name="<?= e($name) ?>"
        value="1"
        x-model="<?= e($name) ?>"
        @change="toggleAncient('<?= e($name) ?>')"
        class="peer size-4 shrink-0 cursor-pointer rounded-none border border-[#6B2228] bg-[#22090C] accent-[#FF4B57] focus:ring-2 focus:ring-[#FF4B57]/30 focus:ring-offset-0"
    />

    <label
        for="<?= e($name) ?>"
        class="flex min-h-6 min-w-0 flex-1 cursor-pointer select-none items-center text-xs font-semibold text-[#A8877F] transition-colors group-hover:text-[#F3E3DC] peer-checked:text-[#FF4B57]">

        <?= e($label) ?>

    </label>

</div>
