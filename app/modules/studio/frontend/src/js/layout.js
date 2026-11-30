/**
 * Layout do Studio: barra lateral e painel inferior (visibilidade e tamanho).
 *
 * Os divisores (sash) podem ser arrastados com o mouse, ajustados pelo teclado
 * (setas) e restaurados com duplo clique. Em telas estreitas a barra lateral passa a
 * sobrepor o editor e começa fechada.
 */
import { settings } from './settings.js';

const SIDEBAR = { min: 180, max: 640, default: 280 };
const PANEL = { min: 80, default: 200 };
const KEY_STEP = 16;

export function createLayout(root) {
    const center = root.querySelector('.studio-center');
    const compactQuery = window.matchMedia('(max-width: 760px)');
    let compactSidebarOpen = false;

    const isCompact = () => compactQuery.matches;
    const sidebarVisible = () => (isCompact() ? compactSidebarOpen : settings.get('sidebarVisible'));

    function clampSidebar(width) {
        return Math.round(Math.min(Math.max(width, SIDEBAR.min), Math.min(SIDEBAR.max, window.innerWidth * 0.6)));
    }

    function clampPanel(height) {
        const max = Math.max(PANEL.min, (center.clientHeight || window.innerHeight) * 0.75);

        return Math.round(Math.min(Math.max(height, PANEL.min), max));
    }

    function apply() {
        root.style.setProperty('--sidebar-w', `${clampSidebar(settings.get('sidebarWidth'))}px`);
        root.style.setProperty('--panel-h', `${clampPanel(settings.get('panelHeight'))}px`);
        root.classList.toggle('is-compact', isCompact());
        root.classList.toggle('is-sidebar-hidden', !sidebarVisible());
        root.classList.toggle('is-panel-hidden', !settings.get('panelVisible'));

        for (const button of root.querySelectorAll('.studio-rail [data-action="toggle-sidebar"]')) {
            button.classList.toggle('is-active', sidebarVisible());
        }
    }

    function toggleSidebar(force) {
        const visible = force ?? !sidebarVisible();

        if (isCompact()) {
            compactSidebarOpen = visible;
            apply();
        } else {
            settings.set({ sidebarVisible: visible });
        }
    }

    function setPanelVisible(visible) {
        if (settings.get('panelVisible') !== visible) {
            settings.set({ panelVisible: visible });
        }
    }

    /* ----- Divisores ----- */

    /**
     * @param {HTMLElement} sash
     * @param {{ axis: 'x'|'y', key: string, cssVar: string, clamp: (n: number) => number, fallback: number }} config
     */
    function setupSash(sash, { axis, key, cssVar, clamp, fallback }) {
        const sign = axis === 'x' ? 1 : -1; // o painel inferior cresce para cima
        let start = 0;
        let startSize = 0;
        let size = 0;

        const preview = (value) => {
            size = clamp(value);
            root.style.setProperty(cssVar, `${size}px`);
        };

        sash.addEventListener('pointerdown', (event) => {
            if (event.button !== 0) {
                return;
            }

            event.preventDefault();
            sash.setPointerCapture(event.pointerId);
            start = axis === 'x' ? event.clientX : event.clientY;
            startSize = size = clamp(settings.get(key));
            root.classList.add('is-resizing', axis === 'x' ? 'is-resizing-x' : 'is-resizing-y');
        });

        sash.addEventListener('pointermove', (event) => {
            if (sash.hasPointerCapture(event.pointerId)) {
                preview(startSize + sign * ((axis === 'x' ? event.clientX : event.clientY) - start));
            }
        });

        const stop = (event) => {
            if (sash.hasPointerCapture(event.pointerId)) {
                sash.releasePointerCapture(event.pointerId);
                root.classList.remove('is-resizing', 'is-resizing-x', 'is-resizing-y');
                settings.set({ [key]: size });
            }
        };

        sash.addEventListener('pointerup', stop);
        sash.addEventListener('pointercancel', stop);
        sash.addEventListener('dblclick', () => settings.set({ [key]: fallback }));

        sash.addEventListener('keydown', (event) => {
            const keys = axis === 'x' ? { ArrowLeft: -1, ArrowRight: 1 } : { ArrowUp: 1, ArrowDown: -1 };

            if (event.key in keys) {
                event.preventDefault();
                settings.set({ [key]: clamp(settings.get(key) + keys[event.key] * KEY_STEP) });
            }
        });
    }

    setupSash(root.querySelector('[data-sash="sidebar"]'), {
        axis: 'x', key: 'sidebarWidth', cssVar: '--sidebar-w', clamp: clampSidebar, fallback: SIDEBAR.default,
    });

    setupSash(root.querySelector('[data-sash="panel"]'), {
        axis: 'y', key: 'panelHeight', cssVar: '--panel-h', clamp: clampPanel, fallback: PANEL.default,
    });

    settings.onChange(apply);
    compactQuery.addEventListener('change', () => {
        compactSidebarOpen = false;
        apply();
    });
    window.addEventListener('resize', apply);
    apply();

    return {
        toggleSidebar,
        togglePanel: () => setPanelVisible(!settings.get('panelVisible')),
        setPanelVisible,
        isCompact,
        sidebarVisible,
    };
}
