/**
 * Ícones do Studio.
 *
 * - Interface: Lucide (o mesmo conjunto usado no painel administrativo do MUCRM).
 * - Arquivos e pastas: Material Icon Theme (MIT), escolhidos pela extensão do arquivo
 *   ou pelo nome da pasta. Só os SVGs listados abaixo entram no build.
 */
import {
    createElement, ArchiveRestore, ArrowLeft, ChevronRight, CircleX, ClipboardPaste, Command, Copy, CopyPlus, CornerDownLeft,
    Download, Eraser, ExternalLink, FilePlus, FileQuestion, Files, FolderPlus, FolderUp, Image, Info, ListCollapse,
    PanelBottom, PanelLeft, Pencil, RefreshCw, RotateCcw, Save, Scissors, Search, Settings, Trash2, TriangleAlert, Upload, X,
} from 'lucide';

const UI = {
    'arrow-left': ArrowLeft,
    binary: FileQuestion,
    chevron: ChevronRight,
    close: X,
    collapse: ListCollapse,
    command: Command,
    copy: Copy,
    cut: Scissors,
    download: Download,
    duplicate: CopyPlus,
    external: ExternalLink,
    enter: CornerDownLeft,
    eraser: Eraser,
    error: CircleX,
    'file-plus': FilePlus,
    files: Files,
    'folder-plus': FolderPlus,
    'folder-upload': FolderUp,
    image: Image,
    info: Info,
    'panel-bottom': PanelBottom,
    'panel-left': PanelLeft,
    paste: ClipboardPaste,
    pencil: Pencil,
    refresh: RefreshCw,
    restore: RotateCcw,
    save: Save,
    search: Search,
    settings: Settings,
    trash: Trash2,
    'trash-restore': ArchiveRestore,
    upload: Upload,
    warning: TriangleAlert,
};

/** Ícone de interface (SVG do Lucide). */
export function uiIcon(name, size = 16) {
    const svg = createElement(UI[name] ?? UI.info, { width: size, height: size, 'stroke-width': 1.75, 'aria-hidden': 'true' });
    svg.classList.add('studio-ui-icon');

    return svg;
}

/** Preenche os elementos [data-icon] da view com o ícone correspondente. */
export function hydrateIcons(root = document) {
    for (const el of root.querySelectorAll('[data-icon]')) {
        el.replaceChildren(uiIcon(el.dataset.icon));
        el.classList.add('studio-icon-slot');
    }
}

/* ------------------------------------------------------------------ arquivos */

const SVGS = Object.fromEntries(
    Object.entries(import.meta.glob(
        '../../node_modules/material-icon-theme/icons/{php,javascript,typescript,react,react_ts,css,sass,less,html,json,markdown,readme,image,svg,font,settings,tune,xml,yaml,document,database,lock,console,file,folder,folder-open,folder-admin,folder-admin-open,folder-api,folder-api-open,folder-app,folder-app-open,folder-class,folder-class-open,folder-components,folder-components-open,folder-config,folder-config-open,folder-controller,folder-controller-open,folder-core,folder-core-open,folder-css,folder-css-open,folder-database,folder-database-open,folder-event,folder-event-open,folder-font,folder-font-open,folder-helper,folder-helper-open,folder-images,folder-images-open,folder-include,folder-include-open,folder-javascript,folder-javascript-open,folder-job,folder-job-open,folder-layout,folder-layout-open,folder-mail,folder-mail-open,folder-middleware,folder-middleware-open,folder-migrations,folder-migrations-open,folder-packages,folder-packages-open,folder-public,folder-public-open,folder-client,folder-client-open,folder-resource,folder-resource-open,folder-routes,folder-routes-open,folder-shared,folder-shared-open,folder-src,folder-src-open,folder-theme,folder-theme-open,folder-utils,folder-utils-open,folder-views,folder-views-open}.svg',
        { query: '?raw', import: 'default', eager: true },
    )).map(([path, svg]) => [path.split('/').pop().replace('.svg', ''), svg]),
);

const EXTENSIONS = {
    php: 'php',
    js: 'javascript', mjs: 'javascript', cjs: 'javascript',
    ts: 'typescript', mts: 'typescript', cts: 'typescript',
    jsx: 'react', tsx: 'react_ts',
    css: 'css', scss: 'sass', sass: 'sass', less: 'less',
    html: 'html', htm: 'html',
    json: 'json',
    md: 'markdown', markdown: 'markdown',
    png: 'image', jpg: 'image', jpeg: 'image', gif: 'image', webp: 'image', bmp: 'image', ico: 'image', avif: 'image',
    svg: 'svg',
    ttf: 'font', otf: 'font', woff: 'font', woff2: 'font', eot: 'font',
    ini: 'settings', conf: 'settings', cfg: 'settings', toml: 'settings', neon: 'settings',
    xml: 'xml', yml: 'yaml', yaml: 'yaml',
    txt: 'document', sql: 'database', lock: 'lock', sh: 'console',
};

const FILE_NAMES = {
    'readme.md': 'readme',
    'composer.json': 'settings',
    'package.json': 'settings',
    'vite.config.js': 'settings',
};

const FOLDERS = {
    admin: 'folder-admin', panels: 'folder-admin', subadm: 'folder-admin',
    app: 'folder-app',
    assets: 'folder-resource',
    bootstrap: 'folder-core',
    components: 'folder-components', _components: 'folder-components', pagination: 'folder-components',
    config: 'folder-config', configs: 'folder-config', webshop: 'folder-config',
    css: 'folder-css',
    data: 'folder-include',
    database: 'folder-database',
    events: 'folder-event',
    fonts: 'folder-font',
    handlers: 'folder-controller',
    http: 'folder-api',
    images: 'folder-images', img: 'folder-images',
    jobs: 'folder-job',
    js: 'folder-javascript',
    layouts: 'folder-layout', _layouts: 'folder-layout',
    mailers: 'folder-mail', mails: 'folder-mail',
    middlewares: 'folder-middleware', middleware: 'folder-middleware',
    migrations: 'folder-migrations',
    models: 'folder-class',
    modules: 'folder-packages',
    profile: 'folder-client', user: 'folder-client',
    routes: 'folder-routes',
    services: 'folder-helper', support: 'folder-helper', helpers: 'folder-helper',
    shared: 'folder-shared',
    src: 'folder-src', frontend: 'folder-src',
    strategies: 'folder-utils',
    themes: 'folder-theme',
    views: 'folder-views',
    web: 'folder-public',
};

function svgSpan(name) {
    const span = document.createElement('span');
    span.className = 'studio-file-icon';
    // SVGs fixos do pacote de ícones, nunca dados do servidor.
    span.innerHTML = SVGS[name] ?? SVGS.file;

    return span;
}

/** Nome do ícone de um arquivo, pelo nome/extensão (arquivos de config/ usam o ícone de configuração). */
export function fileIconName(path) {
    const name = path.split('/').pop().toLowerCase();

    if (FILE_NAMES[name]) {
        return FILE_NAMES[name];
    }

    if (path.toLowerCase().startsWith('config/')) {
        return 'settings';
    }

    const extension = name.includes('.') ? name.split('.').pop() : '';

    return EXTENSIONS[extension] ?? 'file';
}

export function fileIcon(path) {
    return svgSpan(fileIconName(path));
}

export function folderIcon(name, open = false) {
    const base = FOLDERS[name.toLowerCase()] ?? 'folder';

    return svgSpan(open ? `${base}-open` : base);
}
