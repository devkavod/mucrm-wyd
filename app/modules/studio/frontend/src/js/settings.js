/**
 * Preferências do Studio (editor e layout), salvas no localStorage do navegador.
 */
const STORAGE_KEY = 'mucrm.studio';

export const FONT_SIZE = { min: 10, max: 26, default: 14 };

const DEFAULTS = {
    fontSize: FONT_SIZE.default,
    editorFont: 'geist',
    minimap: true,
    minimapScale: 2,
    wordWrap: false,
    ligatures: true,
    sidebarWidth: 280,
    sidebarVisible: true,
    panelHeight: 200,
    panelVisible: true,
    panelView: 'problems',
};

function read() {
    try {
        return { ...DEFAULTS, ...JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}') };
    } catch {
        return { ...DEFAULTS };
    }
}

const state = read();
const listeners = new Set();

export const settings = {
    get(key) {
        return state[key];
    },

    all() {
        return { ...state };
    },

    set(changes) {
        Object.assign(state, changes);

        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
        } catch {
            // Armazenamento indisponível (modo privado): mantém só na sessão.
        }

        for (const listener of listeners) {
            listener(changes, state);
        }
    },

    onChange(listener) {
        listeners.add(listener);
    },
};

export function setFontSize(size) {
    settings.set({ fontSize: Math.min(FONT_SIZE.max, Math.max(FONT_SIZE.min, Math.round(size))) });
}

/* ------------------------------------------------------------------ painel */

function toggleRow(label, key) {
    const row = document.createElement('label');
    const text = document.createElement('span');
    const input = document.createElement('input');

    row.className = 'studio-settings__row';
    text.textContent = label;
    input.type = 'checkbox';
    input.className = 'studio-switch';
    input.checked = Boolean(state[key]);
    input.addEventListener('change', () => settings.set({ [key]: input.checked }));

    row.append(text, input);

    return row;
}

function fontSizeRow() {
    const row = document.createElement('div');
    const text = document.createElement('span');
    const stepper = document.createElement('div');
    const minus = document.createElement('button');
    const value = document.createElement('output');
    const plus = document.createElement('button');

    row.className = 'studio-settings__row';
    text.textContent = 'Tamanho da fonte';
    stepper.className = 'studio-stepper';
    value.textContent = `${state.fontSize}px`;

    for (const [button, label, delta] of [[minus, '−', -1], [plus, '+', 1]]) {
        button.type = 'button';
        button.className = 'studio-icon-btn studio-icon-btn--sm';
        button.textContent = label;
        button.setAttribute('aria-label', delta > 0 ? 'Aumentar fonte' : 'Diminuir fonte');
        button.addEventListener('click', () => {
            setFontSize(state.fontSize + delta);
            value.textContent = `${state.fontSize}px`;
        });
    }

    stepper.append(minus, value, plus);
    row.append(text, stepper);

    return row;
}

/**
 * Linha com seletor segmentado.
 * @param {Array<[string, any]>} options pares [rótulo, valor]
 * @param {object} extra alterações aplicadas junto (ex.: ligar o mapa ao escolher o tamanho)
 */
function segmentedRow(labelText, key, options, extra = {}) {
    const row = document.createElement('div');
    const text = document.createElement('span');
    const group = document.createElement('div');

    row.className = 'studio-settings__row';
    text.textContent = labelText;
    group.className = 'studio-segmented';
    group.setAttribute('role', 'radiogroup');
    group.setAttribute('aria-label', labelText);

    for (const [label, value] of options) {
        const button = document.createElement('button');

        button.type = 'button';
        button.textContent = label;
        button.setAttribute('role', 'radio');
        button.setAttribute('aria-checked', String(state[key] === value));
        button.addEventListener('click', () => {
            settings.set({ [key]: value, ...extra });

            for (const other of group.children) {
                other.setAttribute('aria-checked', String(other === button));
            }
        });

        group.append(button);
    }

    row.append(text, group);

    return row;
}

/** Abre o painel de configurações do editor. */
export function openSettingsDialog() {
    const dialog = document.createElement('dialog');
    const title = document.createElement('h2');
    const body = document.createElement('div');
    const note = document.createElement('p');
    const actions = document.createElement('div');
    const close = document.createElement('button');

    dialog.className = 'studio-dialog studio-settings';
    title.className = 'studio-dialog__title';
    title.textContent = 'Configurações do editor';
    body.className = 'studio-settings__body';
    note.className = 'studio-dialog__text';
    note.textContent = 'As preferências ficam salvas neste navegador.';
    actions.className = 'studio-dialog__actions';
    close.type = 'button';
    close.className = 'studio-btn studio-btn--primary';
    close.textContent = 'Fechar';
    close.addEventListener('click', () => dialog.close());

    body.append(
        segmentedRow('Fonte do editor', 'editorFont', [['Geist Mono', 'geist'], ['JetBrains Mono', 'jetbrains']]),
        fontSizeRow(),
        toggleRow('Mapa de código', 'minimap'),
        segmentedRow('Tamanho do mapa', 'minimapScale', [['Pequeno', 1], ['Médio', 2], ['Grande', 3]], { minimap: true }),
        toggleRow('Quebra de linha', 'wordWrap'),
        toggleRow('Ligaduras da fonte', 'ligatures'),
    );
    actions.append(close);
    dialog.append(title, body, note, actions);
    dialog.addEventListener('close', () => dialog.remove());
    document.body.append(dialog);
    dialog.showModal();
}
