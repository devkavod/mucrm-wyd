/**
 * Chamadas HTTP do Studio.
 *
 * As URLs vêm da view (geradas por to() no PHP), então funcionam na raiz do domínio
 * ou em subpastas. Toda leitura do disco e toda autorização acontecem no backend PHP.
 */

/**
 * Faz a requisição e devolve { status, data } para qualquer resposta JSON (inclusive
 * 4xx). Respostas que não são JSON viram erro com uma mensagem adequada.
 */
async function fetchJson(url, { method = 'GET', body } = {}) {
    const headers = {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    };

    if (body !== undefined) {
        headers['Content-Type'] = 'application/json';
        // O dispatcher do MUCRM valida o CSRF de toda requisição que altera dados.
        headers['X-CSRF-Token'] = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    }

    let response;

    try {
        response = await fetch(url, {
            method,
            headers,
            body: body === undefined ? undefined : JSON.stringify(body),
            credentials: 'same-origin',
            cache: 'no-store',
        });
    } catch {
        throw new Error('Falha de conexão com o servidor.');
    }

    if (!(response.headers.get('content-type') || '').includes('application/json')) {
        const text = await response.text().catch(() => '');

        // Token CSRF recusado: o engine responde com a página "419 | Sessão Expirada".
        if (response.status === 419 || /419|Página Expirada/i.test(text)) {
            throw new Error('Token de segurança expirado. Recarregue a página (as alterações abertas serão perdidas, copie-as antes).');
        }

        // Erro fatal no PHP (ex.: max_execution_time da hospedagem).
        if (response.status >= 500) {
            throw new Error('O servidor interrompeu a execução (erro ' + response.status + '). Pode ter excedido o limite de tempo da hospedagem.');
        }

        // Sem sessão, o admin_auth redireciona para a tela de login (HTML).
        throw new Error('Sessão expirada. Faça login novamente.');
    }

    return { status: response.status, data: await response.json() };
}

async function requestJson(url, options = {}) {
    const { status, data } = await fetchJson(url, options);

    if (status >= 400 || !data.ok) {
        throw new Error(data.error || 'Não foi possível concluir a operação.');
    }

    return data;
}

function withPath(apiUrl, path) {
    const url = new URL(apiUrl, window.location.href);
    url.searchParams.set('path', path);

    return url;
}

/**
 * Lista um diretório do projeto ('' = raiz).
 * Resposta: { path, entries: [{ name, path, type: 'dir' | 'file' }], truncated }
 * Só vem o que o usuário pode acessar.
 */
export function fetchTree(apiUrl, path) {
    return requestJson(withPath(apiUrl, path));
}

/**
 * Lê um arquivo do projeto.
 * Resposta: { path, name, content, size, modified, hash }
 * O hash será enviado de volta no salvamento (bloqueio otimista).
 */
export function fetchFile(apiUrl, path) {
    return requestJson(withPath(apiUrl, path));
}

/**
 * Salva um arquivo pelo PHP.
 * baseHash: hash recebido na leitura (ou no último salvamento); se o arquivo mudou no
 * servidor nesse meio-tempo, o backend recusa com 409.
 * Resposta: { path, size, modified, hash }
 */
export function saveFile(apiUrl, path, content, baseHash) {
    return requestJson(new URL(apiUrl, window.location.href), {
        method: 'POST',
        body: { path, content, base_hash: baseHash },
    });
}

/**
 * Comandos que o terminal do Studio pode executar.
 * Resposta: { commands: [{ name, description, usage, risk, confirmation, warning }], limits }
 */
export function fetchTerminalCommands(apiUrl) {
    return requestJson(new URL(apiUrl, window.location.href));
}

/**
 * Executa uma linha no terminal. Não lança erro para respostas JSON de 4xx: o terminal
 * mostra a mensagem do backend e trata o pedido de confirmação (428).
 * Resposta: { status, data } — data.confirmation | data.lines/exit_code | data.error
 */
export function runTerminal(apiUrl, line, confirm = {}) {
    return fetchJson(new URL(apiUrl, window.location.href), {
        method: 'POST',
        body: { line, confirm_token: confirm.token, confirm_text: confirm.text },
    });
}

/** POST JSON genérico das operações de arquivo (create, rename, copy, delete, restore). */
export function postJson(apiUrl, body) {
    return requestJson(new URL(apiUrl, window.location.href), { method: 'POST', body });
}

/** GET JSON genérico (ex.: lista da lixeira). */
export function getJson(apiUrl) {
    return requestJson(new URL(apiUrl, window.location.href));
}

/** URL de download/pré-visualização de um arquivo. */
export function rawUrl(apiUrl, path, download = false) {
    const url = withPath(apiUrl, path);

    if (download) {
        url.searchParams.set('download', '1');
    }

    return url.toString();
}

/**
 * Envia um arquivo (multipart, um por requisição, com progresso).
 * Resolve { status, data }; status 409 = já existe (o chamador decide se substitui).
 */
export function uploadFile(apiUrl, path, file, { overwrite = false, onProgress, signal } = {}) {
    return new Promise((resolve, reject) => {
        const xhr = new XMLHttpRequest();
        const form = new FormData();

        form.append('path', path);
        form.append('overwrite', overwrite ? '1' : '0');
        form.append('file', file, file.name);

        xhr.open('POST', new URL(apiUrl, window.location.href));
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.setRequestHeader('X-CSRF-Token', document.querySelector('meta[name="csrf-token"]')?.content ?? '');
        xhr.responseType = 'text';

        xhr.upload.addEventListener('progress', (event) => {
            if (event.lengthComputable) {
                onProgress?.(event.loaded / event.total);
            }
        });

        xhr.addEventListener('load', () => {
            let data = null;

            try {
                data = JSON.parse(xhr.responseText);
            } catch {
                if (xhr.status === 413) {
                    reject(new Error('Arquivo maior que o limite de upload da hospedagem.'));
                } else if (xhr.status === 419 || /419|Página Expirada/i.test(xhr.responseText)) {
                    reject(new Error('Token de segurança expirado. Recarregue a página.'));
                } else {
                    reject(new Error(xhr.status >= 500 ? `O servidor recusou o envio (erro ${xhr.status}).` : 'Sessão expirada. Faça login novamente.'));
                }

                return;
            }

            resolve({ status: xhr.status, data });
        });

        xhr.addEventListener('error', () => reject(new Error('Falha de conexão com o servidor.')));
        xhr.addEventListener('abort', () => reject(Object.assign(new Error('Envio cancelado.'), { aborted: true })));
        signal?.addEventListener('abort', () => xhr.abort(), { once: true });

        xhr.send(form);
    });
}
