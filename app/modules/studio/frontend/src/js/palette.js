/**
 * Busca rápida de arquivos (Ctrl+P) e paleta de comandos (Ctrl+Shift+P).
 *
 * Um único campo: texto comum busca arquivos; começando com ">" lista comandos,
 * como em outras IDEs. Só aparecem comandos que existem de fato.
 */
import { fileIcon, uiIcon } from './icons.js';

const MAX_RESULTS = 60;

/**
 * Busca aproximada: as letras da consulta precisam aparecer em ordem no texto.
 * Um trecho contínuo (ex.: "slider" dentro de "modules/slider") vale mais e é destacado inteiro.
 */
function fuzzy(query, text) {
    const target = text.toLowerCase();
    const compact = query.toLowerCase().replace(/\s+/g, '');
    const at = compact ? target.indexOf(compact) : -1;

    if (at >= 0) {
        const boundary = at === 0 || '/._- '.includes(target[at - 1]);

        return {
            score: compact.length * 8 + (boundary ? 8 : 0) - target.length * 0.02,
            indices: Array.from({ length: compact.length }, (_, i) => at + i),
        };
    }

    const indices = [];
    let from = 0;
    let score = 0;
    let previous = -2;

    for (const char of query.toLowerCase()) {
        if (char === ' ') {
            continue;
        }

        const found = target.indexOf(char, from);

        if (found < 0) {
            return null;
        }

        score += found === previous + 1 ? 6 : 1;

        if (found === 0 || '/._- '.includes(target[found - 1])) {
            score += 4;
        }

        indices.push(found);
        previous = found;
        from = found + 1;
    }

    return { score: score - target.length * 0.02, indices };
}

function highlight(text, indices = []) {
    const fragment = document.createDocumentFragment();
    const marks = new Set(indices);
    let buffer = '';
    let marking = false;

    const flush = () => {
        if (!buffer) {
            return;
        }

        if (marking) {
            const mark = document.createElement('mark');
            mark.textContent = buffer;
            fragment.append(mark);
        } else {
            fragment.append(document.createTextNode(buffer));
        }

        buffer = '';
    };

    [...text].forEach((char, index) => {
        if (marks.has(index) !== marking) {
            flush();
            marking = !marking;
        }

        buffer += char;
    });

    flush();

    return fragment;
}

