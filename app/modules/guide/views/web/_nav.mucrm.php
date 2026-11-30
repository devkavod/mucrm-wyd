<?php
$activePath = $activePath ?? '';
$nav = $nav ?? [];
?>
<nav class="space-y-1 text-sm">
    <a href="<?= e(to('plugins.guide')) ?>"
        class="flex items-center gap-2 rounded-md px-2.5 py-2 <?= $activePath === '' ? 'bg-[rgba(59,130,246,0.12)] text-[#60a5fa]' : 'text-[#a1a1a1] hover:bg-[#111111] hover:text-[#fafafa]' ?>">
        <i data-lucide="home" class="size-4 shrink-0"></i>
        Início
    </a>

    <?php
    $render = function (array $nodes, int $depth = 0) use (&$render, $activePath): void {
        foreach ($nodes as $node) {
            $path = $node['path'] ?? '';
            $isActive = $activePath === $path || str_starts_with($activePath, $path . '/');
            $hasKids = !empty($node['children']) || !empty($node['pages']);
            ?>
            <div class="<?= $depth ? 'ml-2 border-l border-[#222222] pl-2' : '' ?>"
                x-data="{ expanded: <?= $isActive ? 'true' : 'false' ?> }">
                <div class="flex items-center gap-1">
                    <?php if ($hasKids): ?>
                        <button type="button" class="inline-flex size-6 items-center justify-center rounded text-[#737373] hover:text-[#fafafa]"
                            @click="expanded = !expanded">
                            <i data-lucide="chevron-right" class="size-4 transition-transform" :class="expanded ? 'rotate-90' : ''"></i>
                        </button>
                    <?php else: ?>
                        <span class="size-6"></span>
                    <?php endif; ?>
                    <a href="<?= e($node['url']) ?>"
                        class="inline-flex min-w-0 flex-1 items-center gap-1.5 truncate rounded-md px-2 py-1.5 <?= $activePath === $path ? 'bg-[rgba(59,130,246,0.12)] text-[#60a5fa]' : 'text-[#a1a1a1] hover:text-[#fafafa]' ?>">
                        <?php if (!empty($node['icon'])): ?>
                            <i data-lucide="<?= e($node['icon']) ?>" class="size-4 shrink-0"></i>
                        <?php endif; ?>
                        <span class="truncate"><?= e($node['name']) ?></span>
                    </a>
                </div>

                <?php if ($hasKids): ?>
                    <div x-show="expanded" x-cloak class="mt-0.5 space-y-0.5">
                        <?php foreach ($node['pages'] as $page): ?>
                            <a href="<?= e($page['url']) ?>"
                                class="ml-6 block truncate rounded-md px-2 py-1.5 text-[13px] <?= $activePath === $page['path'] ? 'bg-[rgba(59,130,246,0.12)] text-[#60a5fa]' : 'text-[#737373] hover:text-[#fafafa]' ?>">
                                <?= e($page['title']) ?>
                            </a>
                        <?php endforeach; ?>
                        <?php $render($node['children'], $depth + 1); ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php
        }
    };
    $render($nav);
    ?>

    <?php if ($nav === []): ?>
        <p class="px-2.5 py-6 text-center text-xs text-[#737373]">Nenhuma página publicada ainda.</p>
    <?php endif; ?>
</nav>
