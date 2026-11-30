<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        if (!schema::has_table('mucrm_forum_roles')) {
            return;
        }

        schema::table('mucrm_forum_roles', function (blueprint $table) {
            if (!schema::has_column('mucrm_forum_roles', 'badge_image')) {
                $table->string('badge_image', 255)->nullable();
            }
        });
    }

    public function down(): void
    {
        if (!schema::has_table('mucrm_forum_roles')) {
            return;
        }

        schema::table('mucrm_forum_roles', function (blueprint $table) {
            if (schema::has_column('mucrm_forum_roles', 'badge_image')) {
                $table->drop_column('badge_image');
            }
        });
    }
};
