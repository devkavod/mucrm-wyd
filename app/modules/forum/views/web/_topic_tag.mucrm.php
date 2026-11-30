<?php
/**
 * Badge colorida da tag do tópico.
 * @var object|null $tag
 * @var string|null $label  fallback legado
 * @var string $class
 */
$tag = $tag ?? null;
$name = trim((string) ($tag->name ?? $label ?? ''));
if ($name === '') {
    return;
}
$color = $tag ? $tag->css_color() : '#60a5fa';
$class = trim('forum-topic-tag ' . ($class ?? ''));
?>
<span class="<?= e($class) ?>" style="--tag-color: <?= e($color) ?>"><?= e($name) ?></span>
