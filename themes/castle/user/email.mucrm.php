
<section class="min-w-0 border border-[#4A1418] bg-[#1A0709] p-3 text-[#E2CFC8] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#4A1418] bg-[#22090C] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Alterar Email']) ?>

            <p class="mt-2 text-xs leading-5 text-[#A8877F]">
                Atualize o endereço de email vinculado à sua conta.
            </p>

        </div>

        <a
            href="<?= e(to('user.panel')) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#4A1418] bg-[#1A0709] px-4 py-2 text-xs font-semibold text-[#E2CFC8] transition-colors hover:border-[#FF4B57] hover:bg-[#3A0F14] hover:text-[#F3E3DC]">

            Voltar à Minha Conta

        </a>

    </div>

    <div class="mt-3">

        <div class="mx-auto max-w-xl space-y-3">

            <?= view('_components.web.alert-message') ?>

            <div class="border border-[#4A1418] bg-[#1A0709]">

                <div class="border-b border-[#4A1418] bg-[#22090C] px-4 py-3">

                    <h2 class="text-xs font-bold uppercase tracking-wide text-[#FF4B57]">
                        Atualização de Email
                    </h2>

                    <p class="mt-2 text-xs leading-5 text-[#A8877F]">
                        Informe seu email atual e o novo endereço que deseja utilizar.
                    </p>

                </div>

                <form
                    action="<?= e(to('user.email.update')) ?>"
                    method="POST"
                    class="space-y-4 p-4 sm:p-5 [&_label]:text-[#E2CFC8] [&_input]:rounded-none [&_input]:border-[#5A1A1F] [&_input]:bg-[#1A0709] [&_input]:text-[#F3E3DC] [&_input]:focus:border-[#FF4B57]">

                    <?= csrf() ?>

                    <div class="min-w-0">

                        <?= view('_components.web.input', [
                            'type' => 'email',
                            'label' => 'Email Atual',
                            'model' => 'old_email',
                            'placeholder' => 'Digite seu email atual'
                        ]) ?>

                    </div>

                    <div class="min-w-0">

                        <?= view('_components.web.input', [
                            'type' => 'email',
                            'label' => 'Novo Email',
                            'model' => 'email',
                            'placeholder' => 'Digite seu novo email'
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
                Confira se o novo endereço de email foi digitado corretamente.
            </p>

        </div>

    </div>

</section>
