<?php

namespace MUCRM\modules\forum\support;

use MUCRM\engine\support\log;

/**
 * Tradução de exceções para o usuário + detecção de erros de banco do fórum.
 */
final class forum_errors
{
    public const GENERIC = 'Não foi possível concluir a ação agora. Tente novamente em instantes.';
    public const BUSY    = 'O fórum está ocupado neste momento. Atualize a página e tente novamente.';

    /** SQL Server: 2601/2627 · MySQL: 1062 — violação de índice único. */
    private const UNIQUE_CODES = [2601, 2627, 1062];

    /** SQL Server: 1222 lock timeout / 1205 deadlock · MySQL: 1205 lock wait timeout. */
    private const LOCK_CODES = [1222, 1205];

    /**
     * Mensagem segura para exibir ao usuário.
     *
     * - forum_exception → a própria mensagem (regra do fórum, já escrita para o jogador).
     * - lock timeout / deadlock → pede para tentar de novo.
     * - qualquer outra coisa → mensagem genérica; o detalhe real vai só para o log.
     */
    public static function user_message(\Throwable $e, string $action = 'forum'): string
    {
        if ($e instanceof forum_exception) {
            return $e->getMessage();
        }

        if (self::is_lock_conflict($e)) {
            log::warning('Fórum: conflito de lock', ['action' => $action, 'message' => $e->getMessage()]);

            return self::BUSY;
        }

        log::error('Fórum: falha inesperada', [
            'action'  => $action,
            'class'   => get_class($e),
            'message' => $e->getMessage(),
            'file'    => $e->getFile(),
            'line'    => $e->getLine(),
        ]);

        return self::GENERIC;
    }

    /** Violação de índice único (ex.: dois requests criando o mesmo slug/membro ao mesmo tempo). */
    public static function is_unique_violation(\Throwable $e): bool
    {
        return self::chain_has_code($e, self::UNIQUE_CODES, ['23505']);
    }

    /** Lock timeout ou deadlock (o connection::transaction já normaliza para código 1205). */
    public static function is_lock_conflict(\Throwable $e): bool
    {
        return self::chain_has_code($e, self::LOCK_CODES, ['40001', '40P01', '55P03']);
    }

    /**
     * Percorre a exceção e as anteriores (getPrevious) procurando o código do driver.
     *
     * @param list<int>    $driverCodes Código nativo do banco (PDOException::errorInfo[1]).
     * @param list<string> $sqlStates   SQLSTATE (PostgreSQL usa só o SQLSTATE).
     */
    private static function chain_has_code(\Throwable $e, array $driverCodes, array $sqlStates): bool
    {
        for ($cur = $e; $cur !== null; $cur = $cur->getPrevious()) {
            if ($cur instanceof \PDOException && is_array($cur->errorInfo ?? null)) {
                if (isset($cur->errorInfo[1]) && in_array((int) $cur->errorInfo[1], $driverCodes, true)) {
                    return true;
                }
                if (isset($cur->errorInfo[0]) && in_array((string) $cur->errorInfo[0], $sqlStates, true)) {
                    return true;
                }
            }

            if (in_array((int) $cur->getCode(), $driverCodes, true)) {
                return true;
            }
        }

        return false;
    }
}
