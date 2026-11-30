<?php

namespace MUCRM\modules\forum\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class forum_role extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_forum_roles';

    protected string $primaryKey = 'id';

    public const PERM_FLAGS = [
        'perm_edit'         => 'Editar (próprias mensagens)',
        'perm_ban'          => 'Banir',
        'perm_create_topic' => 'Criar tópico',
        'perm_manage_topic' => 'Excluir e editar tópico',
        'perm_delete_post'  => 'Excluir mensagens',
    ];

    protected $fillable = [
        'name',
        'slug',
        'badge_label',
        'badge_image',
        'color',
        'is_default',
        'is_staff',
        'perm_edit',
        'perm_ban',
        'perm_create_topic',
        'perm_manage_topic',
        'perm_delete_post',
        'sort_order',
    ];

    protected $casts = [
        'is_default'        => 'integer',
        'is_staff'          => 'integer',
        'perm_edit'         => 'integer',
        'perm_ban'          => 'integer',
        'perm_create_topic' => 'integer',
        'perm_manage_topic' => 'integer',
        'perm_delete_post'  => 'integer',
        'sort_order'        => 'integer',
        'created_at'        => 'datetime',
        'updated_at'        => 'datetime',
    ];

    public function members()
    {
        return $this->has_many(forum_member::class, 'role_id', 'id');
    }

    public function permissions()
    {
        return $this->has_many(forum_category_permission::class, 'role_id', 'id');
    }

    public function is_staff_role(): bool
    {
        return (int) $this->is_staff === 1;
    }

    public function is_default_role(): bool
    {
        return (int) $this->is_default === 1;
    }

    public function has_perm(string $flag): bool
    {
        if ($this->is_staff_role()) {
            return true;
        }

        return (int) ($this->{$flag} ?? 0) === 1;
    }
}
