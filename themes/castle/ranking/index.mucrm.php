
<section class="min-w-0 border border-[#4A1418] bg-[#1A0709] p-3 text-[#E2CFC8] sm:p-4">

    <div class="border border-[#4A1418] bg-[#22090C] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Rankings']) ?>

        <p class="mt-2 text-xs leading-5 text-[#A8877F]">
            Conheça os melhores jogadores e guilds de <?= e(config('app.server.name')) ?>.
        </p>

    </div>

    <div class="mt-3 space-y-3">

        <div class="flex flex-wrap items-center justify-between gap-3 border border-[#4A1418] bg-[#22090C] px-4 py-3">

            <div class="min-w-0">

                <h2 class="text-sm font-bold text-[#F3E3DC]">
                    Hall da Fama
                </h2>

                <p class="mt-1.5 text-xs leading-5 text-[#A8877F]">
                    Selecione uma categoria para consultar as classificações.
                </p>

            </div>

            <span class="shrink-0 border border-[#6B2228] bg-[#3A0F14] px-3 py-2 text-xs font-semibold text-[#FF4B57]">
                Classificações
            </span>

        </div>

        <div class="min-w-0 border border-[#4A1418] bg-[#1A0709] p-3">

            <?= view('ranking.links') ?>

        </div>

        <div class="flex min-w-0 items-start gap-3 border border-[#4A1418] bg-[#1A0709] px-4 py-3">

            <span class="w-0.5 shrink-0 self-stretch bg-[#FF4B57]"></span>

            <div class="min-w-0">

                <p class="text-xs font-bold text-[#FF4B57]">
                    Escolha seu ranking
                </p>

                <p class="mt-1 text-xs leading-5 text-[#A8877F]">
                    Clique em uma das categorias acima para visualizar os jogadores e guilds classificados.
                </p>

            </div>

        </div>

    </div>

</section>
