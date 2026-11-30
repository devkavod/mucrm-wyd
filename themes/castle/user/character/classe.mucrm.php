
<?php
$classes = config('character.classes', []);
?>

<section class="min-w-0 border border-[#4A1418] bg-[#1A0709] p-3 text-[#E2CFC8] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#4A1418] bg-[#22090C] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Alterar Classe']) ?>

            <p class="mt-2 text-xs leading-5 text-[#A8877F]">
                Escolha uma nova classe para seu personagem.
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
                        Alteração de Classe
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#A8877F]">
                        Selecione uma das classes disponíveis para alterar seu personagem.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.character.profile.classe.update', [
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
                            Classe atual
                        </p>

                        <span class="mt-3 border border-[#6B2228] bg-[#3A0F14] px-3 py-1.5 text-xs font-semibold text-[#FF4B57]">
                            <?= e($classes[$character->Class]['name'] ?? 'Não identificada') ?>
                        </span>

                    </div>

                    <div class="min-w-0 space-y-2">

                        <label
                            for="classe"
                            class="block text-xs font-semibold text-[#E2CFC8]">

                            Selecione sua nova classe

                        </label>

                        <select
                            name="classe"
                            id="classe"
                            class="h-11 w-full min-w-0 cursor-pointer border border-[#5A1A1F] bg-[#1A0709] px-3 text-sm text-[#E2CFC8] outline-none transition-colors hover:border-[#6B2228] focus:border-[#FF4B57]">

                            <?php foreach ($classes as $key => $classe): ?>

                                <?php if (!empty($classe['active'])): ?>

                                    <option
                                        value="<?= e($key) ?>"
                                        <?= (string) $character->Class === (string) $key ? 'selected' : '' ?>
                                        class="bg-[#1A0709] text-[#E2CFC8]">

                                        <?= e($classe['name']) ?>

                                    </option>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        </select>

                        <?php if (error('classe')): ?>

                            <p class="text-xs text-[#FF5C66]">
                                <?= e(error('classe')) ?>
                            </p>

                        <?php endif; ?>

                        <p class="text-xs leading-5 text-[#A8877F]">
                            Apenas as classes habilitadas pelo servidor estão disponíveis para seleção.
                        </p>

                    </div>

                    <div class="border-t border-[#4A1418] pt-4">

                        <div class="[&>button]:min-h-11 [&>button]:w-full [&>button]:cursor-pointer [&>button]:rounded-none [&>button]:border-[#7A1820] [&>button]:bg-[#B0202C] [&>button]:px-5 [&>button]:text-sm [&>button]:font-bold [&>button]:text-[#FFF1EC] [&>button]:transition-colors [&>button]:hover:border-[#D4303C] [&>button]:hover:bg-[#D4303C] sm:[&>button]:w-auto">

                            <?= view('_components.web.button-submit', [
                                'title' => 'Confirmar Alteração'
                            ]) ?>

                        </div>

                    </div>

                </form>

            </div>

            <p class="px-2 text-center text-xs leading-5 text-[#9A7A73]">
                Confira a classe selecionada antes de confirmar a alteração.
            </p>

        </div>

    </div>

</section>
