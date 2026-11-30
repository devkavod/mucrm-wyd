<?php
$byId = [];
$sections = [];
$children = [];
$orphans = [];

foreach ($categories as $c) {
    $byId[$c->id] = $c;
}
foreach ($categories as $c) {
    if (!$c->parent_id) {
        $sections[] = $c;
        continue;
    }
    if (isset($byId[$c->parent_id]) && !$byId[$c->parent_id]->parent_id) {
        $children[$c->parent_id][] = $c;
    } else {
        $orphans[] = $c;
    }
}

$renderActions = static function ($c): void {
    ?>
    <div class="flex flex-wrap gap-2">
        <a href="<?= e(to('admin.forum.categories.edit', ['category' => $c->id])) ?>"
            class="inline-flex h-8 items-center gap-1.5 rounded-md border border-[#222222] px-3 text-xs text-[#A1A1A1] hover:bg-[#171717] hover:text-[#FAFAFA]">
            <i data-lucide="pencil" class="size-3.5 shrink-0"></i>
            <?= $c->is_system_category() ? 'Ativar/Desativar' : 'Editar' ?>
        </a>
        <?php if (!$c->is_system_category()): ?>
            <form method="POST" action="<?= e(to('admin.forum.categories.delete', ['category' => $c->id])) ?>"
                onsubmit="return confirm('Excluir?')">
                <?= csrf() ?> <?= method('DELETE') ?>
                <button type="submit" class="inline-flex h-8 items-center gap-1.5 rounded-md border border-red-900/50 px-3 text-xs text-red-300 hover:bg-red-950/40">
                    <i data-lucide="trash-2" class="size-3.5 shrink-0"></i> Excluir
                </button>
            </form>
        <?php endif; ?>
    </div>
    <?php
};

