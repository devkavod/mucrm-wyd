/**
 * Operações de arquivo do Studio: criar, renomear, mover, copiar/colar, duplicar,
 * excluir (lixeira), restaurar, enviar (upload) e baixar.
 *
 * Toda validação e todo acesso ao disco acontecem no PHP (studio_filesystem); aqui só
 * se chama a API e se mantém explorador, abas e índice da busca em dia.
 */
import { getJson, postJson, rawUrl, uploadFile } from './api.js';
import { choiceDialog, confirmDialog } from './dialog.js';
import { joinPath, parentOf } from './explorer.js';
import { fileIcon, folderIcon, uiIcon } from './icons.js';
import { notify } from './notify.js';

const SKIP_MOVE_CONFIRM = 'mucrm-studio-skip-move-confirm';

export function formatBytes(bytes) {
    if (bytes < 1024) {
        return `${bytes} B`;
    }

    return bytes < 1024 * 1024 ? `${(bytes / 1024).toFixed(1)} KB` : `${(bytes / 1024 / 1024).toFixed(1)} MB`;
}

/**
 * @param {object} ctx
 * @param {DOMStringMap} ctx.urls dataset da view (apiCreate, apiRename, …)
 * @param {() => ReturnType<import('./explorer.js').createExplorer>} ctx.explorer
 * @param {ReturnType<import('./workspace.js').createWorkspace>} ctx.workspace
 * @param {{ log: (text: string, level?: string) => void }} ctx.panel
 * @param {{ invalidate: () => void }} ctx.index
 * @param {(entry: object) => Promise<void>} ctx.openFile
 * @param {(path: string) => Promise<object>} ctx.readFile
 * @param {HTMLElement} ctx.progressEl área de progresso do upload
 */
