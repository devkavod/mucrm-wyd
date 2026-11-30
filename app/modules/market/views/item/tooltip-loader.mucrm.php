<script>
    /**
     * Só posição do tooltip — atributos vêm em PHP (sem fetch, sem HTML no x-data).
     *
     *   x-data="{ ...marketItemTooltip(), showModal: false }"
     *   x-data="{ ...marketItemTooltip(), showConfirmModal: false }"
     *   x-data="marketItemTooltip()"
     */
    (function () {
        window.marketItemTooltip = function () {
            return {
                showTooltip: false,
                posX: 0,
                posY: 0,
                lastEvent: null,

                updatePos(event) {
                    this.lastEvent = event;
                    this.calculatePos(event);
                },

                calculatePos(event) {
                    const margin = 12;
                    const offset = 15;
                    const viewportW = window.innerWidth;
                    const viewportH = window.innerHeight;
                    const el = this.$refs && this.$refs.tooltip;
                    const tooltipW = el && el.offsetWidth ? el.offsetWidth : 320;
                    const tooltipH = el && el.offsetHeight ? el.offsetHeight : 220;

                    let x = event.clientX + offset;
                    let y = event.clientY + offset;

                    if (y + tooltipH + margin > viewportH) {
                        y = Math.max(margin, event.clientY - tooltipH - offset);
                    }

                    if (x + tooltipW + margin > viewportW) {
                        x = Math.max(margin, event.clientX - tooltipW - offset);
                    }

                    this.posX = x;
                    this.posY = y;
                },

                showItemTooltip() {
                    this.showTooltip = true;
                    this.$nextTick(() => {
                        if (this.lastEvent) {
                            this.calculatePos(this.lastEvent);
                        }
                    });
                },

                hideItemTooltip() {
                    this.showTooltip = false;
                }
            };
        };
    })();
</script>
