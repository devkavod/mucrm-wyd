<?= view('panels.admin._components.title', ['title' => 'Sliders e Modals']) ?>

<div class="flex justify-end items-center gap-3 py-4" x-data="{ openSettings: false }">
    <button 
        @click="openSettings = true"
        class="flex items-center gap-2 px-4 py-2.5 bg-[#111111] border border-[#222222] text-[#A1A1A1] hover:text-[#FAFAFA] hover:bg-[#333333]/70 duration-200  rounded text-sm font-bold shadow-sm">
        <i data-lucide="settings" class="size-4"></i>
        Configurar Tamanhos e Qualidades
    </button>

    <?= view('panels.admin._components.button-action', ['route' => 'admin.sliders.create', 'label' => 'adicionar', 'icon' => 'plus']) ?>

    <div
        x-show="openSettings"
        class="fixed inset-0 z-[999] overflow-y-auto"
        style="display: none"
        x-on:keydown.escape.window="openSettings = false">
        <div x-show="openSettings" x-transition.opacity class="fixed inset-0 bg-zinc-900/40 backdrop-blur-sm"></div>

        <div class="flex items-center justify-center min-h-screen p-4">
            <div
                x-show="openSettings"
                x-transition.scale
                @click.away="openSettings = false"
                class="bg-[#0A0A0A] border border-[#222222] w-full max-w-lg  rounded p-4 shadow-2xl relative text-left">
                <div class="flex items-center justify-between border-b border-[#222222] pb-4 mb-5">
                    <h3 class="text-[#FAFAFA] text-lg font-bold flex items-center gap-2">
                        <i data-lucide="sliders-horizontal" class="size-5 text-[#A1A1A1]"></i>
                        Configuração
                    </h3>
                    <button @click="openSettings = false" class="text-[#737373] hover:text-[#A1A1A1]">
                        <i data-lucide="x" class="size-5"></i>
                    </button>
                </div>

                <form action="<?= e(to('admin.sliders.update_config')) ?>" method="POST" class="space-y-4 m-0">
                    <?= csrf() ?>
                    <?= method('PUT') ?>

                    <div>
                        <span class="text-xs font-bold text-[#737373] uppercase tracking-wider block mb-3">Slider Configuracao</span>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs text-[#A1A1A1] font-semibold block mb-1.5">Width (px)</label>
                                <input type="number" name="slider_width" value="<?= e(config('system.images.slider.width', 1280)) ?>" required
                                    class="w-full bg-[#111111] border border-[#222222]  rounded px-3 py-2 text-sm focus:outline-none focus:border-[#3B82F6]">
                            </div>
                            <div>
                                <label class="text-xs text-[#A1A1A1] font-semibold block mb-1.5">Height (px)</label>
                                <input type="number" name="slider_height" value="<?= e(config('system.images.slider.height', 720)) ?>" required
                                    class="w-full bg-[#111111] border border-[#222222]  rounded px-3 py-2 text-sm focus:outline-none focus:border-[#3B82F6]">
                            </div>
                        </div>
                    </div>

                    <hr class="border-[#222222]">

                    <div>
                        <span class="text-xs font-bold text-[#737373] uppercase tracking-wider block mb-3">Modal Configuracao</span>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs text-[#A1A1A1] font-semibold block mb-1.5">Modal Width (px)</label>
                                <input type="number" name="modal_width" value="<?= e(config('system.images.modal.width', 800)) ?>" required
                                    class="w-full bg-[#111111] border border-[#222222]  rounded px-3 py-2 text-sm focus:outline-none focus:border-[#3B82F6]">
                            </div>
                            <div>
                                <label class="text-xs text-[#A1A1A1] font-semibold block mb-1.5">Modal Height (px)</label>
                                <input type="number" name="modal_height" value="<?= e(config('system.images.modal.height', 800)) ?>" required
                                    class="w-full bg-[#111111] border border-[#222222]  rounded px-3 py-2 text-sm focus:outline-none focus:border-[#3B82F6]">
                            </div>
                        </div>
                    </div>

                    <hr class="border-[#222222]">

                    <div>
                        <label class="text-xs text-[#A1A1A1] font-semibold block mb-1.5">WebP Quality (0 to 100)</label>
                        <input type="number" name="image_quality" min="10" max="100" value="<?= e(config('system.images.quality', 80)) ?>" required
                            class="w-40 bg-[#111111] border border-[#222222]  rounded px-3 py-2 text-sm focus:outline-none focus:border-[#3B82F6]">
                        <p class="text-[11px] text-[#737373] mt-1">Recomendado: 80 (Resolução e qualidade perfeitas)</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 mt-5 pt-4 border-t border-[#222222]">
                        <button
                            type="button"
                            @click="openSettings = false"
                            class="px-4 py-3 rounded-lg bg-[#111111] text-[#A1A1A1] text-sm font-bold hover:bg-[#333333] transition-all text-center">
                            Cancelar
                        </button>
                        <button
                            type="submit"
                            class="px-4 py-3 rounded-lg bg-zinc-900 text-white text-sm font-bold hover:bg-zinc-800 shadow-lg shadow-zinc-200 transition-all text-center">
                            Salvar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= view('panels.admin._components.alert-message') ?>

<div x-data="deleteConfirm()" class="relative mt-6">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
        <?php $_i = $sliders;

if (count($_i ?? []) > 0): foreach ($sliders as $slider): ?>
        <div
            class="relative border-[#222222] bg-[#0A0A0A] hover:border-[#333333] hover:shadow-none hover:shadow-none duration-300 border rounded-lg p-4 flex flex-col justify-between">
            <div class="flex flex-col space-y-4">
                <div class="flex items-center justify-end space-x-1.5">
                    <a
                        href="<?= e(to('admin.sliders.edit', ['slider' => $slider->id])) ?>"
                        class="p-2 group/btn relative bg-[#111111] text-[#A1A1A1] hover:bg-[#FAFAFA] hover:text-[#000000] rounded transition-all border border-[#222222]">
                        <i data-lucide="pencil" class="size-3.5"></i>
                        <span
                            class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block bg-zinc-900 text-[10px] text-white px-2 py-1 rounded shadow-none whitespace-nowrap z-50">Editar</span>
                    </a>

                    <form
                        action="<?= e(to('admin.sliders.delete', ['slider' => $slider->id])) ?>"
                        method="POST"
                        class="m-0">
                        <?= csrf() ?> <?= method('DELETE') ?>
                        <button
                            type="submit"
                            @click="confirm($event)"
                            class="p-2 group/btn relative bg-red-950/40 text-red-500 hover:bg-red-500 hover:text-white rounded transition-all border border-red-900/40 cursor-pointer">
                            <i data-lucide="trash-2" class="size-3.5"></i>
                            <span
                                class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block bg-red-600 text-[10px] text-white px-2 py-1 rounded shadow-none whitespace-nowrap z-50">Deletar</span>
                        </button>
                    </form>
                </div>

                <div class="relative w-full aspect-video bg-[#111111]  rounded overflow-hidden border border-[#222222]">
                    <img
                        src="<?= e(src('platform/sliders/' . $slider->image)) ?>"
                        alt="<?= e($slider->description) ?>"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                    />

                    <?php if ($slider->type === 'modal'): ?>
                    <div
                        class="absolute top-2 left-2 bg-zinc-900/90 text-white text-[9px] uppercase tracking-widest font-bold px-2 py-1 rounded backdrop-blur-md">
                        modal
                    </div>
                    <?php endif; ?>
                </div>

                <div class="flex flex-col space-y-3 px-1">
                    <div class="flex items-start justify-between gap-2">
                        <h3 class="text-sm text-[#FAFAFA] font-bold leading-tight truncate">
                            <?= e($slider->description) ?>
                        </h3>

                        <form
                            action="<?= e(to('admin.sliders.toggle_active', ['slider' => $slider->id])) ?>"
                            method="POST"
                            class="m-0 flex-shrink-0">
                            <?= csrf() ?> <?= method('PUT') ?>
                            <button
                                type="submit"
                                class="relative inline-flex h-5 w-9 items-center rounded-full transition-colors focus:outline-none <?= e($slider->active ? 'bg-emerald-500' : 'bg-[#333333]') ?>">
                                <span
                                    class="inline-block h-3 w-3 transform rounded-full bg-[#0A0A0A] transition-transform <?= e($slider->active ? 'translate-x-5' : 'translate-x-1') ?>"></span>
                            </button>
                        </form>
                    </div>

                    <div class="flex flex-col gap-1.5 border-t border-[#222222] pt-3">
                        <div class="flex items-center gap-2">
                            <?php if ($slider->active): ?>
                            <span class="text-[10px] uppercase font-bold text-emerald-400 tracking-tighter">ativo</span>
                            <?php else: ?>
                            <span class="text-[10px] uppercase font-bold text-[#737373] tracking-tighter">inativo</span>
                            <?php endif; ?>
                        </div>
                        <p
                            class="text-[10px] text-[#737373] truncate bg-[#111111] px-2 py-1  rounded border border-[#222222]">
                            <?= e($slider->url ?? 'sem link configurado') ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach;
else: ?>
        <div class="col-span-full text-center py-10 border-2 border-dashed border-[#222222]  rounded bg-[#111111]/50">
            <i data-lucide="image" class="size-10 text-zinc-300 mx-auto mb-4"></i>
            <p class="text-[#737373] font-medium italic">Nenhum slider ou modal encontrado.</p>
        </div>
        <?php endif; ?>
    </div>

    <div
        x-show="open"
        class="fixed inset-0 z-[999] overflow-y-auto"
        style="display: none"
        x-on:keydown.escape.window="open = false">
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-zinc-900/40 backdrop-blur-sm"></div>

        <div class="flex items-center justify-center min-h-screen p-4">
            <div
                x-show="open"
                x-transition.scale
                @click.away="open = false"
                class="bg-[#0A0A0A] border border-[#222222] w-full max-w-sm  rounded p-8 shadow-2xl relative text-center">
                <div
                    class="size-14 rounded-lg bg-red-950/40 text-red-500 flex items-center justify-center mb-5 mx-auto border border-red-900/40">
                    <i data-lucide="alert-triangle" class="size-7"></i>
                </div>

                <h3 class="text-[#FAFAFA] text-xl font-bold uppercase tracking-tight">Remover Slider</h3>
                <p class="text-[#A1A1A1] text-sm mt-3">
                    Você está prestes a excluir este slider permanentemente. Deseja continuar?
                </p>

                <div class="grid grid-cols-2 gap-3 mt-5">
                    <button
                        @click="open = false"
                        class="px-4 py-3 rounded-lg bg-[#111111] text-[#A1A1A1] text-sm font-bold hover:bg-[#333333] transition-all">
                        Cancelar
                    </button>
                    <button
                        @click="formToSubmit.submit()"
                        class="px-4 py-3 rounded-lg bg-red-600 text-white text-sm font-bold hover:bg-red-700 shadow-lg shadow-red-200 transition-all">
                        Confirmar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>