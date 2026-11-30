/**
 * Menu de contexto do Studio.
 *
 * Itens: { label, icon?, shortcut?, disabled?, hint?, action? } ou 'separator'.
 * Itens desabilitados com "hint" indicam funções previstas para próximas etapas.
 */
import { uiIcon } from './icons.js';

let current = null;

function close() {
    current?.remove();
    current = null;
    window.removeEventListener('pointerdown', onOutside, true);
    window.removeEventListener('keydown', onKey, true);
    window.removeEventListener('resize', close);
    window.removeEventListener('blur', close);
}

function onOutside(event) {
    if (current && !current.contains(event.target)) {
        close();
    }
}

function onKey(event) {
    if (!current) {
        return;
    }

    const buttons = [...current.querySelectorAll('button:not(:disabled)')];
    const index = buttons.indexOf(document.activeElement);

    if (event.key === 'Escape') {
        event.preventDefault();
        close();
    } else if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault();
        const step = event.key === 'ArrowDown' ? 1 : -1;
        buttons[(index + step + buttons.length) % buttons.length]?.focus();
    }
}

export function showMenu(x, y, items) {
    close();

    const menu = document.createElement('div');
    menu.className = 'studio-menu';
    menu.setAttribute('role', 'menu');

    for (const item of items) {
        if (item === 'separator') {
            const line = document.createElement('div');
            line.className = 'studio-menu__separator';
            menu.append(line);
            continue;
        }

        const button = document.createElement('button');
        const label = document.createElement('span');

        button.type = 'button';
        button.className = 'studio-menu__item';
        button.setAttribute('role', 'menuitem');
        button.disabled = Boolean(item.disabled);
        label.className = 'studio-menu__label';
        label.textContent = item.label;

        button.append(item.icon ? uiIcon(item.icon, 14) : document.createElement('span'), label);

        if (item.shortcut || item.hint) {
            const extra = document.createElement('span');
            extra.className = 'studio-menu__hint';
            extra.textContent = item.shortcut ?? item.hint;
            button.append(extra);
        }

        button.addEventListener('click', () => {
            close();
            item.action?.();
        });

        menu.append(button);
    }

    document.body.append(menu);

    // Mantém o menu dentro da janela.
    const rect = menu.getBoundingClientRect();
    menu.style.left = `${Math.min(x, window.innerWidth - rect.width - 4)}px`;
    menu.style.top = `${Math.min(y, window.innerHeight - rect.height - 4)}px`;

    current = menu;
    window.addEventListener('pointerdown', onOutside, true);
    window.addEventListener('keydown', onKey, true);
    window.addEventListener('resize', close);
    window.addEventListener('blur', close);

    menu.querySelector('button:not(:disabled)')?.focus();
}
