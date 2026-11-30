<?php
/** @var list<array{slug: string, name: string, description: string, author: string, version: string, preview: string|null, active: bool, own_layout: bool}> $themes */
/** @var list<string> $hidden */
$activeName = '';

foreach ($themes as $theme) {
    if ($theme['active']) {
        $activeName = $theme['name'];
        break;
    }
}

$initials = static fn (string $name): string => mb_strtoupper(mb_substr(preg_replace('/[^\p{L}\p{N}]+/u', '', $name) ?: '?', 0, 2));
$siteUrl  = rtrim(to('home'), '/') . '/';
$hue      = static fn (string $slug): int => (int) (hexdec(substr(md5($slug), 0, 2)) * 360 / 255);
?>

<div class="p-4 space-y-5" x-data="{ search: '', confirm: null }" @keydown.escape.window="confirm = null">

    <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div>
            <?= view('panels.admin._components.title', ['title' => 'Temas do Site']) ?>
            <p class="mt-1 text-sm text-[#A1A1A1]">Escolha o visual do site. A troca vale na hora para todos os visitantes.</p>
        </div>

        <label class="relative block w-full md:w-72">
            <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-[#737373]"></i>
            <input type="search" x-model="search" placeholder="Buscar tema…" aria-label="Buscar tema"
                class="h-9 w-full rounded-md border border-[#222222] bg-[#0A0A0A] pl-9 pr-3 text-sm text-[#FAFAFA] placeholder:text-[#737373] outline-none focus:border-[#3F3F46]">
        </label>
    </div>

    <?= view('panels.admin._components.alert-message') ?>

    <?php if (!$themes): ?>
        <div class="rounded-xl border border-dashed border-[#222222] p-10 text-center">
            <i data-lucide="palette" class="mx-auto size-6 text-[#737373]"></i>
            <p class="mt-3 text-sm text-[#FAFAFA]">Nenhum tema encontrado.</p>
            <p class="mt-1 text-xs text-[#A1A1A1]">Crie uma pasta em <code class="font-mono">themes/</code> e recarregue esta página.</p>
        </div>
    <?php else: ?>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4">
            <?php foreach ($themes as $theme): ?>
                <?php $pick = e(json_encode(['slug' => $theme['slug'], 'name' => $theme['name']])); ?>
                <article
                    x-show="!search || <?= e(json_encode(mb_strtolower($theme['name'] . ' ' . $theme['slug'] . ' ' . $theme['description']))) ?>.includes(search.toLowerCase())"
                    class="group overflow-hidden rounded-xl border bg-[#0A0A0A] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-black/40 <?= $theme['active'] ? 'border-emerald-500/40 ring-1 ring-emerald-500/20' : 'border-[#222222] hover:border-[#3F3F46]' ?>">

                    <div class="relative aspect-[16/10] overflow-hidden bg-[#111111]">
                        <?php if ($theme['preview']): ?>
                            <img src="<?= e($theme['preview']) ?>" alt="Prévia do tema <?= e($theme['name']) ?>" loading="lazy"
                                class="h-full w-full object-cover object-top transition-transform duration-500 group-hover:scale-[1.04]">
                        <?php else: ?>
                            <div class="flex h-full w-full items-center justify-center" style="background: radial-gradient(120% 120% at 0% 0%, hsl(<?= e((string) $hue($theme['slug'])) ?> 55% 20%), #0A0A0A 70%)">
                                <span class="text-4xl font-bold tracking-tight text-white/80"><?= e($initials($theme['name'])) ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if ($theme['active']): ?>
                            <span class="absolute left-2.5 top-2.5 inline-flex items-center gap-1.5 rounded-full bg-black/70 px-2.5 py-1 text-[11px] font-semibold text-emerald-300 ring-1 ring-emerald-500/40 backdrop-blur">
                                <span class="size-1.5 rounded-full bg-emerald-400"></span> Ativo
                            </span>
                        <?php endif; ?>

                        <?php if (!$theme['own_layout']): ?>
                            <span title="Sem _layouts/app.mucrm.php: as páginas que faltarem usam as do tema default."
                                class="absolute right-2.5 top-2.5 rounded-full bg-black/70 px-2 py-1 text-[10px] font-medium text-amber-300 ring-1 ring-amber-500/30 backdrop-blur">
                                Base default
                            </span>
                        <?php endif; ?>

                        <div class="absolute inset-0 flex items-center justify-center gap-2 bg-black/60 opacity-0 transition-opacity duration-200 group-hover:opacity-100 group-focus-within:opacity-100">
                            <?php if ($theme['active']): ?>
                                <a href="<?= e($siteUrl) ?>" target="_blank" rel="noopener"
                                    class="inline-flex h-9 items-center gap-2 rounded-md bg-[#FAFAFA] px-4 text-sm font-semibold text-[#0A0A0A] shadow-lg">
                                    <i data-lucide="external-link" class="size-4"></i> Ver site
                                </a>
                            <?php else: ?>
                                <a href="<?= e($siteUrl . '?theme=' . rawurlencode($theme['slug'])) ?>" target="_blank" rel="noopener"
                                    class="inline-flex h-9 items-center gap-2 rounded-md border border-white/20 bg-black/60 px-3 text-sm font-semibold text-[#FAFAFA] shadow-lg backdrop-blur hover:bg-black/80">
                                    <i data-lucide="eye" class="size-4"></i> Pré-visualizar
                                </a>
                                <button type="button" @click="confirm = <?= $pick ?>"
                                    class="inline-flex h-9 items-center gap-2 rounded-md bg-[#FAFAFA] px-4 text-sm font-semibold text-[#0A0A0A] shadow-lg">
                                    <i data-lucide="check" class="size-4"></i> Ativar
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 border-t border-[#222222] px-3.5 py-3">
                        <div class="min-w-0 flex-1">
                            <h4 class="truncate text-sm font-semibold text-[#FAFAFA]" title="<?= e($theme['description']) ?>"><?= e($theme['name']) ?></h4>
                            <p class="truncate font-mono text-[11px] text-[#737373]"><?= e($theme['slug']) ?></p>
                        </div>

                        <form action="<?= e(to('admin.config.themes.preview', ['theme' => $theme['slug']])) ?>" method="POST" enctype="multipart/form-data">
                            <?= csrf() ?>
                            <label title="<?= e($theme['preview'] ? 'Trocar imagem de prévia' : 'Enviar imagem de prévia') ?>"
                                class="inline-flex size-8 cursor-pointer items-center justify-center rounded-md border border-[#222222] text-[#A1A1A1] transition-colors hover:bg-[#171717] hover:text-[#FAFAFA]">
                                <i data-lucide="image-up" class="size-4"></i>
                                <span class="sr-only">Imagem de prévia de <?= e($theme['name']) ?></span>
                                <input type="file" name="preview" accept="image/png,image/jpeg,image/webp,image/gif" class="sr-only" onchange="this.form.submit()">
                            </label>
                        </form>

                        <?php if ($theme['active']): ?>
                            <span class="inline-flex h-8 items-center rounded-md bg-emerald-500/10 px-3 text-xs font-semibold text-emerald-300 ring-1 ring-emerald-500/25">Em uso</span>
                        <?php else: ?>
                            <button type="button" @click="confirm = <?= $pick ?>"
                                class="inline-flex h-8 items-center rounded-md border border-[#222222] bg-[#111111] px-3 text-xs font-semibold text-[#FAFAFA] transition-colors hover:bg-[#171717]">
                                Ativar
                            </button>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <p class="flex items-start gap-2 text-xs leading-relaxed text-[#737373]">
        <i data-lucide="info" class="mt-0.5 size-3.5 shrink-0"></i>
        <span>
            Toda pasta em <span class="font-mono">themes/</span> é um tema. Desligadas:
            <span class="font-mono text-[#A1A1A1]"><?= e(implode(', ', $hidden) ?: 'nenhuma') ?></span>
            (<span class="font-mono">'pasta' =&gt; 'off'</span> em <span class="font-mono">'themes'</span> no <span class="font-mono">config/system.php</span>).
            Para ver um tema sem ativar: <span class="font-mono text-[#A1A1A1]">?theme=nome-da-pasta</span>
            (<span class="font-mono text-[#A1A1A1]">?theme=off</span> sai).
        </span>
    </p>

    <!-- Confirmação -->
    <div x-show="confirm" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4" @click.self="confirm = null">
        <div class="w-full max-w-md rounded-xl border border-[#222222] bg-[#0A0A0A] p-5 shadow-2xl" role="dialog" aria-modal="true" aria-labelledby="theme-confirm-title">
            <h3 id="theme-confirm-title" class="text-base font-semibold text-[#FAFAFA]">Ativar o tema <span x-text="confirm?.name"></span>?</h3>
            <p class="mt-2 text-sm leading-relaxed text-[#A1A1A1]">
                O site passa a usar este tema imediatamente, para todos os visitantes. Você pode voltar ao tema
                <strong class="text-[#FAFAFA]"><?= e($activeName !== '' ? $activeName : (string) config('system.theme_live', config('system.theme'))) ?></strong> a qualquer momento por esta tela.
            </p>
            <form action="<?= e(to('admin.config.themes.activate')) ?>" method="POST" class="mt-5 flex justify-end gap-2">
                <?= csrf() ?>
                <input type="hidden" name="theme" :value="confirm?.slug">
                <button type="button" @click="confirm = null" class="h-9 rounded-md border border-[#222222] px-3 text-sm text-[#FAFAFA] hover:bg-[#171717]">Cancelar</button>
                <button type="submit" class="h-9 rounded-md bg-[#FAFAFA] px-4 text-sm font-semibold text-[#0A0A0A] hover:bg-white">Ativar tema</button>
            </form>
        </div>
    </div>
</div>
