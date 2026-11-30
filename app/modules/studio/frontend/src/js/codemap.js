/**
 * Mapa de código legível (substitui o minimapa do Monaco).
 *
 * O minimapa nativo desenha cada caractere com 2–6px de altura e não tem opção de
 * fonte, então não serve como referência de leitura. Aqui uma segunda instância do
 * Monaco, só leitura e com fonte pequena, mostra o MESMO modelo do editor principal:
 * acompanha a rolagem, destaca a área visível e, ao clicar/arrastar, leva o editor
 * até o ponto escolhido.
 */
import { FONT_FAMILY, THEME, monaco } from './monaco.js';

/** Tamanho da fonte do mapa para cada opção (Pequeno, Médio, Grande). */
export const CODEMAP_FONT = { 1: 6, 2: 8, 3: 10 };

const PADDING_TOP = 10;

export function createCodeMap(container, editor, { size = 3, visible = true } = {}) {
    const host = document.createElement('div');
    const viewport = document.createElement('div');
    const shield = document.createElement('div');

    host.className = 'studio-codemap__editor';
    viewport.className = 'studio-codemap__viewport';
    shield.className = 'studio-codemap__shield';
    shield.title = 'Clique ou arraste para navegar';
    container.append(host, viewport, shield);

    const metrics = (scale) => {
        const fontSize = CODEMAP_FONT[scale] ?? CODEMAP_FONT[3];

        return { fontSize, lineHeight: Math.round(fontSize * 1.35) };
    };

    const map = monaco.editor.create(host, {
        model: editor.getModel(),
        theme: THEME,
        ...metrics(size),
        fontFamily: FONT_FAMILY,
        fontLigatures: false,
        readOnly: true,
        domReadOnly: true,
        automaticLayout: true,
        lineNumbers: 'off',
        glyphMargin: false,
        folding: false,
        lineDecorationsWidth: 4,
        lineNumbersMinChars: 0,
        minimap: { enabled: false },
        scrollbar: { vertical: 'hidden', horizontal: 'hidden', handleMouseWheel: false, alwaysConsumeMouseWheel: false },
        overviewRulerLanes: 0,
        overviewRulerBorder: false,
        hideCursorInOverviewRuler: true,
        renderLineHighlight: 'none',
        renderValidationDecorations: 'off',
        renderWhitespace: 'none',
        occurrencesHighlight: 'off',
        selectionHighlight: false,
        matchBrackets: 'never',
        guides: { indentation: false, bracketPairs: false },
        stickyScroll: { enabled: false },
        scrollBeyondLastLine: false,
        wordWrap: 'off',
        contextmenu: false,
        links: false,
        hover: { enabled: false },
        quickSuggestions: false,
        codeLens: false,
        colorDecorators: false,
        padding: { top: PADDING_TOP, bottom: PADDING_TOP },
    });

    const lineHeightOf = (target) => target.getOption(monaco.editor.EditorOption.lineHeight);

    /** Rola o mapa proporcionalmente ao editor e posiciona o destaque da área visível. */
    function sync() {
        if (container.hidden) {
            return;
        }

        const editorHeight = editor.getLayoutInfo().height;
        const editorRange = Math.max(0, editor.getScrollHeight() - editorHeight);
        const mapRange = Math.max(0, map.getScrollHeight() - map.getLayoutInfo().height);
        const ratio = editorRange > 0 ? editor.getScrollTop() / editorRange : 0;
        const mapTop = Math.round(mapRange * ratio);

        map.setScrollTop(mapTop);

        // Linha (fracionária) no topo do editor → posição equivalente no mapa.
        const firstLine = Math.max(0, editor.getScrollTop() - PADDING_TOP) / lineHeightOf(editor);
        const scale = lineHeightOf(map) / lineHeightOf(editor);

        viewport.style.top = `${PADDING_TOP + firstLine * lineHeightOf(map) - mapTop}px`;
        viewport.style.height = `${Math.max(8, editorHeight * scale)}px`;
    }

    /** Leva o editor até a linha sob o ponteiro (centralizada). */
    function navigate(clientY) {
        const y = clientY - container.getBoundingClientRect().top + map.getScrollTop() - PADDING_TOP;
        const line = Math.max(1, Math.floor(y / lineHeightOf(map)) + 1);

        editor.revealLineInCenter(Math.min(line, editor.getModel()?.getLineCount() ?? 1), monaco.editor.ScrollType.Immediate);
    }

    shield.addEventListener('pointerdown', (event) => {
        if (event.button !== 0) {
            return;
        }

        event.preventDefault();
        shield.setPointerCapture(event.pointerId);
        container.classList.add('is-dragging');
        navigate(event.clientY);
    });

    shield.addEventListener('pointermove', (event) => {
        if (shield.hasPointerCapture(event.pointerId)) {
            navigate(event.clientY);
        }
    });

    const stop = (event) => {
        if (shield.hasPointerCapture(event.pointerId)) {
            shield.releasePointerCapture(event.pointerId);
            container.classList.remove('is-dragging');
            editor.focus();
        }
    };

    shield.addEventListener('pointerup', stop);
    shield.addEventListener('pointercancel', stop);

    // A roda do mouse sobre o mapa rola o editor.
    shield.addEventListener('wheel', (event) => {
        event.preventDefault();
        editor.setScrollTop(editor.getScrollTop() + event.deltaY);
    }, { passive: false });

    editor.onDidChangeModel(() => {
        map.setModel(editor.getModel());
        requestAnimationFrame(sync);
    });
    editor.onDidScrollChange(sync);
    editor.onDidLayoutChange(sync);
    editor.onDidContentSizeChange(sync);
    map.onDidContentSizeChange(sync);
    map.onDidLayoutChange(sync);

    function setSize(scale) {
        const { fontSize } = metrics(scale);

        container.style.setProperty('--codemap-w', `${Math.round(fontSize * 26)}px`);
        map.updateOptions(metrics(scale));
        requestAnimationFrame(sync);
    }

    function setVisible(show) {
        container.hidden = !show;

        if (show) {
            requestAnimationFrame(sync);
        }
    }

    setSize(size);
    setVisible(visible);

    return { setSize, setVisible };
}
