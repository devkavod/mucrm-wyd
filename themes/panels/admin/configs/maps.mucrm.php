<?= view('panels.admin._components.title', ['title' => 'Configurações de Mapas']) ?>

<div class="p-4 space-y-4">
    <?= view('panels.admin._components.alert-message') ?>

    <div class="bg-[#0A0A0A]  rounded border border-[#222222] p-4 shadow-sm">
        <div class="mb-6">
            <h3 class="text-sm font-bold text-[#FAFAFA]">Gerenciamento de Mapas</h3>
            <p class="text-xs text-[#A1A1A1]">Ajuste o nome dos mapas visuais, status de ativação e as coordenadas padrões de nascimento (born).</p>
        </div>

        <form action="<?= e(to('admin.config.maps.update')) ?>" method="POST" class="space-y-4">
            <?= csrf() ?>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
                <?php foreach (config('map') as $id => $mapData): ?>
                    <?php
                    $coords = explode('x', $mapData['born']);
                    $coordX = $coords[0] ?? '0';
                    $coordY = $coords[1] ?? '0';
                    ?>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between p-4 bg-[#111111]/50  rounded border border-[#222222] gap-4 transition-all hover:border-[#333333]">

                        <div class="flex items-center gap-3 flex-1">
                            <span class="w-9 h-9 rounded bg-zinc-900 text-white flex items-center justify-center text-xs font-bold border border-[#FAFAFA] shrink-0 shadow-sm" title="ID do Mapa">
                                <?= e($id) ?>
                            </span>

                            <div class="grid grid-cols-3 gap-2 flex-1">
                                <div class="col-span-2">
                                    <input type="text"
                                        name="maps[<?= e($id) ?>][name]"
                                        value="<?= e($mapData['name']) ?>"
                                        class="w-full bg-[#0A0A0A] border border-[#222222] text-[#FAFAFA] text-xs  rounded px-2.5 py-1.5 font-medium outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all"
                                        placeholder="Nome do Mapa" />
                                </div>

                                <div class="flex items-center gap-1">
                                    <input type="text"
                                        name="maps[<?= e($id) ?>][born_x]"
                                        value="<?= e($coordX) ?>"
                                        class="w-full bg-[#0A0A0A] border border-[#222222] text-[#A1A1A1] text-xs  rounded py-1.5 text-center outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all"
                                        placeholder="X" title="Coordenada X" />
                                    <span class="text-[#737373] text-xs font-bold">x</span>
                                    <input type="text"
                                        name="maps[<?= e($id) ?>][born_y]"
                                        value="<?= e($coordY) ?>"
                                        class="w-full bg-[#0A0A0A] border border-[#222222] text-[#A1A1A1] text-xs  rounded py-1.5 text-center outline-none focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all"
                                        placeholder="Y" title="Coordenada Y" />
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2 shrink-0 sm:border-l sm:border-[#222222] sm:pl-4">
                            <label class="relative inline-flex items-center cursor-pointer select-none">
                                <input type="hidden" name="maps[<?= e($id) ?>][active]" value="false">
                                <input type="checkbox"
                                    name="maps[<?= e($id) ?>][active]"
                                    value="true"
                                    <?= e($mapData['active'] ? 'checked' : '') ?>
                                    class="sr-only peer">
                                <div class="w-9 h-5 bg-[#333333] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-[#FAFAFA] after:border-[#333333] after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-500"></div>
                                <span class="ml-2 text-[#A1A1A1] text-xs font-semibold uppercase tracking-wider w-12 peer-checked:text-[#FAFAFA]">
                                    <?= e($mapData['active'] ? 'Ativo' : 'Inativo') ?>
                                </span>
                            </label>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>

            <div class="pt-4 border-t border-[#222222] flex justify-end">
                <?= view('panels.admin._components.button-submit', ['title' => 'Salvar Configurações de Mapas']) ?>
            </div>
        </form>
    </div>
</div>