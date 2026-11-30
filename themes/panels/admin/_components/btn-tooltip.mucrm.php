<?php
$variant = $variant ?? 'default';

$styles = $variant === 'danger'
    ? 'border-red-900/60 bg-[#111111] text-red-300'
    : 'border-[#222222] bg-[#111111] text-[#FAFAFA]';
?>

<span
    role="tooltip"
    class="pointer-events-none absolute bottom-full left-1/2 z-50 mb-2 hidden max-w-56 -translate-x-1/2 rounded-md border px-2.5 py-1.5 text-center text-xs font-medium leading-5 group-hover/btn:block group-focus-within/btn:block <?= e($styles) ?>">

    <?= e($label) ?>

</span>
