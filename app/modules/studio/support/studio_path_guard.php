<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\studio\support;

/**
 * Ponto único de validação de caminhos do Studio.
 *
 * - normalize():        valida a sintaxe do caminho enviado pelo cliente, sem tocar o disco.
 * - resolve_existing(): resolve para o caminho canônico e exige que ele seja exatamente
 *                       raiz + caminho relativo. Qualquer indireção (link simbólico,
 *                       junction, nome curto 8.3) ou saída da raiz é negada.
 */
final class studio_path_guard
{
    private const MAX_PATH_BYTES    = 1024;
    private const MAX_SEGMENT_BYTES = 255;

    private string $root;

    private bool $caseInsensitive;

    /**
     * @param string|null $root Raiz do projeto (padrão: base_path()). Informada apenas em testes.
     */
    public function __construct(?string $root = null)
    {
        $real = realpath($root ?? base_path());

        if ($real === false || !is_dir($real)) {
            throw studio_exception::denied();
        }

        $this->root            = rtrim(str_replace('\\', '/', $real), '/');
        $this->caseInsensitive = PHP_OS_FAMILY === 'Windows';

        if ($this->root === '') {
            throw studio_exception::denied();
        }
    }

    public function root(): string
    {
        return $this->root;
    }

    /**
     * Valida e normaliza um caminho relativo vindo do cliente ('' = raiz).
     */
    public function normalize(string $input): string
    {
        if (strlen($input) > self::MAX_PATH_BYTES
            || !mb_check_encoding($input, 'UTF-8')
            || preg_match('/[\x00-\x1F\x7F]/', $input)) {
            throw studio_exception::denied();
        }

        $path = str_replace('\\', '/', $input);

        if (str_starts_with($path, '/')
            || str_starts_with($path, '~')
            || preg_match('#^[a-z]:#i', $path)
            || str_contains($path, '://')) {
            throw studio_exception::denied();
        }

        $segments = [];

        foreach (explode('/', $path) as $segment) {
            if ($segment === '' || $segment === '.') {
                continue;
            }

            if ($segment === '..' || !self::is_valid_segment($segment)) {
                throw studio_exception::denied();
            }

            $segments[] = $segment;
        }

        return implode('/', $segments);
    }

    /**
     * Regras de um nome de arquivo/diretório, válidas para Linux e Windows.
     */
    public static function is_valid_segment(string $segment): bool
    {
        if ($segment === '' || strlen($segment) > self::MAX_SEGMENT_BYTES) {
            return false;
        }

        // ":" abre fluxos alternativos NTFS (arquivo.php::$DATA grava no próprio arquivo.php).
        if (preg_match('/[<>:"|?*]/', $segment)) {
            return false;
        }

        // O Windows descarta ponto/espaço finais ("system.php." pode virar "system.php").
        if (preg_match('/[. ]$/', $segment)) {
            return false;
        }

        // Nomes de dispositivo do Windows, com ou sem extensão (CON, NUL.txt, COM1…).
        if (preg_match('/^(con|prn|aux|nul|com[1-9]|lpt[1-9])(\..*)?$/i', $segment)) {
            return false;
        }

        // Nomes curtos 8.3 (CONFIG~1) apontam para outro nome real.
        if (preg_match('/~\d/', $segment)) {
            return false;
        }

        return true;
    }

    /**
     * Resolve um caminho relativo normalizado que já existe no disco.
     *
     * @return string Caminho absoluto canônico (com "/").
     */
    public function resolve_existing(string $relative): string
    {
        clearstatcache();

        $expected = $relative === '' ? $this->root : $this->root . '/' . $relative;

        // Igualdade canônica: cobre saída da raiz e indireção em QUALQUER componente.
        if (!$this->is_direct($expected)) {
            throw studio_exception::denied();
        }

        // Hard links não são detectados pelo realpath (diretórios têm nlink > 1 por natureza).
        if (is_file($expected) && (int) (stat($expected)['nlink'] ?? 1) > 1) {
            throw studio_exception::denied();
        }

        return $expected;
    }

    /**
     * Indica se o caminho absoluto existe e é o próprio caminho real, sem passar por
     * link simbólico, junction do Windows ou nome curto 8.3.
     */
    public function is_direct(string $absolute): bool
    {
        $real = realpath($absolute);

        return $real !== false && $this->same_path(rtrim(str_replace('\\', '/', $real), '/'), $absolute);
    }

    private function same_path(string $a, string $b): bool
    {
        return $this->caseInsensitive ? strcasecmp($a, $b) === 0 : $a === $b;
    }
}
