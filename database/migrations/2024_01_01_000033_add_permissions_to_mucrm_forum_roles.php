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
            foreach ([
                'perm_edit',
                'perm_ban',
                'perm_create_topic',
                'perm_manage_topic',
                'perm_delete_post',
            ] as $col) {
                if (!schema::has_column('mucrm_forum_roles', $col)) {
                    $table->tiny_integer($col)->default(0);
                }
            }
        });

        // Defaults para cargos já existentes
        try {
            $roles = \MUCRM\modules\forum\models\forum_role::query()->get();
            foreach ($roles as $role) {
                $slug = (string) $role->slug;
                $staff = (int) $role->is_staff === 1;

                if ($staff || $slug === 'admin') {
                    $role->perm_edit = 1;
                    $role->perm_ban = 1;
                    $role->perm_create_topic = 1;
                    $role->perm_manage_topic = 1;
                    $role->perm_delete_post = 1;
                } elseif ($slug === 'moderador') {
                    $role->perm_edit = 1;
                    $role->perm_ban = 1;
                    $role->perm_create_topic = 1;
                    $role->perm_manage_topic = 1;
                    $role->perm_delete_post = 1;
                } else {
                    // membro / default
                    $role->perm_edit = 1;
                    $role->perm_ban = 0;
                    $role->perm_create_topic = 1;
                    $role->perm_manage_topic = 0;
                    $role->perm_delete_post = 0;
                }
                $role->save();
            }
        } catch (\Throwable) {
        }
    }

    public function down(): void
    {
        if (!schema::has_table('mucrm_forum_roles')) {
            return;
        }

        schema::table('mucrm_forum_roles', function (blueprint $table) {
            foreach ([
                'perm_edit',
                'perm_ban',
                'perm_create_topic',
                'perm_manage_topic',
                'perm_delete_post',
            ] as $col) {
                if (schema::has_column('mucrm_forum_roles', $col)) {
                    $table->drop_column($col);
                }
            }
        });
    }
};
