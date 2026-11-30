<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\schema;

/**
 * Nick do fórum único entre membros.
 *
 * A validação no perfil (forum_member_service::nickname_in_use) dá a mensagem
 * amigável; este índice é a garantia final quando dois membros salvam o mesmo
 * nick no mesmo instante.
 *
 * nickname é NULL para quem não definiu nick, e são muitos membros:
 *  - SQL Server: índice único comum aceita só UM NULL → índice FILTRADO
 *    (WHERE nickname IS NOT NULL), disponível desde o SQL Server 2008.
 *  - MySQL / PostgreSQL: índice único já aceita vários NULL.
 *
 * Antes de criar, nicks repetidos (sem diferenciar maiúsculas) são limpos:
 * o membro mais antigo fica com o nick; os outros voltam a usar o nome padrão.
 */
return new class extends migration
{
    private const TABLE = 'mucrm_forum_members';
    private const INDEX = 'mucrm_forum_members_nickname_unique';

    public function up(): void
    {
        if (!schema::has_table(self::TABLE) || !schema::has_column(self::TABLE, 'nickname')) {
            return;
        }

        $this->clear_duplicates();

        // Idempotente: quem rodou o storage/mucrm_forum_ssms.sql já tem o índice
        if ($this->index_exists()) {
            return;
        }

        if ($this->is_sql_server()) {
            \DB::statement(
                'CREATE UNIQUE INDEX ' . self::INDEX . ' ON ' . self::TABLE . ' (nickname) WHERE nickname IS NOT NULL'
            );

            return;
        }

        \DB::statement('CREATE UNIQUE INDEX ' . self::INDEX . ' ON ' . self::TABLE . ' (nickname)');
    }

    public function down(): void
    {
        if (!schema::has_table(self::TABLE) || !$this->index_exists()) {
            return;
        }

        \DB::statement((string) config('system.database.default') === 'pgsql'
            ? 'DROP INDEX ' . self::INDEX
            : 'DROP INDEX ' . self::INDEX . ' ON ' . self::TABLE);
    }

    private function is_sql_server(): bool
    {
        return in_array((string) config('system.database.default'), ['sqlsrv', 'dblib'], true);
    }

    /** O índice do nick já existe? (SQL Server, MySQL ou PostgreSQL) */
    private function index_exists(): bool
    {
        $driver = (string) config('system.database.default');

        $rows = match (true) {
            $this->is_sql_server() => \DB::select(
                'SELECT 1 AS x FROM sys.indexes WHERE name = ? AND object_id = OBJECT_ID(?)',
                [self::INDEX, self::TABLE]
            ),
            $driver === 'pgsql' => \DB::select(
                'SELECT 1 AS x FROM pg_indexes WHERE tablename = ? AND indexname = ?',
                [self::TABLE, self::INDEX]
            ),
            default => \DB::select(
                'SELECT 1 AS x FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = ? AND index_name = ?',
                [self::TABLE, self::INDEX]
            ),
        };

        return $rows !== [];
    }

    private function clear_duplicates(): void
    {
        $seen = [];
        $members = \MUCRM\modules\forum\models\forum_member::query()
            ->order_by('created_at', 'ASC')
            ->order_by('id', 'ASC')
            ->get();

        foreach ($members as $member) {
            $nick = trim((string) ($member->nickname ?? ''));
            if ($nick === '') {
                // '' (texto vazio) conta como valor no índice: dois membros com nick
                // vazio quebrariam o índice único. Vazio = sem nick = NULL.
                if ($member->nickname !== null) {
                    $member->nickname = null;
                    $member->save();
                }
                continue;
            }

            $key = mb_strtolower($nick);
            if (isset($seen[$key])) {
                $member->nickname = null;
                $member->save();
                continue;
            }
            $seen[$key] = true;
        }
    }
};
