
<section class="min-w-0 border border-[#4A1418] bg-[#1A0709] p-3 text-[#E2CFC8] sm:p-4">

    <div class="border border-[#4A1418] bg-[#22090C] px-4 py-3">

        <h1 class="text-sm font-semibold uppercase tracking-wide text-[#A8877F]">
            Doações
        </h1>

        <p class="mt-2 text-xs leading-5 text-[#A8877F]">
            Contribua com o crescimento de
            <span class="font-semibold text-[#FF4B57]">
                <?= e(config('app.server.name')) ?>
            </span>
            e aproveite os benefícios disponíveis.
        </p>

    </div>

    <div class="mt-4 space-y-4">

        <?php
            $paymentGateways = $paymentGateways ?? \MUCRM\modules\donate\support\donation_gateways::available();
            $defaultGateway  = $defaultGateway ?? \MUCRM\modules\donate\support\donation_gateways::default();
        ?>
        <?php if (count($paymentGateways) > 0): ?>

            <?php if (logged()): ?>

                <?php
                $mpUrl = flash('checkout_url');
                if ($mpUrl === null) {
                    $mpUrl = flash('mp_url', '');
                }
                $mpUrl = is_string($mpUrl) ? $mpUrl : '';
                ?>

                <div class="border border-[#4A1418] bg-[#1A0709]">

                    <div class="border-b border-[#4A1418] bg-[#22090C] px-4 py-3">

                        <h2 class="text-sm font-semibold uppercase tracking-wide text-[#A8877F]">
                            Realizar doação
                        </h2>

                        <p class="mt-2 text-xs leading-5 text-[#9A7A73]">
                            Escolha o valor que deseja contribuir.
                        </p>

                    </div>

                    <div class="p-4 sm:p-5">

                        <?= view('_components.web.alert-message') ?>

                        <form
                            action="<?= e(to('plugin.donate.store')) ?>"
                            method="POST"
                            x-data="{ isLoading: false, paymentMethod: <?= e(json_encode((string) $defaultGateway)) ?> }"
                            <?php if ($mpUrl !== ''): ?>
                                x-init='window.location.href = <?= json_encode($mpUrl, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) ?>'
                            <?php endif; ?>
                            @submit="isLoading = true"
                            class="space-y-5">

                            <?= csrf() ?>

                            <?php if (count($paymentGateways) > 1): ?>
                                <div class="space-y-2">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-[#A8877F]">Meio de pagamento</p>
                                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                        <?php foreach ($paymentGateways as $code => $label): ?>
                                            <label class="flex cursor-pointer items-center gap-2 border border-[#4A1418] bg-[#22090C] px-3 py-2.5 text-xs text-[#E2CFC8]">
                                                <input type="radio" name="payment_method" value="<?= e($code) ?>" x-model="paymentMethod">
                                                <span><?= e($label) ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <input type="hidden" name="payment_method" value="<?= e((string) $defaultGateway) ?>">
                            <?php endif; ?>

                            <div class="max-w-md [&>div]:!mb-0">

                                <?= view('_components.web.input', [
                                    'type' => 'number',
                                    'label' => 'Valor da Doação',
                                    'model' => 'amount',
                                    'placeholder' => 'Digite o valor'
                                ]) ?>

                            </div>

                            <div class="border-t border-[#3E1115] pt-5">

                                <p class="mb-4 text-xs leading-5 text-[#A8877F]">
                                    Após confirmar, você será direcionado ao ambiente de pagamento para continuar sua doação.
                                </p>

                                <button
                                    type="submit"
                                    :disabled="isLoading"
                                    class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[#B0202C] px-6 py-3 text-sm font-bold uppercase tracking-wide text-[#FFF1EC] transition-colors duration-200 hover:bg-[#D4303C] active:bg-[#8A1520] disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto sm:min-w-48">

                                    <span x-show="!isLoading">
                                        Confirmar doação
                                    </span>

                                    <span x-show="isLoading" x-cloak>
                                        Processando...
                                    </span>

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            <?php else: ?>

                <div class="border border-[#6B2228] bg-[#3A0F14] p-4 sm:p-5">

                    <h2 class="text-sm font-bold uppercase text-[#FF4B57]">
                        Acesse sua conta
                    </h2>

                    <p class="mt-3 text-xs leading-6 text-[#E2CFC8]">
                        Para realizar uma doação, você precisa estar conectado à sua conta.
                        Utilize a área de login do servidor para entrar e continuar.
                    </p>

                </div>

            <?php endif; ?>

        <?php endif; ?>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div class="min-w-0 border border-[#4A1418] bg-[#1A0709] transition-colors duration-200 hover:border-[#FF4B57]">

                <div class="border-b border-[#3E1115] bg-[#22090C] px-4 py-3">

                    <h3 class="text-sm font-semibold uppercase tracking-wide text-[#A8877F]">
                        Destino da doação
                    </h3>

                </div>

                <div class="p-4">

                    <p class="text-xs leading-6 text-[#E2CFC8]">
                        Sua contribuição é utilizada exclusivamente para a manutenção do servidor, garantindo estabilidade, proteção DDoS e novos conteúdos mensais.
                    </p>

                </div>

            </div>

            <div class="min-w-0 border border-[#4A1418] bg-[#1A0709] transition-colors duration-200 hover:border-[#FF4B57]">

                <div class="border-b border-[#3E1115] bg-[#22090C] px-4 py-3">

                    <h3 class="text-sm font-semibold uppercase tracking-wide text-[#A8877F]">
                        Vantagens VIP
                    </h3>

                </div>

                <div class="p-4">

                    <p class="text-xs leading-6 text-[#E2CFC8]">
                        Ao contribuir, você recebe créditos automaticamente em sua conta, que podem ser trocados por itens cosméticos e pacotes de experiência.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>
