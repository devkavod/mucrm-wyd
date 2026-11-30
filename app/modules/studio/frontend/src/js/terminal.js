/**
 * Terminal do MUCRM Studio (aba "Terminal" do painel inferior).
 *
 * Executa SOMENTE comandos do CLI do MUCRM, pelo backend PHP (sem shell). O backend
 * valida tudo: comando permitido, argumentos, confirmação e concorrência. Aqui ficam
 * só a experiência de uso: histórico, autocomplete, confirmação e exibição da saída.
 */
import { fetchTerminalCommands, runTerminal } from './api.js';
import { confirmDialog } from './dialog.js';

const HISTORY_KEY = 'mucrm.studio.terminal.history';
const HISTORY_MAX = 50;
const MAX_LINES = 2000;

function loadHistory() {
    try {
        const list = JSON.parse(localStorage.getItem(HISTORY_KEY) || '[]');

        return Array.isArray(list) ? list.filter((item) => typeof item === 'string') : [];
    } catch {
        return [];
    }
}

export function createTerminal(view, { commandsUrl, runUrl, onRunningChange }) {
    const log = document.createElement('ul');
    const form = document.createElement('form');
    const prompt = document.createElement('span');
    const input = document.createElement('input');
    const hint = document.createElement('div');

    let commands = [];
    let maxExecution = 0;
    let history = loadHistory();
    let cursor = history.length;
    let running = false;

    log.className = 'studio-term__log';
    log.setAttribute('aria-live', 'polite');
    form.className = 'studio-term__prompt';
    prompt.className = 'studio-term__sign';
    prompt.textContent = 'mucrm ›';
    input.className = 'studio-term__input';
    input.type = 'text';
    input.autocomplete = 'off';
    input.spellcheck = false;
    input.placeholder = 'Digite um comando do MUCRM (ex.: migrate:status) — Tab completa, ↑/↓ histórico';
    input.setAttribute('aria-label', 'Comando do MUCRM');
    hint.className = 'studio-term__hint';

    form.append(prompt, input);
    view.replaceChildren(log, form, hint);

    function write(text, kind = 'out') {
        const item = document.createElement('li');
        item.className = `studio-term__line is-${kind}`;
        item.textContent = text;
        log.append(item);

        while (log.children.length > MAX_LINES) {
            log.firstElementChild.remove();
        }

        log.scrollTop = log.scrollHeight;
    }

    function setRunning(value) {
        running = value;
        input.disabled = value;
        form.classList.toggle('is-running', value);
        prompt.textContent = value ? 'executando…' : 'mucrm ›';
        onRunningChange?.(value);

        if (!value) {
            input.focus();
        }
    }

    function remember(line) {
        history = [...history.filter((item) => item !== line), line].slice(-HISTORY_MAX);
        cursor = history.length;

        try {
            localStorage.setItem(HISTORY_KEY, JSON.stringify(history));
        } catch {
            // Armazenamento indisponível: histórico só nesta sessão.
        }
    }

    /** Nome do comando digitado (sem o prefixo opcional "php mucrm"). */
    function commandName(line) {
        const tokens = line.trim().split(/\s+/);
        const start = tokens[0]?.toLowerCase() === 'php' ? 2 : tokens[0]?.toLowerCase() === 'mucrm' ? 1 : 0;

        return (tokens[start] || '').toLowerCase();
    }

    function updateHint() {
        const value = input.value.trim();
        const name = commandName(value);
        const exact = commands.find((command) => command.name === name);

        if (exact) {
            hint.textContent = `${exact.usage} — ${exact.description}`;
        } else if (name) {
            const matches = commands.filter((command) => command.name.startsWith(name)).map((command) => command.name);
            hint.textContent = matches.length ? matches.join('   ') : 'Comando não disponível no Studio. Digite help.';
        } else {
            hint.textContent = '';
        }
    }

    function complete() {
        const value = input.value;
        const prefix = value.match(/^(\s*(?:php\s+mucrm\s+|mucrm\s+)?)/i)?.[1] ?? '';
        const typed = value.slice(prefix.length);

        if (typed.includes(' ')) {
            return;
        }

        const matches = commands.map((command) => command.name).filter((name) => name.startsWith(typed.toLowerCase()));

        if (matches.length === 0) {
            return;
        }

        // Completa até o maior prefixo comum entre as opções.
        let common = matches[0];

        for (const name of matches) {
            while (!name.startsWith(common)) {
                common = common.slice(0, -1);
            }
        }

        input.value = prefix + common + (matches.length === 1 ? ' ' : '');
        updateHint();
    }

    function renderResult(data, status) {
        if (data.lines) {
            for (const line of data.lines) {
                write(line.text, line.stream === 'err' ? 'err' : 'out');
            }

            const seconds = (data.duration_ms / 1000).toLocaleString('pt-BR', { maximumFractionDigits: 2 });

            write(
                data.exit_code === 0
                    ? `✓ concluído em ${seconds}s (código ${data.exit_code})`
                    : `✗ falhou em ${seconds}s (código ${data.exit_code})`,
                data.exit_code === 0 ? 'ok' : 'fail',
            );

            return;
        }

        write(data.error || `Erro ${status}.`, 'fail');
    }

    async function execute(line, confirm = {}) {
        const { status, data } = await runTerminal(runUrl, line, confirm);

        if (status === 428 && data.confirmation) {
            const info = data.confirmation;
            const answer = await confirmDialog({
                title: `Confirmar: ${info.command}`,
                message: `${info.message} A confirmação vale por ${info.expires_in}s.`,
                confirmLabel: 'Executar',
                danger: info.typed,
                expected: info.typed ? info.expected : null,
            });

            if (answer === false || answer === null) {
                write('Cancelado. Nada foi executado.', 'info');

                return;
            }

            await execute(line, { token: info.token, text: info.typed ? answer : undefined });

            return;
        }

        renderResult(data, status);
    }

    async function submit(line) {
        line = line.trim();

        if (!line || running) {
            return;
        }

        remember(line);
        input.value = '';
        updateHint();
        write(`› ${line}`, 'cmd');

        const known = commands.find((command) => command.name === commandName(line));

        // Aviso informativo de comandos marcados (ex.: cache:clear, jobs:run) sem confirmação.
        if (known?.warning && known.confirmation === 'none') {
            write(`Aviso: ${known.warning}`, 'warn');
        }

        setRunning(true);

        try {
            await execute(line);
        } catch (error) {
            write(error.message, 'fail');

            if (maxExecution > 0 && /limite de tempo/.test(error.message)) {
                write(`Limite desta hospedagem: max_execution_time = ${maxExecution}s. Operações longas são mais adequadas ao cron do cPanel. Confira o estado com migrate:status.`, 'info');
            }
        } finally {
            setRunning(false);
        }
    }

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        submit(input.value);
    });

    input.addEventListener('input', updateHint);

    input.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowUp' || event.key === 'ArrowDown') {
            if (history.length === 0) {
                return;
            }

            event.preventDefault();
            cursor = Math.min(history.length, Math.max(0, cursor + (event.key === 'ArrowUp' ? -1 : 1)));
            input.value = history[cursor] ?? '';
            input.setSelectionRange(input.value.length, input.value.length);
            updateHint();
        } else if (event.key === 'Tab' && !event.shiftKey) {
            event.preventDefault();
            complete();
        } else if (event.key === 'Escape') {
            input.value = '';
            updateHint();
        }
    });

    async function loadCommands() {
        try {
            const data = await fetchTerminalCommands(commandsUrl);

            commands = data.commands ?? [];
            maxExecution = data.limits?.max_execution_time ?? 0;
            write(`Terminal do MUCRM — executa somente comandos do CLI do MUCRM, pelo PHP. Comandos: ${commands.map((command) => command.name).join(', ')}.`, 'info');
        } catch (error) {
            write(`Não foi possível carregar os comandos: ${error.message}`, 'fail');
        }
    }

    let loaded = false;

    return {
        /** Carrega a lista de comandos na primeira vez que a aba é aberta. */
        activate() {
            if (!loaded) {
                loaded = true;
                loadCommands();
            }

            input.focus();
        },
        clear: () => log.replaceChildren(),
        isRunning: () => running,
    };
}
