<a
    href="<?= e(to($route, $params ?? [])) ?>"
    class="group inline-flex min-h-10 w-fit items-center justify-center gap-2 rounded-md border border-[#FAFAFA] bg-[#FAFAFA] px-4 py-2 text-sm font-medium text-[#000000] transition-colors hover:bg-white">

    <i
        data-lucide="<?= e($icon) ?>"
        class="size-4 shrink-0">
    </i>

    <span>
        <?= e($label) ?>
    </span>

</a>
