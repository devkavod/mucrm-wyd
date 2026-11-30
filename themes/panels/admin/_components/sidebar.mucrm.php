<aside x-data="{ openSettings: false }" :class="sidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-[#222222] bg-black transition-transform duration-300 ease-in-out">

    <div class="flex h-16 shrink-0 items-center justify-between gap-3 border-b border-[#222222] px-4">

        <div class="flex min-w-0 items-center gap-2.5">

            <div class="flexitems-center justify-center rounded-md border border-[#222222] bg-[#111111]">

                <span class="text-[10px] font-semibold tracking-tight text-[#FAFAFA]">
                    <img src="<?= e(asset('images/logo.png')) ?>" alt="<?= e(config('app.server.name')) ?>" class="grayscale">
                </span>

            </div>
        </div>

        <button type="button" @click="sidebar = false"
            class="flex size-8 shrink-0 items-center justify-center rounded-md text-[#A1A1A1] transition-colors hover:bg-[#171717] hover:text-[#FAFAFA] lg:hidden">

            <i data-lucide="x" class="size-4"></i>

        </button>

    </div>

    <nav class="custom-scrollbar min-h-0 flex-1 space-y-4 overflow-y-auto px-3 py-4">

        <div>

            <p class="mb-2 px-2.5 text-[11px] font-medium uppercase tracking-wider text-[#737373]">
                Principal
            </p>

            <div class="space-y-0.5">

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.dashboard',
                    'label' => 'Dashboard',
                    'icon' => 'layout-dashboard'
                ]) ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.players.online',
                    'label' => 'Jogadores Online',
                    'icon' => 'users'
                ]) ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.posts',
                    'label' => 'Notícias',
                    'icon' => 'newspaper'
                ]) ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.guide',
                    'label' => 'Guia do Jogo',
                    'icon' => 'book-open'
                ]) ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.sliders',
                    'label' => 'Sliders',
                    'icon' => 'image'
                ]) ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.downloads',
                    'label' => 'Downloads',
                    'icon' => 'download-cloud'
                ]) ?>

                <div>

                    <button type="button" @click="openSettings = !openSettings" :aria-expanded="openSettings" :class="openSettings
                            ? 'bg-[#171717] text-[#FAFAFA]'
                            : 'text-[#A1A1A1] hover:bg-[#111111] hover:text-[#FAFAFA]'"
                        class="flex min-h-9 w-full cursor-pointer items-center justify-between gap-3 rounded-md px-2.5 py-2 text-left text-sm font-medium transition-colors">

                        <span class="flex min-w-0 items-center gap-2.5">

                            <i data-lucide="settings" class="size-4 shrink-0"></i>

                            <span>
                                Configurações
                            </span>

                        </span>

                        <i data-lucide="chevron-down" :class="openSettings ? 'rotate-180' : ''"
                            class="size-4 shrink-0 text-[#737373] transition-transform duration-200">
                        </i>

                    </button>

                    <ul x-show="openSettings" x-collapse x-cloak
                        class="ml-4 mt-1 space-y-0.5 overflow-hidden border-l border-[#222222] pl-2">

                        <?= view('panels.admin._components.link', [
                            'route' => 'admin.config.website',
                            'label' => 'Configurações do Site',
                            'icon' => 'globe'
                        ]) ?>

                    </ul>

                </div>

            </div>

        </div>

        <div>

            <p class="mb-2 px-2.5 text-[11px] font-medium uppercase tracking-wider text-[#737373]">
                Aparência
            </p>

            <div class="space-y-0.5">

                <?= view('panels.admin._components.link', [
                    'route' => 'admin.config.themes',
                    'label' => 'Temas',
                    'icon' => 'palette'
                ]) ?>

                <?= view('panels.admin._components.link', [
                    'route' => 'studio',
                    'label' => 'Editor',
                    'icon' => 'code'
                ]) ?>

            </div>

        </div>

    </nav>

    <div class="shrink-0 border-t border-[#222222] p-3">

        <div class="flex items-center gap-2.5 px-1.5 py-1">

            <div class="flex size-8 shrink-0 items-center justify-center rounded-md border border-[#222222] bg-[#111111]">

                <span class="text-[10px] font-semibold text-[#FAFAFA]">
                    ADM
                </span>

            </div>

            <div class="min-w-0 flex-1">

                <p class="truncate text-xs font-medium text-[#FAFAFA]">
                    Administração
                </p>

                <p class="truncate text-xs text-[#737373]">
                    Painel de controle
                </p>

            </div>

            <a href="<?= e(to('admin.logout')) ?>" title="Sair do painel" aria-label="Sair do painel"
                class="flex size-8 shrink-0 items-center justify-center rounded-md text-[#737373] transition-colors hover:bg-[#171717] hover:text-red-400">

                <i data-lucide="log-out" class="size-4"></i>

            </a>

        </div>

    </div>

</aside>
