
<section class="min-w-0 border border-[#4A1418] bg-[#1A0709] p-3 text-[#E2CFC8] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#4A1418] bg-[#22090C] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Alterar Nickname']) ?>

            <p class="mt-2 text-xs leading-5 text-[#A8877F]">
                Altere o nome do seu personagem.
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
                        Alteração de Nickname
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#A8877F]">
                        Informe o novo nome que deseja utilizar no personagem.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.character.profile.nickname.update', [
                        'name' => $character->Name
                    ])) ?>"
                    method="POST"
                    class="space-y-4 p-4 sm:p-5 [&_label]:text-[#E2CFC8] [&_input]:rounded-none [&_input]:border-[#5A1A1F] [&_input]:bg-[#1A0709] [&_input]:text-[#F3E3DC] [&_input]:focus:border-[#FF4B57]">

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

                        <h3 class="mt-3 max-w-full break-words text-sm font-bold text-[#F3E3DC]">
                            <?= e($character->Name) ?>
                        </h3>

                        <p class="mt-1 text-xs text-[#A8877F]">
                            Nickname atual
                        </p>

                    </div>

                    <div class="min-w-0 space-y-2">

                        <?= view('_components.web.input', [
                            'type' => 'text',
                            'label' => 'Novo Nickname',
                            'model' => 'nickname',
                            'placeholder' => 'Digite o novo nickname'
                        ]) ?>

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
                Confira o novo nickname antes de confirmar a alteração.
            </p>

        </div>

    </div>

</section>
