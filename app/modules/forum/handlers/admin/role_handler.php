<?php

namespace MUCRM\modules\forum\handlers\admin;

use MUCRM\engine\support\{request, responder, uploaded_file};
use MUCRM\http\handler;
use MUCRM\modules\forum\models\{forum_member, forum_role};
use MUCRM\modules\forum\support\{forum_permission_service, forum_service};

class role_handler extends handler
{
    protected string $layout = 'panels.admin._layouts.app';

    public function index()
    {
        forum_service::ensure_seeded();

        $roles = forum_role::query()
            ->order_by('sort_order', 'ASC')
            ->order_by('name', 'ASC')
            ->get();

        return $this->view('forum.admin.roles.index', [
            'roles' => $roles,
        ])->title('Cargos do fórum');
    }

    public function create()
    {
        forum_permission_service::ensure_seeded();

        return $this->view('forum.admin.roles.form', [
            'role' => null,
        ])->title('Novo cargo');
    }

    public function store(request $req, responder $res)
    {
        $data = $this->validate($req);

        $slug = forum_service::slugify($data['slug'] ?: $data['name']);
        if (forum_role::query()->where('slug', $slug)->exists()) {
            return $res->error('Slug já em uso.')->back();
        }

        $isDefault = !empty($data['is_default']) ? 1 : 0;
        if ($isDefault) {
            forum_role::query()->where('is_default', 1)->update(['is_default' => 0]);
        }

        $perms = $this->perm_payload($data);

        $role = forum_role::create(array_merge([
            'name'        => $data['name'],
            'slug'        => $slug,
            'badge_label' => $data['badge_label'] ?? null,
            'color'       => $data['color'] ?? null,
            'is_default'  => $isDefault,
            'is_staff'    => !empty($data['is_staff']) ? 1 : 0,
            'sort_order'  => (int) ($data['sort_order'] ?? 0),
        ], $perms));

        $err = $this->store_badge_image($role);
        if ($err !== null) {
            return $res->error($err)->back();
        }

        return $res->success('Cargo criado.')->to('admin.forum.roles');
    }

    public function edit(forum_role $role)
    {
        return $this->view('forum.admin.roles.form', [
            'role' => $role,
        ])->title('Editar cargo');
    }

    public function update(request $req, responder $res, forum_role $role)
    {
        $data = $this->validate($req);

        $slug = forum_service::slugify($data['slug'] ?: $data['name']);
        if (forum_role::query()->where('slug', $slug)->where('id', '!=', $role->id)->exists()) {
            return $res->error('Slug já em uso.')->back();
        }

        $isDefault = !empty($data['is_default']) ? 1 : 0;
        if ($isDefault) {
            forum_role::query()->where('is_default', 1)->where('id', '!=', $role->id)->update(['is_default' => 0]);
        }

        $role->name        = $data['name'];
        $role->slug        = $slug;
        $role->badge_label = $data['badge_label'] ?? null;
        $role->color       = $data['color'] ?? null;
        $role->is_default  = $isDefault;
        $role->is_staff    = !empty($data['is_staff']) ? 1 : 0;
        $role->sort_order  = (int) ($data['sort_order'] ?? 0);

        foreach ($this->perm_payload($data) as $key => $val) {
            $role->{$key} = $val;
        }

        if (!empty($data['remove_badge_image'])) {
            if ($role->badge_image) {
                try {
                    uploaded_file::delete($role->badge_image);
                } catch (\Throwable) {
                }
            }
            $role->badge_image = null;
        }

        $role->save();

        $err = $this->store_badge_image($role);
        if ($err !== null) {
            return $res->error($err)->back();
        }

        return $res->success('Cargo atualizado.')->to('admin.forum.roles');
    }

    public function delete(responder $res, forum_role $role)
    {
        if ((int) $role->is_default === 1) {
            return $res->error('Não é possível excluir o cargo padrão.')->back();
        }

        $members = forum_member::query()->where('role_id', $role->id)->count();
        if ($members > 0) {
            return $res->error('Há membros usando este cargo.')->back();
        }

        if ($role->badge_image) {
            try {
                uploaded_file::delete($role->badge_image);
            } catch (\Throwable) {
            }
        }

        $role->delete();

        return $res->success('Cargo excluído.')->to('admin.forum.roles');
    }

    private function validate(request $req): array
    {
        return $req->check([
            'name'               => 'required|string|max:80',
            'slug'               => 'nullable|string|max:80',
            'badge_label'        => 'nullable|string|max:40',
            'color'              => 'nullable|string|max:20',
            'is_default'         => 'nullable',
            'is_staff'           => 'nullable',
            'remove_badge_image' => 'nullable',
            'perm_edit'          => 'nullable',
            'perm_ban'           => 'nullable',
            'perm_create_topic'  => 'nullable',
            'perm_manage_topic'  => 'nullable',
            'perm_delete_post'   => 'nullable',
            'sort_order'         => 'nullable|integer',
        ]);
    }

    /**
     * @return array<string,int>
     */
    private function perm_payload(array $data): array
    {
        $out = [];
        foreach (array_keys(forum_role::PERM_FLAGS) as $flag) {
            $out[$flag] = !empty($data[$flag]) ? 1 : 0;
        }

        return $out;
    }

    /** @return string|null mensagem de erro */
    private function store_badge_image(forum_role $role): ?string
    {
        if (!uploaded_file::has('badge_image')) {
            return null;
        }

        $file = uploaded_file::resolve('badge_image');
        if (!$file) {
            return 'Imagem do badge inválida.';
        }
        if (!$file->is_valid_mime(['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'])) {
            return 'Formato de badge inválido.';
        }
        if (!$file->is_valid_size(1)) {
            return 'Badge maior que 1MB.';
        }

        $name = 'role_badge_' . preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $role->slug) . '_' . bin2hex(random_bytes(3)) . '.webp';

        try {
            $ok = $file->store_as_webp('platform/forum/roles', $name, 240, 120, 90);
            if (!$ok) {
                return 'Falha ao salvar imagem do badge.';
            }
        } catch (\Throwable) {
            return 'Falha ao salvar imagem do badge.';
        }

        if ($role->badge_image) {
            try {
                uploaded_file::delete($role->badge_image);
            } catch (\Throwable) {
            }
        }

        $role->badge_image = 'platform/forum/roles/' . $name;
        $role->save();

        return null;
    }
}
