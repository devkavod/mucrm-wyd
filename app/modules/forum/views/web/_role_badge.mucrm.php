<?php
/**
 * Badge do cargo — pill + logo sobreposta (estilo referência Admin).
 *
 * @var object|null $role
 * @var string $size  sm|md
 */
$role = $role ?? null;
if (!$role) {
    return;
}

$size = $size ?? 'md';
$label = trim((string) ($role->badge_label ?: $role->name ?: 'Membro'));
$color = trim((string) ($role->color ?: '#60a5fa'));
if ($color === '' || ($color[0] ?? '') !== '#') {
    $color = '#60a5fa';
}
$image = !empty($role->badge_image) ? src($role->badge_image) : null;

$wrap = $size === 'sm'
    ? 'forum-role-badge forum-role-badge--sm'
    : 'forum-role-badge';
?>
<div class="<?= e($wrap) ?>" style="--role-color: <?= e($color) ?>">
    <span class="forum-role-badge__pill">
        <span class="forum-role-badge__label"><?= e($label) ?></span>
        <?php if ($image): ?>
            <img src="<?= e($image) ?>" alt="" class="forum-role-badge__logo" loading="lazy">
        <?php endif; ?>
    </span>
</div>
