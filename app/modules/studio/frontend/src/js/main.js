/**
 * MUCRM Studio — ponto de entrada do frontend.
 *
 * Liga explorador (backend PHP), abas + Monaco, layout redimensionável, painel inferior,
 * busca rápida, paleta de comandos, barra de status e atalhos, além das operações de
 * arquivo (criar, renomear, mover, copiar, excluir para a lixeira, enviar e baixar).
 */
import '@fontsource-variable/geist';
import { monaco, userOptions, whenFontReady } from './monaco.js';
import { fetchFile, rawUrl, saveFile } from './api.js';
import { createCodeMap } from './codemap.js';
import { createExplorer, parentOf } from './explorer.js';
import { createFileOps, formatBytes } from './fileops.js';
import { createFileIndex } from './file-index.js';
import { fileIcon, hydrateIcons, uiIcon } from './icons.js';
import { createLayout } from './layout.js';
import { showMenu } from './menu.js';
import { createPalette } from './palette.js';
import { createPanel } from './panel.js';
import { createTerminal } from './terminal.js';
import { FONT_SIZE, openSettingsDialog, setFontSize, settings } from './settings.js';
import { createWorkspace } from './workspace.js';
import '../css/studio.css';

const WELCOME = `<?php

/**
 * MUCRM Editor
 *
 * Ctrl+S           salvar
 * Ctrl+P           busca rápida de arquivos
 * Ctrl+Shift+P     paleta de comandos
 * Ctrl+B / Ctrl+J  barra lateral / painel inferior
 * Ctrl+W           fechar aba
 *
 * No explorador:
 * F2               renomear
 * Delete           mover para a lixeira (restaurável por 30 dias)
 * Ctrl+C / Ctrl+X  copiar / recortar     Ctrl+V  colar     Ctrl+D  duplicar
 * Arraste arquivos do computador para enviar; arraste itens para mover
 * (com Ctrl, copia).
 *
 * O explorador mostra apenas o que pode ser acessado.
 * Cada salvamento guarda um backup da versão anterior no servidor.
 */
`;

const $ = (selector) => document.querySelector(selector);
const MAX_RECENT = 12;

const extensionOf = (path) => (path.split('/').pop().match(/\.([^.]+)$/)?.[1] ?? '').toLowerCase();
const IMAGE = new Set(['png', 'jpg', 'jpeg', 'gif', 'webp', 'avif', 'bmp', 'ico']);
const AUDIO = new Set(['mp3', 'ogg', 'wav']);
const VIDEO = new Set(['mp4', 'webm']);
const FONT = new Set(['woff', 'woff2', 'ttf', 'otf']);

