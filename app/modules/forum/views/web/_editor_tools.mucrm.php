<?php
/** Barra extra do Trix: cor, tabela (modal), imagem */
?>
<div class="flex flex-wrap items-center gap-1.5">
    <div class="relative" @click.outside="colorOpen = false">
        <button type="button" class="forum-btn-ghost !min-h-8 !px-2.5 !text-[11px]"
            @mousedown.prevent="captureSelection()"
            @click.prevent.stop="colorOpen = !colorOpen"
            title="Cor do texto">
            <span class="inline-flex size-3.5 items-center justify-center rounded-sm border border-white/20"
                :style="'background:' + (activeColor || '#f5f5f5')"></span>
            Cor
        </button>
        <div class="forum-color-pop"
            x-show="colorOpen" x-cloak x-transition.opacity
            style="display: none;"
            @mousedown.prevent>
            <p class="mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-[var(--forum-muted)]">Cor do texto</p>
            <div class="grid grid-cols-5 gap-1.5">
                <template x-for="c in colors" :key="c.hex">
                    <button type="button"
                        class="forum-color-swatch"
                        :style="'background:' + c.hex"
                        :title="c.label"
                        :aria-label="c.label"
                        @mousedown.prevent="applyColor(c.hex)"
                        @click.prevent></button>
                </template>
            </div>
            <button type="button"
                class="mt-2 w-full rounded-md border border-[var(--forum-border)] px-2 py-1 text-[11px] text-[var(--forum-muted)] hover:text-[var(--forum-text)]"
                @mousedown.prevent="applyColor(null)"
                @click.prevent>
                Remover cor
            </button>
        </div>
    </div>

    <button type="button" class="forum-btn-ghost !min-h-8 !px-2.5 !text-[11px]"
        @click.prevent.stop="openTableModal()"
        title="Inserir tabela">
        <i data-lucide="table" class="size-3.5"></i> Tabela
    </button>

    <button type="button" class="forum-btn-ghost !min-h-8 !gap-1.5 !px-2.5 !text-[11px]"
        @mousedown.prevent="captureSelection()"
        @click.prevent.stop="openImageModal()"
        title="Inserir imagem por URL">
        <i data-lucide="image" class="size-3.5"></i>
        Imagem
    </button>
</div>

<template x-teleport="body">
    <div class="forum-img-modal"
        x-show="imgModal"
        x-cloak
        style="display: none;"
        @keydown.escape.window="imgModal && closeImageModal()"
        @click.self="closeImageModal()"
        role="dialog" aria-modal="true" aria-label="Inserir imagem">
        <div class="forum-img-modal__panel" @click.stop>
            <div class="mb-3 flex items-start justify-between gap-3">
                <div>
                    <h3 class="text-sm font-semibold text-[var(--forum-text)]">Inserir imagens</h3>
                    <p class="mt-0.5 text-[11px] text-[var(--forum-muted)]">Ate 10 URLs · uma por linha · https</p>
                </div>
                <button type="button" @click="closeImageModal()" class="text-[var(--forum-muted)] hover:text-[var(--forum-text)]" aria-label="Fechar">
                    <i data-lucide="x" class="size-4"></i>
                </button>
            </div>
            <textarea x-ref="urlBox" x-model="urlLines" rows="7"
                placeholder="https://cdn.exemplo.com/print1.png&#10;https://cdn.exemplo.com/print2.jpg"
                class="w-full rounded-md border border-[var(--forum-border)] bg-black/40 px-3 py-2 font-mono text-[12px] leading-relaxed text-[var(--forum-text)] outline-none placeholder:text-[var(--forum-muted)] focus:border-[var(--forum-accent)]"></textarea>
            <p class="mt-1.5 text-[11px] text-red-400" x-show="error" x-text="error" x-cloak></p>
            <div class="mt-4 flex justify-end gap-2">
                <button type="button" class="forum-btn-ghost !min-h-9 !text-[11px]" @click="closeImageModal()">Cancelar</button>
                <button type="button" class="forum-btn-primary !min-h-9 !text-[11px]" @click="submitImageUrls()">Inserir</button>
            </div>
        </div>
    </div>
