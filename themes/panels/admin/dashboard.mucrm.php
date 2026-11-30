<div class="min-w-0 text-[#FAFAFA] antialiased">

    <div class="flex w-full min-w-0 flex-col gap-5">

        <header class="flex flex-col gap-4 border-b border-[#222222] pb-6 sm:flex-row sm:items-center sm:justify-between">

            <div class="min-w-0">

                <h1 class="text-2xl font-semibold tracking-tight text-[#FAFAFA]">
                    Dashboard
                </h1>

                <p class="mt-2 max-w-xl text-sm leading-6 text-[#A1A1A1]">
                    Acompanhe os principais indicadores e gerencie seu servidor em um só lugar.
                </p>

            </div>

            <div class="inline-flex w-fit shrink-0 items-center gap-2 rounded-full border border-[#222222] bg-[#0A0A0A] px-3 py-1.5">

                <span class="size-1.5 rounded-full bg-[#3B82F6]" aria-hidden="true"></span>

                <span class="text-xs font-medium text-[#A1A1A1]">
                    Visão geral
                </span>

            </div>

        </header>

        <?= view('panels.admin._components.alert-message') ?>

        <section class="min-w-0 overflow-hidden rounded-lg border border-[#222222] bg-[#0A0A0A]">

            <div class="border-b border-[#222222] px-5 py-4">

                <h2 class="text-sm font-medium text-[#FAFAFA]">
                    Visão geral do servidor
                </h2>

                <p class="mt-1 text-xs leading-5 text-[#737373]">
                    Principais indicadores do ambiente.
                </p>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3">

                <article class="min-w-0 bg-[#0A0A0A] p-4 transition-colors duration-200 hover:bg-[#171717] md:border-r md:border-[#222222]">

                    <div class="flex items-start justify-between gap-3">

                        <p class="text-[13px] leading-5 text-[#A1A1A1]">
                            Contas registradas
                        </p>

                        <span class="flex size-8 shrink-0 items-center justify-center rounded-md border border-[#222222] bg-[#111111] text-[#A1A1A1]">

                            <i data-lucide="users" class="size-4"></i>

                        </span>

                    </div>

                    <p class="mt-6 text-[1.75rem] font-semibold leading-none tracking-tight text-[#FAFAFA] tabular-nums sm:text-[2rem]">
                        <?= e(number_format((int) $totalAccounts, 0, ',', '.')) ?>
                    </p>

                </article>

                <article class="min-w-0 border-t border-[#222222] bg-[#0A0A0A] p-4 transition-colors duration-200 hover:bg-[#171717] md:border-t-0 xl:border-r">

                    <div class="flex items-start justify-between gap-3">

                        <p class="text-[13px] leading-5 text-[#A1A1A1]">
                            Personagens criados
                        </p>

                        <span class="flex size-8 shrink-0 items-center justify-center rounded-md border border-[#222222] bg-[#111111] text-[#A1A1A1]">

                            <i data-lucide="swords" class="size-4"></i>

                        </span>

                    </div>

                    <p class="mt-6 text-[1.75rem] font-semibold leading-none tracking-tight text-[#FAFAFA] tabular-nums sm:text-[2rem]">
                        <?= e(number_format((int) $totalCharacters, 0, ',', '.')) ?>
                    </p>

                </article>

                <article class="min-w-0 border-t border-[#222222] bg-[#0A0A0A] p-4 transition-colors duration-200 hover:bg-[#171717] md:col-span-2 xl:col-span-1 xl:border-t-0">

                    <div class="flex items-start justify-between gap-3 md:max-w-xs xl:max-w-none">

                        <p class="text-[13px] leading-5 text-[#A1A1A1]">
                            Jogadores online
                        </p>

                        <span class="flex size-8 shrink-0 items-center justify-center rounded-md border border-[#222222] bg-[#111111] text-[#A1A1A1]">

                            <i data-lucide="globe" class="size-4"></i>

                        </span>

                    </div>

                    <p class="mt-6 text-[1.75rem] font-semibold leading-none tracking-tight text-[#FAFAFA] tabular-nums sm:text-[2rem]">
                        <?= e(number_format((int) $playersOnline, 0, ',', '.')) ?>
                    </p>

                    <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2">

                        <span class="inline-flex items-center gap-1.5 text-xs text-[#737373]">

                            <span class="size-1.5 shrink-0 rounded-full bg-[#22C55E]" aria-hidden="true"></span>

                            Jogando agora

                        </span>

                        <a href="<?= e(to('admin.players.online')) ?>"
                            class="inline-flex items-center gap-1 text-xs font-medium text-[#3B82F6] transition-colors duration-200 hover:text-[#93C5FD] focus-visible:outline focus-visible:outline-1 focus-visible:outline-offset-2 focus-visible:outline-[#3B82F6]">

                            Ver jogadores

                            <i data-lucide="arrow-up-right" class="size-3.5"></i>

                        </a>

                    </div>

                </article>

            </div>

        </section>

        <div class="grid min-w-0 grid-cols-1 items-start gap-4 lg:grid-cols-2">

            <section class="min-w-0 overflow-hidden rounded-lg border border-[#222222] bg-[#0A0A0A]">

                <div class="border-b border-[#222222] px-5 py-4">

                    <h2 class="text-sm font-medium text-[#FAFAFA]">
                        Acesso rápido
                    </h2>

                    <p class="mt-1 text-xs leading-5 text-[#737373]">
                        Acesse as principais áreas de gerenciamento.
                    </p>

                </div>

                <div class="grid grid-cols-1 gap-2 p-3 sm:grid-cols-2 lg:grid-cols-1">

                    <a href="<?= e(to('admin.posts')) ?>"
                        class="group flex min-w-0 items-center gap-3 rounded-md border border-[#222222] bg-[#111111] px-3 py-3 transition-colors duration-200 hover:bg-[#171717] focus-visible:outline focus-visible:outline-1 focus-visible:outline-[#3B82F6]">

                        <span class="flex size-8 shrink-0 items-center justify-center rounded-md border border-[#222222] bg-[#0A0A0A] text-[#A1A1A1] transition-colors duration-200 group-hover:text-[#FAFAFA]">

                            <i data-lucide="newspaper" class="size-4"></i>

                        </span>

                        <span class="min-w-0 flex-1">

                            <span class="block text-sm font-medium text-[#FAFAFA]">
                                Notícias
                            </span>

                            <span class="mt-0.5 block text-xs leading-5 text-[#737373]">
                                Publique as novidades do servidor.
                            </span>

                        </span>

                    </a>

                    <a href="<?= e(to('admin.downloads')) ?>"
                        class="group flex min-w-0 items-center gap-3 rounded-md border border-[#222222] bg-[#111111] px-3 py-3 transition-colors duration-200 hover:bg-[#171717] focus-visible:outline focus-visible:outline-1 focus-visible:outline-[#3B82F6]">

                        <span class="flex size-8 shrink-0 items-center justify-center rounded-md border border-[#222222] bg-[#0A0A0A] text-[#A1A1A1] transition-colors duration-200 group-hover:text-[#FAFAFA]">

                            <i data-lucide="download-cloud" class="size-4"></i>

                        </span>

                        <span class="min-w-0 flex-1">

                            <span class="block text-sm font-medium text-[#FAFAFA]">
                                Downloads
                            </span>

                            <span class="mt-0.5 block text-xs leading-5 text-[#737373]">
                                Cliente e patch do jogo.
                            </span>

                        </span>

                    </a>

                    <a href="<?= e(to('rankings')) ?>"
                        class="group flex min-w-0 items-center gap-3 rounded-md border border-[#222222] bg-[#111111] px-3 py-3 transition-colors duration-200 hover:bg-[#171717] focus-visible:outline focus-visible:outline-1 focus-visible:outline-[#3B82F6]">

                        <span class="flex size-8 shrink-0 items-center justify-center rounded-md border border-[#222222] bg-[#0A0A0A] text-[#A1A1A1] transition-colors duration-200 group-hover:text-[#FAFAFA]">

                            <i data-lucide="trophy" class="size-4"></i>

                        </span>

                        <span class="min-w-0 flex-1">

                            <span class="block text-sm font-medium text-[#FAFAFA]">
                                Ranking
                            </span>

                            <span class="mt-0.5 block text-xs leading-5 text-[#737373]">
                                Veja o ranking público do servidor.
                            </span>

                        </span>

                    </a>

                    <a href="<?= e(to('admin.config.website')) ?>"
                        class="group flex min-w-0 items-center gap-3 rounded-md border border-[#222222] bg-[#111111] px-3 py-3 transition-colors duration-200 hover:bg-[#171717] focus-visible:outline focus-visible:outline-1 focus-visible:outline-[#3B82F6]">

                        <span class="flex size-8 shrink-0 items-center justify-center rounded-md border border-[#222222] bg-[#0A0A0A] text-[#A1A1A1] transition-colors duration-200 group-hover:text-[#FAFAFA]">

                            <i data-lucide="settings" class="size-4"></i>

                        </span>

                        <span class="min-w-0 flex-1">

                            <span class="block text-sm font-medium text-[#FAFAFA]">
                                Configurações
                            </span>

                            <span class="mt-0.5 block text-xs leading-5 text-[#737373]">
                                Ajuste as configurações do site.
                            </span>

                        </span>

                    </a>

                </div>

            </section>

            <section class="min-w-0 overflow-hidden rounded-lg border border-[#222222] bg-[#0A0A0A]">

                <div class="border-b border-[#222222] px-5 py-4">

                    <h2 class="text-sm font-medium text-[#FAFAFA]">
                        Operação e segurança
                    </h2>

                    <p class="mt-1 text-xs leading-5 text-[#737373]">
                        Indicadores de contas e personagens.
                    </p>

                </div>

                <div class="divide-y divide-[#222222]">

                    <div class="flex items-center justify-between gap-4 px-5 py-4">

                        <div class="flex min-w-0 items-center gap-3">

                            <span class="flex size-8 shrink-0 items-center justify-center rounded-md border border-[#222222] bg-[#111111] text-[#A1A1A1]">

                                <i data-lucide="crown" class="size-4"></i>

                            </span>

                            <div class="min-w-0">

                                <p class="truncate text-sm font-medium text-[#FAFAFA]">
                                    Guildas
                                </p>

                                <p class="mt-0.5 text-xs text-[#737373]">
                                    Guildas cadastradas
                                </p>

                            </div>

                        </div>

                        <p class="shrink-0 text-xl font-semibold tabular-nums tracking-tight text-[#FAFAFA]">
                            <?= e(number_format((int) $totalGuilds, 0, ',', '.')) ?>
                        </p>

                    </div>

                    <div class="flex items-center justify-between gap-4 px-5 py-4">

                        <div class="flex min-w-0 items-center gap-3">

                            <span class="flex size-8 shrink-0 items-center justify-center rounded-md border border-[#222222] bg-[#111111] text-[#A1A1A1]">

                                <i data-lucide="shield-off" class="size-4"></i>

                            </span>

                            <div class="min-w-0">

                                <p class="truncate text-sm font-medium text-[#FAFAFA]">
                                    Reino Azul
                                </p>

                                <p class="mt-0.5 text-xs text-[#737373]">
                                    Personagens do reino azul
                                </p>

                            </div>

                        </div>

                        <p class="shrink-0 text-xl font-semibold tabular-nums tracking-tight text-[#FAFAFA]">
                            <?= e(number_format((int) $totalAzul, 0, ',', '.')) ?>
                        </p>

                    </div>

                    <div class="flex items-center justify-between gap-4 px-5 py-4">

                        <div class="flex min-w-0 items-center gap-3">

                            <span class="flex size-8 shrink-0 items-center justify-center rounded-md border border-[#222222] bg-[#111111] text-[#A1A1A1]">

                                <i data-lucide="user-minus" class="size-4"></i>

                            </span>

                            <div class="min-w-0">

                                <p class="truncate text-sm font-medium text-[#FAFAFA]">
                                    Reino Vermelho
                                </p>

                                <p class="mt-0.5 text-xs text-[#737373]">
                                    Personagens do reino vermelho
                                </p>

                            </div>

                        </div>

                        <p class="shrink-0 text-xl font-semibold tabular-nums tracking-tight text-[#FAFAFA]">
                            <?= e(number_format((int) $totalVermelho, 0, ',', '.')) ?>
                        </p>

                    </div>

                </div>

            </section>

        </div>

        <p class="border-t border-[#222222] pt-5 text-xs text-[#737373]">
            MUCRM Game Framework
        </p>

    </div>

</div>
