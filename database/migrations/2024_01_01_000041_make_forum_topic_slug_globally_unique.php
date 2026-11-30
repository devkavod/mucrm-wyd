<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

/**
 * Slug do tópico passa a ser único no fórum inteiro.
 *
 * Antes a URL era /forum/t/{uuid}/{slug} e o slug só precisava ser único dentro da
 * categoria (unique category_id+slug). Agora a URL pública é /forum/t/{slug}, então
 * o slug sozinho identifica o tópico — o índice único acompanha essa regra.
 *
 * Antes de trocar o índice, slugs repetidos entre categorias (se existirem) ganham
 * sufixo -2, -3... para o índice novo não falhar.
 */
return new class extends migration
{
    public function up(): void
    {
        if (!schema::has_table('mucrm_forum_topics')) {
            return;
        }

        $this->dedupe_slugs();

        // Idempotente: quem rodou o storage/mucrm_forum_ssms.sql já tem o índice novo
        // e não tem mais o antigo — cada passo só roda se ainda for necessário.
        $hasOld = $this->index_exists('mucrm_forum_topics', 'mucrm_forum_topics_category_id_slug_unique');
        $hasNew = $this->index_exists('mucrm_forum_topics', 'mucrm_forum_topics_slug_unique');

        if (!$hasNew) {
            schema::table('mucrm_forum_topics', function (blueprint $table) {
                $table->unique(['slug']);
            });
        }
        if ($hasOld) {
            schema::table('mucrm_forum_topics', function (blueprint $table) {
                $table->drop_unique(['category_id', 'slug']);
            });
        }
    }

    public function down(): void
    {
        if (!schema::has_table('mucrm_forum_topics')) {
            return;
        }

        if ($this->index_exists('mucrm_forum_topics', 'mucrm_forum_topics_slug_unique')) {
            schema::table('mucrm_forum_topics', function (blueprint $table) {
                $table->drop_unique(['slug']);
            });
        }
        if (!$this->index_exists('mucrm_forum_topics', 'mucrm_forum_topics_category_id_slug_unique')) {
            schema::table('mucrm_forum_topics', function (blueprint $table) {
                $table->unique(['category_id', 'slug']);
            });
        }
    }

    /** O índice existe? (SQL Server, MySQL ou PostgreSQL) */
    private function index_exists(string $table, string $index): bool
    {
        $driver = (string) config('system.database.default');

        $rows = match (true) {
            in_array($driver, ['sqlsrv', 'dblib'], true) => \DB::select(
                'SELECT 1 AS x FROM sys.indexes WHERE name = ? AND object_id = OBJECT_ID(?)',
                [$index, $table]
            ),
            $driver === 'pgsql' => \DB::select(
                'SELECT 1 AS x FROM pg_indexes WHERE tablename = ? AND indexname = ?',
                [$table, $index]
            ),
            default => \DB::select(
                'SELECT 1 AS x FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = ? AND index_name = ?',
                [$table, $index]
            ),
        };

        return $rows !== [];
    }

    /** Renomeia os repetidos (mantém o mais antigo com o slug original). */
    private function dedupe_slugs(): void
    {
        $topics = \MUCRM\modules\forum\models\forum_topic::query()
            ->order_by('created_at', 'ASC')
            ->order_by('id', 'ASC')
            ->get();

        $seen = [];
        foreach ($topics as $topic) {
            $key = mb_strtolower((string) $topic->slug);
            if (!isset($seen[$key])) {
                $seen[$key] = true;
                continue;
            }

            $topic->slug = \MUCRM\modules\forum\support\forum_service::unique_topic_slug(
                (string) $topic->category_id,
                (string) $topic->title,
                (string) $topic->id
            );
            $topic->save();
            $seen[mb_strtolower((string) $topic->slug)] = true;
        }
    }
};
