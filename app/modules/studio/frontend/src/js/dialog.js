/**
 * Diálogo de confirmação do Studio (elemento <dialog> nativo).
 *
 * Sem `expected`: resolve true/false.
 * Com `expected`: o usuário precisa digitar exatamente esse texto para habilitar o botão;
 * resolve o texto digitado (string) ou null se cancelado.
 *
 * @returns {Promise<boolean|string|null>}
 */
export function confirmDialog({ title, message, confirmLabel = 'Confirmar', cancelLabel = 'Cancelar', danger = false, expected = null }) {
    return new Promise((resolve) => {
        const dialog = document.createElement('dialog');
        const heading = document.createElement('h2');
        const text = document.createElement('p');
        const actions = document.createElement('div');
        const cancel = document.createElement('button');
        const confirm = document.createElement('button');
        let input = null;

        dialog.className = 'studio-dialog';
        heading.className = 'studio-dialog__title';
        heading.textContent = title;
        text.className = 'studio-dialog__text';
        text.textContent = message;
        actions.className = 'studio-dialog__actions';

        cancel.type = 'button';
        cancel.className = 'studio-btn';
        cancel.textContent = cancelLabel;

        confirm.type = 'button';
        confirm.className = danger ? 'studio-btn studio-btn--danger' : 'studio-btn studio-btn--primary';
        confirm.textContent = confirmLabel;

        dialog.append(heading, text);

        if (expected !== null) {
            const label = document.createElement('label');
            const caption = document.createElement('span');
            const code = document.createElement('code');

            label.className = 'studio-dialog__label';
            code.textContent = expected;
            caption.append('Para confirmar, digite ', code, ':');
            label.append(caption);

            input = document.createElement('input');
            input.className = 'studio-dialog__input';
            input.type = 'text';
            input.autocomplete = 'off';
            input.spellcheck = false;
            confirm.disabled = true;
            input.addEventListener('input', () => {
                confirm.disabled = input.value.trim() !== expected;
            });
            input.addEventListener('keydown', (event) => {
                if (event.key === 'Enter' && !confirm.disabled) {
                    event.preventDefault();
                    finish(true);
                }
            });

            label.append(input);
            dialog.append(label);
        }

        actions.append(cancel, confirm);
        dialog.append(actions);
        document.body.append(dialog);

        // Resolve uma única vez, direto no clique (sem depender do evento assíncrono
        // "close"); "cancel"/"close" cobrem o Esc e qualquer outro fechamento.
        let done = false;

        function finish(confirmed) {
            if (done) {
                return;
            }

            done = true;
            resolve(expected !== null ? (confirmed ? input.value.trim() : null) : confirmed);

            if (dialog.open) {
                dialog.close();
            }

            dialog.remove();
        }

        cancel.addEventListener('click', () => finish(false));
        confirm.addEventListener('click', () => {
            if (!confirm.disabled) {
                finish(true);
            }
        });
        dialog.addEventListener('cancel', () => finish(false));
        dialog.addEventListener('close', () => finish(false));

        dialog.showModal();
        (input ?? cancel).focus();
    });
}

/**
 * Diálogo com várias escolhas (ex.: Substituir / Pular) e caixa "aplicar a todos" opcional.
 * choices: [{ label, value, kind?: 'primary' | 'danger' }] — o último é o padrão do Enter.
 * Resolve { value, all } ou { value: null } se cancelado.
 *
 * @returns {Promise<{value: string|null, all?: boolean}>}
 */
export function choiceDialog({ title, message, choices, checkbox = null, cancelLabel = 'Cancelar' }) {
    return new Promise((resolve) => {
        const dialog = document.createElement('dialog');
        const heading = document.createElement('h2');
        const text = document.createElement('p');
        const actions = document.createElement('div');
        const cancel = document.createElement('button');
        let check = null;
        let done = false;

        dialog.className = 'studio-dialog';
        heading.className = 'studio-dialog__title';
        heading.textContent = title;
        text.className = 'studio-dialog__text';
        text.textContent = message;
        actions.className = 'studio-dialog__actions';
        dialog.append(heading, text);

        if (checkbox) {
            const label = document.createElement('label');
            check = document.createElement('input');
            check.type = 'checkbox';
            label.className = 'studio-dialog__check';
            label.append(check, document.createTextNode(checkbox));
            dialog.append(label);
        }

        function finish(value) {
            if (done) {
                return;
            }

            done = true;
            resolve({ value, all: Boolean(check?.checked) });

            if (dialog.open) {
                dialog.close();
            }

            dialog.remove();
        }

        cancel.type = 'button';
        cancel.className = 'studio-btn';
        cancel.textContent = cancelLabel;
        cancel.addEventListener('click', () => finish(null));
        actions.append(cancel);

        let last = null;

        for (const choice of choices) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = choice.kind === 'danger' ? 'studio-btn studio-btn--danger' : choice.kind === 'primary' ? 'studio-btn studio-btn--primary' : 'studio-btn';
            button.textContent = choice.label;
            button.addEventListener('click', () => finish(choice.value));
            actions.append(button);
            last = button;
        }

        dialog.append(actions);
        dialog.addEventListener('cancel', () => finish(null));
        dialog.addEventListener('close', () => finish(null));
        document.body.append(dialog);
        dialog.showModal();
        (last ?? cancel).focus();
    });
}
