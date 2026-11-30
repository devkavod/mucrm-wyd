
<?php
$maps = config('map', []);
?>

<section class="min-w-0 border border-[#4A1418] bg-[#1A0709] p-3 text-[#E2CFC8] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#4A1418] bg-[#22090C] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Mover Personagem']) ?>

            <p class="mt-2 text-xs leading-5 text-[#A8877F]">
                Escolha um novo mapa para transferir seu personagem.
            </p>

        </div>

        <a
            href="<?= e(to('user.character.profile', [
                'name' => $character->Name
            ])) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#4A1418] bg-[#1A0709] px-4 py-2 text-xs font-semibold text-[#E2CFC8] transition-colors hover:border-[#FF4B57] hover:bg-[#3A0F14] hover:text-[#F3E3DC]">

            Voltar ao Personagem

        </a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[#4A1418] bg-[#1A0709]">

                <div class="border-b border-[#4A1418] bg-[#22090C] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[#FF4B57]">
                        Transferência de Personagem
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#A8877F]">
                        Selecione um dos mapas disponíveis para realizar a transferência.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.character.profile.move.update', [
                        'name' => $character->Name
                    ])) ?>"
                    method="POST"
                    class="space-y-4 p-4 sm:p-5">

                    <?= csrf() ?>

                    <div class="flex flex-col items-center border-b border-[#4A1418] pb-5">

                        <div class="flex size-24 items-center justify-center border border-[#6B2228] bg-[#22090C] p-1">

                            <div class="flex size-full items-center justify-center overflow-hidden bg-[#260A0E]">

                                <img
                                    src="<?= e(avatar($character->Avatar)) ?>"
                                    alt="<?= e($character->Name) ?>"
                                    class="size-full object-cover" />

                            </div>

                        </div>

                        <h3 class="mt-3 break-words text-sm font-bold text-[#F3E3DC]">
                            <?= e($character->Name) ?>
                        </h3>

                        <p class="mt-1 text-xs text-[#A8877F]">
                            Localização atual
                        </p>

                        <span class="mt-3 inline-flex max-w-full items-center border border-[#6B2228] bg-[#3A0F14] px-3 py-1.5 text-center text-xs font-semibold text-[#FF4B57]">
                            <?= e($maps[$character->MapNumber]['name'] ?? 'Mapa não identificado') ?>
                        </span>

                    </div>

                    <div class="min-w-0 space-y-2">

                        <label
                            for="move"
                            class="block text-xs font-semibold text-[#E2CFC8]">

                            Selecione o novo mapa

                        </label>

                        <select
                            name="move"
                            id="move"
                            class="h-11 w-full min-w-0 cursor-pointer border border-[#5A1A1F] bg-[#1A0709] px-3 text-sm text-[#E2CFC8] outline-none transition-colors hover:border-[#6B2228] focus:border-[#FF4B57]">

                            <?php foreach ($maps as $key => $move): ?>

                                <?php if (!empty($move['active'])): ?>

                                    <option
                                        value="<?= e($key) ?>"
                                        <?= (string) $character->MapNumber === (string) $key ? 'selected' : '' ?>
                                        class="bg-[#1A0709] text-[#E2CFC8]">

                                        <?= e($move['name']) ?>

                                    </option>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        </select>

                        <?php if (error('move')): ?>

                            <p class="text-xs text-[#FF5C66]">
                                <?= e(error('move')) ?>
                            </p>

                        <?php endif; ?>

                        <p class="text-xs leading-5 text-[#A8877F]">
                            Apenas os mapas habilitados pelo servidor estão disponíveis para transferência.
                        </p>

                    </div>

                    <div class="border-t border-[#4A1418] pt-4">

                        <div class="[&>button]:min-h-11 [&>button]:w-full [&>button]:cursor-pointer [&>button]:rounded-none [&>button]:border-[#7A1820] [&>button]:bg-[#B0202C] [&>button]:px-5 [&>button]:text-sm [&>button]:font-bold [&>button]:text-[#FFF1EC] [&>button]:transition-colors [&>button]:hover:border-[#D4303C] [&>button]:hover:bg-[#D4303C] sm:[&>button]:w-auto">

                            <?= view('_components.web.button-submit', [
                                'title' => 'Mover Personagem'
                            ]) ?>

                        </div>

                    </div>

                </form>

            </div>

            <p class="px-2 text-center text-xs leading-5 text-[#9A7A73]">
                Confira o mapa selecionado antes de confirmar a transferência.
            </p>

        </div>

    </div>

</section>
