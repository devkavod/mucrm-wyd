<?php
$fenrir_color = [
    'red' => 'text-[#FF5C66]',
    'black' => 'text-[#D6C0B8]',
    'blue' => 'text-[#FF4B57]',
    'golden' => 'text-[#E8B04A]',
][$fenrir['type']] ?? 'text-[#D6C0B8]';
?>

<div class="border border-[#3E1115] bg-[#22090C] p-3 sm:p-4">

    <h4 class="text-xs font-bold uppercase tracking-wide text-[#FF4B57]">
        Atributos
    </h4>

    <p class="mt-3 text-sm font-bold <?= e($fenrir_color) ?>">
        <?= e($fenrir['label']) ?>
    </p>

    <?php if ($fenrir['skill'] !== ''): ?>

        <p class="mt-2 text-xs leading-5 text-[#E2CFC8]">
            <?= e($fenrir['skill']) ?>
        </p>

    <?php endif; ?>

    <ul class="mt-2 space-y-1">

        <?php foreach ($fenrir['stats'] as $stat): ?>

            <li class="text-xs leading-5 text-[#FF4B57]">
                <?= e($stat) ?>
            </li>

        <?php endforeach; ?>

    </ul>

</div>
