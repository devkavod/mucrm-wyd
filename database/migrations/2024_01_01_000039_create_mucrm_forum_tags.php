<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        schema::create_if_not_exists('mucrm_forum_tags', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 40);
            $table->string('slug', 40);
            $table->string('color', 20)->nullable();
            $table->integer('sort_order')->default(0);
            $table->tiny_integer('is_active')->default(1);
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->unique(['slug']);
            $table->index(['sort_order']);
            $table->index(['is_active']);
        });

        if (schema::has_table('mucrm_forum_topics') && !schema::has_column('mucrm_forum_topics', 'tag_id')) {
            schema::table('mucrm_forum_topics', function (blueprint $table) {
                $table->uuid('tag_id')->nullable();
                $table->index(['tag_id']);
            });
        }

        try {
            \MUCRM\modules\forum\support\forum_service::ensure_tags();
        } catch (\Throwable) {
        }
    }

    public function down(): void
    {
        if (schema::has_table('mucrm_forum_topics') && schema::has_column('mucrm_forum_topics', 'tag_id')) {
            // O SQL Server não remove uma coluna que tem índice: o índice sai antes.
            if ($this->index_exists('mucrm_forum_topics', 'mucrm_forum_topics_tag_id_index')) {
                schema::table('mucrm_forum_topics', function (blueprint $table) {
                    $table->drop_index(['tag_id']);
                });
            }

            schema::table('mucrm_forum_topics', function (blueprint $table) {
                $table->drop_column('tag_id');
            });
        }

        schema::drop_if_exists('mucrm_forum_tags');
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
};
