<?= view('panels.admin._components.title', ['title' => 'Configurações do Gate']) ?>

<div class="p-4 space-y-4" x-data="{ open: false, targetIndex: null }">
    <?= view('panels.admin._components.alert-message') ?>

    <a href="<?= e(to('gates.index')) ?>" target="_blank" class="inline-flex items-center gap-2 px-3 py-2 rounded bg-zinc-950 hover:bg-zinc-700 text-white text-sm">
        <i data-lucide="eye" class="size-4"></i>
        Visualizar Links do Gate.</a>

    <form action="<?= e(to('admin.config.gate.store')) ?>" method="POST" class="space-y-4">
        <?= csrf() ?>

        <div class="bg-[#0A0A0A]  rounded border border-[#222222] p-4 shadow-sm ">
            <div class="mb-6">
                <h3 class="text-sm font-bold text-[#FAFAFA]">Adicionar Novo Link no Gate</h3>
                <p class="text-xs text-[#A1A1A1]">Insira as informações do botão que aparecerá no domínio do cliente.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-[#111111]/50 p-4  rounded border border-[#222222]">
                <?= view('panels.admin._components.input', ['label' => 'Título do Botão', 'model' => 'title', 'value' => '', 'placeholder' => 'Ex: Baixar Client Sem Som']) ?>
                <?= view('panels.admin._components.input', ['label' => 'Subtítulo / Descrição', 'model' => 'description', 'value' => '', 'placeholder' => 'Ex: Download direto via Mediafire']) ?>
                <?= view('panels.admin._components.select', [
                    'label'   => 'Ícone do Botão',
                    'model'   => 'icon',
                    'value'   => '',
                    'options' => [
                        'discord'   => 'Discord',
                        'whatsapp'  => 'WhatsApp',
                        'instagram' => 'Instagram',
                        'youtube'   => 'YouTube',
                        'tiktok'    => 'TikTok',
                        'facebook'  => 'Facebook',
                        'telegram'  => 'Telegram',
                        'download'  => 'Download do Jogo',
                        'gamepad'   => 'Criar Conta / Cadastro',
                        'shopping'  => 'WebShop / Loja',
                        'link'      => 'Link Genérico (Site / Outros)',
                    ],
                    'placeholder' => 'Selecione um ícone...',
                ]) ?>
                <?= view('panels.admin._components.input', ['label' => 'URL de Destino', 'model' => 'link', 'value' => '', 'placeholder' => 'https://...']) ?>
            </div>
            
            <div class="pt-4 border-t border-[#222222] flex justify-end mt-4">
                <button type="submit" class="px-4 py-2 bg-zinc-900 text-white text-xs font-bold rounded hover:bg-zinc-800 transition-colors">
                    + Adicionar na Lista
                </button>
            </div>
        </div>
    </form>

    <form action="<?= e(to('admin.config.gate.update')) ?>" method="POST" class="space-y-4">
        <?= csrf() ?>

        <div class="bg-[#0A0A0A]  rounded border border-[#222222] p-4 shadow-sm">
            <div class="mb-4">
                <h3 class="text-sm font-bold text-[#FAFAFA]">Gerenciar Links do Gate</h3>
                <p class="text-xs text-[#A1A1A1]">Arraste as linhas para ordenar e clique em salvar no final.</p>
            </div>

            <section class="admin-list overflow-hidden rounded-lg border border-[#222222]">
                <div class="admin-list-head hidden grid-cols-[auto_0.8fr_1.2fr_1.2fr_auto] gap-3 px-3 py-2 lg:grid">
                    <div class="w-8"></div>
                    <div>Ícone</div>
                    <div>Título / Descrição</div>
                    <div>Link</div>
                    <div class="text-right">Ações</div>
                </div>

                <div id="sortable-list">
                    <?php if (count($gates ?? []) > 0): foreach ($gates as $index => $gate): ?>
                        <div class="admin-list-row grid cursor-move gap-3 px-3 py-2.5 lg:grid-cols-[auto_0.8fr_1.2fr_1.2fr_auto] lg:items-center">
                            <div class="handle select-none text-[#737373]">
                                <i data-lucide="menu" class="size-4"></i>
                            </div>

                            <input type="hidden" name="gates[<?= e($index) ?>][icon]" value="<?= e($gate['icon']) ?>">
                            <input type="hidden" name="gates[<?= e($index) ?>][title]" value="<?= e($gate['title']) ?>">
                            <input type="hidden" name="gates[<?= e($index) ?>][description]" value="<?= e($gate['description']) ?>">
                            <input type="hidden" name="gates[<?= e($index) ?>][link]" value="<?= e($gate['link']) ?>">

                            <div class="min-w-0">
                                <span class="admin-list-label">Ícone</span>
                                <div class="flex items-center gap-2 text-sm text-[#A1A1A1]">
                                    <img src="<?= e(src('images/redes/' . $gate['icon'] . '.svg')) ?>" alt="<?= e($gate['icon']) ?>" class="size-4">
                                    <span class="capitalize"><?= e($gate['icon']) ?></span>
                                </div>
                            </div>

                            <div class="min-w-0">
                                <span class="admin-list-label">Título / Descrição</span>
                                <p class="truncate font-medium text-[#FAFAFA]"><?= e($gate['title']) ?></p>
                                <p class="truncate text-xs text-[#737373]"><?= e($gate['description']) ?></p>
                            </div>

                            <div class="min-w-0">
                                <span class="admin-list-label">Link</span>
                                <a href="<?= e($gate['link']) ?>" target="_blank" class="block truncate text-sm text-[#3B82F6] hover:text-[#93C5FD]"><?= e($gate['link']) ?></a>
                            </div>

                            <div class="flex items-center lg:justify-end">
                                <button
                                    type="button"
                                    @click="targetIndex = '<?= e($index) ?>'; open = true"
                                    class="inline-flex size-7 items-center justify-center rounded-md border border-[#222222] text-[#A1A1A1] transition-colors hover:border-red-900/50 hover:text-red-400">
                                    <i data-lucide="trash-2" class="size-3.5"></i>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; else: ?>
                        <p class="px-3 py-10 text-center text-sm text-[#737373]">
                            Nenhum link cadastrado ainda no Gate.
                        </p>
                    <?php endif; ?>
                </div>
            </section>

            <div class="pt-6 border-t border-[#222222] flex justify-end mt-6">
                <?= view('panels.admin._components.button-submit', ['title' => 'Salvar Ordem']) ?>
            </div>
        </div>
    </form>

    <div x-show="open" class="fixed inset-0 z-[9999] overflow-y-auto" style="display: none" x-transition.opacity>
        <div class="fixed inset-0 bg-zinc-900/40 backdrop-blur-sm"></div>

        <div class="flex items-center justify-center min-h-screen p-4">
            <form 
                method="POST"
                @submit="$el.action = '<?= e(to('admin.config.gate.delete', ['id' => ''])) ?>/' + targetIndex"
                class="bg-[#0A0A0A] border border-[#222222] w-full max-w-sm  rounded p-8 shadow-2xl relative z-50"
                x-show="open"
                x-transition.scale
                @click.away="open = false">
                <?= csrf() ?>
                <?= method('DELETE') ?>

                <div class="flex flex-col items-center text-center">
                    <div class="size-14 rounded-lg bg-red-950/40 text-red-500 flex items-center justify-center mb-5 shadow-sm border border-red-900/40">
                        <i data-lucide="trash-2" class="size-7"></i>
                    </div>

                    <h3 class="text-[#FAFAFA] text-xl font-bold uppercase tracking-tight">Remover Link?</h3>
                    <p class="text-[#A1A1A1] text-sm mt-2">
                        Tem certeza que deseja remover este link do seu Gate? Esta ação não pode ser desfeita.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 mt-5">
                    <button
                        type="button"
                        @click="open = false; targetIndex = null"
                        class="px-4 py-3 rounded-lg bg-[#111111] text-[#A1A1A1] text-sm font-bold hover:bg-[#333333] transition-all">
                        Cancelar
                    </button>
                    
                    <button
                        type="submit"
                        class="px-4 py-3 rounded-lg bg-red-600 text-white text-sm font-bold hover:bg-red-700 shadow-lg shadow-red-200 transition-all">
                        Confirmar Exclusão
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>