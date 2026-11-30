
<div class="min-w-0 border border-[#4A1418] bg-[#1A0709] p-4 text-[#E2CFC8]">

    <?= view('_components.web.title', ['title' => 'Downloads']) ?>

    <div class="mt-5 space-y-8">

        <section>

            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#A8877F]">
                    Cliente do jogo
                </h2>

                <span class="text-xs text-[#868686]">
                    Arquivos disponíveis
                </span>

            </div>

            <?php if (count($downloads ?? []) > 0): ?>

                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 xl:grid-cols-3">

                    <?php foreach ($downloads as $download): ?>

                        <div class="group flex min-w-0 flex-col justify-between border border-[#4A1418] bg-[#1F080B] p-3 transition-colors duration-200 hover:border-[#FF4B57] hover:bg-[#260A0E]">

                            <div class="min-w-0">

                                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">

                                    <span class="text-xs font-bold uppercase text-[#FF4B57]">
                                        Download
                                    </span>

                                    <span class="border border-[#4A1418] bg-[#2A0C10] px-2 py-1 text-xs font-medium text-[#C2A9A1]">
                                        <?= e($download->size) ?> MB
                                    </span>

                                </div>

                                <h3 class="break-words text-sm font-bold text-[#F3E3DC]"
                                    title="<?= e($download->name) ?>">
                                    <?= e($download->name) ?>
                                </h3>

                                <p class="mt-3 line-clamp-4 min-h-20 text-xs leading-5 text-[#A8877F]">
                                    <?= e($download->description) ?>
                                </p>

                            </div>

                            <div class="mt-5 border-t border-[#3E1115] pt-3">

                                <a href="<?= e($download->url) ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex min-h-10 w-full items-center justify-center bg-[#B0202C] px-3 py-2.5 text-xs font-bold uppercase tracking-wide text-[#FFF1EC] transition-colors duration-200 hover:bg-[#D4303C]">

                                    Baixar agora

                                </a>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="border border-[#4A1418] bg-[#1A0709] px-5 py-10 text-center">

                    <p class="text-sm font-semibold text-[#F3E3DC]">
                        Nenhum download disponível
                    </p>

                    <p class="mt-2 text-xs leading-5 text-[#A8877F]">
                        Os arquivos do servidor aparecerão aqui quando estiverem disponíveis.
                    </p>

                </div>

            <?php endif; ?>

        </section>

        <section class="border-t border-[#4A1418] pt-6">

            <div class="mb-4">

                <?= view('_components.web.sub_title', ['title' => 'Requisitos de Sistema']) ?>

                <p class="text-xs leading-5 text-[#A8877F]">
                    Confira as configurações mínimas e recomendadas para executar o jogo.
                </p>

            </div>

            <div class="min-w-0 overflow-x-auto border border-[#4A1418] bg-[#1A0709]">

                <table class="w-full min-w-[440px] border-collapse text-left">

                    <thead class="bg-[#22090C]">

                        <tr>

                            <th class="border-b border-[#4A1418] px-3 py-3 text-xs font-semibold uppercase tracking-wide text-[#FF4B57]">
                                Componente
                            </th>

                            <th class="border-b border-[#4A1418] px-3 py-3 text-xs font-semibold uppercase tracking-wide text-[#A8877F]">
                                Mínimo
                            </th>

                            <th class="border-b border-[#4A1418] px-3 py-3 text-xs font-semibold uppercase tracking-wide text-[#A8877F]">
                                Recomendado
                            </th>

                        </tr>

                    </thead>

                    <tbody class="text-xs">

                        <tr class="transition-colors hover:bg-[#1A0709]">

                            <td class="border-b border-[#3A1014] px-3 py-3 font-semibold text-[#F3E3DC]">
                                Processador
                            </td>

                            <td class="border-b border-[#3A1014] px-3 py-3 text-[#A8877F]">
                                Intel Celeron 1.4 GHz
                            </td>

                            <td class="border-b border-[#3A1014] px-3 py-3 font-medium text-[#D6C0B8]">
                                Intel i3 2.0 GHz+
                            </td>

                        </tr>

                        <tr class="transition-colors hover:bg-[#1A0709]">

                            <td class="border-b border-[#3A1014] px-3 py-3 font-semibold text-[#F3E3DC]">
                                Memória RAM
                            </td>

                            <td class="border-b border-[#3A1014] px-3 py-3 text-[#A8877F]">
                                2 GB
                            </td>

                            <td class="border-b border-[#3A1014] px-3 py-3 font-medium text-[#D6C0B8]">
                                4 GB+
                            </td>

                        </tr>

                        <tr class="transition-colors hover:bg-[#1A0709]">

                            <td class="border-b border-[#3A1014] px-3 py-3 font-semibold text-[#F3E3DC]">
                                Sistema
                            </td>

                            <td class="border-b border-[#3A1014] px-3 py-3 text-[#A8877F]">
                                Windows 7
                            </td>

                            <td class="border-b border-[#3A1014] px-3 py-3 font-medium text-[#D6C0B8]">
                                Windows 10 / 11
                            </td>

                        </tr>

                        <tr class="transition-colors hover:bg-[#1A0709]">

                            <td class="px-3 py-3 font-semibold text-[#F3E3DC]">
                                Placa de vídeo
                            </td>

                            <td class="px-3 py-3 text-[#A8877F]">
                                1 GB VRAM
                            </td>

                            <td class="px-3 py-3 font-medium text-[#D6C0B8]">
                                4 GB+ VRAM
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

        <section class="border-t border-[#4A1418] pt-6">

            <div class="mb-4">

                <?= view('_components.web.sub_title', ['title' => 'Drivers de Vídeo']) ?>

                <p class="text-xs leading-5 text-[#A8877F]">
                    Identifique o fabricante da sua placa de vídeo para obter os drivers compatíveis.
                </p>

            </div>

            <?php
            $drivers = [
                ['name' => 'AMD / ATI', 'image' => 'ati.gif'],
                ['name' => 'Intel', 'image' => 'intel.gif'],
                ['name' => 'Matrox', 'image' => 'matrox.gif'],
                ['name' => 'NVIDIA', 'image' => 'nvidia.gif'],
                ['name' => 'SiS', 'image' => 'sis.gif'],
            ];
            ?>

            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 xl:grid-cols-5">

                <?php foreach ($drivers as $driver): ?>

                    <div class="group flex min-h-28 min-w-0 flex-col items-center justify-center gap-3 border border-[#4A1418] bg-[#1F080B] p-3 text-center transition-colors duration-200 hover:border-[#FF4B57] hover:bg-[#260A0E]">

                        <div class="flex h-12 w-full items-center justify-center">

                            <img src="<?= e(src('images/drivers/' . $driver['image'])) ?>"
                                alt="<?= e($driver['name']) ?>"
                                loading="lazy"
                                class="max-h-10 max-w-full object-contain opacity-80 transition-opacity duration-200 group-hover:opacity-100" />

                        </div>

                        <span class="text-xs font-bold uppercase tracking-wide text-[#C2A9A1] transition-colors group-hover:text-[#FF4B57]">
                            <?= e($driver['name']) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>

    </div>

</div>
