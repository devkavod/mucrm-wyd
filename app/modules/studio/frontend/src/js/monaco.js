/**
 * Configuração do Monaco Editor: workers, tema "mucrm-studio" e opções do editor.
 */
import * as monaco from 'monaco-editor';
import EditorWorker from 'monaco-editor/editor/editor.worker?worker';
import JsonWorker from 'monaco-editor/language/json/json.worker?worker';
import CssWorker from 'monaco-editor/language/css/css.worker?worker';
import HtmlWorker from 'monaco-editor/language/html/html.worker?worker';
import TsWorker from 'monaco-editor/language/typescript/ts.worker?worker';
import '@fontsource-variable/geist-mono';
import '@fontsource-variable/jetbrains-mono';

/*
 * Workers do Monaco.
 * Os imports `?worker` fazem o Vite gerar cada worker como arquivo próprio (com hash)
 * em public/assets/studio/workers/. Quando MonacoEnvironment.getWorker existe, o Monaco
 * o usa para todos os labels, por isso todos precisam ser tratados aqui.
 */
self.MonacoEnvironment = {
    getWorker(_workerId, label) {
        switch (label) {
            case 'json':
                return new JsonWorker();
            case 'css':
            case 'scss':
            case 'less':
                return new CssWorker();
            case 'html':
            case 'handlebars':
            case 'razor':
                return new HtmlWorker();
            case 'typescript':
            case 'javascript':
                return new TsWorker();
            default:
                return new EditorWorker();
        }
    },
};

export const THEME = 'mucrm-studio';

/*
 * Paleta própria: grafite azulado com acentos âmbar (palavras-chave), azul (funções e tags),
 * verde-claro (strings) e coral (marcadores PHP).
 */
monaco.editor.defineTheme(THEME, {
    base: 'vs-dark',
    inherit: true,
    rules: [
        { token: '', foreground: 'D5DAE3' },
        { token: 'comment', foreground: '5E6878', fontStyle: 'italic' },
        { token: 'keyword', foreground: 'F2A65A' },
        { token: 'keyword.flow', foreground: 'F2A65A' },
        { token: 'string', foreground: 'A6D189' },
        { token: 'string.escape', foreground: '81C8BE' },
        { token: 'number', foreground: 'EF9FB4' },
        { token: 'regexp', foreground: '81C8BE' },
        { token: 'type', foreground: '7FD4C1' },
        { token: 'type.identifier', foreground: '7FD4C1' },
        { token: 'identifier', foreground: 'D5DAE3' },
        { token: 'variable', foreground: 'F5D58A' },
        { token: 'variable.predefined', foreground: 'F5D58A' },
        { token: 'constant', foreground: 'EF9FB4' },
        { token: 'delimiter', foreground: '8D97A8' },
        { token: 'delimiter.bracket', foreground: 'A9B2C1' },
        { token: 'operator', foreground: 'A9B2C1' },
        { token: 'metatag', foreground: 'FF8A7A' },
        { token: 'metatag.php', foreground: 'FF8A7A' },
        { token: 'tag', foreground: '79B8FF' },
        { token: 'attribute.name', foreground: 'F2A65A' },
        { token: 'attribute.value', foreground: 'A6D189' },
        { token: 'predefined', foreground: '79B8FF' },
        { token: 'annotation', foreground: 'C3A6FF' },
    ],
    colors: {
        'editor.background': '#0C0F14',
        'editor.foreground': '#D5DAE3',
        'editor.lineHighlightBackground': '#141A23',
        'editor.lineHighlightBorder': '#00000000',
        'editor.selectionBackground': '#2B4C7E88',
        'editor.inactiveSelectionBackground': '#2B4C7E44',
        'editor.selectionHighlightBackground': '#2B4C7E44',
        'editor.wordHighlightBackground': '#3A4A6044',
        'editor.findMatchBackground': '#F2A65A55',
        'editor.findMatchHighlightBackground': '#F2A65A26',
        'editorCursor.foreground': '#5B9BFF',
        'editorLineNumber.foreground': '#3B4454',
        'editorLineNumber.activeForeground': '#C3CAD6',
        'editorIndentGuide.background1': '#1A212C',
        'editorIndentGuide.activeBackground1': '#3A475C',
        'editorWhitespace.foreground': '#2A3240',
        'editorBracketMatch.background': '#5B9BFF22',
        'editorBracketMatch.border': '#5B9BFF66',
        'editorGutter.background': '#0C0F14',
        'editorWidget.background': '#121720',
        'editorWidget.border': '#232B38',
        'editorSuggestWidget.background': '#121720',
        'editorSuggestWidget.border': '#232B38',
        'editorSuggestWidget.selectedBackground': '#1D2635',
        'editorHoverWidget.background': '#121720',
        'editorHoverWidget.border': '#232B38',
        'editorStickyScroll.background': '#0F131A',
        'editorStickyScrollHover.background': '#161C26',
        'minimap.background': '#0C0F14',
        'minimapSlider.background': '#5B9BFF1A',
        'minimapSlider.hoverBackground': '#5B9BFF2A',
        'scrollbar.shadow': '#00000000',
        'scrollbarSlider.background': '#3B445466',
        'scrollbarSlider.hoverBackground': '#4C576B99',
        'scrollbarSlider.activeBackground': '#5B9BFF66',
        'focusBorder': '#5B9BFF66',
        'input.background': '#0F131A',
        'input.border': '#232B38',
        'list.hoverBackground': '#161C26',
        'list.activeSelectionBackground': '#1D2635',
        'quickInput.background': '#121720',
        'menu.background': '#131821',
        'menu.foreground': '#E3E7EE',
        'menu.border': '#283141',
        'menu.selectionBackground': '#1F3150',
        'menu.selectionForeground': '#FFFFFF',
        'menu.separatorBackground': '#283141',
    },
});