$renderMeta = static function ($c, bool $isBoard): void {
    ?>
    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-[11px] text-[#737373]">
        <span>ordem <?= e((int) $c->sort_order) ?></span>
        <span><?= (int) $c->is_active === 1 ? 'ativa' : 'inativa' ?></span>
        <?php if ($isBoard): ?>
            <span><?= e((int) $c->topics()->count()) ?> tópicos</span>
        <?php else: ?>
            <span class="text-[#525252]">cabeçalho</span>
        <?php endif; ?>
        <span class="font-mono text-[#525252]">/<?= e($c->slug) ?></span>
    </div>
    <?php
};
?>

<?= view('panels.admin._components.title', ['title' => 'Categorias do fórum']) ?>

<div class="mt-5 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-wrap items-center justify-between gap-2">
        <a href="<?= e(to('admin.forum')) ?>"
            class="inline-flex h-8 items-center gap-1.5 rounded-md border border-[#222222] px-2.5 text-xs text-[#A1A1A1] transition-colors hover:bg-[#171717] hover:text-[#FAFAFA]">
            <i data-lucide="arrow-left" class="size-3.5 shrink-0"></i>
            Dashboard
        </a>
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.forum.categories.create',
            'label' => 'Nova seção / categoria',
            'icon'  => 'plus',
        ]) ?>
    </div>

    <p class="text-xs text-[#737373]">
        <strong class="text-[#A1A1A1]">Seção</strong> = barra do fórum (ex.: Lorencia, Diversos).
        <strong class="text-[#A1A1A1]">Categoria</strong> = board dentro da seção (ex.: Praça de Lorencia).
        Ao criar, escolha “Nenhuma (é uma seção)” ou uma seção pai.
    </p>

    <?php if (count($categories) === 0): ?>
        <p class="rounded-lg border border-[#222222] bg-[#0A0A0A] px-3 py-10 text-center text-sm text-[#737373]">
            Nenhuma categoria cadastrada.
        </p>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($sections as $section): ?>
                <?php $kids = $children[$section->id] ?? []; ?>
                <section class="overflow-hidden rounded-lg border border-[#222222] bg-[#0A0A0A]">
                    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[#1a1a1a] bg-[#111111] px-3 py-3 sm:px-4">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded border border-blue-900/40 bg-blue-950/30 px-1.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-blue-300">
                                    Seção
                                </span>
                                <?php if ($section->is_system_category()): ?>
                                    <span class="rounded border border-[#333] bg-[#171717] px-1.5 py-0.5 text-[10px] text-[#A1A1A1]">sistema</span>
                                <?php endif; ?>
                                <h3 class="text-sm font-semibold text-[#FAFAFA]">
                                    <?php if (!empty($section->icon_image)): ?>
                                        <img loading="lazy" decoding="async" src="<?= e(src($section->icon_image)) ?>" alt="" class="mr-1 inline size-4 rounded-full object-cover align-[-2px]">
                                    <?php elseif ($section->icon): ?>
                                        <i data-lucide="<?= e($section->icon) ?>" class="mr-1 inline size-3.5 text-[#60a5fa]"></i>
                                    <?php endif; ?>
                                    <?= e($section->name) ?>
                                </h3>
                            </div>
                            <div class="mt-1.5">
                                <?php $renderMeta($section, false); ?>
                            </div>
                        </div>
                        <?php $renderActions($section); ?>
                    </div>

                    <?php if ($kids === []): ?>
                        <p class="px-4 py-6 text-center text-xs text-[#525252]">
                            Nenhuma categoria nesta seção.
                            <a href="<?= e(to('admin.forum.categories.create')) ?>" class="text-[#60a5fa] hover:underline">Criar categoria</a>
                            e escolha esta seção como pai.
                        </p>
                    <?php else: ?>
                        <ul class="divide-y divide-[#1a1a1a]">
                            <?php foreach ($kids as $board): ?>
                                <li class="flex flex-wrap items-start justify-between gap-3 px-3 py-3 sm:px-4 sm:pl-8">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-[#333]">└</span>
                                            <span class="rounded border border-[#222] bg-[#0A0A0A] px-1.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#737373]">
                                                Categoria
                                            </span>
                                            <?php if ($board->is_system_category()): ?>
                                                <span class="rounded border border-blue-800/40 bg-blue-950/30 px-1.5 py-0.5 text-[10px] text-blue-300">sistema</span>
                                            <?php endif; ?>
                                            <p class="text-sm font-medium text-[#FAFAFA]">
                                                <?php if (!empty($board->icon_image)): ?>
                                                    <img loading="lazy" decoding="async" src="<?= e(src($board->icon_image)) ?>" alt="" class="mr-1 inline size-4 rounded-full object-cover align-[-2px]">
                                                <?php elseif ($board->icon): ?>
                                                    <i data-lucide="<?= e($board->icon) ?>" class="mr-1 inline size-3.5 text-[#60a5fa]"></i>
                                                <?php endif; ?>
                                                <?= e($board->name) ?>
                                            </p>
                                        </div>
                                        <div class="mt-1.5 pl-5">
                                            <?php $renderMeta($board, true); ?>
                                        </div>
                                    </div>
                                    <?php $renderActions($board); ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </section>
            <?php endforeach; ?>

            <?php if ($orphans !== []): ?>
                <section class="overflow-hidden rounded-lg border border-amber-900/40 bg-[#0A0A0A]">
                    <div class="border-b border-amber-900/30 bg-amber-950/20 px-3 py-2.5 sm:px-4">
                        <h3 class="text-sm font-semibold text-amber-200">Sem seção válida</h3>
                        <p class="text-[11px] text-amber-200/70">Edite e vincule a uma seção pai.</p>
                    </div>
                    <ul class="divide-y divide-[#1a1a1a]">
                        <?php foreach ($orphans as $board): ?>
                            <li class="flex flex-wrap items-start justify-between gap-3 px-3 py-3 sm:px-4">
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-[#FAFAFA]"><?= e($board->name) ?></p>
                                    <div class="mt-1">
                                        <?php $renderMeta($board, true); ?>
                                    </div>
                                </div>
                                <?php $renderActions($board); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
