<?= view('panels.admin._components.title', ['title' => 'Comentários de: ' . $post->title]) ?> <?= view('panels.admin._components.alert-message') ?>

<div x-data="deleteConfirm()" class="relative mt-4">
    <div class="grid grid-cols-4 gap-4">
        <?php $_i = $comments;

if (count($_i ?? []) > 0): foreach ($comments as $comment): ?>
        <div
            class="relative group border-zinc-800 bg-zinc-900 hover:border-zinc-700 hover:shadow-2xl hover:shadow-black/50 duration-300 border  rounded p-4 overflow-hidden">
            <div class="flex justify-between items-start mb-4">
                <div class="flex flex-col">
                    <p class="text-zinc-100 font-semibold text-base leading-none mb-2"><?= e($comment->comment) ?></p>
                </div>

                <div class="flex items-center space-x-2 z-10">
                    <form
                        action="<?= e(to('admin.posts.comments.delete', ['post' => $post->id, 'comment' => $comment->id])) ?>"
                        method="POST"
                        class="m-0">
                        <?= csrf() ?> <?= method('DELETE') ?>
                        <button
                            type="submit"
                            @click="confirm($event)"
                            class="p-2 group/btn relative bg-red-500/10 text-red-500 hover:bg-red-500 hover:text-white rounded transition cursor-pointer">
                            <i data-lucide="trash-2" class="size-4"></i>
                            <?= view('panels.admin._components.btn-tooltip', ['label' => 'Deletar', 'variant' => 'danger']) ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach;
else: ?>
        <div class="col-span-4 text-center py-12 border border-dashed border-zinc-800  rounded">
            <p class="text-[#A1A1A1] font-medium">Nenhum comentário encontrado.</p>
        </div>
        <?php endif; ?>
    </div>

    <div x-show="open" class="fixed inset-0 z-[999] overflow-y-auto" style="display: none">
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-black/60 backdrop-blur-sm"></div>

        <div class="flex items-center justify-center min-h-screen p-4">
            <div
                x-show="open"
                x-transition.scale
                @click.away="open = false"
                class="bg-zinc-900 border border-zinc-800 w-full max-w-sm rounded-lg p-4 shadow-2xl relative">
                <div class="flex flex-col items-center text-center">
                    <div class="size-12 rounded-full bg-red-500/10 text-red-500 flex items-center justify-center mb-4">
                        <i data-lucide="trash-2" class="size-6"></i>
                    </div>

                    <h3 class="text-zinc-100 text-lg font-semibold uppercase">remover comentário</h3>
                    <p class="text-[#737373] text-sm mt-2">deseja realmente apagar este comentário?</p>
                </div>

                <div class="grid grid-cols-2 gap-3 mt-5">
                    <button
                        @click="open = false"
                        class="px-4 py-2.5  rounded bg-zinc-800 text-zinc-300 text-sm font-semibold hover:bg-zinc-700 transition-all">
                        Cancelar
                    </button>
                    <button
                        @click="formToSubmit.submit()"
                        class="px-4 py-2.5  rounded bg-red-600 text-white text-sm font-semibold hover:bg-red-500 transition-all">
                        Confirmar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <?= $comments->links() ?>
</div>
