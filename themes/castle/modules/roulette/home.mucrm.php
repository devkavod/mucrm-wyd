
<section
    x-data="rouletteCase({
        prizes: <?= e(json_encode($prizesPayload)) ?>,
        spinUrl: '<?= e($spinUrl) ?>',
        csrf: '<?= e(session()->token()) ?>',
        cost: <?= e((int) $cost) ?>,
        balance: <?= e((int) $balance) ?>,
        coinName: <?= e(json_encode($coinName, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)) ?>,
        loggedIn: <?= e(auth_check() ? 'true' : 'false') ?>
    })"
    class="min-w-0 border border-[#4A1418] bg-[#1A0709] p-3 text-[#E2CFC8] select-none sm:p-4">

    <div class="border border-[#4A1418] bg-[#22090C] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Roleta da Sorte']) ?>

        <p class="mt-2 text-xs leading-5 text-[#A8877F]">
            Abra uma caixa e descubra qual prêmio será seu em
            <span class="font-semibold text-[#FF4B57]">
                <?= e(config('app.server.name')) ?>
            </span>.
        </p>

    </div>

    <div class="mt-4 space-y-4">

        <?= view('_components.web.alert-message') ?>

        <div class="grid grid-cols-2 gap-2">

            <div class="min-w-0 border border-[#4A1418] bg-[#1A0709] p-3 sm:p-4">

                <p class="text-xs font-semibold uppercase tracking-wide text-[#A8877F]">
                    Custo por abertura
                </p>

                <div class="mt-3 flex min-w-0 flex-wrap items-baseline gap-1.5">

                    <span class="break-all text-xl font-bold tabular-nums text-[#F3E3DC]"
                        x-text="cost.toLocaleString('pt-BR')">
                        0
                    </span>

                    <span class="min-w-0 break-words text-xs font-semibold uppercase text-[#FF4B57]"
                        x-text="coinName">
                    </span>

                </div>

            </div>

            <div class="min-w-0 border border-[#6B2228] bg-[#3A0F14] p-3 sm:p-4">

                <?php if (auth_check()): ?>

                    <p class="text-xs font-semibold uppercase tracking-wide text-[#FF4B57]">
                        Seu saldo
                    </p>

                    <div class="mt-3 flex min-w-0 flex-wrap items-baseline gap-1.5">

                        <span class="break-all text-xl font-bold tabular-nums text-[#F3E3DC]"
                            x-text="balance.toLocaleString('pt-BR')">
                            0
                        </span>

                        <span class="min-w-0 break-words text-xs font-semibold uppercase text-[#FF4B57]"
                            x-text="coinName">
                        </span>

                    </div>

                <?php else: ?>

                    <p class="text-xs font-semibold uppercase tracking-wide text-[#FF4B57]">
                        Sua conta
                    </p>

                    <p class="mt-3 text-sm font-bold text-[#F3E3DC]">
                        Não conectado
                    </p>

                    <p class="mt-1 text-xs leading-5 text-[#A8877F]">
                        Faça login para participar.
                    </p>

                <?php endif; ?>

            </div>

        </div>

        <div class="min-w-0 border border-[#4A1418] bg-[#1A0709]">

            <div class="border-b border-[#4A1418] bg-[#22090C] px-4 py-4 text-center">

                <p class="text-xs font-semibold uppercase tracking-wide text-[#FF4B57]">
                    Sua próxima recompensa
                </p>

                <h2 class="mt-2 text-lg font-bold text-[#F3E3DC]">
                    Abra sua caixa da sorte
                </h2>

                <p class="mt-2 text-xs leading-5 text-[#A8877F]">
                    O indicador central mostrará o prêmio sorteado.
                </p>

            </div>

            <div class="min-w-0 px-2 py-6 sm:px-5 sm:py-8">

                <div class="relative mx-auto w-full max-w-lg overflow-hidden border border-[#4A1418] bg-[#22090C] py-6"
                    x-ref="viewport"
                    style="mask-image: linear-gradient(to right, transparent, black 12%, black 88%, transparent); -webkit-mask-image: linear-gradient(to right, transparent, black 12%, black 88%, transparent);">

                    <div class="pointer-events-none absolute inset-y-0 left-1/2 z-20 w-0.5 -translate-x-1/2 bg-[#FF4B57]">

                        <div class="absolute -top-1 left-1/2 h-0 w-0 -translate-x-1/2 border-l-[6px] border-r-[6px] border-t-[8px] border-l-transparent border-r-transparent border-t-[#FF4B57]"></div>

                        <div class="absolute -bottom-1 left-1/2 h-0 w-0 -translate-x-1/2 border-b-[8px] border-l-[6px] border-r-[6px] border-b-[#FF4B57] border-l-transparent border-r-transparent"></div>

                    </div>

                    <div class="flex will-change-transform"
                        :style="`transform: translateX(${offset}px); transition: ${spinning ? 'transform 6s cubic-bezier(0.12, 0.75, 0.08, 1)' : 'none'};`"
                        @transitionend="onSpinEnd($event)">

                        <template x-for="(item, idx) in reel" :key="idx + '-' + item.id">

                            <div class="relative mx-1.5 flex h-[140px] w-[110px] shrink-0 flex-col items-center justify-end overflow-hidden border border-black/40 rounded-none"
                                :class="rarityClass(item.rarity)">

                                <div class="absolute inset-0 opacity-20"
                                    :class="rarityGlow(item.rarity)">
                                </div>

                                <div class="relative z-10 flex w-full flex-1 items-center justify-center p-3">

                                    <img
                                        :src="item.image || '<?= e(src('images/icon.png')) ?>'"
                                        :alt="item.name"
                                        class="max-h-20 max-w-full object-contain" />

                                </div>

                                <div class="relative z-10 h-1.5 w-full"
                                    :class="rarityBar(item.rarity)">
                                </div>

                            </div>

                        </template>

                    </div>

                </div>

                <div class="mt-6 flex flex-col items-center gap-3">

                    <button type="button"
                        @click="spin()"
                        :disabled="busy || spinning || !loggedIn || prizes.length === 0"
                        class="inline-flex min-h-12 w-full max-w-xs cursor-pointer items-center justify-center bg-[#B0202C] px-6 py-3 text-sm font-bold uppercase text-[#FFF1EC] transition-colors hover:bg-[#D4303C] active:bg-[#8A1520] disabled:cursor-not-allowed disabled:border disabled:border-[#4A1418] disabled:bg-[#2A0C10] disabled:text-[#9A7A73]">

                        <span x-show="!busy && !spinning">
                            Abrir caixa
                        </span>

                        <span x-show="busy && !spinning" x-cloak>
                            Sorteando...
                        </span>

                        <span x-show="spinning" x-cloak>
                            Abrindo caixa...
                        </span>

                    </button>

                    <p class="max-w-md break-words text-center text-xs font-medium leading-6"
                        :class="messageError ? 'text-[#FF5C66]' : 'text-[#FF4B57]'"
                        x-text="message"
                        aria-live="polite">
                    </p>

                    <?php if (!auth_check()): ?>

                        <span class="text-xs font-semibold opacity-80">Você precisa estar logado para girar a roleta.</span>

                    <?php endif; ?>

                </div>

            </div>

        </div>

        <div class="min-w-0">

            <div class="mb-3 flex flex-wrap items-center justify-between gap-3 border border-[#4A1418] bg-[#22090C] px-4 py-3">

                <div class="min-w-0 flex-1">

                    <h3 class="text-sm font-semibold uppercase tracking-wide text-[#E2CFC8]">
                        Possíveis prêmios
                    </h3>

                    <p class="mt-2 text-xs leading-5 text-[#A8877F]">
                        Conheça os itens e recompensas disponíveis na roleta.
                    </p>

                </div>

                <?php if ($prizes->is_not_empty()): ?>

                    <span class="shrink-0 border border-[#6B2228] bg-[#3A0F14] px-3 py-2 text-xs font-semibold text-[#FF4B57]">
                        <?= e(count($prizes)) ?> prêmios
                    </span>

                <?php endif; ?>

            </div>

            <?php if ($prizes->is_not_empty()): ?>

                <div class="grid min-w-0 grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-5">

                    <?php foreach ($prizes as $prize): ?>

                        <?php
                        $rarityColor = match ($prize->rarity) {
                            'gold' => 'text-amber-400',
                            'red' => 'text-[#FF5C66]',
                            'pink' => 'text-pink-400',
                            'purple' => 'text-purple-400',
                            default => 'text-[#9A7A73]',
                        };

                        $rarityBorder = match ($prize->rarity) {
                            'gold' => 'border-amber-800/50 hover:border-amber-500/60',
                            'red' => 'border-red-900/50 hover:border-red-500/60',
                            'pink' => 'border-pink-900/50 hover:border-pink-500/60',
                            'purple' => 'border-purple-900/50 hover:border-purple-500/60',
                            default => 'border-stone-900/50 hover:border-stone-500/60',
                        };
                        ?>

                        <div class="group flex min-w-0 flex-col items-center border bg-[#1F080B] p-2.5 text-center transition-colors duration-200 hover:bg-[#2D0D11] sm:p-3 <?= $rarityBorder ?>">

                            <div class="mb-3 flex size-20 shrink-0 items-center justify-center border border-[#3E1115] bg-[#22090C] p-2">

                                <?php if ($prize->type === 'item' && $prize->proto && $prize->proto->image): ?>

                                    <img
                                        src="<?= e(item_image($prize->proto->image)) ?>"
                                        alt="<?= e($prize->name) ?>"
                                        loading="lazy"
                                        class="max-h-full max-w-full object-contain" />

                                <?php elseif ($prize->image): ?>

                                    <img
                                        src="<?= e(src('platform/roulette/' . $prize->image)) ?>"
                                        alt="<?= e($prize->name) ?>"
                                        loading="lazy"
                                        class="max-h-full max-w-full object-contain" />

                                <?php else: ?>

                                    <img
                                        src="<?= e(src('images/icon.png')) ?>"
                                        alt="<?= e($prize->name) ?>"
                                        loading="lazy"
                                        class="max-h-full max-w-full object-contain opacity-50" />

                                <?php endif; ?>

                            </div>

                            <h4 class="line-clamp-2 min-h-10 w-full break-words text-xs font-bold leading-5 text-[#F3E3DC]">
                                <?= e($prize->name) ?>
                            </h4>

                            <div class="mt-3 flex w-full justify-center border-t border-[#3E1115] pt-3">

                                <span class="text-xs font-bold uppercase tracking-wide <?= $rarityColor ?>">
                                    <?= e($prize->rarity) ?>
                                </span>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="border border-[#4A1418] bg-[#1A0709] px-5 py-12 text-center">

                    <h3 class="text-sm font-semibold uppercase text-[#F3E3DC]">
                        Nenhum prêmio disponível
                    </h3>

                    <p class="mt-3 text-xs leading-5 text-[#A8877F]">
                        Ainda não existem recompensas configuradas para esta roleta.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</section>

<?php plug_script('roulette', 'js/script.js'); ?>
