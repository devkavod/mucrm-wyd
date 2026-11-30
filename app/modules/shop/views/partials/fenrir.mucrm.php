<?php
$fenrir_color = [
    'red' => 'text-red-400',
    'black' => 'text-zinc-300',
    'blue' => 'text-blue-400',
    'golden' => 'text-yellow-400',
][$fenrir['type']] ?? 'text-zinc-300';
?>

<div class="p-4 bg-zinc-900/40 border border-zinc-800 rounded">
    <p class="text-xs font-bold uppercase tracking-widest text-zinc-500 mb-3">Atributos</p>
    <p class="text-sm font-bold <?= e($fenrir_color) ?>">
        <?= e($fenrir['label']) ?>
    </p>
    <?php if ($fenrir['skill'] !== ''): ?>
        <p class="mt-2 text-xs text-zinc-400"><?= e($fenrir['skill']) ?></p>
    <?php endif; ?>
    <ul class="mt-2 space-y-1">
        <?php foreach ($fenrir['stats'] as $stat): ?>
            <li class="text-xs text-blue-300"><?= e($stat) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
