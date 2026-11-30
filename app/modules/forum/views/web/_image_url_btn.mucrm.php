<button type="button" class="forum-btn-ghost !min-h-8 !px-2.5 !text-[11px]"
    @click.prevent.stop="openImageModal()">
    <i data-lucide="images" class="size-3.5"></i> URL da imagem
</button>

<template x-teleport="body">
    <div class="forum-img-modal"
        x-show="imgModal"
        x-cloak
        style="display: none;"
        @keydown.escape.window="imgModal && closeImageModal()"
        @click.self="closeImageModal()"
        role="dialog" aria-modal="true" aria-label="Inserir imagens por URL">
        <div class="forum-img-modal__panel" @click.stop>
            <div class="mb-3 flex items-start justify-between gap-3">
                <div>
                    <h3 class="text-sm font-semibold text-[var(--forum-text)]">Inserir imagens</h3>
                    <p class="mt-0.5 text-[11px] text-[var(--forum-muted)]">
                        Até 10 URLs · uma por linha · https · .jpg / .png / .gif / .webp
                    </p>
                </div>
                <button type="button" @click="closeImageModal()" class="text-[var(--forum-muted)] hover:text-[var(--forum-text)]" aria-label="Fechar">
                    <i data-lucide="x" class="size-4"></i>
                </button>
            </div>

            <textarea x-ref="urlBox" x-model="urlLines" rows="7"
                placeholder="https://cdn.exemplo.com/print1.png&#10;https://cdn.exemplo.com/print2.jpg"
                class="w-full rounded-md border border-[var(--forum-border)] bg-black/40 px-3 py-2 font-mono text-[12px] leading-relaxed text-[var(--forum-text)] outline-none placeholder:text-[var(--forum-muted)] focus:border-[var(--forum-accent)]"></textarea>

            <p class="mt-1.5 text-[11px] text-red-400" x-show="error" x-text="error" x-cloak></p>
            <p class="mt-1.5 text-[11px] text-[var(--forum-muted)]">
                No post: 1 imagem = tela inteira · 2+ = grid. Clique para ampliar.
            </p>

            <div class="mt-4 flex justify-end gap-2">
                <button type="button" class="forum-btn-ghost !min-h-9 !text-[11px]" @click="closeImageModal()">Cancelar</button>
                <button type="button" class="forum-btn-primary !min-h-9 !text-[11px]" @click="submitImageUrls()">
                    Inserir
                </button>
            </div>
        </div>
    </div>
</template>
