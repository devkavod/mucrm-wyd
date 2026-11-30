/**
 * Avisos rápidos do Studio (canto inferior direito), com ação opcional ("Desfazer").
 * Texto sempre com textContent.
 */
import { uiIcon } from './icons.js';

let stack = null;

function ensureStack() {
    if (!stack) {
        stack = document.createElement('div');
        stack.className = 'studio-toasts';
        stack.setAttribute('role', 'status');
        stack.setAttribute('aria-live', 'polite');
        document.body.append(stack);
    }

    return stack;
}

/**
 * @param {string} text
 * @param {{ type?: 'info'|'success'|'error'|'warning', action?: { label: string, run: () => void }, timeout?: number }} options
 * @returns {{ close: () => void, update: (text: string) => void }}
 */
export function notify(text, { type = 'info', action = null, timeout = action ? 8000 : 4500 } = {}) {
    const toast = document.createElement('div');
    const icon = uiIcon(type === 'error' ? 'error' : type === 'warning' ? 'warning' : 'info', 15);
    const label = document.createElement('span');
    const close = document.createElement('button');
    let timer = 0;

    toast.className = `studio-toast is-${type}`;
    label.className = 'studio-toast__text';
    label.textContent = text;
    toast.append(icon, label);

    function dismiss() {
        clearTimeout(timer);
        toast.classList.add('is-leaving');
        setTimeout(() => toast.remove(), 160);
    }

    if (action) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'studio-toast__action';
        button.textContent = action.label;
        button.addEventListener('click', () => {
            dismiss();
            action.run();
        });
        toast.append(button);
    }

    close.type = 'button';
    close.className = 'studio-toast__close';
    close.setAttribute('aria-label', 'Fechar aviso');
    close.append(uiIcon('close', 13));
    close.addEventListener('click', dismiss);
    toast.append(close);

    ensureStack().append(toast);

    const schedule = () => {
        clearTimeout(timer);

        if (timeout > 0) {
            timer = setTimeout(dismiss, type === 'error' ? Math.max(timeout, 8000) : timeout);
        }
    };

    toast.addEventListener('pointerenter', () => clearTimeout(timer));
    toast.addEventListener('pointerleave', schedule);
    schedule();

    return {
        close: dismiss,
        update(next) {
            label.textContent = next;
        },
    };
}
