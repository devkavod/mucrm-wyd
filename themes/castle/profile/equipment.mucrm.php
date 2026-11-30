<?php
/**
 * Equipamentos do perfil — layout estilo inventário do MU Online.
 * Customizável por tema: themes/{tema}/profile/equipment.mucrm.php
 *
 * $equipment = character_equipment_service::for_character(...)
 */
$equipment = $equipment ?? ['slots' => [], 'layout' => [], 'has_any' => false];
$slots     = $equipment['slots'] ?? [];
$byKey     = [];
foreach ($equipment['layout'] ?? [] as $row) {
    $byKey[$row['key']] = [
        'label' => $row['label'],
        'item'  => $slots[$row['slot']] ?? null,
    ];
}

$renderSlot = static function (string $key, string $area) use ($byKey): void {
    $meta = $byKey[$key] ?? null;
    if (!$meta) {
        return;
    }
    $item  = $meta['item'];
    $label = $meta['label'];
    $tone  = 'mu-slot';
    if ($item) {
        if (!empty($item['is_ancient'])) {
            $tone .= ' mu-slot--ancient';
        } elseif (!empty($item['is_excellent'])) {
            $tone .= ' mu-slot--excellent';
        } else {
            $tone .= ' mu-slot--filled';
        }
    }
    ?>
    <div class="equip-slot <?= e($tone) ?>" style="grid-area: <?= e($area) ?>"
        title="<?= e($label) ?>"
        <?php if ($item): ?>
            x-data="equipItemTooltip()"
            @mouseenter="showItemTooltip($event)"
            @mouseleave="hideItemTooltip()"
            @mousemove="updatePos($event)"
            @click.prevent="toggleTouch($event)"
        <?php endif; ?>>
        <?php if ($item): ?>
            <img src="<?= e($item['image_url']) ?>"
                alt="<?= e($item['display_name']) ?>"
                class="mu-slot__img"
                loading="lazy"
                @error="$el.src='<?= e(item_image(null)) ?>'">
            <template x-teleport="body">
                <div x-ref="tooltip" x-show="showTooltip" x-cloak
                    x-transition:enter="transition ease-out duration-100"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-75"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    :style="`left: ${posX}px; top: ${posY}px;`"
                    class="cs-tooltip pointer-events-none fixed z-[80] min-w-[240px] max-w-md rounded border p-4 text-sm backdrop-blur-sm
                        <?= !empty($item['is_ancient'])
                            ? 'border-yellow-500/40 bg-zinc-950/95 shadow-yellow-950/50'
                            : (!empty($item['is_excellent'])
                                ? 'border-sky-500/40 bg-zinc-950/95 shadow-sky-950/50'
                                : 'border-zinc-800/80 bg-zinc-950/95 shadow-2xl') ?>">
                    <div class="mb-2 flex flex-col items-center border-b border-[#4A1418] pb-2 text-center">
                        <div class="flex size-16 items-center justify-center rounded border border-[#4A1418] bg-zinc-900/40 p-2">
                            <img src="<?= e($item['image_url']) ?>" alt="" class="max-h-full max-w-full object-contain">
                        </div>
                        <h3 class="mt-2 font-medium leading-tight
                            <?= !empty($item['is_ancient'])
                                ? 'rounded bg-blue-900/80 px-2 font-bold text-green-300'
                                : (!empty($item['is_excellent'])
                                    ? 'font-bold text-sky-400'
                                    : 'text-[#F3E3DC]') ?>">
                            <?= e($item['display_name']) ?>
                        </h3>
                        <p class="mt-0.5 text-[11px] font-semibold tracking-wider text-[#A8877F]">
                            Level: +<?= e((int) $item['level']) ?>
                        </p>
                    </div>
                    <?php if (!empty($item['tooltip_html'])): ?>
                        <div class="space-y-1 text-center text-xs font-medium tracking-wide">
                            <?= $item['tooltip_html'] ?>
                        </div>
                    <?php elseif (empty($item['known'])): ?>
                        <p class="text-center text-[11px] text-[#9A7A73]">Item fora do catálogo — sem detalhes.</p>
                    <?php endif; ?>
                </div>
            </template>
        <?php endif; ?>
    </div>
    <?php
};
?>

<?= view(base_path('app/modules/market/views/item/tooltip-loader.mucrm.php')) ?>

