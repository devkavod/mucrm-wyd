<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\studio\handlers;

use MUCRM\engine\support\{log, rate_limiter, request, responder, session};
use MUCRM\http\handler;
use MUCRM\modules\studio\support\{studio_exception, studio_filesystem};

/**
 * Endpoints JSON do explorador de arquivos.
 * Não acessa o disco diretamente: tudo passa por studio_filesystem.
 * Operações que alteram arquivos são limitadas por IP e registradas em
 * storage/logs/studio_files.log.
 */
class fs_handler extends handler
{
    /** Operações que alteram o disco, por minuto e por IP. */
    private const WRITE_LIMIT = 300;

    /**
     * Lista um diretório do projeto (?path= relativo à raiz; vazio = raiz).
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function tree(request $req, responder $res)
    {
        return $this->respond($req, $res, static fn (studio_filesystem $fs, array $data) => $fs->list(self::text($data, 'path')));
    }

    /**
     * Lê o conteúdo de um arquivo do projeto (?path= relativo à raiz).
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function file(request $req, responder $res)
    {
        return $this->respond($req, $res, static fn (studio_filesystem $fs, array $data) => $fs->read(self::text($data, 'path')));
    }

    /**
     * Salva um arquivo existente. Corpo JSON: { path, content, base_hash }.
     * CSRF validado pelo dispatcher do engine (header X-CSRF-Token).
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function save(request $req, responder $res)
    {
        return $this->respond($req, $res, static fn (studio_filesystem $fs, array $data) => $fs->write(
            self::text($data, 'path'),
            self::text($data, 'content'),
            self::text($data, 'base_hash')
        ), 'save');
    }

    /**
     * Cria um arquivo ou uma pasta. Corpo JSON: { path, type: 'file'|'dir', content? }.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function create(request $req, responder $res)
    {
        return $this->respond($req, $res, static function (studio_filesystem $fs, array $data) {
            $path = self::text($data, 'path');

            return ($data['type'] ?? 'file') === 'dir'
                ? $fs->create_dir($path)
                : $fs->create_file($path, is_string($data['content'] ?? null) ? $data['content'] : '');
        }, 'create');
    }

    /**
     * Renomeia ou move. Corpo JSON: { from, to }.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function rename(request $req, responder $res)
    {
        return $this->respond($req, $res, static fn (studio_filesystem $fs, array $data) => $fs->rename(self::text($data, 'from'), self::text($data, 'to')), 'rename');
    }

    /**
     * Copia (Corpo JSON: { from, to }) ou duplica no mesmo lugar ({ from } sem "to").
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function copy(request $req, responder $res)
    {
        return $this->respond($req, $res, static function (studio_filesystem $fs, array $data) {
            $to = $data['to'] ?? null;

            return $to === null || $to === ''
                ? $fs->duplicate(self::text($data, 'from'))
                : $fs->copy(self::text($data, 'from'), self::text($data, 'to'));
        }, 'copy');
    }

    /**
     * Move um item para a lixeira do Studio. Corpo JSON: { path }.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function delete(request $req, responder $res)
    {
        return $this->respond($req, $res, static fn (studio_filesystem $fs, array $data) => $fs->delete(self::text($data, 'path')), 'delete');
    }

    /**
     * Itens da lixeira.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function trash(request $req, responder $res)
    {
        return $this->respond($req, $res, static fn (studio_filesystem $fs) => ['items' => $fs->trash()]);
    }

    /**
     * Restaura um item da lixeira. Corpo JSON: { id }.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function restore(request $req, responder $res)
    {
        return $this->respond($req, $res, static fn (studio_filesystem $fs, array $data) => $fs->restore(self::text($data, 'id')), 'restore');
    }

    /**
     * Upload de um arquivo (multipart): campo "file", "path" (destino completo) e
     * "overwrite" = 1 para substituir. O frontend envia um arquivo por requisição.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function upload(request $req, responder $res)
    {
        return $this->respond($req, $res, static function (studio_filesystem $fs, array $data) {
            $file = $_FILES['file'] ?? null;

            if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_string($file['tmp_name'] ?? null) || !is_uploaded_file($file['tmp_name'])) {
                throw ($file['error'] ?? null) === UPLOAD_ERR_INI_SIZE || ($file['error'] ?? null) === UPLOAD_ERR_FORM_SIZE
                    ? studio_exception::too_large(studio_filesystem::upload_limit())
                    : studio_exception::upload_failed();
            }

            return $fs->import(self::text($data, 'path'), $file['tmp_name'], ($data['overwrite'] ?? '') === '1');
        }, 'upload');
    }

    /**
     * Baixa ou pré-visualiza um arquivo (?path=, &download=1 força o download).
     * Servido com nosniff e CSP sandbox: um SVG ou HTML enviado não executa script
     * na origem do painel.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function raw(request $req, responder $res)
    {
        $data = $req->all();

        try {
            $file = (new studio_filesystem())->raw(self::text($data, 'path'));
        } catch (studio_exception $e) {
            return $res->json(['ok' => false, 'error' => $e->getMessage()], $e->getCode() ?: 403);
        }

        $download = ($data['download'] ?? '') === '1' || !$file['inline'];
        $name     = preg_replace('/[^\w.\- ()]+/u', '_', $file['name']) ?: 'arquivo';

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Content-Type: ' . $file['mime']);
        header('Content-Length: ' . $file['size']);
        header('X-Content-Type-Options: nosniff');
        header("Content-Security-Policy: default-src 'none'; img-src 'self' data:; style-src 'unsafe-inline'; sandbox");
        header('Cache-Control: no-store');
        header(sprintf(
            "Content-Disposition: %s; filename=\"%s\"; filename*=UTF-8''%s",
            $download ? 'attachment' : 'inline',
            $name,
            rawurlencode($file['name'])
        ));

        fpassthru($file['handle']);
        fclose($file['handle']);
        exit;
    }

    /**
     * Executa a operação e responde em JSON ({ok: true, ...} ou {ok: false, error}).
     *
     * @param callable(studio_filesystem, array<string, mixed>): array<string, mixed> $operation
     * @param string|null $audit nome da operação de escrita (limitada e registrada)
     */
    private function respond(request $req, responder $res, callable $operation, ?string $audit = null)
    {
        // Valores brutos: request::input() aplica trim(), o que alteraria caminhos e conteúdo.
        $data = $req->all();

        $res->header('Cache-Control', 'no-store');

        try {
            if ($audit !== null) {
                $this->throttle();
            }

            $result = $operation(new studio_filesystem(), $data);

            if ($audit !== null) {
                self::audit($audit, 'ok', $data, $result);
            }

            return $res->json(['ok' => true] + $result);
        } catch (studio_exception $e) {
            if ($audit !== null) {
                self::audit($audit, 'denied', $data, ['error' => $e->getMessage()]);
            }

            return $res->json(['ok' => false, 'error' => $e->getMessage()], $e->getCode() ?: 403);
        }
    }

