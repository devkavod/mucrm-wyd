<?= view('panels.admin._components.title', ['title' => 'Downloads']) ?>

<div class="flex justify-end pt-4">
    <?= view('panels.admin._components.button-action', ['route' => 'admin.downloads.create', 'label' => 'Adicionar Novo', 'icon' => 'plus']) ?>
</div>

<?= view('panels.admin._components.alert-message') ?>

<div x-data="deleteConfirm()" class="relative mt-4">
    <section class="admin-list">
        <?php if (count($downloads ?? []) > 0): ?>
            <div class="admin-list-head hidden grid-cols-[1.4fr_0.7fr_0.7fr_0.7fr_1fr_auto] gap-3 px-3 py-2 lg:grid">
                <div>Nome</div>
                <div>Versão</div>
                <div>Tamanho</div>
                <div>Status</div>
                <div>Link</div>
                <div class="text-right">Ações</div>
            </div>

            <?php foreach ($downloads as $download): ?>
                <div class="admin-list-row lg:grid lg:grid-cols-[1.4fr_0.7fr_0.7fr_0.7fr_1fr_auto] lg:items-center lg:gap-3 lg:px-3 lg:py-2.5">
                    <div class="admin-list-span min-w-0 lg:col-span-1">
                        <span class="admin-list-label">Nome</span>
                        <p class="truncate font-medium text-[#FAFAFA]"><?= e($download->name) ?></p>
                        <p class="truncate text-xs text-[#737373]"><?= e($download->description) ?></p>
                        <p class="mt-0.5 text-xs lg:hidden <?= $download->active ? 'text-emerald-400' : 'text-[#737373]' ?>">
                            <?= $download->active ? 'Ativo' : 'Inativo' ?>
                        </p>
                    </div>

                    <div class="min-w-0">
                        <span class="admin-list-label">Versão</span>
                        <p class="text-[#A1A1A1]"><?= e($download->version) ?></p>
                    </div>

                    <div class="min-w-0">
                        <span class="admin-list-label">Tamanho</span>
                        <p class="text-[#A1A1A1]"><?= e($download->size) ?></p>
                    </div>

                    <div class="hidden lg:block">
                        <form action="<?= e(to('admin.downloads.toggle_active', ['download' => $download->id])) ?>" method="POST" class="m-0">
                            <?= csrf() ?> <?= method('PUT') ?>
                            <button type="submit" class="text-xs <?= $download->active ? 'text-emerald-400' : 'text-[#737373]' ?>">
                                <?= $download->active ? 'Ativo' : 'Inativo' ?>
                            </button>
                        </form>
                    </div>

                    <div class="admin-list-span min-w-0 lg:col-span-1">
                        <span class="admin-list-label">Link</span>
                        <p class="truncate text-[#737373]"><?= e($download->url) ?></p>
                    </div>

                    <div class="admin-list-span flex items-center gap-1.5 border-t border-[#222222] pt-2 lg:justify-end lg:border-0 lg:pt-0">
                        <form action="<?= e(to('admin.downloads.toggle_active', ['download' => $download->id])) ?>" method="POST" class="m-0 lg:hidden">
                            <?= csrf() ?> <?= method('PUT') ?>
                            <button type="submit" class="h-7 rounded-md border border-[#222222] px-2.5 text-xs text-[#A1A1A1]">
                                <?= $download->active ? 'Desativar' : 'Ativar' ?>
                            </button>
                        </form>
                        <a href="<?= e(to('admin.downloads.edit', ['download' => $download->id])) ?>"
                            class="inline-flex size-7 items-center justify-center rounded-md border border-[#222222] text-[#A1A1A1] transition-colors hover:bg-[#171717] hover:text-[#FAFAFA]">
                            <i data-lucide="pencil" class="size-3.5"></i>
                        </a>
                        <form action="<?= e(to('admin.downloads.delete', ['download' => $download->id])) ?>" method="POST" class="m-0">
                            <?= csrf() ?> <?= method('DELETE') ?>
                            <button type="submit" @click="confirm($event)"
                                class="inline-flex size-7 items-center justify-center rounded-md border border-[#222222] text-[#A1A1A1] transition-colors hover:border-red-900/50 hover:text-red-400">
                                <i data-lucide="trash-2" class="size-3.5"></i>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="rounded-lg border border-[#222222] px-3 py-10 text-center text-sm text-[#737373]">Nenhum arquivo para download encontrado.</p>
        <?php endif; ?>
    </section>

    <div x-show="open" class="fixed inset-0 z-[999] overflow-y-auto" style="display: none">
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-zinc-900/40 backdrop-blur-sm"></div>
        <div class="flex min-h-screen items-center justify-center p-4">
            <div x-show="open" x-transition.scale @click.away="open = false"
                class="relative w-full max-w-sm rounded-lg border border-[#222222] bg-[#0A0A0A] p-6">
                <div class="flex flex-col items-center text-center">
                    <div class="mb-4 flex size-12 items-center justify-center rounded-lg border border-red-900/40 bg-red-950/40 text-red-500">
                        <i data-lucide="trash-2" class="size-6"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-[#FAFAFA]">Remover Download</h3>
                    <p class="mt-2 text-sm text-[#A1A1A1]">Esta ação não pode ser desfeita. Deseja realmente apagar este arquivo?</p>
                </div>
                <div class="mt-5 grid grid-cols-2 gap-2">
                    <button @click="open = false" class="h-9 rounded-md bg-[#111111] text-sm font-medium text-[#A1A1A1] transition-colors hover:bg-[#171717]">Cancelar</button>
                    <button @click="formToSubmit.submit()" class="h-9 rounded-md bg-red-600 text-sm font-medium text-white transition-colors hover:bg-red-700">Confirmar</button>
                </div>
            </div>
        </div>
    </div>
</div>
