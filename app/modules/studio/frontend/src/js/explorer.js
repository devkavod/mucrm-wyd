/**
 * Explorador de arquivos do Studio.
 *
 * Carrega cada pasta sob demanda pelo endpoint PHP de listagem (uma requisição por pasta
 * aberta). O backend só devolve o que pode ser acessado; a interface não é a barreira de
 * segurança.
 *
 * Também oferece edição de nome no próprio item (novo arquivo, nova pasta, renomear),
 * arrastar e soltar (mover/copiar itens, enviar arquivos do computador) e atalhos de
 * teclado (F2, Delete, Ctrl+C/X/V/D). As operações em si ficam com quem cria o explorador.
 */
import { fetchTree } from './api.js';
import { fileIcon, folderIcon, uiIcon } from './icons.js';

const DRAG_TYPE = 'application/x-mucrm-studio-path';
const INVALID_NAME = /[<>:"|?*\\\x00-\x1F]|[. ]$|^\.{1,2}$/;

export const parentOf = (path) => (path.includes('/') ? path.slice(0, path.lastIndexOf('/')) : '');
export const joinPath = (dir, name) => (dir === '' ? name : `${dir}/${name}`);

export function createExplorer(container, {
    apiUrl, onOpen, onContextMenu, onRename, onCreate, onMove, onDropFiles, onCommand,
}) {
    const nodes = new Map(); // path → { entry, item, row, icon, list, depth, expanded, loaded }
    const rootList = document.createElement('ul');
    let selected = null;
    let focused = null;
    let cutPath = null;
    let editing = null;
    let dragging = null;
    let dropTarget = null;
    let hoverTimer = 0;

    rootList.className = 'studio-tree';
    rootList.setAttribute('role', 'tree');
    rootList.setAttribute('aria-label', 'Arquivos do projeto');
    rootList.style.setProperty('--depth', 0);
    container.replaceChildren(rootList);

    function message(text, depth, isError = false) {
        const item = document.createElement('li');
        item.className = isError ? 'studio-tree__message is-error' : 'studio-tree__message';
        item.style.setProperty('--depth', depth);
        item.textContent = text;

        return item;
    }

    async function load(list, path, depth) {
        if (!list.firstChild) {
            list.replaceChildren(message('Carregando…', depth));
        }

        try {
            const data = await fetchTree(apiUrl, path);

            list.replaceChildren(...data.entries.map((entry) => renderEntry(entry, depth)));

            if (data.entries.length === 0) {
                list.append(message('Pasta vazia', depth));
            }

            if (data.truncated) {
                list.append(message('Lista parcial: a pasta tem itens demais.', depth));
            }

            return true;
        } catch (error) {
            list.replaceChildren(message(error.message, depth, true));

            return false;
        }
    }

    function setFocus(path) {
        nodes.get(focused)?.row.setAttribute('tabindex', '-1');
        focused = path;
        nodes.get(path)?.row.setAttribute('tabindex', '0');
    }

    function select(path) {
        nodes.get(selected)?.row.classList.remove('is-selected');
        selected = path;
        nodes.get(path)?.row.classList.add('is-selected');
        setFocus(path);
    }

    function renderEntry(entry, depth) {
        const isDir = entry.type === 'dir';
        const item = document.createElement('li');
        const row = document.createElement('button');
        const twisty = document.createElement('span');
        const label = document.createElement('span');
        const icon = isDir ? folderIcon(entry.name) : fileIcon(entry.path);
        const node = { entry, item, row, icon, list: null, depth, expanded: false, loaded: false };

        item.className = 'studio-tree__item';
        item.setAttribute('role', 'treeitem');
        item.dataset.path = entry.path;

        row.type = 'button';
        row.className = `studio-tree__row is-${entry.type}`;
        row.title = entry.path;
        row.tabIndex = -1;
        row.draggable = true;
        row.dataset.path = entry.path;
        row.style.setProperty('--depth', depth);
        row.classList.toggle('is-cut', entry.path === cutPath);

        twisty.className = 'studio-tree__twisty';

        if (isDir) {
            twisty.append(uiIcon('chevron', 14));
            item.setAttribute('aria-expanded', 'false');
        }

        label.className = 'studio-tree__label';
        label.textContent = entry.name;

        row.append(twisty, icon, label);
        item.append(row);

        // Clique abre o arquivo e mantém o foco na árvore (F2, Delete…); duplo clique
        // leva o foco para o editor.
        row.addEventListener('click', () => {
            select(entry.path);

            if (isDir) {
                toggle(entry.path);
            } else {
                onOpen?.(entry, { focus: false });
            }
        });

        row.addEventListener('dblclick', () => {
            if (!isDir) {
                onOpen?.(entry, { focus: true });
            }
        });

        row.addEventListener('contextmenu', (event) => {
            event.preventDefault();
            event.stopPropagation();
            select(entry.path);
            onContextMenu?.(event, entry);
        });

        row.addEventListener('dragstart', (event) => {
            dragging = entry;
            event.dataTransfer.effectAllowed = 'copyMove';
            event.dataTransfer.setData(DRAG_TYPE, entry.path);
            event.dataTransfer.setData('text/plain', entry.path);
            row.classList.add('is-dragging');
        });

        row.addEventListener('dragend', () => {
            dragging = null;
            row.classList.remove('is-dragging');
            setDropTarget(null);
        });

        nodes.set(entry.path, node);

        return item;
    }

    function setExpanded(node, expanded) {
        const icon = folderIcon(node.entry.name, expanded);

        node.expanded = expanded;
        node.item.setAttribute('aria-expanded', String(expanded));
        node.icon.replaceWith(icon);
        node.icon = icon;

        if (node.list) {
            node.list.hidden = !expanded;
        }
    }

    async function expand(path) {
        if (path === '') {
            return true;
        }

        const node = nodes.get(path);

        if (!node || node.entry.type !== 'dir') {
            return false;
        }

        if (!node.list) {
            node.list = document.createElement('ul');
            node.list.className = 'studio-tree';
            node.list.setAttribute('role', 'group');
            node.list.style.setProperty('--depth', node.depth + 1);
            node.item.append(node.list);
        }

        if (!node.expanded) {
            setExpanded(node, true);
        }

        if (!node.loaded) {
            node.loaded = await load(node.list, path, node.depth + 1);
        }

        return node.loaded;
    }

    function collapse(path) {
        const node = nodes.get(path);

        if (node?.expanded) {
            setExpanded(node, false);
        }
    }

    function toggle(path) {
        return nodes.get(path)?.expanded ? collapse(path) : expand(path);
    }

    function collapseAll() {
        for (const node of nodes.values()) {
            if (node.expanded) {
                setExpanded(node, false);
            }
        }
    }

    /**
     * Recarrega uma pasta ('' = raiz) mantendo abertas as subpastas que já estavam abertas.
     */
    async function refresh(path = '') {
        cancelEdit();

        const prefix = path === '' ? '' : `${path}/`;
        const reopen = [...nodes.values()]
            .filter((node) => node.expanded && node.entry.path.startsWith(prefix))
            .map((node) => node.entry.path)
            .sort((a, b) => a.split('/').length - b.split('/').length);

        if (path !== '' && !nodes.has(path)) {
            return;
        }

        for (const key of [...nodes.keys()]) {
            if (key.startsWith(prefix)) {
                nodes.delete(key);
            }
        }

        if (path === '') {
            await load(rootList, '', 0);
        } else {
            const node = nodes.get(path);

            node.loaded = false;

            if (node.expanded) {
                node.loaded = await load(node.list, path, node.depth + 1);
            } else {
                node.list?.replaceChildren();
            }
        }

        for (const dir of reopen) {
            if (nodes.has(dir)) {
                await expand(dir);
            }
        }

        if (selected && nodes.has(selected)) {
            select(selected);
        } else if (!nodes.has(focused)) {
            // Ponto de entrada do Tab na árvore.
            setFocus(rootList.querySelector('.studio-tree__row')?.dataset.path ?? null);
        }
    }

    /** Abre as pastas até o caminho e destaca o item. */
    async function reveal(path, { focus = false } = {}) {
        const parts = path.split('/');

        // A árvore pode ainda estar carregando a raiz (arquivo aberto pela URL).
        await initial;

        for (let i = 1; i < parts.length; i++) {
            if (!(await expand(parts.slice(0, i).join('/')))) {
                return;
            }
        }

        if (nodes.has(path)) {
            select(path);
            nodes.get(path).row.scrollIntoView({ block: 'nearest' });

            if (focus) {
                nodes.get(path).row.focus();
            }
        }
    }

    /* ----- Nome no próprio item: novo arquivo, nova pasta, renomear ----- */

    function cancelEdit() {
        editing?.cancel();
    }

    /**
     * Mostra um campo de nome na árvore. commit(nome) pode lançar erro: a mensagem aparece
     * sob o campo e o usuário corrige ou cancela (Esc).
     */
    function editName({ anchor, insert, depth, icon, value, commit, cleanup }) {
        cancelEdit();

        const row = document.createElement('div');
        const twisty = document.createElement('span');
        const input = document.createElement('input');
        const error = document.createElement('div');
        let busy = false;
        let closed = false;

        row.className = 'studio-tree__row is-editing';
        row.style.setProperty('--depth', depth);
        twisty.className = 'studio-tree__twisty';
        input.className = 'studio-tree__input';
        input.type = 'text';
        input.value = value;
        input.spellcheck = false;
        input.autocomplete = 'off';
        input.setAttribute('aria-label', 'Nome');
        error.className = 'studio-tree__error';
        error.hidden = true;
        row.append(twisty, icon, input, error);
        insert(row);

        function close() {
            if (closed) {
                return;
            }

            closed = true;
            editing = null;
            row.remove();
            cleanup?.();
        }

        function showError(text) {
            error.textContent = text;
            error.hidden = !text;
            row.classList.toggle('is-invalid', Boolean(text));
        }

        function validate() {
            const name = input.value.trim();
            const parts = name.split('/');

            if (name !== '' && parts.some((part) => part === '' || INVALID_NAME.test(part))) {
                return 'Nome inválido. Evite < > : " | ? * \\ e ponto ou espaço no final.';
            }

            return '';
        }

        async function submit() {
            if (busy || closed) {
                return;
            }

            const name = input.value.trim();

            if (name === '' || name === value) {
                close();
                anchor?.focus();
                return;
            }

            const problem = validate();

            if (problem) {
                showError(problem);
                input.focus();
                return;
            }

            busy = true;
            row.classList.add('is-busy');

            try {
                await commit(name);
                close();
            } catch (problemError) {
                showError(problemError.message);
                input.focus();
            } finally {
                busy = false;
                row.classList.remove('is-busy');
            }
        }

        input.addEventListener('input', () => showError(validate()));
        input.addEventListener('keydown', (event) => {
            event.stopPropagation();

            if (event.key === 'Enter') {
                event.preventDefault();
                submit();
            } else if (event.key === 'Escape') {
                event.preventDefault();
                close();
                anchor?.focus();
            }
        });
        input.addEventListener('blur', () => {
            // Clique fora confirma (como no VS Code); com erro na tela, cancela.
            setTimeout(() => {
                if (!closed && !busy && document.activeElement !== input) {
                    row.classList.contains('is-invalid') ? close() : submit();
                }
            }, 0);
        });

        editing = { cancel: close };
        input.focus();

        // Seleciona só o nome, sem a extensão ("home" em "home.mucrm.php").
        const dot = value.indexOf('.', 1);
        input.setSelectionRange(0, dot > 0 ? dot : value.length);
        row.scrollIntoView({ block: 'nearest' });
    }

    function startRename(path) {
        const node = nodes.get(path);

        if (!node) {
            return;
        }

        node.row.hidden = true;
        editName({
            anchor: node.row,
            insert: (row) => node.row.after(row),
            depth: node.depth,
            icon: node.entry.type === 'dir' ? folderIcon(node.entry.name) : fileIcon(node.entry.path),
            value: node.entry.name,
            commit: (name) => onRename?.(node.entry, name),
            cleanup: () => {
                node.row.hidden = false;
            },
        });
    }

    /** Abre a pasta e todas as pastas acima dela. */
    async function expandPath(path) {
        const parts = path === '' ? [] : path.split('/');

        for (let i = 1; i <= parts.length; i++) {
            if (!(await expand(parts.slice(0, i).join('/')))) {
                return false;
            }
        }

        return true;
    }

    async function startCreate(parentPath, type) {
        if (!(await expandPath(parentPath))) {
            return;
        }

        const list = parentPath === '' ? rootList : nodes.get(parentPath).list;
        const depth = parentPath === '' ? 0 : nodes.get(parentPath).depth + 1;
        const item = document.createElement('li');

        item.className = 'studio-tree__item';
        list.querySelector(':scope > .studio-tree__message:not(.is-error)')?.remove();

        // Pastas no topo; arquivos depois da última pasta.
        const folders = [...list.querySelectorAll(':scope > .studio-tree__item[aria-expanded]')];
        type === 'dir' || folders.length === 0
            ? list.prepend(item)
            : folders[folders.length - 1].after(item);

        editName({
            anchor: nodes.get(parentPath)?.row,
            insert: (row) => item.append(row),
            depth,
            icon: type === 'dir' ? folderIcon('') : fileIcon('novo.txt'),
            value: '',
            commit: (name) => onCreate?.(parentPath, type, name),
            cleanup: () => {
                item.remove();

                if (!list.querySelector(':scope > .studio-tree__item')) {
                    list.append(message('Pasta vazia', depth));
                }
            },
        });
    }

    function markCut(path) {
        nodes.get(cutPath)?.row.classList.remove('is-cut');
        cutPath = path;
        nodes.get(path)?.row.classList.add('is-cut');
    }

    /* ----- Arrastar e soltar ----- */

    function setDropTarget(path) {
        if (dropTarget === path) {
            return;
        }

        clearTimeout(hoverTimer);
        (dropTarget === '' ? container : nodes.get(dropTarget)?.item)?.classList.remove('is-drop-target');
        dropTarget = path;
        (path === '' ? container : nodes.get(path)?.item)?.classList.add('is-drop-target');

        // Segurar sobre uma pasta fechada a abre.
        if (path && nodes.get(path) && !nodes.get(path).expanded) {
            hoverTimer = setTimeout(() => expand(path), 650);
        }
    }

    function targetFor(event) {
        const row = event.target.closest?.('.studio-tree__row[data-path]');
        const node = row ? nodes.get(row.dataset.path) : null;

        if (!node) {
            return '';
        }

        return node.entry.type === 'dir' ? node.entry.path : parentOf(node.entry.path);
    }

    const isExternal = (event) => [...(event.dataTransfer?.types ?? [])].includes('Files');

    function canDrop(event, target) {
        if (isExternal(event)) {
            return true;
        }

        if (!dragging) {
            return false;
        }

        const source = dragging.path;

        return target !== parentOf(source) && target !== source && !target.startsWith(`${source}/`);
    }

    container.addEventListener('dragover', (event) => {
        const target = targetFor(event);

        if (!canDrop(event, target)) {
            setDropTarget(null);
            return;
        }

        event.preventDefault();
        event.dataTransfer.dropEffect = isExternal(event) || event.ctrlKey || event.altKey ? 'copy' : 'move';
        setDropTarget(target);
    });

    container.addEventListener('dragleave', (event) => {
        if (!container.contains(event.relatedTarget)) {
            setDropTarget(null);
        }
    });

    container.addEventListener('drop', (event) => {
        const target = targetFor(event);
        const source = dragging;

        event.preventDefault();
        setDropTarget(null);

        if (!canDrop(event, target)) {
            return;
        }

        if (isExternal(event)) {
            onDropFiles?.(target, event.dataTransfer);
        } else if (source) {
            onMove?.(source, target, { copy: event.ctrlKey || event.altKey });
        }
    });

    /* ----- Teclado: setas navegam, → abre pasta, ← fecha/sobe, Enter abre ----- */

    function visibleRows() {
        return [...rootList.querySelectorAll('.studio-tree__row[data-path]')].filter((row) => row.offsetParent !== null);
    }

    function focusRow(row) {
        if (row) {
            setFocus(row.dataset.path);
            row.focus();
        }
    }

    container.addEventListener('keydown', (event) => {
        if (event.target.closest?.('.studio-tree__input')) {
            return;
        }

        const rows = visibleRows();
        const index = rows.indexOf(document.activeElement);
        const node = nodes.get(document.activeElement?.dataset?.path);
        const ctrl = (event.ctrlKey || event.metaKey) && !event.altKey;
        const command = ctrl ? { c: 'copy', x: 'cut', v: 'paste', d: 'duplicate' }[event.key.toLowerCase()] : null;

        if (command) {
            event.preventDefault();
            onCommand?.(command, node?.entry ?? null);
            return;
        }

        switch (event.key) {
            case 'ArrowDown':
                focusRow(rows[Math.min(index + 1, rows.length - 1)] ?? rows[0]);
                break;
            case 'ArrowUp':
                focusRow(rows[Math.max(index - 1, 0)]);
                break;
            case 'ArrowRight':
                if (node?.entry.type === 'dir') {
                    node.expanded ? focusRow(rows[index + 1]) : expand(node.entry.path);
                }
                break;
            case 'ArrowLeft':
                if (node?.expanded) {
                    collapse(node.entry.path);
                } else if (node) {
                    focusRow(nodes.get(parentOf(node.entry.path))?.row);
                }
                break;
            case 'Home':
                focusRow(rows[0]);
                break;
            case 'End':
                focusRow(rows[rows.length - 1]);
                break;
            case 'F2':
                if (node) {
                    startRename(node.entry.path);
                }
                break;
            case 'Delete':
                if (node) {
                    onCommand?.('delete', node.entry);
                }
                break;
            default:
                return;
        }

        event.preventDefault();
    });

    const initial = refresh();

    return {
        refresh,
        reveal,
        expand,
        collapse,
        toggle,
        collapseAll,
        startRename,
        startCreate,
        markCut,
        isExpanded: (path) => Boolean(nodes.get(path)?.expanded),
        has: (path) => nodes.has(path),
        selected: () => nodes.get(selected)?.entry ?? null,
        focus: () => (nodes.get(focused)?.row ?? rootList.querySelector('.studio-tree__row'))?.focus(),
    };
}
