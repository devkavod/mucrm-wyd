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
            if (!schema::has_column('mucrm_forum_members', 'main_character')) {
                $table->string('main_character', 10)->nullable();
            }
        });
    }

    public function down(): void
    {
        if (!schema::has_table('mucrm_forum_members')) {
            return;
        }

        schema::table('mucrm_forum_members', function (blueprint $table) {
            if (schema::has_column('mucrm_forum_members', 'main_character')) {
                $table->drop_column('main_character');
            }
        });
    }
};
