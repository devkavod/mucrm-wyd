import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vite';

/**
 * Build do frontend do Studio.
 *
 * Fonte:   app/modules/studio/frontend/src
 * Saída:   public/assets/studio  (servido pelo helper src('assets/studio/...'))
 *
 * - base './': todas as URLs internas (chunks, workers, fontes do Monaco) são
 *   resolvidas relativas ao próprio arquivo, então o build funciona tanto na raiz
 *   do domínio quanto em subpastas (ex.: http://localhost/mucrm-core-v5/).
 * - Todos os arquivos recebem hash no nome. A view PHP descobre o entry e o CSS atuais
 *   pelo manifest.json. Não usar "?v=" no <script>: os chunks importam o entry sem a
 *   query, e o navegador executaria o módulo duas vezes.
 */
const outDir = fileURLToPath(new URL('../../../../public/assets/studio', import.meta.url));

export default defineConfig(({ mode }) => {
    const isDev = mode === 'development';

    return {
        root: fileURLToPath(new URL('.', import.meta.url)),
        base: './',
        // frontend/public é copiado como está (sem hash) para public/assets/studio:
        // brand/ guarda uma cópia própria da marca MUCRM para o editor.
        publicDir: fileURLToPath(new URL('./public', import.meta.url)),

        build: {
            outDir,
            emptyOutDir: true,
            manifest: 'manifest.json',
            target: 'es2022',
            minify: !isDev,
            sourcemap: isDev,
            chunkSizeWarningLimit: 8192,
            rolldownOptions: {
                input: {
                    studio: fileURLToPath(new URL('./src/js/main.js', import.meta.url)),
                },
                output: {
                    entryFileNames: '[name]-[hash].js',
                    chunkFileNames: 'chunks/[name]-[hash].js',
                    assetFileNames: 'assets/[name]-[hash][extname]',
                },
            },
        },

        worker: {
            format: 'es',
            rolldownOptions: {
                output: {
                    entryFileNames: 'workers/[name]-[hash].js',
                    chunkFileNames: 'workers/chunks/[name]-[hash].js',
                    assetFileNames: 'assets/[name]-[hash][extname]',
                },
            },
        },
    };
});
