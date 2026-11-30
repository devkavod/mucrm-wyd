
<section class="min-w-0 border border-[#4A1418] bg-[#1A0709] p-3 text-[#E2CFC8] sm:p-4">

    <div class="border border-[#4A1418] bg-[#22090C] px-4 py-3">

        <h1 class="text-sm font-semibold uppercase tracking-wide text-[#A8877F]">
            Mercado de Personagens
        </h1>

        <p class="mt-2 text-xs leading-5 text-[#A8877F]">
            Explore os personagens disponíveis e encontre o próximo guerreiro para sua jornada.
        </p>

    </div>

    <div class="mt-4 space-y-4">

        <?= view('_components.web.alert-message') ?>

        <form method="GET"
            class="border border-[#4A1418] bg-[#1A0709] p-3 sm:p-4">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-end">

                <div class="min-w-0 flex-1">

                    <label for="market-search"
                        class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#A8877F]">
                        Buscar personagem
                    </label>

                    <input
                        type="text"
                        name="search"
                        id="market-search"
                        value="<?= e(request('search')) ?>"
                        placeholder="Nome do personagem"
                        class="h-11 w-full min-w-0 border border-[#5A1A1F] bg-[#120405] px-3 text-sm text-[#F3E3DC] outline-none transition-colors placeholder:text-[#7E625C] hover:border-[#6B2228] focus:border-[#FF4B57]" />

                </div>

                <div class="w-full sm:w-40">

                    <label for="market-order"
                        class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#A8877F]">
                        Ordenar por
                    </label>

                    <select
                        name="order"
                        id="market-order"
                        class="h-11 w-full border border-[#5A1A1F] bg-[#120405] px-3 text-sm text-[#D6C0B8] outline-none transition-colors focus:border-[#FF4B57]">

                        <option value="price_asc" <?= request('order') == 'price_asc' ? 'selected' : '' ?>>
                            Menor preço
                        </option>

                        <option value="price_desc" <?= request('order') == 'price_desc' ? 'selected' : '' ?>>
                            Maior preço
                        </option>

                    </select>

                </div>

                <button type="submit"
                    class="inline-flex min-h-11 w-full shrink-0 cursor-pointer items-center justify-center bg-[#B0202C] px-5 py-2.5 text-sm font-bold uppercase text-[#FFF1EC] transition-colors hover:bg-[#D4303C] sm:w-auto">

                    Buscar

                </button>

            </div>

        </form>

        <?php if (count($characters ?? []) > 0): ?>

            <div class="space-y-3">

                <?php foreach ($characters as $character): ?>

                    <?php
                    $char = $character->character;

                    $attributes = [
                        ['label' => 'Força', 'value' => $char->Strength],
                        ['label' => 'Agilidade', 'value' => $char->Dexterity],
                        ['label' => 'Vitalidade', 'value' => $char->Vitality],
                        ['label' => 'Energia', 'value' => $char->Energy],
                    ];

                    if (in_array((int) $char->Class, [64, 65], true)) {
                        $attributes[] = [
                            'label' => 'Comando',
                            'value' => $char->Leadership,
                        ];
                    }

                    $statistics = [
                        [
                            'label' => 'Resets Totais',
                            'value' => $char->{config('user.character.columns_profile.resets')},
                        ],
                        [
                            'label' => 'Master Resets',
                            'value' => $char->{config('user.character.columns_profile.mresets')},
                        ],
                        [
                            'label' => 'Pontos PK',
                            'value' => $char->{config('user.character.columns_profile.pk')},
                        ],
                        [
                            'label' => 'Status de Herói',
                            'value' => $char->{config('user.character.columns_profile.hero')},
                        ],
                    ];
                    ?>

                    <article x-data="{ open: false }"
                        class="min-w-0 border border-[#4A1418] bg-[#1A0709] transition-colors hover:border-[#6B2228]">

                        <div class="flex flex-col gap-4 border-b border-[#4A1418] bg-[#120405] p-3 sm:flex-row sm:items-center sm:justify-between sm:p-4">

                            <div class="flex min-w-0 flex-1 items-center gap-3 sm:gap-4">

                                <div class="flex size-20 shrink-0 items-center justify-center overflow-hidden border border-[#4A1418] bg-[#351015] sm:size-24">

                                    <img
                                        src="<?= e(avatar($char->Avatar)) ?>"
                                        alt="<?= e($char->Name) ?>"
                                        loading="lazy"
                                        class="size-full object-cover" />

                                </div>

                                <div class="min-w-0 flex-1">

                                    <p class="mb-2 text-xs font-semibold uppercase text-[#FF4B57]">
                                        Personagem à venda
                                    </p>

                                    <h2 class="truncate text-base font-bold text-[#F3E3DC] sm:text-lg"
                                        title="<?= e($char->Name) ?>">

                                        <?= e($char->Name) ?>

                                    </h2>

                                    <p class="mt-2 truncate text-xs font-medium text-[#A8877F]">
                                        <?= e(config('character.classes')[$char->Class]['name']) ?>
                                    </p>

                                </div>

                            </div>

                            <div class="flex min-w-0 items-center justify-between gap-3 border-t border-[#3E1115] pt-4 sm:shrink-0 sm:flex-col sm:items-end sm:gap-2 sm:border-l sm:border-t-0 sm:py-1 sm:pl-4">

                                <div class="min-w-0 sm:text-right">

                                    <p class="text-xs font-semibold uppercase text-[#A8877F]">
                                        Preço
                                    </p>

                                    <p class="mt-1 break-all text-lg font-bold tabular-nums text-[#FF4B57]">
                                        <?= e(number_format((float) $character->price, 0, ',', '.')) ?>
                                    </p>

                                    <p class="mt-1 text-xs font-semibold text-[#A8877F]">
                                        <?= e($coin['name']) ?>
                                    </p>

                                </div>

                                <button type="button"
                                    @click="open = !open"
                                    :aria-expanded="open.toString()"
                                    class="inline-flex min-h-9 shrink-0 cursor-pointer items-center justify-center border border-[#6B2228] bg-[#3A0F14] px-3 py-2 text-xs font-bold uppercase text-[#FF4B57] transition-colors hover:border-[#FF4B57] hover:bg-[#B0202C] hover:text-[#FFF1EC]">

                                    <span x-show="!open">
                                        Ver detalhes
                                    </span>

                                    <span x-show="open" x-cloak>
                                        Ocultar
                                    </span>

                                </button>

                            </div>

                        </div>

                        <div class="p-3 sm:p-4">

                            <div class="mb-3 flex items-center justify-between gap-3">

                                <h3 class="text-sm font-semibold uppercase tracking-wide text-[#A8877F]">
                                    Atributos base
                                </h3>

                            </div>

                            <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">

                                <?php foreach ($attributes as $attribute): ?>

                                    <div class="min-w-0 border border-[#3E1115] bg-[#260A0E] p-3">

                                        <p class="truncate text-xs font-medium text-[#A8877F]">
                                            <?= e($attribute['label']) ?>
                                        </p>

                                        <p class="mt-2 break-all text-base font-bold tabular-nums text-[#F3E3DC]">
                                            <?= e(number_format((float) $attribute['value'], 0, ',', '.')) ?>
                                        </p>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                            <div x-show="open" x-collapse x-cloak>

                                <div class="mt-5 border-t border-[#3E1115] pt-5">

                                    <h3 class="mb-4 text-sm font-semibold uppercase tracking-wide text-[#A8877F]">
                                        Estatísticas gerais
                                    </h3>

                                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">

                                        <?php foreach ($statistics as $index => $stat): ?>

                                            <div class="min-w-0 border p-3 <?= $index === 1
                                                ? 'border-[#6B2228] bg-[#3A0F14]'
                                                : 'border-[#3E1115] bg-[#260A0E]' ?>">

                                                <p class="text-xs font-medium <?= $index === 1 ? 'text-[#FF4B57]' : 'text-[#A8877F]' ?>">
                                                    <?= e($stat['label']) ?>
                                                </p>

                                                <p class="mt-3 break-all text-base font-bold tabular-nums <?= $index === 1 ? 'text-[#FF4B57]' : 'text-[#F3E3DC]' ?>">

                                                    <?php if ($index === 3): ?>

                                                        <?= e($stat['value']) ?>

                                                    <?php else: ?>

                                                        <?= e(number_format((float) $stat['value'], 0, ',', '.')) ?>

                                                    <?php endif; ?>

                                                </p>

                                            </div>

                                        <?php endforeach; ?>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="border-t border-[#4A1418] bg-[#22090C] p-3 sm:p-4">

                            <form
                                action="<?= e(to('plugins.market.character.buy', ['id' => $character->id])) ?>"
                                method="POST"
                                class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                                <?= csrf() ?>

                                <div class="min-w-0">

                                    <p class="text-xs font-medium text-[#A8877F]">
                                        Valor do personagem
                                    </p>

                                    <p class="mt-2 break-words text-sm font-bold text-[#FF4B57]">

                                        <?= e(number_format((float) $character->price, 0, ',', '.')) ?>

                                        <span class="text-xs font-semibold text-[#A8877F]">
                                            <?= e($coin['name']) ?>
                                        </span>

                                    </p>

                                </div>

                                <?php if (auth_check()): ?>

                                    <button type="submit"
                                        class="inline-flex min-h-11 w-full shrink-0 cursor-pointer items-center justify-center bg-[#B0202C] px-5 py-3 text-sm font-bold uppercase text-[#FFF1EC] transition-colors hover:bg-[#D4303C] active:bg-[#8A1520] sm:w-auto">

                                        Comprar personagem

                                    </button>

                                <?php else: ?>

                                    <div class="flex min-h-11 w-full items-center justify-center border border-[#4A1418] bg-[#1A0709] px-4 py-3 text-center text-xs font-semibold text-[#A8877F] sm:w-auto">

                                        Entre na sua conta para comprar

                                    </div>

                                <?php endif; ?>

                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="border border-[#4A1418] bg-[#1A0709] px-5 py-12 text-center">

                <h3 class="text-sm font-semibold uppercase text-[#D6C0B8]">
                    Nenhum personagem encontrado
                </h3>

                <p class="mt-3 text-xs leading-5 text-[#A8877F]">
                    Não há personagens disponíveis com os filtros selecionados.
                </p>

            </div>

        <?php endif; ?>

        <?php if (isset($characters) && method_exists($characters, 'links')): ?>

            <div class="border-t border-[#4A1418] pt-5">
                <?= $characters->links() ?>
            </div>

        <?php endif; ?>

    </div>

</section>
