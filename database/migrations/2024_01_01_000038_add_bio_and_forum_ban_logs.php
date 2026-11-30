<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        if (schema::has_table('mucrm_forum_members') && !schema::has_column('mucrm_forum_members', 'bio')) {
            schema::table('mucrm_forum_members', function (blueprint $table) {
                $table->string('bio', 300)->nullable();
            });
        }

        schema::create_if_not_exists('mucrm_forum_ban_logs', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('target_account', 10);
            $table->string('moderator_account', 10);
            $table->string('action', 20); // ban | unban
            $table->string('reason', 500)->nullable();
            $table->integer('duration_days')->nullable();
            $table->date_time('banned_until')->nullable();
            $table->date_time('created_at')->use_current()->nullable();

            $table->index(['target_account']);
            $table->index(['moderator_account']);
            $table->index(['created_at']);
        });
    }

    public function down(): void
    {
        schema::drop_if_exists('mucrm_forum_ban_logs');

        if (schema::has_table('mucrm_forum_members') && schema::has_column('mucrm_forum_members', 'bio')) {
            schema::table('mucrm_forum_members', function (blueprint $table) {
                $table->drop_column('bio');
            });
        }
    }
};
