
<section class="min-w-0 border border-[#4A1418] bg-[#1A0709] p-3 text-[#E2CFC8] sm:p-4">

    <div class="border border-[#4A1418] bg-[#22090C] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Nossos Shoppings']) ?>

        <p class="mt-2 text-xs leading-5 text-[#A8877F]">
            Explore os shoppings disponíveis em
            <span class="font-semibold text-[#FF4B57]">
                <?= e(config('app.server.name')) ?>
            </span>
            e encontre equipamentos, itens e combos para seu personagem.
        </p>

    </div>

    <div class="mt-4 space-y-5">

        <?php if ((isset($shoppings) && count($shoppings) > 0) || (isset($shoppings_combo) && count($shoppings_combo) > 0)): ?>

            <?php if (isset($shoppings) && count($shoppings) > 0): ?>

                <section class="min-w-0 space-y-3">

                    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#4A1418] bg-[#22090C] px-4 py-3">

                        <div class="min-w-0">

                            <?= view('_components.web.sub_title', ['title' => 'Shoppings Únicos']) ?>

                            <p class="mt-2 text-xs leading-5 text-[#A8877F]">
                                Escolha um shopping para visualizar os itens e equipamentos disponíveis.
                            </p>

                        </div>

                        <span class="shrink-0 border border-[#6B2228] bg-[#3A0F14] px-3 py-2 text-xs font-semibold tabular-nums text-[#FF4B57]">
                            <?= e(count($shoppings)) ?> disponíveis
                        </span>

                    </div>

                    <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                        <?php foreach ($shoppings as $shopping): ?>

                            <article class="group flex min-w-0 flex-col border border-[#4A1418] bg-[#1A0709] transition-colors duration-200 hover:border-[#FF4B57] hover:bg-[#120405]">

                                <div class="flex min-w-0 flex-1 flex-col p-4">

                                    <div class="mb-4">

                                        <span class="inline-flex max-w-full items-center border border-[#6B2228] bg-[#3A0F14] px-2.5 py-1.5 text-xs font-semibold uppercase text-[#FF4B57]">
                                            Shopping de Itens
                                        </span>

                                    </div>

                                    <h3 class="break-words text-base font-bold leading-6 text-[#F3E3DC] transition-colors group-hover:text-[#FF4B57]">
                                        <?= e($shopping->name) ?>
                                    </h3>

                                    <p class="mt-3 flex-1 break-words text-xs leading-6 text-[#A8877F]">
                                        <?= e($shopping->description) ?>
                                    </p>

                                </div>

                                <div class="border-t border-[#4A1418] bg-[#22090C] p-3">

                                    <a href="<?= e(to('shoppings.category', [
                                        'category' => $shopping->slug
                                    ])) ?>"
                                        class="inline-flex min-h-11 w-full items-center justify-center bg-[#B0202C] px-4 py-2.5 text-center text-xs font-bold uppercase text-[#FFF1EC] transition-colors hover:bg-[#D4303C]">

                                        Acessar Shopping

                                    </a>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>

            <?php endif; ?>

            <?php if (isset($shoppings_combo) && count($shoppings_combo) > 0): ?>

                <section class="min-w-0 space-y-3">

                    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#4A1418] bg-[#22090C] px-4 py-3">

                        <div class="min-w-0">

                            <?= view('_components.web.sub_title', ['title' => 'Shoppings Combo']) ?>

                            <p class="mt-2 text-xs leading-5 text-[#A8877F]">
                                Conheça os combos disponíveis e confira os equipamentos inclusos em cada pacote.
                            </p>

                        </div>

                        <span class="shrink-0 border border-[#6B2228] bg-[#3A0F14] px-3 py-2 text-xs font-semibold tabular-nums text-[#FF4B57]">
                            <?= e(count($shoppings_combo)) ?> disponíveis
                        </span>

                    </div>

                    <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                        <?php foreach ($shoppings_combo as $shop_combo): ?>

                            <article class="group flex min-w-0 flex-col border border-[#4A1418] bg-[#1A0709] transition-colors duration-200 hover:border-[#FF4B57] hover:bg-[#120405]">

                                <div class="flex min-w-0 flex-1 flex-col p-4">

                                    <div class="mb-4">

                                        <span class="inline-flex max-w-full items-center border border-[#6B2228] bg-[#3A0F14] px-2.5 py-1.5 text-xs font-semibold uppercase text-[#FF4B57]">
                                            Shopping Combo
                                        </span>

                                    </div>

                                    <h3 class="break-words text-base font-bold leading-6 text-[#F3E3DC] transition-colors group-hover:text-[#FF4B57]">
                                        <?= e($shop_combo->name) ?>
                                    </h3>

                                    <p class="mt-3 flex-1 break-words text-xs leading-6 text-[#A8877F]">
                                        <?= e($shop_combo->description) ?>
                                    </p>

                                </div>

                                <div class="border-t border-[#4A1418] bg-[#22090C] p-3">

                                    <a href="<?= e(to('shoppings.combo.category', [
                                        'category' => $shop_combo->slug
                                    ])) ?>"
                                        class="inline-flex min-h-11 w-full items-center justify-center bg-[#B0202C] px-4 py-2.5 text-center text-xs font-bold uppercase text-[#FFF1EC] transition-colors hover:bg-[#D4303C]">

                                        Acessar Shopping

                                    </a>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>

            <?php endif; ?>

        <?php else: ?>

            <div class="border border-[#4A1418] bg-[#1A0709] px-5 py-12 text-center">

                <h3 class="text-sm font-bold text-[#F3E3DC]">
                    Nenhum shopping disponível
                </h3>

                <p class="mx-auto mt-3 max-w-md text-xs leading-6 text-[#A8877F]">
                    Ainda não existem shoppings disponíveis no momento. Volte mais tarde para conferir as novidades.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