export function createPalette({ index, getCommands, getRecent, openFile }) {
    const backdrop = document.createElement('div');
    const box = document.createElement('div');
    const input = document.createElement('input');
    const list = document.createElement('ul');
    const footer = document.createElement('div');
    let items = [];
    let selected = 0;
    let returnFocus = null;

    backdrop.className = 'studio-palette-backdrop';
    backdrop.hidden = true;
    box.className = 'studio-palette';
    box.setAttribute('role', 'dialog');
    box.setAttribute('aria-label', 'Busca rápida');
    input.className = 'studio-palette__input';
    input.type = 'text';
    input.spellcheck = false;
    input.autocomplete = 'off';
    input.setAttribute('aria-controls', 'studio-palette-list');
    list.className = 'studio-palette__list';
    list.id = 'studio-palette-list';
    list.setAttribute('role', 'listbox');
    footer.className = 'studio-palette__footer';

    box.append(input, list, footer);
    backdrop.append(box);
    document.body.append(backdrop);

    const isOpen = () => !backdrop.hidden;
    const mode = () => (input.value.startsWith('>') ? 'commands' : 'files');

    function close() {
        if (!isOpen()) {
            return;
        }

        backdrop.hidden = true;
        returnFocus?.focus?.();
    }

    function run(item) {
        if (!item) {
            return;
        }

        close();
        item.run();
    }

    function setSelected(next) {
        if (items.length === 0) {
            return;
        }

        selected = (next + items.length) % items.length;

        [...list.children].forEach((el, i) => {
            el.classList.toggle('is-selected', i === selected);
            el.setAttribute('aria-selected', String(i === selected));
        });

        list.children[selected]?.scrollIntoView({ block: 'nearest' });
    }

    function renderItem(item, i) {
        const li = document.createElement('li');
        const main = document.createElement('span');
        const title = document.createElement('span');

        li.className = 'studio-palette__item';
        li.setAttribute('role', 'option');
        main.className = 'studio-palette__main';
        title.className = 'studio-palette__title';
        title.append(highlight(item.title, item.titleIndices));
        main.append(title);

        if (item.detail) {
            const detail = document.createElement('span');
            detail.className = 'studio-palette__detail';
            detail.append(highlight(item.detail, item.detailIndices));
            main.append(detail);
        }

        li.append(item.icon, main);

        if (item.shortcut) {
            const kbd = document.createElement('kbd');
            kbd.textContent = item.shortcut;
            li.append(kbd);
        }

        li.addEventListener('mousemove', () => selected !== i && setSelected(i));
        li.addEventListener('click', () => run(item));

        return li;
    }

    function fileItems(query) {
        const directory = (path) => path.split('/').slice(0, -1).join('/');

        if (!query) {
            return getRecent().map((path) => ({
                title: path.split('/').pop(),
                detail: directory(path),
                icon: fileIcon(path),
                run: () => openFile({ path, name: path.split('/').pop(), type: 'file' }),
            }));
        }

        const results = [];

        for (const file of index.state().files) {
            const byName = fuzzy(query, file.name);
            const byPath = byName ? null : fuzzy(query, file.path);
            const match = byName ?? byPath;

            if (match) {
                results.push({ file, score: match.score + (byName ? 10 : 0), byName, byPath });
            }
        }

        return results
            .sort((a, b) => b.score - a.score)
            .slice(0, MAX_RESULTS)
            .map(({ file, byName, byPath }) => {
                const dir = directory(file.path);
                const nameStart = dir ? dir.length + 1 : 0;

                // Índices do caminho completo divididos entre diretório e nome.
                return {
                    title: file.name,
                    titleIndices: byName?.indices ?? byPath?.indices.filter((i) => i >= nameStart).map((i) => i - nameStart),
                    detail: dir,
                    detailIndices: byPath?.indices.filter((i) => i < dir.length),
                    icon: fileIcon(file.path),
                    run: () => openFile(file),
                };
            });
    }

    function commandItems(query) {
        return getCommands()
            .map((command) => ({ command, match: query ? fuzzy(query, command.label) : { score: 0, indices: [] } }))
            .filter(({ match }) => match)
            .sort((a, b) => b.match.score - a.match.score)
            .map(({ command, match }) => ({
                title: command.label,
                titleIndices: match.indices,
                shortcut: command.shortcut,
                icon: uiIcon(command.icon ?? 'command', 14),
                run: command.run,
            }));
    }

    function footerText() {
        if (mode() === 'commands') {
            return 'Comandos — Enter executa · Esc fecha';
        }

        const { files, scanned, failed, done } = index.state();
        const status = done
            ? `${files.length} arquivos indexados`
            : `Indexando… ${scanned} pastas, ${files.length} arquivos`;

        return `${status}${failed ? ` · ${failed} pastas não puderam ser lidas` : ''} — digite ">" para comandos`;
    }

    function update() {
        const value = input.value;
        const query = mode() === 'commands' ? value.slice(1).trim() : value.trim();

        items = mode() === 'commands' ? commandItems(query) : fileItems(query);
        list.replaceChildren(...items.map(renderItem));

        if (items.length === 0) {
            const empty = document.createElement('li');
            empty.className = 'studio-palette__empty';
            empty.textContent = mode() === 'commands'
                ? 'Nenhum comando encontrado.'
                : query ? 'Nenhum arquivo encontrado.' : 'Digite para buscar arquivos do projeto.';
            list.append(empty);
        }

        input.placeholder = mode() === 'commands' ? 'Digite um comando' : 'Buscar arquivo pelo nome ou caminho';
        footer.textContent = footerText();
        setSelected(0);
    }

    input.addEventListener('input', update);

    input.addEventListener('keydown', (event) => {
        switch (event.key) {
            case 'ArrowDown':
                setSelected(selected + 1);
                break;
            case 'ArrowUp':
                setSelected(selected - 1);
                break;
            case 'PageDown':
                setSelected(Math.min(selected + 10, items.length - 1));
                break;
            case 'PageUp':
                setSelected(Math.max(selected - 10, 0));
                break;
            case 'Enter':
                run(items[selected]);
                break;
            case 'Escape':
                close();
                break;
            default:
                return;
        }

        event.preventDefault();
    });

    backdrop.addEventListener('pointerdown', (event) => event.target === backdrop && close());

    // Atualiza os resultados enquanto o índice é montado.
    let pending = false;
    index.onChange(() => {
        if (isOpen() && mode() === 'files' && !pending) {
            pending = true;
            requestAnimationFrame(() => {
                pending = false;
                update();
            });
        }
    });

    return {
        isOpen,
        close,
        /** prefix: '' para arquivos, '>' para comandos. */
        open(prefix = '') {
            returnFocus = isOpen() ? returnFocus : document.activeElement;
            backdrop.hidden = false;
            input.value = prefix;
            update();
            input.focus();
            index.ensure();
        },
    };
}
