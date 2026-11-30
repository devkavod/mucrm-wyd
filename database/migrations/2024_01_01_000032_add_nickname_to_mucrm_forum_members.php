<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        if (!schema::has_table('mucrm_forum_members')) {
            return;
        }

        schema::table('mucrm_forum_members', function (blueprint $table) {
            if (!schema::has_column('mucrm_forum_members', 'nickname')) {
                $table->string('nickname', 40)->nullable();
            }
        });
    }

    public function down(): void
    {
        if (!schema::has_table('mucrm_forum_members')) {
            return;
        }

        schema::table('mucrm_forum_members', function (blueprint $table) {
            if (schema::has_column('mucrm_forum_members', 'nickname')) {
                $table->drop_column('nickname');
            }
        });
    }
};