function boot() {
    const root = $('[data-studio]');

    if (!root || !$('[data-studio-editor]')) {
        return;
    }

    hydrateIcons(root);

    const recent = [];
    const loading = new Set();
    let activeFile = null;

    const layout = createLayout(root);
    const index = createFileIndex(root.dataset.apiTree);

    let terminal = null;

    const panel = createPanel(root, {
        onShow(name) {
            layout.setPanelVisible(true);

            if (name === 'terminal') {
                terminal?.activate();
            }
        },
        onClear: (name) => name === 'terminal' && terminal?.clear(),
        onRevealMarker(marker) {
            const editor = workspace.editor;
            editor.setSelection(new monaco.Selection(marker.startLineNumber, marker.startColumn, marker.endLineNumber, marker.endColumn));
            editor.revealRangeInCenterIfOutsideViewport(editor.getSelection());
            editor.focus();
        },
    });

    /* ----- Utilidades ----- */

    async function copyPath(path) {
        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(path);
            } else {
                // HTTP sem TLS: a API de área de transferência não está disponível.
                const field = Object.assign(document.createElement('textarea'), { value: path });
                document.body.append(field);
                field.select();
                document.execCommand('copy');
                field.remove();
            }

            panel.log(`Caminho copiado: ${path}`);
        } catch {
            panel.log(`Não foi possível copiar o caminho: ${path}`, 'warning');
        }
    }

    const saveButton = root.querySelector('[data-action="save"]');

    function updateSaveButton() {
        saveButton.disabled = !workspace.canSave();
    }

    /** Salva a aba ativa pelo endpoint PHP (Ctrl+S / botão Salvar). */
    async function save() {
        const path = workspace.activePath();

        if (!path || !workspace.canSave()) {
            return;
        }

        try {
            const result = await workspace.saveActive((filePath, content, hash) =>
                saveFile(root.dataset.apiSave, filePath, content, hash));

            if (result) {
                panel.log(`Salvo: ${result.path} (${formatBytes(result.size)})`);
            }
        } catch (error) {
            panel.log(`Não foi possível salvar ${path}: ${error.message}`, 'error');
        }
    }

    /* ----- Barra de status e breadcrumb ----- */

    const status = (name) => root.querySelector(`[data-status="${name}"]`);

    function updateCursor() {
        if (workspace.isPreview()) {
            status('cursor').textContent = '';
            return;
        }

        const editor = workspace.editor;
        const position = editor.getPosition();
        const selection = editor.getSelection();
        const selected = selection && !selection.isEmpty() ? editor.getModel()?.getValueInRange(selection).length : 0;

        status('cursor').textContent = position
            ? `Ln ${position.lineNumber}, Col ${position.column}${selected ? ` (${selected} selecionados)` : ''}`
            : '';
    }

    function updateStatus(model) {
        const options = model?.getOptions();
        const languageId = model?.getLanguageId();
        const language = monaco.languages.getLanguages().find((lang) => lang.id === languageId);

        status('indent').textContent = activeFile && options ? `${options.insertSpaces ? 'Espaços' : 'Tab'}: ${options.tabSize}` : '';
        status('encoding').textContent = activeFile && model ? 'UTF-8' : '';
        status('eol').textContent = activeFile && model ? (model.getEOL() === '\r\n' ? 'CRLF' : 'LF') : '';
        status('language').textContent = activeFile ? (language?.aliases?.[0] ?? languageId ?? '') : '';
        updateCursor();
    }

    function updateProblems(model) {
        const { errors, warnings } = panel.renderProblems(model);
        status('errors').textContent = String(errors);
        status('warnings').textContent = String(warnings);
    }

    function renderBreadcrumbs(file) {
        const nav = $('[data-studio-breadcrumbs]');

        if (!file) {
            nav.replaceChildren(Object.assign(document.createElement('span'), { className: 'studio-crumb is-muted', textContent: 'Bem-vindo' }));
            return;
        }

        const parts = file.path.split('/');
        const crumbs = [];

        parts.forEach((part, i) => {
            if (i > 0) {
                crumbs.push(uiIcon('chevron', 12));
            }

            const isFile = i === parts.length - 1;
            const crumb = document.createElement(isFile ? 'span' : 'button');

            crumb.className = isFile ? 'studio-crumb is-current' : 'studio-crumb';

            if (isFile) {
                crumb.append(fileIcon(file.path));
            } else {
                const dir = parts.slice(0, i + 1).join('/');
                crumb.type = 'button';
                crumb.title = `Mostrar ${dir} no explorador`;
                crumb.addEventListener('click', () => {
                    layout.toggleSidebar(true);
                    explorer.reveal(dir);
                });
            }

            crumb.append(document.createTextNode(part));
            crumbs.push(crumb);
        });

        nav.replaceChildren(...crumbs);
    }

    /* ----- Editor e abas ----- */

    const workspace = createWorkspace({
        editorEl: $('[data-studio-editor]'),
        tabsEl: $('[data-studio-tabs]'),
        welcome: WELCOME,
        options: userOptions(settings.all()),
        onCopyPath: copyPath,
        onTabMenu: (path) => [
            { label: 'Revelar no explorador', icon: 'files', action: () => { layout.toggleSidebar(true); explorer.reveal(path, { focus: true }); } },
            { label: 'Renomear…', icon: 'pencil', shortcut: 'F2', action: () => renameFromTab(path) },
            { label: 'Baixar', icon: 'download', action: () => fileops.download({ path, type: 'file' }) },
        ],
        onDirtyChange: () => updateSaveButton(),
        onActiveChange(file, model) {
            activeFile = file;
            updateSaveButton();
            renderBreadcrumbs(file);
            updateStatus(model);
            updateProblems(model);

            if (file) {
                explorer.reveal(file.path);
            }
        },
    });

    whenFontReady();

    const codemap = createCodeMap($('[data-studio-codemap]'), workspace.editor, {
        size: settings.get('minimapScale'),
        visible: settings.get('minimap'),
    });

    workspace.editor.onDidChangeCursorSelection(updateCursor);
    workspace.editor.onDidChangeModelOptions(() => updateStatus(workspace.editor.getModel()));
    monaco.editor.onDidChangeMarkers((uris) => {
        const model = workspace.editor.getModel();

        if (model && uris.some((uri) => uri.toString() === model.uri.toString())) {
            updateProblems(model);
        }
    });

    settings.onChange((changes, state) => {
        if (['fontSize', 'editorFont', 'wordWrap', 'ligatures'].some((key) => key in changes)) {
            workspace.applyOptions(userOptions(state));
        }

        if ('minimap' in changes) {
            codemap.setVisible(state.minimap);
        }

        if ('minimapScale' in changes) {
            codemap.setSize(state.minimapScale);
        }
    });

    /* ----- Pré-visualização (imagens, mídia, fontes, binários) ----- */

    function previewView(path, reason = '') {
        const ext = extensionOf(path);
        const name = path.split('/').pop();
        const url = rawUrl(root.dataset.apiRaw, path);
        const box = document.createElement('div');
        const stage = document.createElement('div');
        const info = document.createElement('div');
        const title = document.createElement('span');
        const meta = document.createElement('span');
        const actions = document.createElement('div');
        const download = document.createElement('button');
        const external = document.createElement('a');

        box.className = 'studio-preview__box';
        stage.className = 'studio-preview__stage';
        info.className = 'studio-preview__info';
        title.className = 'studio-preview__name';
        title.textContent = name;
        meta.className = 'studio-preview__meta';
        actions.className = 'studio-preview__actions';

        download.type = 'button';
        download.className = 'studio-btn';
        download.append(uiIcon('download', 14), document.createTextNode('Baixar'));
        download.addEventListener('click', () => fileops.download({ path, name, type: 'file' }));

        external.className = 'studio-btn studio-btn--ghost';
        external.href = url;
        external.target = '_blank';
        external.rel = 'noopener';
        external.append(uiIcon('external', 14), document.createTextNode('Abrir em nova aba'));

        if (IMAGE.has(ext)) {
            const img = document.createElement('img');
            stage.classList.add('is-checker');
            img.alt = name;
            img.src = url;
            img.addEventListener('load', () => {
                meta.textContent = `${img.naturalWidth} × ${img.naturalHeight} px`;
            });
            img.addEventListener('error', () => {
                meta.textContent = 'Não foi possível exibir a imagem.';
            });
            stage.append(img);
            actions.append(download, external);
        } else if (AUDIO.has(ext) || VIDEO.has(ext)) {
            const media = document.createElement(AUDIO.has(ext) ? 'audio' : 'video');
            media.controls = true;
            media.preload = 'metadata';
            media.src = url;
            stage.append(media);
            actions.append(download, external);
        } else if (FONT.has(ext)) {
            const family = `studio-preview-${Math.random().toString(36).slice(2)}`;
            const sample = document.createElement('div');
            sample.className = 'studio-preview__font';
            sample.style.fontFamily = `"${family}", var(--font-ui)`;

            for (const [size, text] of [[40, 'MUCRM Editor'], [22, 'AaBbCcDdEeFfGgHhIiJj 0123456789'], [15, 'O rápido guerreiro dourado salta sobre o dragão preguiçoso.']]) {
                const line = document.createElement('p');
                line.style.fontSize = `${size}px`;
                line.textContent = text;
                sample.append(line);
            }

            new FontFace(family, `url("${url}")`).load()
                .then((face) => document.fonts.add(face))
                .catch(() => {
                    meta.textContent = 'Não foi possível carregar a fonte.';
                });
            stage.append(sample);
            actions.append(download);
        } else {
            const icon = uiIcon('binary', 48);
            const text = document.createElement('p');
            stage.classList.add('is-binary');
            text.textContent = reason || 'Este arquivo não é texto e não pode ser editado aqui.';
            stage.append(icon, text);
            actions.append(download);
        }

        info.append(title, meta);
        box.append(stage, info, actions);

        return box;
    }

    const canPreview = (path) => {
        const ext = extensionOf(path);

        return IMAGE.has(ext) || AUDIO.has(ext) || VIDEO.has(ext) || FONT.has(ext);
    };

    function remember(path) {
        recent.splice(0, recent.length, path, ...recent.filter((p) => p !== path).slice(0, MAX_RECENT - 1));
    }

    async function openFile(entry, { focus = true } = {}) {
        if (workspace.isOpen(entry.path)) {
            workspace.activate(entry.path, { focus });
            return;
        }

        if (loading.has(entry.path)) {
            return;
        }

        const name = entry.path.split('/').pop();

        if (canPreview(entry.path)) {
            workspace.openPreview({ path: entry.path, name }, previewView(entry.path));
            remember(entry.path);
            return;
        }

        loading.add(entry.path);

        try {
            const file = await fetchFile(root.dataset.apiFile, entry.path);

            workspace.open(file, { focus });
            remember(file.path);
            panel.log(`Aberto: ${file.path} (${formatBytes(file.size)})`);

            if (layout.isCompact()) {
                layout.toggleSidebar(false);
            }
        } catch (error) {
            // Binário ou grande demais: mostra uma aba com download em vez de só um erro.
            if (/binário|UTF-8|maior que o limite/i.test(error.message)) {
                workspace.openPreview({ path: entry.path, name }, previewView(entry.path, error.message));
                remember(entry.path);
            } else {
                panel.log(`${entry.path}: ${error.message}`, 'error');
            }
        } finally {
            loading.delete(entry.path);
        }
    }

    /* ----- Explorador e operações de arquivo ----- */

    const fileops = createFileOps({
        urls: root.dataset,
        explorer: () => explorer,
        workspace,
        panel,
        index,
        openFile,
        readFile: (path) => fetchFile(root.dataset.apiFile, path),
        progressEl: $('[data-studio-upload]'),
    });

    /** Pasta de destino para "novo"/"enviar": a selecionada, a do arquivo selecionado ou o tema ativo. */
    function targetDir(entry = explorer.selected()) {
        if (!entry) {
            return root.dataset.defaultDir || '';
        }

        return entry.type === 'dir' ? entry.path : parentOf(entry.path);
    }

    function newItem(type, entry) {
        layout.toggleSidebar(true);
        explorer.startCreate(targetDir(entry), type);
    }

    async function renameFromTab(path) {
        layout.toggleSidebar(true);
        await explorer.reveal(path);

        if (explorer.has(path)) {
            explorer.startRename(path);
        }
    }

    function entryMenu(entry) {
        const isDir = entry.type === 'dir';
        const clipboard = fileops.hasClipboard()
            ? [{ label: 'Colar', icon: 'paste', shortcut: 'Ctrl+V', action: () => fileops.paste(entry) }]
            : [];

        return [
            ...(isDir
                ? [
                    { label: 'Novo arquivo…', icon: 'file-plus', action: () => newItem('file', entry) },
                    { label: 'Nova pasta…', icon: 'folder-plus', action: () => newItem('dir', entry) },
                    { label: 'Enviar arquivos…', icon: 'upload', action: () => fileops.pick(entry.path) },
                    { label: 'Enviar pasta…', icon: 'folder-upload', action: () => fileops.pick(entry.path, { folder: true }) },
                ]
                : [
                    { label: 'Abrir', shortcut: 'Enter', action: () => openFile(entry) },
                    { label: 'Baixar', icon: 'download', action: () => fileops.download(entry) },
                ]),
            'separator',
            { label: 'Recortar', icon: 'cut', shortcut: 'Ctrl+X', action: () => fileops.cut(entry) },
            { label: 'Copiar', icon: 'copy', shortcut: 'Ctrl+C', action: () => fileops.copy(entry) },
            ...clipboard,
            { label: 'Duplicar', icon: 'duplicate', shortcut: 'Ctrl+D', action: () => fileops.duplicate(entry) },
            'separator',
            { label: 'Copiar caminho relativo', action: () => copyPath(entry.path) },
            ...(isDir
                ? [
                    { label: explorer.isExpanded(entry.path) ? 'Recolher' : 'Expandir', action: () => explorer.toggle(entry.path) },
                    { label: 'Atualizar pasta', icon: 'refresh', action: () => { index.invalidate(); explorer.refresh(entry.path); } },
                ]
                : []),
            'separator',
            { label: 'Renomear…', icon: 'pencil', shortcut: 'F2', action: () => explorer.startRename(entry.path) },
            { label: 'Excluir', icon: 'trash', shortcut: 'Delete', action: () => fileops.remove(entry) },
        ];
    }

    const explorer = createExplorer($('[data-studio-explorer]'), {
        apiUrl: root.dataset.apiTree,
        onOpen: openFile,
        onContextMenu: (event, entry) => showMenu(event.clientX, event.clientY, entryMenu(entry)),
        onRename: (entry, name) => fileops.rename(entry, name),
        onCreate: (parent, type, name) => fileops.create(parent, type, name),
        onMove: (entry, target, options) => fileops.move(entry, target, options),
        onDropFiles: (target, dataTransfer) => fileops.drop(target === '' ? (root.dataset.defaultDir || '') : target, dataTransfer),
        onCommand(command, entry) {
            if (command === 'paste') {
                fileops.paste(entry);
            } else if (entry) {
                ({ copy: fileops.copy, cut: fileops.cut, duplicate: fileops.duplicate, delete: fileops.remove })[command]?.(entry);
            }
        },
    });

    function refreshExplorer() {
        index.invalidate();
        explorer.refresh();
        panel.log('Explorador atualizado.');
    }

    $('[data-studio-explorer]').addEventListener('contextmenu', (event) => {
        event.preventDefault();
        const dir = root.dataset.defaultDir || '';

        showMenu(event.clientX, event.clientY, [
            ...(dir
                ? [
                    { label: `Novo arquivo em ${dir}…`, icon: 'file-plus', action: () => newItem('file', { path: dir, type: 'dir' }) },
                    { label: `Enviar arquivos para ${dir}…`, icon: 'upload', action: () => fileops.pick(dir) },
                    ...(fileops.hasClipboard() ? [{ label: `Colar em ${dir}`, icon: 'paste', action: () => fileops.paste(null) }] : []),
                    'separator',
                ]
                : []),
            { label: 'Atualizar explorador', icon: 'refresh', action: refreshExplorer },
            { label: 'Recolher pastas', icon: 'collapse', action: () => explorer.collapseAll() },
            { label: 'Lixeira…', icon: 'trash-restore', action: fileops.showTrash },
        ]);
    });

    /* ----- Comandos (apenas o que existe de fato) ----- */

    function editorAction(id) {
        workspace.editor.focus();
        workspace.editor.getAction(id)?.run();
    }

    function getCommands() {
        const hasFile = Boolean(workspace.activePath());
        const format = workspace.editor.getAction('editor.action.formatDocument');

        return [
            { label: 'Arquivo: Busca rápida de arquivos', shortcut: 'Ctrl+P', icon: 'search', run: () => palette.open('') },
            hasFile && { label: 'Arquivo: Fechar aba', shortcut: 'Ctrl+W', icon: 'close', run: () => workspace.closeActive() },
            hasFile && { label: 'Arquivo: Fechar todas as abas', icon: 'close', run: () => workspace.closeAll() },
            hasFile && { label: 'Arquivo: Copiar caminho relativo', icon: 'copy', run: () => copyPath(workspace.activePath()) },
            hasFile && { label: 'Explorador: Revelar arquivo ativo', icon: 'files', run: () => { layout.toggleSidebar(true); explorer.reveal(workspace.activePath()); } },
            { label: 'Explorador: Atualizar', icon: 'refresh', run: refreshExplorer },
            { label: 'Arquivo: Novo arquivo…', icon: 'file-plus', run: () => newItem('file') },
            { label: 'Arquivo: Nova pasta…', icon: 'folder-plus', run: () => newItem('dir') },
            { label: 'Arquivo: Enviar arquivos…', icon: 'upload', run: () => fileops.pick(targetDir()) },
            { label: 'Arquivo: Enviar pasta…', icon: 'folder-upload', run: () => fileops.pick(targetDir(), { folder: true }) },
            { label: 'Arquivo: Abrir lixeira', icon: 'trash-restore', run: fileops.showTrash },
            hasFile && { label: 'Arquivo: Renomear arquivo ativo…', icon: 'pencil', run: () => renameFromTab(workspace.activePath()) },
            hasFile && { label: 'Arquivo: Duplicar arquivo ativo', icon: 'duplicate', run: () => fileops.duplicate({ path: workspace.activePath(), type: 'file', name: workspace.activePath().split('/').pop() }) },
            hasFile && { label: 'Arquivo: Baixar arquivo ativo', icon: 'download', run: () => fileops.download({ path: workspace.activePath(), type: 'file' }) },
            hasFile && { label: 'Arquivo: Excluir arquivo ativo', icon: 'trash', run: () => fileops.remove({ path: workspace.activePath(), type: 'file', name: workspace.activePath().split('/').pop() }) },
            { label: 'Explorador: Recolher pastas', icon: 'collapse', run: () => explorer.collapseAll() },
            { label: 'Exibir: Alternar barra lateral', shortcut: 'Ctrl+B', icon: 'panel-left', run: () => layout.toggleSidebar() },
            { label: 'Exibir: Alternar painel inferior', shortcut: 'Ctrl+J', icon: 'panel-bottom', run: () => layout.togglePanel() },
            { label: 'Exibir: Problemas', icon: 'warning', run: () => panel.show('problems') },
            { label: 'Exibir: Saída', icon: 'info', run: () => panel.show('output') },
            { label: 'Exibir: Terminal do MUCRM', icon: 'command', run: () => panel.show('terminal') },
            hasFile && workspace.canSave() && { label: 'Arquivo: Salvar', shortcut: 'Ctrl+S', icon: 'save', run: save },
            { label: `Exibir: ${settings.get('minimap') ? 'Ocultar' : 'Mostrar'} mapa de código`, icon: 'settings', run: () => settings.set({ minimap: !settings.get('minimap') }) },
            { label: `Exibir: ${settings.get('wordWrap') ? 'Desativar' : 'Ativar'} quebra de linha`, icon: 'settings', run: () => settings.set({ wordWrap: !settings.get('wordWrap') }) },
            { label: 'Exibir: Aumentar fonte', icon: 'settings', run: () => setFontSize(settings.get('fontSize') + 1) },
            { label: 'Exibir: Diminuir fonte', icon: 'settings', run: () => setFontSize(settings.get('fontSize') - 1) },
            { label: 'Exibir: Restaurar tamanho da fonte', icon: 'settings', run: () => setFontSize(FONT_SIZE.default) },
            hasFile && { label: 'Editor: Localizar', shortcut: 'Ctrl+F', icon: 'search', run: () => editorAction('actions.find') },
            hasFile && { label: 'Editor: Substituir', shortcut: 'Ctrl+H', icon: 'search', run: () => editorAction('editor.action.startFindReplaceAction') },
            hasFile && { label: 'Editor: Ir para linha', shortcut: 'Ctrl+G', icon: 'enter', run: () => editorAction('editor.action.gotoLine') },
            hasFile && format?.isSupported() && { label: 'Editor: Formatar documento', shortcut: 'Shift+Alt+F', icon: 'settings', run: () => editorAction('editor.action.formatDocument') },
            { label: 'Editor: Comandos do editor (Monaco)', shortcut: 'F1', icon: 'command', run: () => editorAction('editor.action.quickCommand') },
            { label: 'Painel: Limpar saída', icon: 'eraser', run: () => root.querySelector('[data-action="output-clear"]').click() },
            { label: 'Preferências: Configurações do editor', icon: 'settings', run: openSettingsDialog },
        ].filter(Boolean);
    }

    const palette = createPalette({
        index,
        getCommands,
        getRecent: () => recent.filter((path) => path !== workspace.activePath()),
        openFile,
    });

    index.onChange((state) => {
        status('index').textContent = state.done || state.scanned === 0 ? '' : `Indexando arquivos… ${state.scanned} pastas`;
    });

    /* ----- Botões com data-action ----- */

    const actions = {
        'quick-open': () => palette.open(''),
        'command-palette': () => palette.open('>'),
        save,
        'toggle-sidebar': () => layout.toggleSidebar(),
        'toggle-panel': () => layout.togglePanel(),
        settings: openSettingsDialog,
        'explorer-refresh': refreshExplorer,
        'explorer-collapse': () => explorer.collapseAll(),
        'explorer-new-file': () => newItem('file'),
        'explorer-new-folder': () => newItem('dir'),
        'explorer-upload': () => fileops.pick(targetDir()),
        trash: fileops.showTrash,
        'show-problems': () => panel.show('problems'),
    };

    root.addEventListener('click', (event) => {
        const button = event.target.closest('[data-action]');

        if (button && actions[button.dataset.action]) {
            actions[button.dataset.action]();
        }
    });

    /* ----- Atalhos -----
     * Registrados na fase de captura para valer também com o foco no Monaco. Nenhum
     * deles é usado pelo Monaco. Ctrl+Alt (AltGr em teclados ABNT2) é ignorado.
     * Observação: em uma aba comum, o navegador não deixa a página interceptar Ctrl+W.
     */
    const shortcuts = {
        s: save,
        p: () => palette.open(''),
        'shift+p': () => palette.open('>'),
        w: () => workspace.closeActive(),
        b: () => layout.toggleSidebar(),
        j: () => layout.togglePanel(),
    };

    window.addEventListener('keydown', (event) => {
        if (!(event.ctrlKey || event.metaKey) || event.altKey || document.querySelector('dialog[open]')) {
            return;
        }

        const handler = shortcuts[`${event.shiftKey ? 'shift+' : ''}${event.key.toLowerCase()}`];

        if (handler) {
            event.preventDefault();
            event.stopPropagation();
            handler();
        }
    }, true);

    renderBreadcrumbs(null);
    updateStatus(null);
    updateProblems(null);
    /* ----- Terminal do MUCRM (aba do painel inferior) ----- */

    const busy = root.querySelector('[data-terminal-busy]');

    terminal = createTerminal(root.querySelector('[data-panel-view="terminal"]'), {
        commandsUrl: root.dataset.apiTerminalCommands,
        runUrl: root.dataset.apiTerminalRun,
        onRunningChange(running) {
            busy.hidden = !running;
        },
    });

    if (settings.get('panelView') === 'terminal') {
        terminal.activate();
    }

    const launch = new URLSearchParams(location.search);
    const launchFile = launch.get('file');

    if (launchFile) {
        openFile({ path: launchFile, type: 'file' }).then(() => {
            const line = Number(launch.get('line'));

            if (line > 0) {
                const column = Number(launch.get('column'));
                workspace.editor.revealLineInCenter(line);
                workspace.editor.setPosition({ lineNumber: line, column: column > 0 ? column : 1 });
                workspace.editor.focus();
            }
        });
    }

    panel.log('MUCRM Editor iniciado.');
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