    private function throttle(): void
    {
        $limiter = new rate_limiter();
        $key     = 'studio_fs:' . ($_SERVER['REMOTE_ADDR'] ?? 'cli');

        if ($limiter->too_many_attempts($key, self::WRITE_LIMIT)) {
            throw studio_exception::rate_limited(max(1, $limiter->available_in($key)));
        }

        $limiter->hit($key, 60);
    }

    /** @param array<string, mixed> $data */
    private static function text(array $data, string $key): string
    {
        $value = $data[$key] ?? '';

        if (!is_string($value)) {
            throw studio_exception::denied();
        }

        return $value;
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $result
     */
    private static function audit(string $operation, string $outcome, array $data, array $result): void
    {
        try {
            $context = [
                'user' => session::has('admin_session') ? 'admin' : 'desconhecido',
                'ip'   => $_SERVER['REMOTE_ADDR'] ?? 'cli',
            ];

            foreach (['path', 'from', 'to', 'id'] as $key) {
                if (is_string($data[$key] ?? null) && $data[$key] !== '') {
                    $context[$key] = mb_substr($data[$key], 0, 300);
                }
            }

            foreach (['hash', 'size', 'trash_id', 'replaced', 'error'] as $key) {
                if (isset($result[$key])) {
                    $context[$key] = $result[$key];
                }
            }

            $method = $outcome === 'ok' ? 'info' : 'warning';
            log::channel('studio_files')->{$method}("arquivo {$operation} {$outcome}", $context);
        } catch (\Throwable) {
            // Falha ao gravar o log não interrompe a operação.
        }
    }
}