</template>

<template x-teleport="body">
    <div class="forum-img-modal fte-overlay"
        x-show="tableModal"
        x-cloak
        style="display: none;"
        @keydown.escape.window="tableModal && closeTableModal()"
        @click.self="closeTableModal()"
        role="dialog" aria-modal="true" aria-label="Editor de tabela">
        <div class="forum-img-modal__panel fte-panel" @click.stop>
            <div class="mb-3 flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h3 class="text-sm font-semibold text-[var(--forum-text)]"
                        x-text="tableEditAttachment || tableEditMode ? 'Editar tabela' : 'Nova tabela'"></h3>
                    <p class="mt-0.5 text-[11px] text-[var(--forum-muted)]">
                        Digite nas celulas · Cor / Img · arraste % das colunas · Salvar
                    </p>
                </div>
                <button type="button" @click="closeTableModal()" class="text-[var(--forum-muted)] hover:text-[var(--forum-text)]" aria-label="Fechar">
                    <i data-lucide="x" class="size-4"></i>
                </button>
            </div>

            <div class="fte-toolbar mb-3 flex flex-wrap items-center gap-1.5">
                <button type="button" class="forum-btn-ghost !min-h-8 !text-[11px]" @click="addTableRow()">
                    <i data-lucide="plus" class="size-3.5"></i> Linha
                </button>
                <button type="button" class="forum-btn-ghost !min-h-8 !text-[11px]" @click="removeTableRow()">
                    <i data-lucide="minus" class="size-3.5"></i> Linha
                </button>
                <span class="mx-1 h-5 w-px bg-[var(--forum-border)]"></span>
                <button type="button" class="forum-btn-ghost !min-h-8 !text-[11px]" @click="addTableCol()">
                    <i data-lucide="plus" class="size-3.5"></i> Coluna
                </button>
                <button type="button" class="forum-btn-ghost !min-h-8 !text-[11px]" @click="removeTableCol()">
                    <i data-lucide="minus" class="size-3.5"></i> Coluna
                </button>
                <span class="mx-1 h-5 w-px bg-[var(--forum-border)]"></span>
                <label class="flex items-center gap-1.5 px-2 text-[12px] text-[var(--forum-subtle)]">
                    <input type="checkbox" x-model="tableHeader" class="rounded border-[var(--forum-border)]">
                    Cabecalho
                </label>
                <span class="mx-1 h-5 w-px bg-[var(--forum-border)]"></span>
                <button type="button" class="forum-btn-ghost !min-h-8 !text-[11px]"
                    @mousedown.prevent="rememberFteCell()"
                    @click.prevent="toggleTableCellImage()">
                    <i data-lucide="image" class="size-3.5"></i> Img
                </button>
                <div class="relative" @click.outside="tableColorOpen = false">
                    <button type="button" class="forum-btn-ghost !min-h-8 !px-2 !text-[11px]"
                        @mousedown.prevent="rememberFteCell()"
                        @click.prevent="tableColorOpen = !tableColorOpen; tableImgBar = false">
                        <span class="inline-block size-3 rounded-sm border border-white/20"
                            :style="'background:' + (activeColor || '#f5f5f5')"></span>
                        Cor
                    </button>
                    <div class="forum-color-pop" x-show="tableColorOpen" x-cloak style="display:none" @mousedown.prevent>
                        <div class="grid grid-cols-5 gap-1.5">
                            <template x-for="c in colors" :key="'tc'+c.hex">
                                <button type="button" class="forum-color-swatch" :style="'background:' + c.hex"
                                    :title="c.label"
                                    @mousedown.prevent="applyTableCellColor(c.hex)"
                                    @click.prevent></button>
                            </template>
                        </div>
                        <button type="button"
                            class="mt-2 w-full rounded-md border border-[var(--forum-border)] px-2 py-1 text-[11px] text-[var(--forum-muted)]"
                            @mousedown.prevent="applyTableCellColor(null)" @click.prevent>Remover cor</button>
                    </div>
                </div>
                <span class="ml-auto text-[11px]"
                    :class="tableWidthsSum === 100 ? 'text-emerald-400' : 'text-amber-400'"
                    x-text="'Colunas: ' + tableWidthsSum + '%'"></span>
            </div>

            <div class="mb-3 flex flex-wrap items-center gap-2 rounded-md border border-[var(--forum-border)] bg-black/30 p-2"
                x-show="tableImgBar" x-cloak>
                <input type="url" x-model="cellImgUrl" x-ref="fteImgUrl"
                    placeholder="https://…/item.png"
                    class="min-w-0 flex-1 rounded border border-[var(--forum-border)] bg-[#0c0c0e] px-2 py-1.5 font-mono text-[12px] text-[var(--forum-text)] outline-none focus:border-[var(--forum-accent)]"
                    @keydown.enter.prevent="submitTableCellImage()">
                <button type="button" class="forum-btn-primary !min-h-8 !text-[11px]" @click="submitTableCellImage()">Inserir</button>
                <button type="button" class="forum-btn-ghost !min-h-8 !text-[11px]" @click="tableImgBar = false">Fechar</button>
            </div>
            <p class="mb-2 text-[11px] text-red-400" x-show="tableError" x-text="tableError" x-cloak></p>

            <div class="fte-canvas" x-ref="fteCanvas">
                <div class="fte-width-bar" :style="fteColStyle()">
                    <template x-for="(w, wi) in tableColWidths" :key="'wb'+wi+'-'+tableGridKey">
                        <div class="fte-width-chip">
                            <input type="number" min="1" max="100" class="fte-width-input"
                                :value="tableColWidths[wi]"
                                @input="setColWidth(wi, $event.target.value)">
                            <span>%</span>
                            <div class="fte-resizer" x-show="wi < tableCols - 1"
                                @mousedown.prevent="startColResize($event, wi)"
                                title="Arraste para ajustar largura"></div>
                        </div>
                    </template>
                </div>

                <div class="fte-table-wrap">
                    <table class="fte-table">
                        <colgroup>
                            <template x-for="(w, wi) in tableColWidths" :key="'cg'+wi+'-'+tableGridKey">
                                <col :style="'width:' + w + '%'">
                            </template>
                        </colgroup>
                        <tbody>
                            <template x-for="(row, ri) in tableCells" :key="'tr'+ri+'-'+tableGridKey">
                                <tr>
                                    <template x-for="(cellHtml, ci) in row" :key="'td'+ri+'-'+ci+'-'+tableGridKey">
                                        <td :style="'width:' + tableColWidths[ci] + '%'"
                                            :class="tableHeader && ri === 0 ? 'is-head' : ''">
                                            <div class="fte-cell"
                                                contenteditable="true"
                                                spellcheck="false"
                                                :data-ri="ri"
                                                :data-ci="ci"
                                                x-init="$el.innerHTML = cellHtml || ''"
                                                @focus="onTableCellFocus($event, ri, ci)"
                                                @blur="onTableCellBlur($event, ri, ci)"
                                                @mouseup="rememberFteCell()"
                                                @keyup="rememberFteCell()"></div>
                                        </td>
                                    </template>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap justify-end gap-2">
                <button type="button" class="forum-btn-ghost !min-h-9 !text-[11px]" @click="closeTableModal()">Cancelar</button>
                <button type="button" class="forum-btn-primary !min-h-9 !text-[11px]" @click="commitTable()">
                    <span x-text="tableEditMode ? 'Salvar tabela' : 'Inserir tabela'"></span>
                </button>
            </div>
        </div>
    </div>
</template>
