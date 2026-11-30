<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        if (!schema::has_table('mucrm_forum_topics')) {
            return;
        }

        schema::table('mucrm_forum_topics', function (blueprint $table) {
            if (!schema::has_column('mucrm_forum_topics', 'locked_by')) {
                $table->string('locked_by', 10)->nullable();
            }
            if (!schema::has_column('mucrm_forum_topics', 'staff_locked')) {
                $table->tiny_integer('staff_locked')->default(0);
            }
        });
    }

    public function down(): void
    {
        if (!schema::has_table('mucrm_forum_topics')) {
            return;
        }

        schema::table('mucrm_forum_topics', function (blueprint $table) {
            foreach (['locked_by', 'staff_locked'] as $col) {
                if (schema::has_column('mucrm_forum_topics', $col)) {
                    $table->drop_column($col);
                }
            }
        });
    }
};
