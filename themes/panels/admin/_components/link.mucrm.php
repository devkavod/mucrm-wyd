<?php
$url = to($route);
$path = parse_url($url, PHP_URL_PATH) ?: '/';
?>

<a
    href="<?= e($url) ?>"
    x-data="{
        isActive: window.location.pathname.replace(/\/+$/, '') === <?= e(json_encode(rtrim($path, '/') ?: '/')) ?>
    }"
    @popstate.window="isActive = window.location.pathname.replace(/\/+$/, '') === <?= e(json_encode(rtrim($path, '/') ?: '/')) ?>"
    @livewire:navigated.window="isActive = window.location.pathname.replace(/\/+$/, '') === <?= e(json_encode(rtrim($path, '/') ?: '/')) ?>"
    :aria-current="isActive ? 'page' : null"
    :class="isActive
        ? 'bg-[#171717] text-[#FAFAFA]'
        : 'text-[#A1A1A1] hover:bg-[#111111] hover:text-[#FAFAFA]'"
    class="group flex min-h-9 items-center gap-2.5 rounded-md px-2.5 py-2 text-sm font-medium transition-colors duration-200">

    <span
        :class="isActive
            ? 'text-[#FAFAFA]'
            : 'text-[#737373] group-hover:text-[#A1A1A1]'"
        class="flex shrink-0 items-center justify-center transition-colors">

        <i data-lucide="<?= e($icon) ?>" class="size-4"></i>

    </span>

    <span class="min-w-0 flex-1 truncate">
        <?= e($label) ?>
    </span>

</a>
