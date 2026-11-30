
<div class="relative"
    x-data="{
        open: false,
        search: '',
        selected: '<?= e($selectedItemId ?? '') ?>',
        items: <?= e(json_encode($shopItems, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE)) ?>,
        get filtered() {
            const q = (this.search || '').toLowerCase().trim();
            const list = !q
                ? this.items
                : this.items.filter(i => (i.label || '').toLowerCase().includes(q));
            return list.slice(0, 80);
        },
        current() {
            return this.items.find(i => String(i.id) === String(this.selected)) || null;
        },
        pick(item) {
            this.selected = String(item.id);
            this.open = false;
            this.search = '';
        }
    }"
    @click.away="open = false">
    <label class="block text-xs font-semibold text-[#A1A1A1] mb-1">Item do catálogo</label>
    <input type="hidden" name="item_proto_id" :value="selected">

    <button type="button" @click="open = !open"
        class="w-full flex items-center gap-3  rounded border border-[#222222] bg-[#0A0A0A] px-3 py-2.5 text-left hover:border-[#333333] transition-colors">
        <template x-if="current()">
            <img :src="current().image" alt="" class="w-8 h-8 object-contain rounded bg-[#111111] border border-[#222222] shrink-0" />
        </template>
        <template x-if="!current()">
            <span class="w-8 h-8 rounded bg-[#111111] border border-[#222222] shrink-0 flex items-center justify-center text-[#737373] text-[10px]">?</span>
        </template>
        <span class="flex-1 min-w-0 text-sm font-semibold text-[#FAFAFA] truncate"
            x-text="current() ? current().label : 'Clique e digite para buscar o item...'"></span>
        <i data-lucide="chevrons-up-down" class="size-4 text-[#737373] shrink-0"></i>
    </button>

    <div x-show="open" x-cloak x-transition
        class="absolute z-50 mt-2 w-full  rounded border border-[#222222] bg-[#0A0A0A] shadow-none overflow-hidden">
        <div class="p-2 border-b border-[#222222]">
            <input type="text" x-model="search" x-ref="searchInput" @keydown.escape.window="open = false"
                placeholder="Digite o nome do item..."
                class="w-full rounded border border-[#222222] px-3 py-2 text-sm outline-none focus:border-[#3B82F6]"
                @click.stop />
        </div>
        <div class="max-h-64 overflow-y-auto">
            <template x-for="item in filtered" :key="item.id">
                <button type="button" @click="pick(item)"
                    class="w-full flex items-center gap-3 px-3 py-2 text-left hover:bg-[#171717] border-b border-zinc-50 last:border-0"
                    :class="String(selected) === String(item.id) ? 'bg-emerald-950/30' : ''">
                    <img :src="item.image" alt="" class="w-8 h-8 object-contain rounded bg-[#111111] border border-[#222222] shrink-0" />
                    <span class="text-xs font-medium text-[#FAFAFA] truncate" x-text="item.label"></span>
                </button>
            </template>
            <p x-show="filtered.length === 0" class="px-3 py-4 text-xs text-[#737373] text-center">Nenhum item encontrado.</p>
        </div>
        <p class="px-3 py-1.5 text-[10px] text-[#737373] bg-[#111111] border-t border-[#222222]">Mostrando até 80 resultados — refine a busca.</p>
    </div>
</div>