export function createFileOps({ urls, explorer, workspace, panel, index, openFile, readFile, progressEl }) {
    const uploadLimit = Number(urls.uploadLimit) || 0;
    let clipboard = null; // { mode: 'copy' | 'cut', entry }
    let uploading = false;

    const tree = () => explorer();

    function changed() {
        index.invalidate();
    }

    async function refreshDirs(...dirs) {
        const unique = [...new Set(dirs)].sort((a, b) => a.length - b.length);

        for (const dir of unique) {
            // Pasta dentro de outra que já será recarregada: o refresh da mãe cobre.
            if (!unique.some((other) => other !== dir && (other === '' || dir.startsWith(`${other}/`)))) {
                await tree().refresh(dir);
            }
        }
    }

    function fail(action, error) {
        panel.log(`${action}: ${error.message}`, 'error');
        notify(error.message, { type: 'error' });
    }

    /* ----- Criar ----- */

    /** Chamado pela edição na árvore; erros sobem para aparecer sob o campo. */
    async function create(parent, type, name) {
        const path = joinPath(parent, name);
        const isPhpCode = /\.php$/i.test(name) && !/\.mucrm\.php$/i.test(name);
        const result = await postJson(urls.apiCreate, { path, type, content: type === 'file' && isPhpCode ? '<?php\n\n' : '' });

        changed();
        panel.log(`${type === 'dir' ? 'Pasta criada' : 'Arquivo criado'}: ${result.path}`);
        await refreshDirs(parent);
        await tree().reveal(result.path);

        if (type === 'file') {
            await openFile(result);
        } else {
            await tree().expand(result.path);
        }
    }

    /* ----- Renomear / mover ----- */

    async function applyMove(from, to) {
        const result = await postJson(urls.apiRename, { from, to });

        changed();
        workspace.renamePath(result.from, result.path);
        await refreshDirs(parentOf(result.from), parentOf(result.path));
        await tree().reveal(result.path);

        return result;
    }

    /** Renomear pelo campo na árvore (F2); erros aparecem sob o campo. */
    async function rename(entry, name) {
        const result = await applyMove(entry.path, joinPath(parentOf(entry.path), name));
        panel.log(`Renomeado: ${result.from} → ${result.path}`);
        notify(`Renomeado para ${result.name}`, {
            type: 'success',
            action: { label: 'Desfazer', run: () => applyMove(result.path, result.from).catch((error) => fail('Desfazer', error)) },
        });
    }

    /** Arrastar na árvore: mover (ou copiar com Ctrl/Alt) para outra pasta. */
    async function move(entry, targetDir, { copy = false } = {}) {
        const to = joinPath(targetDir, entry.name);

        if (!copy && localStorage.getItem(SKIP_MOVE_CONFIRM) !== '1') {
            const answer = await choiceDialog({
                title: 'Mover item',
                message: `Mover "${entry.name}" para "${targetDir || 'raiz do projeto'}"?`,
                checkbox: 'Não perguntar novamente',
                choices: [{ label: 'Mover', value: 'move', kind: 'primary' }],
            });

            if (answer.value !== 'move') {
                return;
            }

            if (answer.all) {
                localStorage.setItem(SKIP_MOVE_CONFIRM, '1');
            }
        }

        try {
            if (copy) {
                const result = await postJson(urls.apiCopy, { from: entry.path, to });
                changed();
                await refreshDirs(targetDir);
                await tree().reveal(result.path);
                panel.log(`Copiado: ${entry.path} → ${result.path}`);
            } else {
                const result = await applyMove(entry.path, to);
                panel.log(`Movido: ${result.from} → ${result.path}`);
                notify(`"${entry.name}" movido para ${targetDir || 'a raiz'}`, {
                    type: 'success',
                    action: { label: 'Desfazer', run: () => applyMove(result.path, result.from).catch((error) => fail('Desfazer', error)) },
                });
            }
        } catch (error) {
            fail(copy ? `Copiar ${entry.path}` : `Mover ${entry.path}`, error);
        }
    }

    /* ----- Duplicar, copiar, recortar, colar ----- */

    async function duplicate(entry) {
        try {
            const result = await postJson(urls.apiCopy, { from: entry.path });
            changed();
            await refreshDirs(parentOf(entry.path));
            await tree().reveal(result.path, { focus: true });
            panel.log(`Duplicado: ${entry.path} → ${result.path}`);
        } catch (error) {
            fail(`Duplicar ${entry.path}`, error);
        }
    }

    function setClipboard(mode, entry) {
        clipboard = entry ? { mode, entry } : null;
        tree().markCut(mode === 'cut' && entry ? entry.path : null);

        if (entry) {
            notify(`${mode === 'cut' ? 'Recortado' : 'Copiado'}: ${entry.name}. Use Ctrl+V numa pasta para colar.`, { timeout: 2500 });
        }
    }

    async function paste(target) {
        if (!clipboard) {
            return;
        }

        const dir = !target ? (urls.defaultDir || '') : target.type === 'dir' ? target.path : parentOf(target.path);
        const { mode, entry } = clipboard;

        if (mode === 'cut') {
            if (parentOf(entry.path) === dir) {
                setClipboard(null, null);
                return;
            }

            try {
                const result = await applyMove(entry.path, joinPath(dir, entry.name));
                setClipboard(null, null);
                panel.log(`Movido: ${result.from} → ${result.path}`);
            } catch (error) {
                fail(`Mover ${entry.path}`, error);
            }

            return;
        }

        if (parentOf(entry.path) === dir) {
            await duplicate(entry);
            return;
        }

        try {
            const result = await postJson(urls.apiCopy, { from: entry.path, to: joinPath(dir, entry.name) });
            changed();
            await refreshDirs(dir);
            await tree().reveal(result.path);
            panel.log(`Copiado: ${entry.path} → ${result.path}`);
        } catch (error) {
            fail(`Colar ${entry.name}`, error);
        }
    }

    /* ----- Excluir (lixeira) e restaurar ----- */

    async function restore(id) {
        const result = await postJson(urls.apiRestore, { id });

        changed();
        await refreshDirs(parentOf(result.path));
        await tree().reveal(result.path);
        panel.log(`Restaurado da lixeira: ${result.path}`);

        return result;
    }

    async function remove(entry) {
        const open = workspace.pathsUnder(entry.path);
        const dirty = open.filter((path) => workspace.isDirtyPath(path));
        const kind = entry.type === 'dir' ? 'a pasta' : 'o arquivo';
        const extra = dirty.length ? ` ${dirty.length} aba(s) com alterações não salvas serão fechadas sem salvar.` : '';

        const confirmed = await confirmDialog({
            title: 'Mover para a lixeira',
            message: `Mover ${kind} "${entry.name}" para a lixeira? Você pode restaurar pela Lixeira do editor por 30 dias.${extra}`,
            confirmLabel: 'Mover para a lixeira',
            danger: true,
        });

        if (!confirmed) {
            return;
        }

        try {
            const result = await postJson(urls.apiDelete, { path: entry.path });

            changed();
            workspace.closeForced(open);

            if (clipboard?.entry.path === entry.path) {
                setClipboard(null, null);
            }

            await refreshDirs(parentOf(entry.path));
            panel.log(`Movido para a lixeira: ${entry.path}`);
            notify(`"${entry.name}" foi para a lixeira`, {
                type: 'success',
                timeout: 10000,
                action: { label: 'Desfazer', run: () => restore(result.trash_id).catch((error) => fail('Restaurar', error)) },
            });
        } catch (error) {
            fail(`Excluir ${entry.path}`, error);
        }
    }

    async function showTrash() {
        let items;

        try {
            items = (await getJson(urls.apiTrash)).items;
        } catch (error) {
            fail('Lixeira', error);
            return;
        }

        const dialog = document.createElement('dialog');
        const heading = document.createElement('h2');
        const text = document.createElement('p');
        const list = document.createElement('ul');
        const actions = document.createElement('div');
        const close = document.createElement('button');

        dialog.className = 'studio-dialog studio-dialog--wide';
        heading.className = 'studio-dialog__title';
        heading.textContent = 'Lixeira';
        text.className = 'studio-dialog__text';
        text.textContent = items.length
            ? 'Itens excluídos pelo editor nos últimos 30 dias. Restaurar devolve o item ao caminho original.'
            : 'A lixeira está vazia.';
        list.className = 'studio-trash';
        actions.className = 'studio-dialog__actions';
        close.type = 'button';
        close.className = 'studio-btn';
        close.textContent = 'Fechar';
        close.addEventListener('click', () => dialog.close());
        actions.append(close);

        for (const item of items) {
            const row = document.createElement('li');
            const info = document.createElement('div');
            const name = document.createElement('span');
            const meta = document.createElement('span');
            const button = document.createElement('button');

            row.className = 'studio-trash__item';
            info.className = 'studio-trash__info';
            name.className = 'studio-trash__name';
            name.textContent = item.path;
            meta.className = 'studio-trash__meta';
            meta.textContent = [
                new Date(item.deleted_at * 1000).toLocaleString('pt-BR'),
                item.type === 'dir' ? 'pasta' : item.size !== null ? formatBytes(item.size) : '',
            ].filter(Boolean).join(' · ');
            info.append(name, meta);

            button.type = 'button';
            button.className = 'studio-btn studio-btn--sm';
            button.append(uiIcon('restore', 14), document.createTextNode('Restaurar'));
            button.addEventListener('click', async () => {
                button.disabled = true;

                try {
                    await restore(item.id);
                    row.remove();

                    if (!list.children.length) {
                        text.textContent = 'A lixeira está vazia.';
                        list.remove();
                    }

                    notify(`Restaurado: ${item.path}`, { type: 'success' });
                } catch (error) {
                    button.disabled = false;
                    fail(`Restaurar ${item.path}`, error);
                }
            });

            row.append(item.type === 'dir' ? folderIcon(item.name) : fileIcon(item.path), info, button);
            list.append(row);
        }

        dialog.append(heading, text, list, actions);
        dialog.addEventListener('close', () => dialog.remove());
        document.body.append(dialog);
        dialog.showModal();
        close.focus();
    }

    /* ----- Upload ----- */

    function renderProgress(state) {
        if (!state) {
            progressEl.hidden = true;
            progressEl.replaceChildren();
            return;
        }

        const label = document.createElement('div');
        const bar = document.createElement('div');
        const fill = document.createElement('div');

        label.className = 'studio-upload__label';
        label.textContent = `Enviando ${state.index + 1} de ${state.total}: ${state.name}`;
        bar.className = 'studio-upload__bar';
        fill.className = 'studio-upload__fill';
        fill.style.width = `${Math.round(((state.index + state.progress) / state.total) * 100)}%`;
        bar.append(fill);

        const cancel = document.createElement('button');
        cancel.type = 'button';
        cancel.className = 'studio-icon-btn studio-icon-btn--sm';
        cancel.title = 'Cancelar envio';
        cancel.append(uiIcon('close', 14));
        cancel.addEventListener('click', () => state.controller.abort());

        progressEl.hidden = false;
        progressEl.replaceChildren(label, cancel, bar);
    }

    /**
     * Envia arquivos para a pasta. items: [{ file: File, path: 'sub/pasta/nome.ext' }]
     * (path relativo à pasta de destino; envio de pasta mantém a estrutura).
     */
    async function upload(targetDir, items) {
        if (!items.length) {
            return;
        }

        if (uploading) {
            notify('Aguarde o envio atual terminar.', { type: 'warning' });
            return;
        }

        uploading = true;

        const controller = new AbortController();
        const done = [];
        const failed = [];
        let conflict = null; // 'replace' | 'skip' aplicado a todos

        try {
            for (let i = 0; i < items.length && !controller.signal.aborted; i++) {
                const { file, path: relative } = items[i];
                const path = joinPath(targetDir, relative);
                const state = { index: i, total: items.length, name: relative, progress: 0, controller };

                if (uploadLimit && file.size > uploadLimit) {
                    failed.push(`${relative}: maior que o limite de ${formatBytes(uploadLimit)}`);
                    continue;
                }

                renderProgress(state);

                const send = (overwrite) => uploadFile(urls.apiUpload, path, file, {
                    overwrite,
                    signal: controller.signal,
                    onProgress(progress) {
                        state.progress = progress;
                        renderProgress(state);
                    },
                });

                try {
                    let { status, data } = await send(false);

                    if (status === 409) {
                        let choice = conflict;

                        if (!choice) {
                            const answer = await choiceDialog({
                                title: 'Arquivo já existe',
                                message: `"${path}" já existe. Substituir? A versão atual fica guardada nos backups do editor.`,
                                checkbox: items.length - i > 1 ? 'Fazer o mesmo para os próximos conflitos' : null,
                                choices: [
                                    { label: 'Pular', value: 'skip' },
                                    { label: 'Substituir', value: 'replace', kind: 'danger' },
                                ],
                            });

                            if (answer.value === null) {
                                controller.abort();
                                break;
                            }

                            choice = answer.value;

                            if (answer.all) {
                                conflict = choice;
                            }
                        }

                        if (choice === 'skip') {
                            continue;
                        }

                        ({ status, data } = await send(true));
                    }

                    if (status >= 400 || !data.ok) {
                        failed.push(`${relative}: ${data.error || 'falha no envio'}`);
                        continue;
                    }

                    done.push(data);

                    if (data.replaced && workspace.isOpen(data.path) && !workspace.isDirtyPath(data.path)) {
                        readFile(data.path).then((fresh) => workspace.reload(fresh)).catch(() => {});
                    }
                } catch (error) {
                    if (error.aborted) {
                        break;
                    }

                    failed.push(`${relative}: ${error.message}`);
                }
            }
        } finally {
            uploading = false;
            renderProgress(null);
        }

        if (done.length) {
            changed();
            await refreshDirs(targetDir);
            await tree().reveal(done[0].path);

            for (const item of done) {
                panel.log(`Enviado: ${item.path} (${formatBytes(item.size)})${item.replaced ? ' — substituído' : ''}`);
            }
        }

        for (const problem of failed) {
            panel.log(`Envio: ${problem}`, 'error');
        }

        if (controller.signal.aborted) {
            notify(`Envio cancelado. ${done.length} arquivo(s) enviados.`, { type: 'warning' });
        } else if (failed.length) {
            notify(`${done.length} enviado(s), ${failed.length} com erro. Veja o painel Saída.`, { type: 'error' });
        } else if (done.length) {
            notify(done.length === 1 ? `Enviado: ${done[0].name}` : `${done.length} arquivos enviados`, { type: 'success' });
        }
    }

    /** Escolher arquivos (ou uma pasta inteira) do computador. */
    function pick(targetDir, { folder = false } = {}) {
        const input = document.createElement('input');

        input.type = 'file';
        input.multiple = true;

        if (folder) {
            input.webkitdirectory = true;
        }

        input.addEventListener('change', () => {
            const items = [...input.files].map((file) => ({ file, path: file.webkitRelativePath || file.name }));
            upload(targetDir, items);
        }, { once: true });

        input.click();
    }

    function readEntries(reader) {
        return new Promise((resolve, reject) => reader.readEntries(resolve, reject));
    }

    async function walk(entry, prefix, out) {
        if (entry.isFile) {
            const file = await new Promise((resolve, reject) => entry.file(resolve, reject));
            out.push({ file, path: prefix + entry.name });
        } else if (entry.isDirectory) {
            const reader = entry.createReader();
            let batch;

            // readEntries devolve no máximo ~100 itens por chamada.
            while ((batch = await readEntries(reader)).length) {
                for (const child of batch) {
                    await walk(child, `${prefix}${entry.name}/`, out);
                }
            }
        }
    }

    /** Arquivos/pastas soltos do computador sobre o explorador. */
    function drop(targetDir, dataTransfer) {
        // webkitGetAsEntry só funciona durante o evento drop: lê tudo antes de qualquer await.
        const entries = [...(dataTransfer.items ?? [])]
            .filter((item) => item.kind === 'file')
            .map((item) => item.webkitGetAsEntry?.())
            .filter(Boolean);
        const files = [...dataTransfer.files];

        (async () => {
            const items = [];

            if (entries.length) {
                for (const entry of entries) {
                    await walk(entry, '', items);
                }
            } else {
                items.push(...files.map((file) => ({ file, path: file.name })));
            }

            await upload(targetDir, items);
        })().catch((error) => fail('Enviar', error));
    }

    /* ----- Download ----- */

    function download(entry) {
        const link = document.createElement('a');
        link.href = rawUrl(urls.apiRaw, entry.path, true);
        link.download = entry.name ?? entry.path.split('/').pop();
        document.body.append(link);
        link.click();
        link.remove();
    }

    return {
        create,
        rename,
        move,
        duplicate,
        remove,
        restore,
        showTrash,
        pick,
        drop,
        upload,
        download,
        copy: (entry) => setClipboard('copy', entry),
        cut: (entry) => setClipboard('cut', entry),
        paste,
        hasClipboard: () => Boolean(clipboard),
    };
}
