<?php
$tiersJson = [];
foreach ($promotionTiers ?? [] as $tier) {
    $gifts = [];
    foreach ($tier->items ?? [] as $gift) {
        if (!$gift->proto) {
            continue;
        }
        $gifts[] = [
            'name' => (string) $gift->proto->name,
            'image' => item_image($gift->proto->image),
            'qty' => max(1, (int) $gift->quantity),
        ];
    }

    $tiersJson[] = [
        'min' => (float) $tier->min_amount,
        'max' => (float) $tier->max_amount,
        'mult' => (float) $tier->multiplier,
        'gifts' => $gifts,
    ];
}
$defaultRef = strtoupper(trim((string) ($defaultStreamerRef ?? '')));
$paymentGateways = $paymentGateways ?? \MUCRM\modules\donate\support\donation_gateways::available();
$defaultGateway = $defaultGateway ?? \MUCRM\modules\donate\support\donation_gateways::default();
$checkoutUrl = flash('checkout_url');
if ($checkoutUrl === null) {
    $checkoutUrl = flash('mp_url', '');
}
$checkoutUrl = is_string($checkoutUrl) ? $checkoutUrl : '';
?>

<div class="bg-zinc-950 text-zinc-400" x-data="{
        amount: '',
        token: <?= e(json_encode($defaultRef)) ?>,
        paymentMethod: <?= e(json_encode((string) ($defaultGateway ?? ''))) ?>,
        tiers: <?= e(json_encode($tiersJson)) ?>,
        promotionsActive: <?= !empty($promotionsActive) ? 'true' : 'false' ?>,
        isLoading: false,
        money(v) {
            return 'R$ ' + Number(v || 0).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        },
        get activeTier() {
            if (!this.promotionsActive || !this.tiers.length) return null;
            const value = parseFloat(this.amount);
            if (!value || value <= 0) return null;
            return this.tiers.find(t => value >= t.min && value <= t.max) || null;
        },
        get multiplier() {
            return this.activeTier ? Number(this.activeTier.mult) : 1;
        },
        get coins() {
            const value = parseFloat(this.amount);
            if (!value || value <= 0) return 0;
            return Math.round(value * this.multiplier * 100) / 100;
        },
        get gifts() {
            return this.activeTier ? (this.activeTier.gifts || []) : [];
        }
    }">
    <div
        class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Doações']) ?>
    </div>

    <div class="p-4 space-y-6">
        <?php if (count($paymentGateways) > 0): ?>
            <?php if (logged()): ?>
                <div class="bg-zinc-900/50 border border-zinc-800 rounded p-6">

                    <?= view('_components.web.alert-message') ?>

                    <form action="<?= e(to('plugin.donate.store')) ?>" method="post" <?php if ($checkoutUrl !== ''): ?>
                            x-init='window.location.href = <?= json_encode($checkoutUrl, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) ?>'
                        <?php endif; ?> @submit="isLoading = true">
                        <?= csrf() ?>

                        <div class="space-y-4">
                            <?php if (count($paymentGateways) > 1): ?>
                                <div class="mb-5 space-y-2">
                                    <p class="block text-zinc-400 text-xs font-medium tracking-wider mb-2">Meio de pagamento</p>
                                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                        <?php foreach ($paymentGateways as $code => $label): ?>
                                            <label
                                                class="flex cursor-pointer items-center gap-2 rounded border border-zinc-800 bg-zinc-950/60 px-3 py-2.5 text-xs text-zinc-300 transition-colors has-[:checked]:border-blue-500/60 has-[:checked]:bg-blue-950/30">
                                                <input type="radio" name="payment_method" value="<?= e($code) ?>"
                                                    x-model="paymentMethod" class="accent-blue-500" <?= $code === $defaultGateway ? 'checked' : '' ?>>
                                                <span><?= e($label) ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <input type="hidden" name="payment_method" value="<?= e((string) $defaultGateway) ?>">
                            <?php endif; ?>

                            <div class="mb-5 space-y-2">
                                <label for="amount" class="block text-zinc-400 text-xs font-medium tracking-wider mb-2">Valor da
                                    Doação</label>
                                <input type="number" name="amount" id="amount" x-model="amount" step="0.01" min="5"
                                    placeholder="0,00" autocomplete="off"
                                    class="w-full p-2.5 rounded bg-zinc-900/90 border border-zinc-800 text-white text-xs outline-none transition-colors focus:border-blue-500/70 focus:bg-zinc-900 placeholder:text-zinc-600" />
                                <span class="text-red-500 text-xs"><?= e(error('amount')) ?></span>
                            </div>

                            <div class="mb-5 space-y-2">
                                <label for="streamer_token" class="block text-zinc-400 text-xs font-medium tracking-wider mb-2">
                                    Token do streamer <span class="text-zinc-600 font-normal">(opcional)</span>
                                </label>
                                <input type="text" name="streamer_token" id="streamer_token" x-model="token" maxlength="32"
                                    placeholder="Ex: ABC123" autocomplete="off"
                                    class="w-full p-2.5 rounded bg-zinc-900/90 border border-zinc-800 text-white text-xs uppercase outline-none transition-colors focus:border-blue-500/70 focus:bg-zinc-900 placeholder:text-zinc-600" />
                                <span class="text-red-500 text-xs"><?= e(error('streamer_token')) ?></span>
                            </div>

                            <div class="rounded border border-zinc-800 bg-zinc-950/60 p-4 space-y-3">
                                <p class="text-[10px] uppercase tracking-widest font-black text-zinc-500">Simulador</p>
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-zinc-500">Multiplicador</span>
                                    <span class="text-zinc-100 font-semibold" x-text="multiplier + 'x'">1x</span>
                                </div>
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-zinc-500">Você recebe</span>
                                    <span class="text-emerald-400 font-bold"
                                        x-text="coins > 0 ? coins.toLocaleString('pt-BR') + ' moedas' : '—'">—</span>
                                </div>

                                <template x-if="gifts.length > 0">
                                    <div class="pt-2 border-t border-zinc-800/80 space-y-2">
                                        <p class="text-[10px] uppercase tracking-widest font-black text-zinc-500">Brindes do
                                            pacote</p>
                                        <div class="flex flex-wrap gap-2">
                                            <template x-for="(gift, idx) in gifts" :key="idx">
                                                <div class="relative group" :title="gift.name + ' ×' + gift.qty">
                                                    <div
                                                        class="size-12 rounded border border-zinc-700 bg-zinc-900 flex items-center justify-center p-1">
                                                        <img :src="gift.image" :alt="gift.name"
                                                            class="max-h-full max-w-full object-contain">
                                                    </div>
                                                    <span
                                                        class="absolute -top-1.5 -right-1.5 min-w-[18px] h-[18px] px-1 rounded-full bg-emerald-600 text-[10px] font-bold text-white flex items-center justify-center leading-none"
                                                        x-text="gift.qty + 'x'"></span>
                                                    <div
                                                        class="pointer-events-none absolute left-1/2 -translate-x-1/2 bottom-full mb-2 hidden group-hover:block z-20 w-max max-w-[160px]">
                                                        <div
                                                            class="rounded bg-zinc-100 px-2 py-1 text-[10px] font-semibold text-zinc-900 shadow-lg text-center">
                                                            <span x-text="gift.name"></span>
                                                            <span class="text-emerald-700" x-text="' ×' + gift.qty"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                        <p class="text-[11px] text-zinc-600">Após o pagamento, os itens vão para Meus Prêmios.
                                        </p>
                                    </div>
                                </template>

                                <?php if (empty($promotionsActive)): ?>
                                    <p class="text-[11px] text-zinc-600 pt-1">Promoções globais desativadas — multiplicador padrão
                                        1x.</p>
                                <?php endif; ?>
                            </div>

                            <button type="submit" :disabled="isLoading"
                                class="group relative rounded flex items-center justify-center px-4 py-2 bg-gradient-to-r from-blue-700/50 
    via-blue-800/50 to-blue-900/50 hover:from-blue-600/50 hover:via-blue-700/50 hover:to-blue-800/50 border 
    border-blue-500/50 hover:border-blue-400/50 text-white text-xs font-bold uppercase tracking-wider transition-all duration-200 cursor-pointer overflow-hidden select-none w-full">
                                <template x-if="!isLoading">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="heart" class="w-4 h-4"></i>
                                        <span>Confirmar Doação</span>
                                    </div>
                                </template>

                                <template x-if="isLoading">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i>
                                        <span>Processando...</span>
                                    </div>
                                </template>
                            </button>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <div class="bg-yellow-500/10 border border-yellow-800 rounded p-2">
                    <p class="text-center text-yellow-100 text-sm font-semibold flex items-center justify-center gap-2">
                        <i data-lucide="lock" class="size-5"></i>
                        Você precisa estar logado para fazer uma doação
                    </p>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if (!empty($promotionsActive) && count($promotionTiers ?? []) > 0): ?>
            <div class="bg-zinc-900 border border-zinc-800 rounded overflow-hidden">
                <div class="p-3 border-b border-zinc-800 bg-gradient-to-r from-blue-900/20 via-transparent to-transparent">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-white">Faixas promocionais</h3>
                </div>
                <div class="divide-y divide-zinc-900">
                    <?php foreach ($promotionTiers as $tier): ?>
                        <div class="px-4 py-3 space-y-2">
                            <div class="flex items-center justify-between text-sm gap-3">
                                <span class="text-zinc-400">
                                    <?= e(\MUCRM\modules\donate\support\promotion_validator::money((float) $tier->min_amount)) ?>
                                    a
                                    <?= e(\MUCRM\modules\donate\support\promotion_validator::money((float) $tier->max_amount)) ?>
                                </span>
                                <span class="font-bold text-emerald-400">
                                    <?= e(rtrim(rtrim(number_format((float) $tier->multiplier, 2, ',', '.'), '0'), ',')) ?>x
                                </span>
                            </div>
                            <?php
                            $tierGifts = [];
                            if ($tier->items) {
                                foreach ($tier->items as $gift) {
                                    if ($gift->proto) {
                                        $tierGifts[] = $gift;
                                    }
                                }
                            }
                            ?>
                            <?php if (count($tierGifts) > 0): ?>
                                <div class="flex flex-wrap gap-2 pt-1">
                                    <?php foreach ($tierGifts as $gift): ?>
                                        <div class="relative" title="<?= e($gift->proto->name) ?> ×<?= e((int) $gift->quantity) ?>">
                                            <div
                                                class="size-9 rounded border border-zinc-700 bg-zinc-950 flex items-center justify-center p-0.5">
                                                <img src="<?= e(item_image($gift->proto->image)) ?>" alt="<?= e($gift->proto->name) ?>"
                                                    class="max-h-full max-w-full object-contain">
                                            </div>
                                            <span
                                                class="absolute -top-1 -right-1 min-w-[16px] h-[16px] px-0.5 rounded-full bg-emerald-600 text-[9px] font-bold text-white flex items-center justify-center leading-none">
                                                <?= e((int) $gift->quantity) ?>x
                                            </span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="bg-zinc-900 border border-zinc-800 rounded p-5 transition-hover hover:border-zinc-700">
                <h3 class="text-base font-semibold text-zinc-100 flex items-center gap-2">
                    <i data-lucide="shield-check" class="w-4 h-4 text-zinc-400"></i>
                    Destino da doação
                </h3>
                <p class="mt-3 text-sm leading-relaxed text-zinc-500">
                    Sua contribuição é utilizada exclusivamente para a manutenção do servidor, garantindo estabilidade,
                    proteção DDoS e novos conteúdos mensais.
                </p>
            </div>

            <div class="bg-zinc-900 border border-zinc-800 rounded p-5 transition-hover hover:border-zinc-700">
                <h3 class="text-base font-semibold text-zinc-100 flex items-center gap-2">
                    <i data-lucide="gem" class="w-4 h-4 text-zinc-400"></i>
                    Vantagens VIP
                </h3>
                <p class="mt-3 text-sm leading-relaxed text-zinc-500">
                    Ao contribuir, você recebe créditos automaticamente em sua conta, que podem ser trocados por itens
                    cosméticos e pacotes de experiência.
                </p>
            </div>
        </div>
    </div>
</div>