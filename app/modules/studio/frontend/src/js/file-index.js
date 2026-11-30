/**
 * Índice de arquivos para a busca rápida (Ctrl+P).
 *
 * Percorre as pastas pelo mesmo endpoint PHP de listagem usado pelo explorador, então
 * respeita exatamente as mesmas regras de segurança. Monta o índice na primeira busca,
 * com algumas requisições em paralelo, e o mantém em memória até ser invalidado.
 */
import { fetchTree } from './api.js';

const CONCURRENCY = 6;

export function createFileIndex(apiUrl) {
    const listeners = new Set();
    let build = null;
    let state = { files: [], scanned: 0, failed: 0, done: false };

    const notify = () => listeners.forEach((listener) => listener(state));

    function run() {
        const current = { files: [], scanned: 0, failed: 0, done: false };
        const queue = [''];
        let running = 0;

        state = current;

        return new Promise((resolve) => {
            const pump = () => {
                if (state !== current) {
                    resolve(current.files); // índice invalidado durante a varredura
                    return;
                }

                if (queue.length === 0 && running === 0) {
                    current.done = true;
                    notify();
                    resolve(current.files);
                    return;
                }

                while (running < CONCURRENCY && queue.length > 0) {
                    const path = queue.shift();

                    running++;
                    fetchTree(apiUrl, path)
                        .then((data) => {
                            for (const entry of data.entries) {
                                entry.type === 'dir' ? queue.push(entry.path) : current.files.push(entry);
                            }
                        })
                        .catch(() => {
                            current.failed++;
                        })
                        .finally(() => {
                            running--;
                            current.scanned++;

                            if (state === current) {
                                notify();
                            }

                            pump();
                        });
                }
            };

            pump();
        });
    }

    return {
        /** Garante que o índice existe (inicia a varredura na primeira chamada). */
        ensure() {
            build ??= run();

            return build;
        },

        /** Descarta o índice; a próxima busca refaz a varredura. */
        invalidate() {
            build = null;
            state = { files: [], scanned: 0, failed: 0, done: false };
            notify();
        },

        state: () => state,

        onChange(listener) {
            listeners.add(listener);
        },
    };
}
