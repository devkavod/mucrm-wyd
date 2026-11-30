<div class="bg-zinc-950 text-zinc-400">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Loja de Pacotes e VIPs']) ?>
    </div>

    <div class="px-4 mt-4"><?= view('_components.web.alert-message') ?></div>

    <form method="GET" class="w-full px-4 mt-4 flex items-center gap-4">
        <div class="relative flex-1">
            <input type="text" name="search" value="<?= e(request('search')) ?>"
                placeholder="Buscar por nome do pacote..."
                class="w-full py-2 pl-10 pr-4 text-sm bg-zinc-900/30 border border-zinc-800  rounded focus:outline-none focus:ring-2 focus:ring-zinc-500/50 transition-colors text-zinc-100" />
            <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-zinc-500"></i>
        </div>

        <div>
            <select name="type" class="w-full py-2 px-3 text-sm bg-zinc-900/30 border border-zinc-800  rounded focus:outline-none focus:ring-2 focus:ring-zinc-500/50 transition-colors text-zinc-300">
                <option class="bg-zinc-950" value="">Todos os Pacotes</option>
                <option class="bg-zinc-950" value="gold" <?= e(request('type') == 'gold' ? 'selected' : '') ?>>Apenas Moedas</option>
                <option class="bg-zinc-950" value="vip" <?= e(request('type') == 'vip' ? 'selected' : '') ?>>Apenas Planos VIP</option>
                <option class="bg-zinc-950" value="combo" <?= e(request('type') == 'combo' ? 'selected' : '') ?>>Combos Especiais</option>
            </select>
        </div>

        <div>
            <?= view('_components.web.button-submit', ['title' => 'Filtrar']) ?>
        </div>
    </form>

    <div class="p-4 grid grid-cols-1 md:grid-cols-2 gap-6">
        <?php if (count($packages ?? []) > 0): foreach ($packages as $package): ?>
        <div class="bg-zinc-900/40 border border-zinc-900 rounded-2xl p-5 flex flex-col justify-between hover:border-zinc-800 hover:bg-zinc-900/60 transition-all duration-300 relative group">

            <div class="space-y-4">
                <div class="flex gap-4 items-center relative">
                    <div class="relative flex-shrink-0">
                        <div class="absolute inset-0 bg-zinc-100/5 blur-xl rounded-full"></div>
                        <img
                            src="<?= e(src('platform/packages/' . $package->image)) ?>"
                            alt="<?= e($package->title) ?>"
                            class="relative w-24 h-24  rounded object-contain drop-shadow-[0_4px_12px_rgba(0,0,0,0.6)]" />
                    </div>

                    <div class="flex-1 min-w-0" x-data="{ tooltip: false }">
                        <div class="flex items-center gap-1.5 relative">
                            <h2 class="text-zinc-100 font-semibold text-base tracking-tight truncate"><?= e($package->title) ?></h2>

                            <button type="button"
                                @mouseenter="tooltip = true"
                                @mouseleave="tooltip = false"
                                class="text-zinc-500 hover:text-zinc-300 transition-colors focus:outline-none flex-shrink-0">
                                <i data-lucide="info" class="w-4 h-4"></i>
                            </button>

                            <div x-show="tooltip"
                                x-transition.opacity
                                class="absolute bottom-full left-0 mb-2 w-64 bg-zinc-950 border border-zinc-800 text-zinc-400 text-xs  rounded p-3 shadow-2xl z-50 leading-relaxed"
                                style="display: none;">
                                <p class="font-semibold text-zinc-200 mb-1">Detalhes do Pacote:</p>
                                <?= e($package->description ?? 'Nenhuma especificação detalhada fornecida para este pacote.') ?>
                            </div>
                        </div>

                        <div class="mt-1">
                            <span class="text-[9px] uppercase font-semibold tracking-widest px-2.5 py-0.5 rounded-full border
                                    <?= e($package->type === 'vip' ? 'text-purple-400 bg-purple-950/40 border-purple-900' : ($package->type === 'combo' ? 'text-indigo-400 bg-indigo-950/40 border-indigo-900' : 'text-amber-400 bg-amber-950/40 border-amber-900')) ?>">
                                <?= e($package->type === 'vip' ? 'Plano VIP' : ($package->type === 'combo' ? 'Combo' : 'Moedas')) ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="bg-zinc-950/40 border border-zinc-900/60  rounded p-3 space-y-2 text-xs">
                    <p class="text-[10px] uppercase font-bold text-zinc-600 tracking-wider mb-1">Incluso no Pacote:</p>

                    <?php if ($package->type === 'gold' || $package->type === 'combo'): ?>
                    <div class="flex items-center justify-between text-zinc-300">
                        <span class="flex items-center gap-1.5 text-zinc-400"><i data-lucide="coins" class="w-3.5 h-3.5 text-amber-500"></i> Moedas:</span>
                        <span class="font-semibold text-zinc-100">+ <?= e(number_format($package->quantity_coin, 0, ',', '.')) ?> <?= e(config('user.coins.' . $package->type_coin . '.name') ?? 'Unidades') ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if ($package->type === 'vip' || $package->type === 'combo'): ?>
                    <div class="flex items-center justify-between text-zinc-300">
                        <span class="flex items-center gap-1.5 text-zinc-400"><i data-lucide="gem" class="w-3.5 h-3.5 text-purple-400"></i> Privilégio:</span>
                        <span class="font-semibold text-zinc-100">+ <?= e($package->quantity_vip) ?> Dias VIP</span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <form action="<?= e(to('plugins.packages.buy', ['package' => $package->id])) ?>" method="POST" class="mt-4 pt-3 border-t border-zinc-900/60 flex items-center justify-between gap-4">
                <?= csrf() ?>

                <div class="min-w-0">
                    <span class="block text-[9px] uppercase font-bold text-zinc-600 tracking-wider">Investimento</span>
                    <p class="text-emerald-400 font-bold text-base tracking-tight truncate">
                        <?= e($package->price) ?> <span class="text-[10px] font-semibold text-zinc-500 font-sans"><?= e(config('user.coins.' . $package->coin_discount . '.name') ?? 'R$') ?></span>
                    </p>
                </div>

                <?php if (auth_check()): ?>
                <button
                    type="submit"
                    class="bg-zinc-100 hover:bg-zinc-200 text-zinc-950 font-bold text-[10px] uppercase tracking-widest py-2.5 px-4  rounded transition-all shadow-md active:scale-95">
                    Adquirir
                </button>
                <?php else: ?>
                <div class="group/tool relative">
                    <button type="button" class="bg-zinc-800 text-zinc-600 font-bold text-[10px] uppercase tracking-widest py-2.5 px-4  rounded cursor-not-allowed flex items-center gap-1">
                        <i data-lucide="lock" class="w-3 h-3"></i> Bloqueado
                    </button>

                    <span class="absolute bottom-full mb-3 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/tool:block bg-red-950 text-[10px] text-red-300 px-3 py-1.5 rounded border border-red-800 shadow-2xl whitespace-nowrap z-50">
                        Você precisa estar logado
                    </span>
                </div>
                <?php endif; ?>
            </form>
        </div>
        <?php endforeach;
    else: ?>
        <div class="col-span-full text-center py-16 bg-zinc-900/30 border border-zinc-900 rounded-2xl">
            <p class="text-zinc-500 text-sm font-medium">Nenhum pacote promocional disponível no momento.</p>
        </div>
        <?php endif; ?>
    </div>

    <div class="p-4 flex justify-end border-t border-zinc-900 mt-4">
        <?= $packages->links() ?>
    </div>
</div>