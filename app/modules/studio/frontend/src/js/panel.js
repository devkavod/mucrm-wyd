/**
 * Painel inferior: visões "Problemas", "Saída" e "Terminal".
 *
 * Novas visões (ex.: tarefas do MUCRM, diagnóstico) entram como mais um botão
 * [data-panel-tab] + um container [data-panel-view] na view PHP.
 */
import { monaco } from './monaco.js';
import { uiIcon } from './icons.js';
import { settings } from './settings.js';

const MAX_OUTPUT_LINES = 500;

const SEVERITY = {
    [monaco.MarkerSeverity.Error]: { icon: 'error', className: 'is-error', label: 'Erro' },
    [monaco.MarkerSeverity.Warning]: { icon: 'warning', className: 'is-warning', label: 'Aviso' },
    [monaco.MarkerSeverity.Info]: { icon: 'info', className: 'is-info', label: 'Info' },
    [monaco.MarkerSeverity.Hint]: { icon: 'info', className: 'is-info', label: 'Dica' },
};

export function createPanel(root, { onShow, onClear, onRevealMarker }) {
    const tabs = [...root.querySelectorAll('[data-panel-tab]')];
    const views = [...root.querySelectorAll('[data-panel-view]')];
    const output = root.querySelector('[data-panel-view="output"]');
    const problems = root.querySelector('[data-panel-view="problems"]');
    const badge = root.querySelector('[data-problems-count]');
    const clearButton = root.querySelector('[data-action="output-clear"]');
    let current = null;

    /** notify=false na inicialização, para não reabrir um painel que o usuário fechou. */
    function show(name, notify = true) {
        for (const tab of tabs) {
            const active = tab.dataset.panelTab === name;
            tab.classList.toggle('is-active', active);
            tab.setAttribute('aria-selected', String(active));
        }

        for (const view of views) {
            view.hidden = view.dataset.panelView !== name;
        }

        clearButton.hidden = !['output', 'terminal'].includes(name);
        current = name;

        if (settings.get('panelView') !== name) {
            settings.set({ panelView: name });
        }

        if (notify) {
            onShow?.(name);
        }
    }

    function line(className, icon, text, meta) {
        const item = document.createElement('li');
        const body = document.createElement('span');

        item.className = `studio-log__line ${className}`.trim();
        body.className = 'studio-log__text';
        body.textContent = text;

        item.append(uiIcon(icon, 14), body);

        if (meta) {
            const extra = document.createElement('span');
            extra.className = 'studio-log__meta';
            extra.textContent = meta;
            item.append(extra);
        }

        return item;
    }

    /** Escreve na Saída. level: 'info' | 'warning' | 'error'. Erros abrem o painel na Saída. */
    function log(text, level = 'info') {
        const time = new Date().toLocaleTimeString('pt-BR');
        const icon = level === 'error' ? 'error' : level === 'warning' ? 'warning' : 'info';

        output.append(line(`is-${level}`, icon, text, time));

        while (output.children.length > MAX_OUTPUT_LINES) {
            output.firstElementChild.remove();
        }

        output.scrollTop = output.scrollHeight;

        if (level === 'error') {
            show('output');
        }
    }

    /** Atualiza a lista de problemas do modelo ativo. Retorna { errors, warnings }. */
    function renderProblems(model) {
        const markers = model
            ? monaco.editor.getModelMarkers({ resource: model.uri })
                .sort((a, b) => b.severity - a.severity || a.startLineNumber - b.startLineNumber)
            : [];
        const errors = markers.filter((m) => m.severity === monaco.MarkerSeverity.Error).length;
        const warnings = markers.filter((m) => m.severity === monaco.MarkerSeverity.Warning).length;

        badge.textContent = String(markers.length);
        badge.hidden = markers.length === 0;

        if (markers.length === 0) {
            problems.replaceChildren(line('is-empty', 'info', 'Nenhum problema detectado no arquivo atual.'));
        } else {
            problems.replaceChildren(...markers.map((marker) => {
                const severity = SEVERITY[marker.severity] ?? SEVERITY[monaco.MarkerSeverity.Info];
                const item = line(
                    `${severity.className} is-clickable`,
                    severity.icon,
                    marker.message,
                    `${marker.source ? `${marker.source} · ` : ''}Ln ${marker.startLineNumber}, Col ${marker.startColumn}`,
                );

                item.tabIndex = 0;
                item.title = `${severity.label}: ir para a linha ${marker.startLineNumber}`;
                item.addEventListener('click', () => onRevealMarker?.(marker));
                item.addEventListener('keydown', (event) => event.key === 'Enter' && onRevealMarker?.(marker));

                return item;
            }));
        }

        return { errors, warnings };
    }

    for (const tab of tabs) {
        tab.addEventListener('click', () => show(tab.dataset.panelTab));
    }

    clearButton.addEventListener('click', () => (current === 'output' ? output.replaceChildren() : onClear?.(current)));

    show(settings.get('panelView'), false);

    return { show, log, renderProblems };
}
