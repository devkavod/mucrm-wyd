<div class="bg-zinc-950 text-zinc-400"
    x-data="rouletteCase({
        prizes: <?= e(json_encode($prizesPayload)) ?>,
        spinUrl: '<?= e($spinUrl) ?>',
        csrf: '<?= e(session()->token()) ?>',
        cost: <?= e((int) $cost) ?>,
        balance: <?= e((int) $balance) ?>,
        coinName: '<?= e($coinName) ?>',
        loggedIn: <?= e(auth_check() ? 'true' : 'false') ?>
    })">

    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Roleta da Sorte']) ?>
    </div>

    <div class="p-4 space-y-6">
        <?= view('_components.web.alert-message') ?>

        <div class="flex flex-wrap items-center justify-between gap-3 bg-zinc-900/50 border border-zinc-800  rounded p-4">
            <div class="text-xs font-semibold text-zinc-400">
                Custo por giro:
                <span class="text-zinc-100 font-bold" x-text="cost + ' ' + coinName"></span>
            </div>
            <?php if (auth_check()): ?>
                <div class="text-xs font-semibold text-zinc-400">
                    Saldo:
                    <span class="text-emerald-400 font-bold" x-text="balance + ' ' + coinName"></span>
                </div>
            <?php else: ?>
                <p class="text-xs font-semibold text-zinc-500">Faça login no painel para girar</p>
            <?php endif; ?>
        </div>

        <div class="relative max-w-lg mx-auto bg-[#0e0f12] border border-zinc-800  rounded overflow-hidden py-6"
            x-ref="viewport"
            style="mask-image: linear-gradient(to right, transparent, black 12%, black 88%, transparent); -webkit-mask-image: linear-gradient(to right, transparent, black 12%, black 88%, transparent);">

            <div class="absolute left-1/2 top-0 bottom-0 w-0.5 bg-[#f0d55c] -translate-x-1/2 z-20 shadow-[0_0_12px_rgba(240,213,92,0.8)] pointer-events-none">
                <div class="absolute -top-1 left-1/2 -translate-x-1/2 w-0 h-0 border-l-[6px] border-r-[6px] border-t-[8px] border-l-transparent border-r-transparent border-t-[#f0d55c]"></div>
                <div class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-0 h-0 border-l-[6px] border-r-[6px] border-b-[8px] border-l-transparent border-r-transparent border-b-[#f0d55c]"></div>
            </div>

            <div class="flex will-change-transform"
                :style="`transform: translateX(${offset}px); transition: ${spinning ? 'transform 6s cubic-bezier(0.12, 0.75, 0.08, 1)' : 'none'};`"
                @transitionend="onSpinEnd($event)">
                <template x-for="(item, idx) in reel" :key="idx + '-' + item.id">
                    <div class="shrink-0 w-[110px] h-[140px] mx-1.5 relative flex flex-col items-center justify-end overflow-hidden border border-black/40 rounded-sm"
                        :class="rarityClass(item.rarity)">
                        <div class="absolute inset-0 opacity-40" :class="rarityGlow(item.rarity)"></div>
                        <img :src="item.image || '<?= e(src('images/icon.png')) ?>'" :alt="item.name"
                            class="relative z-10 w-16 h-16 object-contain mb-3 drop-shadow-lg" />
                        <div class="relative z-10 w-full h-1.5" :class="rarityBar(item.rarity)"></div>
                    </div>
                </template>
            </div>
        </div>

        <div class="flex flex-col items-center gap-3">
            <button type="button" @click="spin()"
                :disabled="busy || spinning || !loggedIn || prizes.length === 0"
                class="px-8 py-3  rounded bg-zinc-100 text-zinc-950 text-sm font-bold uppercase tracking-wider hover:bg-white transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                <span x-show="!busy && !spinning">Abrir Caixa</span>
                <span x-show="busy && !spinning" x-cloak>Sorteando...</span>
                <span x-show="spinning" x-cloak>Abrindo...</span>
            </button>
            <p class="text-xs font-semibold uppercase tracking-wider text-center"
                :class="messageError ? 'text-rose-400' : 'text-zinc-500'"
                x-text="message"></p>
        </div>

        <?php if ($prizes->is_not_empty()): ?>
            <div>
                <h3 class="text-zinc-100 font-semibold mb-4 flex items-center gap-2">
                    <span class="w-1 h-4 bg-zinc-500 rounded-full"></span> Possíveis prêmios
                </h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
                    <?php foreach ($prizes as $prize): ?>
                        <div class="group flex flex-col items-center p-3 bg-zinc-900/40 border border-zinc-800  rounded hover:border-zinc-600 transition-all">
                            <?php if ($prize->type === 'item' && $prize->proto && $prize->proto->image): ?>
                                <img src="<?= e(item_image($prize->proto->image)) ?>" alt="<?= e($prize->name) ?>" class="h-12 w-12 object-contain mb-2" />
                            <?php elseif ($prize->image): ?>
                                <img src="<?= e(src('platform/roulette/' . $prize->image)) ?>" alt="<?= e($prize->name) ?>" class="h-12 w-12 object-contain mb-2" />
                            <?php else: ?>
                                <img src="<?= e(src('images/icon.png')) ?>" alt="<?= e($prize->name) ?>" class="h-12 w-12 object-contain mb-2 opacity-40" />
                            <?php endif; ?>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-zinc-400 group-hover:text-zinc-100 text-center"><?= e($prize->name) ?></span>
                            <span class="mt-1 text-[9px] font-bold uppercase <?= e($prize->rarity === 'gold' ? 'text-amber-400' : ($prize->rarity === 'red' ? 'text-red-400' : ($prize->rarity === 'pink' ? 'text-pink-400' : ($prize->rarity === 'purple' ? 'text-purple-400' : 'text-blue-400')))) ?>"><?= e($prize->rarity) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="py-12 text-center border border-dashed border-zinc-800  rounded">
                <p class="text-zinc-600 text-sm">Nenhum prêmio configurado ainda.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php plug_script('roulette', 'js/script.js'); ?>