/** Fontes do editor (empacotadas no build). Geist Mono é a padrão, da mesma família da interface. */
export const EDITOR_FONTS = {
    geist: { label: 'Geist Mono', family: "'Geist Mono Variable', 'Cascadia Code', Consolas, monospace" },
    jetbrains: { label: 'JetBrains Mono', family: "'JetBrains Mono Variable', 'Cascadia Code', Consolas, monospace" },
};

export const FONT_FAMILY = EDITOR_FONTS.geist.family;

/** Opções do editor que dependem das preferências do usuário. */
export function userOptions(prefs) {
    return {
        fontFamily: (EDITOR_FONTS[prefs.editorFont] ?? EDITOR_FONTS.geist).family,
        fontSize: prefs.fontSize,
        fontLigatures: prefs.ligatures,
        // O minimapa nativo não tem fonte legível; o mapa de código (codemap.js) o substitui.
        minimap: { enabled: false },
        wordWrap: prefs.wordWrap ? 'on' : 'off',
    };
}

/** Opções fixas do editor. */
export const BASE_OPTIONS = {
    theme: THEME,
    automaticLayout: true,
    lineHeight: 1.65,
    letterSpacing: 0.2,
    lineNumbers: 'on',
    lineNumbersMinChars: 4,
    renderLineHighlight: 'all',
    renderWhitespace: 'selection',
    guides: { indentation: true, highlightActiveIndentation: true, bracketPairs: 'active' },
    bracketPairColorization: { enabled: true },
    stickyScroll: { enabled: true, maxLineCount: 4 },
    smoothScrolling: true,
    cursorBlinking: 'smooth',
    cursorSmoothCaretAnimation: 'on',
    scrollBeyondLastLine: false,
    padding: { top: 10, bottom: 10 },
    scrollbar: { verticalScrollbarSize: 10, horizontalScrollbarSize: 10, useShadows: false },
    fixedOverflowWidgets: true,
    mouseWheelZoom: false,
    folding: true,
    showFoldingControls: 'mouseover',
};

/** Depois que a fonte do editor carregar, o Monaco precisa remedir os caracteres. */
export function whenFontReady() {
    Promise.all([
        document.fonts?.load(`14px 'Geist Mono Variable'`),
        document.fonts?.load(`14px 'JetBrains Mono Variable'`),
    ]).then(() => monaco.editor.remeasureFonts()).catch(() => {});
}

export { monaco };
