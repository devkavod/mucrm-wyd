<?php if ($flash = flash_message()): ?>

    <?php
    $variants = [
        'warning' => [
            'icon' => 'alert-circle',
            'container' => 'border-amber-900/50 bg-[#111111]',
            'icon_color' => 'text-amber-400',
            'text_color' => 'text-amber-200',
        ],
        'error' => [
            'icon' => 'x-circle',
            'container' => 'border-red-900/50 bg-[#111111]',
            'icon_color' => 'text-red-400',
            'text_color' => 'text-red-200',
        ],
        'success' => [
            'icon' => 'check-circle',
            'container' => 'border-emerald-900/50 bg-[#111111]',
            'icon_color' => 'text-emerald-400',
            'text_color' => 'text-emerald-200',
        ],
    ];

    $variant = $variants[$flash['type'] ?? ''] ?? null;
    ?>

    <?php if ($variant): ?>

        <div role="alert" class="flex items-start gap-3 rounded-lg border px-4 py-3.5 <?= e($variant['container']) ?>">

            <i data-lucide="<?= e($variant['icon']) ?>" class="mt-0.5 size-4 shrink-0 <?= e($variant['icon_color']) ?>"></i>

            <p class="min-w-0 flex-1 break-words text-sm font-medium leading-6 <?= e($variant['text_color']) ?>">
                <?= e($flash['message']) ?>
            </p>

        </div>

    <?php endif; ?>

<?php endif; ?>