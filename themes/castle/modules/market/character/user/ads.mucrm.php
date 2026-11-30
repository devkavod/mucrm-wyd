
<section class="overflow-hidden rounded-xl border border-[#4A1418] bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#4A1418] bg-[#1C1D21] px-5 py-4 sm:px-6">

        <div>
            <?= view('_components.web.title', ['title' => 'Meus Anúncios']) ?>

            <p class="mt-2 text-xs leading-5 text-[#969398]">
                Gerencie os personagens anunciados no mercado.
            </p>
        </div>

        <a href="<?= e(to('plugins.market.character.index')) ?>"
            class="inline-flex min-h-10 items-center justify-center rounded-md border border-[#4A1418] bg-[#25262A] px-4 py-2 text-xs font-semibold text-[#C6C1BE] transition-colors hover:border-[#A68055] hover:text-[#F3E3DC]">
            Voltar ao mercado
        </a>

    </div>

    <div class="space-y-4 p-4 sm:p-5">

        <?= view('_components.web.alert-message') ?>

        <?php if (count($characters ?? []) > 0): ?>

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
                    class="overflow-hidden rounded-lg border border-[#4A1418] bg-[#1C1D21] transition-colors hover:border-[#65513B]">

                    <div class="flex flex-col gap-5 p-4 sm:p-5 lg:flex-row lg:items-center">

                        <div class="flex min-w-0 flex-1 items-center gap-4">

                            <div class="flex size-20 shrink-0 items-center justify-center overflow-hidden rounded-full border-2 border-[#80613F] bg-[#101114] p-1 sm:size-24">

                                <img src="<?= e(avatar($char->Avatar)) ?>"
                                    alt="<?= e($char->Name) ?>"
                                    class="size-full rounded-full object-cover" />

                            </div>

                            <div class="min-w-0 flex-1">

                                <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-[#C9A77D]">
                                    Personagem anunciado
                                </p>

                                <h2 class="truncate text-lg font-bold tracking-tight text-[#F3E3DC] sm:text-xl"
                                    title="<?= e($char->Name) ?>">
                                    <?= e($char->Name) ?>
                                </h2>

                                <p class="mt-1 text-xs font-medium text-[#A8A2A0]">
                                    <?= e(config('character.classes')[$char->Class]['name']) ?>
                                </p>

                            </div>

                        </div>

                        <div class="flex flex-wrap items-center gap-4 border-t border-[#4A1418] pt-4 lg:justify-end lg:border-l lg:border-t-0 lg:py-2 lg:pl-5">

                            <div class="min-w-0 flex-1 lg:flex-none">

                                <p class="text-xs font-semibold uppercase tracking-wider text-[#969196]">
                                    Preço anunciado
                                </p>

                                <p class="mt-2 text-xl font-bold tabular-nums tracking-tight text-[#E8C294]">
                                    <?= e(number_format((float) $character->price, 0, ',', '.')) ?>
                                </p>

                            </div>

                            <button type="button"
                                @click="open = !open"
                                :aria-expanded="open.toString()"
                                class="inline-flex min-h-10 shrink-0 items-center justify-center rounded-md border border-[#80613F] bg-[#30281F] px-4 py-2 text-xs font-bold text-[#E5BF91] transition-colors hover:border-[#C49B6B] hover:bg-[#3A2F23] hover:text-[#F3E3DC]">

                                <span x-show="!open">
                                    Ver estatísticas
                                </span>

                                <span x-show="open" x-cloak>
                                    Ocultar estatísticas
                                </span>

                            </button>

                        </div>

                    </div>

                    <div x-show="open" x-collapse x-cloak
                        class="border-t border-[#4A1418] bg-[#191A1E]">

                        <div class="space-y-6 p-4 sm:p-5">

                            <section>

                                <div class="mb-4">

                                    <h3 class="text-sm font-bold text-[#F3E3DC]">
                                        Atributos do personagem
                                    </h3>

                                    <p class="mt-1 text-xs text-[#918D91]">
                                        Distribuição dos pontos de atributos.
                                    </p>

                                </div>

                                <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">

                                    <?php foreach ($attributes as $attribute): ?>

                                        <div class="min-w-0 rounded-md border border-[#4A1418] bg-[#222327] p-3.5">

                                            <p class="truncate text-xs font-semibold uppercase tracking-wide text-[#A7A0A0]">
                                                <?= e($attribute['label']) ?>
                                            </p>

                                            <p class="mt-3 truncate text-lg font-bold tabular-nums text-[#F3E3DC]">
                                                <?= e(number_format((float) $attribute['value'], 0, ',', '.')) ?>
                                            </p>

                                        </div>

                                    <?php endforeach; ?>

                                </div>

                            </section>

                            <section class="border-t border-[#4A1418] pt-5">

                                <div class="mb-4">

                                    <h3 class="text-sm font-bold text-[#F3E3DC]">
                                        Estatísticas gerais
                                    </h3>

                                    <p class="mt-1 text-xs text-[#918D91]">
                                        Progresso e informações do personagem.
                                    </p>

                                </div>

                                <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">

                                    <?php foreach ($statistics as $index => $stat): ?>

                                        <div class="min-w-0 rounded-md border p-3.5
                                            <?= $index === 1
                                                ? 'border-[#71583C] bg-[#29241F]'
                                                : 'border-[#4A1418] bg-[#222327]' ?>">

                                            <p class="truncate text-xs font-semibold uppercase tracking-wide text-[#A7A0A0]">
                                                <?= e($stat['label']) ?>
                                            </p>

                                            <p class="mt-3 break-words text-base font-bold
                                                <?= $index === 1 ? 'text-[#E8C294]' : 'text-[#F3E3DC]' ?>">

                                                <?php if ($index === 3): ?>
                                                    <?= e($stat['value']) ?>
                                                <?php else: ?>
                                                    <?= e(number_format((float) $stat['value'], 0, ',', '.')) ?>
                                                <?php endif; ?>

                                            </p>

                                        </div>

                                    <?php endforeach; ?>

                                </div>

                            </section>

                        </div>

                    </div>

                    <div class="border-t border-[#4A1418] bg-[#17181B] p-4 sm:px-5">

                        <form action="<?= e(to('plugins.market.character.delete', ['id' => $character->id])) ?>"
                            method="POST"
                            class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

                            <?= csrf() ?>
                            <?= method('DELETE') ?>

                            <div class="min-w-0 flex-1">

                                <label for="price-<?= e($character->id) ?>"
                                    class="mb-2 block text-xs font-semibold text-[#A8A2A0]">
                                    Valor anunciado
                                </label>

                                <input type="number"
                                    id="price-<?= e($character->id) ?>"
                                    name="price"
                                    value="<?= e($character->price) ?>"
                                    disabled
                                    class="h-10 w-full max-w-xs rounded-md border border-[#4A1418] bg-[#222327] px-3 text-sm font-semibold text-[#D7D1CA] outline-none disabled:opacity-80" />

                            </div>

                            <button type="submit"
                                class="inline-flex min-h-10 w-full shrink-0 cursor-pointer items-center justify-center rounded-md border border-red-500/30 bg-red-500/[0.07] px-5 py-2.5 text-xs font-bold text-[#FF5C66] transition-colors hover:border-red-500/50 hover:bg-red-500/15 sm:w-auto">

                                Remover da venda

                            </button>

                        </form>

                    </div>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="rounded-lg border border-[#4A1418] bg-[#1C1D21] px-5 py-12 text-center">

                <h3 class="text-sm font-semibold text-[#D5D0CB]">
                    Nenhum anúncio encontrado
                </h3>

                <p class="mt-2 text-xs leading-5 text-[#918D91]">
                    Você ainda não possui personagens anunciados no mercado.
                </p>

                <a href="<?= e(to('plugins.market.character.index')) ?>"
                    class="mt-5 inline-flex min-h-10 items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-5 py-2.5 text-xs font-bold text-[#171411] transition-colors hover:bg-[#D4AE7D]">

                    Acessar mercado

                </a>

            </div>

        <?php endif; ?>

    </div>

</section>
