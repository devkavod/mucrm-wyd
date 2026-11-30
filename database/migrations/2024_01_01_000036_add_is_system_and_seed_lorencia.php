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
            if (!schema::has_column('mucrm_forum_categories', 'is_system')) {
                $table->tiny_integer('is_system')->default(0);
            }
        });

        try {
            \MUCRM\modules\forum\support\forum_service::ensure_lorencia();
        } catch (\Throwable) {
        }
    }

    public function down(): void
    {
        if (!schema::has_table('mucrm_forum_categories')) {
            return;
        }

        schema::table('mucrm_forum_categories', function (blueprint $table) {
            if (schema::has_column('mucrm_forum_categories', 'is_system')) {
                $table->drop_column('is_system');
            }
        });
    }
};
