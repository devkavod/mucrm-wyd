<?php
/** @var object $category */
$size = $size ?? 'md';
$box = match ($size) {
    'sm' => 'size-8',
    'lg' => 'size-12',
    default => 'size-10',
};
$iconSize = match ($size) {
    'sm' => 'size-3.5',
    'lg' => 'size-5',
    default => 'size-4',
};
$fallback = $fallback ?? 'messages-square';
$img = !empty($category->icon_image) ? src((string) $category->icon_image) : null;
$lucide = trim((string) ($category->icon ?? '')) !== '' ? (string) $category->icon : $fallback;
?>
<span class="forum-board-icon <?= e($box) ?>">
    <?php if ($img): ?>
        <img src="<?= e($img) ?>" alt="" class="size-full object-cover" loading="lazy" decoding="async">
    <?php else: ?>
        <i data-lucide="<?= e($lucide) ?>" class="<?= e($iconSize) ?>"></i>
    <?php endif; ?>
</span>
