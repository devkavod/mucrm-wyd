/**
 * Área de edição: instância do Monaco + abas de arquivos abertos.
 *
 * Cada arquivo aberto tem seu próprio modelo do Monaco, então conteúdo, histórico de
 * desfazer, cursor e rolagem são preservados ao alternar entre abas. A linguagem é
 * detectada pelo Monaco a partir da extensão no URI do modelo.
 */
import { BASE_OPTIONS, monaco } from './monaco.js';
import { confirmDialog } from './dialog.js';
import { fileIcon, uiIcon } from './icons.js';
import { showMenu } from './menu.js';

export function createWorkspace({ editorEl, tabsEl, welcome, options, onActiveChange, onDirtyChange, onCopyPath, onTabMenu }) {
    const welcomeModel = monaco.editor.createModel(welcome, 'php');
    const tabs = new Map(); // path → { file, model, el, viewState, savedVersion, saving, preview }
    const previewEl = document.createElement('div');
    let active = null;

    const editor = monaco.editor.create(editorEl, { ...BASE_OPTIONS, ...options, model: welcomeModel });

    editorEl.querySelector(':scope > .studio-empty')?.remove();
    previewEl.className = 'studio-preview';
    previewEl.hidden = true;
    editorEl.parentElement.append(previewEl);

    const isDirty = (tab) => Boolean(tab.model) && tab.model.getAlternativeVersionId() !== tab.savedVersion;

    function refreshDirty(tab) {
        tab.el.classList.toggle('is-dirty', isDirty(tab));
        onDirtyChange?.();
    }

    /**
     * Salva a aba ativa com a função de salvamento recebida (endpoint PHP).
     * @param {(path: string, content: string, hash: string) => Promise<{hash: string}>} persist
     * @returns {Promise<object|null>} resposta do backend, ou null se não havia o que salvar
     */
    async function saveActive(persist) {
        const tab = active ? tabs.get(active) : null;

        if (!tab || !tab.model || tab.saving || !isDirty(tab)) {
            return null;
        }

        const version = tab.model.getAlternativeVersionId();

        tab.saving = true;
        tab.el.classList.add('is-saving');
        onDirtyChange?.();

        try {
            const result = await persist(tab.file.path, tab.model.getValue(), tab.file.hash);

            // Se o usuário digitou durante o salvamento, a aba continua alterada.
            tab.file.hash = result.hash;
            tab.savedVersion = version;

            return result;
        } finally {
            tab.saving = false;
            tab.el.classList.remove('is-saving');
            refreshDirty(tab);
        }
    }

    function activate(path, { focus = true } = {}) {
        if (active && tabs.get(active)?.model) {
            tabs.get(active).viewState = editor.saveViewState();
        }

        const tab = path ? tabs.get(path) : null;
        const isPreview = Boolean(tab?.preview);

        active = tab ? path : null;
        editorEl.parentElement.classList.toggle('is-preview', isPreview);
        previewEl.hidden = !isPreview;
        editorEl.hidden = isPreview;

        if (isPreview) {
            previewEl.replaceChildren(tab.preview);
        } else {
            previewEl.replaceChildren();
            editor.setModel(tab ? tab.model : welcomeModel);

            if (tab?.viewState) {
                editor.restoreViewState(tab.viewState);
            }

            editor.layout();
        }

        for (const [tabPath, item] of tabs) {
            item.el.classList.toggle('is-active', tabPath === active);
            item.el.setAttribute('aria-selected', String(tabPath === active));
        }

        tab?.el.scrollIntoView({ block: 'nearest', inline: 'nearest' });

        if (!isPreview && focus) {
            editor.focus();
        }

        onActiveChange?.(tab ? tab.file : null, isPreview ? null : editor.getModel());
    }

    /** Fecha uma aba; com alterações não salvas, pede confirmação. Retorna false se cancelado. */
    async function close(path, { force = false } = {}) {
        const tab = tabs.get(path);

        if (!tab) {
            return true;
        }

        if (!force && isDirty(tab)) {
            const discard = await confirmDialog({
                title: 'Alterações não salvas',
                message: `"${tab.file.name}" tem alterações não salvas. Fechar a aba descarta essas alterações (use Ctrl+S para salvar antes).`,
                confirmLabel: 'Descartar e fechar',
                danger: true,
            });

            if (!discard) {
                return false;
            }
        }

        const order = [...tabs.keys()];
        const index = order.indexOf(path);

        tab.el.remove();
        tabs.delete(path);

        if (active === path) {
            active = null;
            activate([...tabs.keys()][Math.min(index, tabs.size - 1)] ?? null);
        }

        tab.model?.dispose();

        return true;
    }

    async function closeMany(paths) {
        for (const path of paths) {
            if (!(await close(path))) {
                return;
            }
        }
    }

    const tabPath = (el) => el.dataset.path;

    function renderTab(file) {
        const el = document.createElement('div');
        const label = document.createElement('button');
        const name = document.createElement('span');
        const closeBtn = document.createElement('button');

        el.className = 'studio-tab';
        el.setAttribute('role', 'tab');
        el.title = file.path;
        el.dataset.path = file.path;

        label.type = 'button';
        label.className = 'studio-tab__label';
        name.className = 'studio-tab__name';
        name.textContent = file.name;
        label.append(fileIcon(file.path), name);
        label.addEventListener('click', () => activate(tabPath(el)));

        closeBtn.type = 'button';
        closeBtn.className = 'studio-tab__close';
        closeBtn.setAttribute('aria-label', `Fechar ${file.name}`);
        closeBtn.title = 'Fechar (Ctrl+W)';
        closeBtn.append(uiIcon('close', 14));
        closeBtn.addEventListener('click', () => close(tabPath(el)));

        // Botão do meio fecha a aba.
        el.addEventListener('auxclick', (event) => {
            if (event.button === 1) {
                event.preventDefault();
                close(tabPath(el));
            }
        });

        el.addEventListener('contextmenu', (event) => {
            event.preventDefault();
            showMenu(event.clientX, event.clientY, [
                { label: 'Fechar', icon: 'close', shortcut: 'Ctrl+W', action: () => close(tabPath(el)) },
                { label: 'Fechar outras', action: () => closeMany([...tabs.keys()].filter((p) => p !== tabPath(el))) },
                { label: 'Fechar todas', action: () => closeMany([...tabs.keys()]) },
                { label: 'Fechar as salvas', action: () => closeMany([...tabs.values()].filter((t) => !isDirty(t)).map((t) => t.file.path)) },
                'separator',
                { label: 'Copiar caminho relativo', icon: 'copy', action: () => onCopyPath?.(tabPath(el)) },
                ...(onTabMenu?.(tabPath(el)) ?? []),
            ]);
        });

        el.append(label, closeBtn);

        return el;
    }

    /**
     * Abre um arquivo retornado pelo endpoint de leitura ({ path, name, content, hash … }).
     */
    function open(file, { focus = true } = {}) {
        if (tabs.has(file.path)) {
            activate(file.path, { focus });
            return;
        }

        const uri = monaco.Uri.from({ scheme: 'studio', path: `/${file.path}` });

        monaco.editor.getModel(uri)?.dispose();

        const model = monaco.editor.createModel(file.content, undefined, uri);
        const tab = { file, model, el: renderTab(file), viewState: null, savedVersion: model.getAlternativeVersionId() };

        model.onDidChangeContent(() => refreshDirty(tab));

        tabs.set(file.path, tab);
        tabsEl.append(tab.el);
        activate(file.path, { focus });
    }

    /**
     * Abre uma aba sem editor (imagem, fonte, binário…). content: elemento a exibir.
     */
    function openPreview(file, content) {
        if (tabs.has(file.path)) {
            activate(file.path);
            return;
        }

        const tab = { file, model: null, el: renderTab(file), viewState: null, savedVersion: 0, preview: content };

        tab.el.classList.add('is-preview');
        tabs.set(file.path, tab);
        tabsEl.append(tab.el);
        activate(file.path);
    }

    function setTabPath(tab, path) {
        const label = tab.el.querySelector('.studio-tab__label');

        tab.file = { ...tab.file, path, name: path.split('/').pop() };
        tab.el.title = path;
        tab.el.dataset.path = path;
        tab.el.querySelector('.studio-tab__name').textContent = tab.file.name;
        label.firstElementChild?.replaceWith(fileIcon(path));
        tab.el.querySelector('.studio-tab__close')?.setAttribute('aria-label', `Fechar ${tab.file.name}`);
    }

    /**
     * Atualiza as abas depois de renomear/mover um arquivo ou pasta. O conteúdo (inclusive
     * alterações não salvas) é mantido; o histórico de desfazer recomeça.
     */
    function renamePath(from, to) {
        const moved = [...tabs.entries()].filter(([path]) => path === from || path.startsWith(`${from}/`));
        let activeMoved = false;

        for (const [oldPath, tab] of moved) {
            const newPath = to + oldPath.slice(from.length);
            const isActive = active === oldPath;

            tabs.delete(oldPath);

            if (tab.model) {
                const dirty = isDirty(tab);
                const viewState = isActive ? editor.saveViewState() : tab.viewState;
                const uri = monaco.Uri.from({ scheme: 'studio', path: `/${newPath}` });
                const old = tab.model;

                monaco.editor.getModel(uri)?.dispose();

                const model = monaco.editor.createModel(old.getValue(), undefined, uri);

                tab.model = model;
                tab.viewState = viewState;
                tab.savedVersion = dirty ? -1 : model.getAlternativeVersionId();
                model.onDidChangeContent(() => refreshDirty(tab));

                if (isActive) {
                    editor.setModel(model);

                    if (viewState) {
                        editor.restoreViewState(viewState);
                    }
                }

                old.dispose();
            }

            setTabPath(tab, newPath);
            tabs.set(newPath, tab);
            refreshDirty(tab);

            if (isActive) {
                active = newPath;
                activeMoved = true;
            }
        }

        if (activeMoved) {
            const tab = tabs.get(active);
            onActiveChange?.(tab.file, tab.model ? editor.getModel() : null);
        }

        return moved.length;
    }

    /** Abas afetadas por excluir/mover o caminho (arquivo ou pasta). */
    function pathsUnder(path) {
        return [...tabs.keys()].filter((p) => p === path || p.startsWith(`${path}/`));
    }

    window.addEventListener('beforeunload', (event) => {
        if ([...tabs.values()].some(isDirty)) {
            event.preventDefault();
            event.returnValue = '';
        }
    });

    return {
        editor,
        open,
        activate,
        close,
        closeActive: () => (active ? close(active) : Promise.resolve(true)),
        closeAll: () => closeMany([...tabs.keys()]),
        saveActive,
        isOpen: (path) => tabs.has(path),
        openPreview,
        renamePath,
        pathsUnder,
        isDirtyPath: (path) => Boolean(tabs.get(path) && isDirty(tabs.get(path))),
        closeForced: (paths) => paths.forEach((path) => close(path, { force: true })),
        /** Recarrega uma aba sem alterações locais (ex.: arquivo substituído por upload). */
        reload(file) {
            const tab = tabs.get(file.path);

            if (tab?.model && !isDirty(tab)) {
                tab.file.hash = file.hash;
                tab.model.setValue(file.content);
                tab.savedVersion = tab.model.getAlternativeVersionId();
                refreshDirty(tab);
            }
        },
        activePath: () => active,
        canSave: () => {
            const tab = active ? tabs.get(active) : null;

            return Boolean(tab && tab.model && !tab.saving && isDirty(tab));
        },
        isPreview: () => Boolean(active && tabs.get(active)?.preview),
        openPaths: () => [...tabs.keys()],
        applyOptions: (changes) => editor.updateOptions(changes),
    };
}