<script>
(function () {
    if (window.equipItemTooltip) return;
    window.equipItemTooltip = function () {
        const base = typeof window.marketItemTooltip === 'function'
            ? window.marketItemTooltip()
            : { showTooltip: false, posX: 0, posY: 0, lastEvent: null };

        return Object.assign(base, {
            touchPinned: false,

            updatePos(event) {
                this.lastEvent = event;
                if (this.showTooltip) this.calculatePos(event);
            },

            calculatePos(event) {
                if (!event) return;
                const margin = 12;
                const offset = 15;
                const viewportW = window.innerWidth;
                const viewportH = window.innerHeight;
                const el = this.$refs && this.$refs.tooltip;
                const tooltipW = (el && el.offsetWidth) ? el.offsetWidth : 280;
                const tooltipH = (el && el.offsetHeight) ? el.offsetHeight : 220;

                let x = event.clientX + offset;
                let y = event.clientY + offset;

                // Sem espaço embaixo → joga pra cima
                if (y + tooltipH + margin > viewportH) {
                    y = event.clientY - tooltipH - offset;
                }
                // Sem espaço à direita → joga pra esquerda
                if (x + tooltipW + margin > viewportW) {
                    x = event.clientX - tooltipW - offset;
                }

                this.posX = Math.max(margin, Math.min(x, viewportW - tooltipW - margin));
                this.posY = Math.max(margin, Math.min(y, viewportH - tooltipH - margin));
            },

            showItemTooltip(event) {
                if (event) this.lastEvent = event;
                this.showTooltip = true;
                this.$nextTick(() => {
                    if (this.lastEvent) this.calculatePos(this.lastEvent);
                    // Remede após paint (tamanho real do tooltip)
                    requestAnimationFrame(() => {
                        if (this.lastEvent) this.calculatePos(this.lastEvent);
                    });
                });
            },

            toggleTouch(event) {
                const touchUi = window.matchMedia('(hover: none)').matches || ('ontouchstart' in window);
                if (!touchUi) return;
                event.stopPropagation();
                this.touchPinned = !this.touchPinned;
                this.showTooltip = this.touchPinned;
                if (this.touchPinned) {
                    this.lastEvent = event;
                    this.$nextTick(() => this.calculatePos(event));
                }
            },

            hideItemTooltip() {
                if (this.touchPinned) return;
                this.showTooltip = false;
            },

            init() {
                window.addEventListener('equip-tooltip-dismiss', () => {
                    this.touchPinned = false;
                    this.showTooltip = false;
                });
            },
        });
    };
    document.addEventListener('click', (event) => {
        if (event.target.closest && event.target.closest('.equip-slot')) return;
        window.dispatchEvent(new CustomEvent('equip-tooltip-dismiss'));
    });
})();
</script>

<style>
    [x-cloak] { display: none !important; }

    .mu-equip-panel {
        background: #0a0a0a;
        border: 1px solid #222;
    }

    /* Grade clássica MU: asas/helm/pet · arma/armor/escudo · luvas/calça/botas + pingente/aneis */
    .mu-equip-grid {
        --g: 3px;
        --c: 54px;
        --t: 30px;
        display: grid;
        width: calc(var(--c) * 3 + var(--t) * 2 + var(--g) * 4);
        margin: 0 auto;
        gap: var(--g);
        grid-template-columns: var(--c) var(--t) var(--c) var(--t) var(--c);
        grid-template-rows: var(--c) var(--t) var(--c) var(--t) var(--c);
        grid-template-areas:
            "pet    .      helm   .      wings"
            "weapon pend   armor  .      shield"
            "weapon ring1  armor  ring2  shield"
            "gloves .      pants  .      boots"
            "gloves .      pants  .      boots";
    }

    @media (min-width: 640px) {
        .mu-equip-grid {
            --c: 68px;
            --t: 36px;
            --g: 4px;
        }
    }

    .mu-slot {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 0;
        min-height: 0;
        background: #111;
        border: 1px solid #2a2a2a;
    }

    .mu-slot--filled { border-color: #3f3f3f; }
    .mu-slot--excellent { border-color: rgba(56, 189, 248, .45); }
    .mu-slot--ancient { border-color: rgba(234, 179, 8, .45); }

    .mu-slot__img {
        max-width: 80%;
        max-height: 80%;
        object-fit: contain;
        pointer-events: none;
    }
</style>

<section class="mu-equip-panel mt-6 overflow-hidden rounded-sm">
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#2c2c2c] bg-black/35 px-4 py-3">
        <div>
            <h3 class="text-xs font-bold uppercase tracking-widest text-[#D6C0B8]">Equipamentos</h3>
            <p class="mt-0.5 text-[11px] text-[#9A7A73]">Itens atualmente utilizados pelo personagem</p>
        </div>
        <?php if (empty($equipment['has_any'])): ?>
            <span class="border border-[#333] px-2 py-1 text-[10px] font-medium uppercase tracking-wider text-[#9A7A73]">Sem itens</span>
        <?php endif; ?>
    </div>

    <div class="px-4 py-5 sm:px-6">
        <div class="mu-equip-grid">
            <?php
            $renderSlot('pet', 'pet');
            $renderSlot('helmet', 'helm');
            $renderSlot('wings', 'wings');
            $renderSlot('weapon', 'weapon');
            $renderSlot('pendant', 'pend');
            $renderSlot('armor', 'armor');
            $renderSlot('shield', 'shield');
            $renderSlot('ring1', 'ring1');
            $renderSlot('ring2', 'ring2');
            $renderSlot('gloves', 'gloves');
            $renderSlot('pants', 'pants');
            $renderSlot('boots', 'boots');
            ?>
        </div>
    </div>
</section>
