<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        if (!schema::has_table('mucrm_forum_categories')) {
            return;
        }

        schema::table('mucrm_forum_categories', function (blueprint $table) {
            if (!schema::has_column('mucrm_forum_categories', 'icon_image')) {
                $table->string('icon_image', 255)->nullable();
            }
        });
    }

    public function down(): void
    {
        if (!schema::has_table('mucrm_forum_categories')) {
            return;
        }

        schema::table('mucrm_forum_categories', function (blueprint $table) {
            if (schema::has_column('mucrm_forum_categories', 'icon_image')) {
                $table->drop_column('icon_image');
            }
        });
    }
};
