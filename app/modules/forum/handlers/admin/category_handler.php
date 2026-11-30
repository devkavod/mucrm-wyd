<?php

namespace MUCRM\modules\forum\handlers\admin;

use MUCRM\engine\support\{request, responder, uploaded_file};
use MUCRM\http\handler;
use MUCRM\modules\forum\models\{forum_category, forum_category_permission, forum_role, forum_topic};
use MUCRM\modules\forum\support\{forum_permission_service, forum_service};

class category_handler extends handler
{
    protected string $layout = 'panels.admin._layouts.app';

    public function index()
    {
        forum_service::ensure_seeded();

        $categories = forum_category::query()
            ->order_by('sort_order', 'ASC')
            ->order_by('name', 'ASC')
            ->get();

        return $this->view('forum.admin.categories.index', [
            'categories' => $categories,
        ])->title('Categorias do fórum');
    }

    public function create()
    {
        forum_permission_service::ensure_seeded();

        return $this->view('forum.admin.categories.form', [
            'category'    => null,
            'parents'     => $this->section_options(),
            'roles'       => [],
            'permissions' => [],
        ])->title('Nova categoria');
    }

    public function store(request $req, responder $res)
    {
        forum_permission_service::ensure_seeded();

        $data = $this->validate($req);

        $parentId = trim((string) ($data['parent_id'] ?? ''));
        if ($parentId !== '' && !forum_category::find($parentId)) {
            return $res->error('Seção pai inválida.')->back();
        }

        $slugBase = $data['slug'] ?: $data['name'];
        $category = forum_category::create([
            'name'        => $data['name'],
            'slug'        => forum_service::unique_category_slug($slugBase),
            'description' => $data['description'] ?? null,
            'icon'        => $this->normalize_lucide_icon($data['icon'] ?? null),
            'parent_id'   => $parentId !== '' ? $parentId : null,
            'sort_order'  => (int) ($data['sort_order'] ?? 0),
            'is_active'   => !empty($data['is_active']) ? 1 : 0,
            'is_system'   => 0,
        ]);

        $imgErr = $this->store_icon_image($category, $req);
        if ($imgErr !== null) {
            return $res->error($imgErr)->back();
        }

        if ($parentId !== '') {
            $this->seed_leaf_permissions($category);
        }

        return $res->success('Categoria criada.')->to('admin.forum.categories');
    }

    public function edit(forum_category $category)
    {
        forum_service::ensure_seeded();
        forum_permission_service::ensure_seeded();

        $roles = forum_role::query()
            ->order_by('sort_order', 'ASC')
            ->order_by('name', 'ASC')
            ->get();

        $permissions = [];
        foreach (forum_category_permission::query()->where('category_id', $category->id)->get() as $perm) {
            $permissions[$perm->role_id] = $perm;
        }

        return $this->view('forum.admin.categories.form', [
            'category'    => $category,
            'parents'     => $this->section_options($category->id),
            'roles'       => $roles,
            'permissions' => $permissions,
        ])->title('Editar categoria');
    }

    public function update(request $req, responder $res, forum_category $category)
    {
        forum_service::ensure_seeded();

        // Sistema (Lorencia): só liga/desliga + cosméticos leves
        if ($category->is_system_category()) {
            $data = $req->check([
                'is_active'   => 'nullable',
                'description' => 'nullable|string|max:255',
                'icon'        => 'nullable|string|max:50',
                'sort_order'  => 'nullable|integer',
            ]);

            $category->is_active   = !empty($data['is_active']) ? 1 : 0;
            $category->description = $data['description'] ?? $category->description;
            $category->icon        = $this->normalize_lucide_icon($data['icon'] ?? $category->icon);
            $category->sort_order  = (int) ($data['sort_order'] ?? $category->sort_order);
            $category->save();

            $imgErr = $this->store_icon_image($category, $req);
            if ($imgErr !== null) {
                return $res->error($imgErr)->back();
            }

            // Mantém permissões abertas
            if (!$category->is_section()) {
                forum_service::ensure_lorencia();
            }

            return $res->success('Lorencia atualizada (sistema).')->to('admin.forum.categories');
        }

        $data = $this->validate($req);

        $parentId = trim((string) ($data['parent_id'] ?? ''));
        if ($parentId === $category->id) {
            return $res->error('Uma categoria não pode ser pai de si mesma.')->back();
        }
        if ($parentId !== '' && !forum_category::find($parentId)) {
            return $res->error('Seção pai inválida.')->back();
        }

        $slugBase = $data['slug'] ?: $data['name'];
        $category->name        = $data['name'];
        $category->slug        = forum_service::unique_category_slug($slugBase, $category->id);
        $category->description = $data['description'] ?? null;
        $category->icon        = $this->normalize_lucide_icon($data['icon'] ?? null);
        $category->parent_id   = $parentId !== '' ? $parentId : null;
        $category->sort_order  = (int) ($data['sort_order'] ?? 0);
        $category->is_active   = !empty($data['is_active']) ? 1 : 0;
        $category->save();

        $imgErr = $this->store_icon_image($category, $req);
        if ($imgErr !== null) {
            return $res->error($imgErr)->back();
        }

        $this->save_permissions_matrix($category, $req->input('perms') ?? []);

        return $res->success('Categoria atualizada.')->to('admin.forum.categories');
    }

    public function delete(responder $res, forum_category $category)
    {
        if ($category->is_system_category()) {
            return $res->error('Lorencia é fixa do sistema. Só é possível desativar.')->back();
        }

        $childCount = forum_category::query()->where('parent_id', $category->id)->count();
        if ($childCount > 0) {
            return $res->error('Remova ou mova as subcategorias antes de excluir.')->back();
        }

        $topicCount = forum_topic::query()->where('category_id', $category->id)->count();
        if ($topicCount > 0) {
            return $res->error('Há tópicos nesta categoria. Remova-os antes.')->back();
        }

        foreach (forum_category_permission::query()->where('category_id', $category->id)->get() as $perm) {
            $perm->delete();
        }
        $category->delete();

        return $res->success('Categoria excluída.')->to('admin.forum.categories');
    }

    /**
     * @return array<string,string>
     */
    private function section_options(?string $excludeId = null): array
    {
        $q = forum_category::query()
            ->where_null('parent_id')
            ->order_by('sort_order', 'ASC')
            ->order_by('name', 'ASC');

        $out = [];
        foreach ($q->get() as $row) {
            if ($excludeId && $row->id === $excludeId) {
                continue;
            }
            $out[$row->id] = $row->name;
        }

        return $out;
    }

    private function validate(request $req): array
    {
        return $req->check([
            'name'        => 'required|string|max:100',
            'slug'        => 'nullable|string|max:100',
            'description' => 'nullable|string|max:255',
            'icon'        => 'nullable|string|max:50',
            'parent_id'   => 'nullable|string',
            'sort_order'  => 'nullable|integer',
            'is_active'   => 'nullable',
        ]);
    }

    private function normalize_lucide_icon(mixed $icon): ?string
    {
        $icon = trim((string) ($icon ?? ''));
        if ($icon === '') {
            return null;
        }
        if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $icon) || mb_strlen($icon) > 50) {
            return null;
        }

        return $icon;
    }

    /**
     * Upload / remoção de ícone personalizado (prioridade sobre Lucide na listagem).
     */
    private function store_icon_image(forum_category $category, request $req): ?string
    {
        if (!empty($req->input('remove_icon_image'))) {
            if ($category->icon_image) {
                try {
                    uploaded_file::delete((string) $category->icon_image);
                } catch (\Throwable) {
                }
                $category->icon_image = null;
                $category->save();
            }

            return null;
        }

        if (!uploaded_file::has('icon_image')) {
            return null;
        }

        $file = uploaded_file::resolve('icon_image');
        if (!$file) {
            return 'Ícone personalizado inválido.';
        }
        if (!$file->is_valid_mime(['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'])) {
            return 'Formato de ícone inválido. Use JPG, PNG, GIF ou WEBP.';
        }
        if (!$file->is_valid_size(1)) {
            return 'Ícone maior que 1MB.';
        }

        $slugSafe = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $category->slug) ?: 'cat';
        $name = 'cat_icon_' . $slugSafe . '_' . bin2hex(random_bytes(3)) . '.webp';

        try {
            $ok = $file->store_as_webp('platform/forum/icons', $name, 256, 256, 90);
            if (!$ok) {
                return 'Falha ao salvar ícone personalizado.';
            }
        } catch (\Throwable) {
            return 'Falha ao salvar ícone personalizado.';
        }

        if ($category->icon_image) {
            try {
                uploaded_file::delete((string) $category->icon_image);
            } catch (\Throwable) {
            }
        }

        $category->icon_image = 'platform/forum/icons/' . $name;
        $category->save();

        return null;
    }

    private function seed_leaf_permissions(forum_category $category): void
    {
        $roles = forum_role::query()->get();
        foreach ($roles as $role) {
            $slug = (string) $role->slug;
            $flags = match (true) {
                $slug === 'moderador' || (int) $role->is_staff === 1 => [
                    'can_view' => 1, 'can_create_topic' => 1, 'can_reply' => 1, 'can_moderate' => 1,
                ],
                (int) $role->is_default === 1 || $slug === 'membro' => [
                    'can_view' => 1, 'can_create_topic' => 1, 'can_reply' => 1, 'can_moderate' => 0,
                ],
                default => [
                    'can_view' => 1, 'can_create_topic' => 0, 'can_reply' => 0, 'can_moderate' => 0,
                ],
            };

            forum_category_permission::create([
                'category_id'      => $category->id,
                'role_id'          => $role->id,
                'can_view'         => $flags['can_view'],
                'can_create_topic' => $flags['can_create_topic'],
                'can_reply'        => $flags['can_reply'],
                'can_moderate'     => $flags['can_moderate'],
            ]);
        }
    }

    /**
     * @param array<string,mixed> $perms
     */
    private function save_permissions_matrix(forum_category $category, array $perms): void
    {
        if ($category->is_system_category() || $perms === []) {
            return;
        }

        $roles = forum_role::query()->get();
        foreach ($roles as $role) {
            $row = $perms[$role->id] ?? [];
            $payload = [
                'can_view'         => !empty($row['can_view']) ? 1 : 0,
                'can_create_topic' => !empty($row['can_create_topic']) ? 1 : 0,
                'can_reply'        => !empty($row['can_reply']) ? 1 : 0,
                'can_moderate'     => !empty($row['can_moderate']) ? 1 : 0,
            ];

            $existing = forum_category_permission::query()
                ->where('category_id', $category->id)
                ->where('role_id', $role->id)
                ->first();

            if ($existing) {
                $existing->can_view         = $payload['can_view'];
                $existing->can_create_topic = $payload['can_create_topic'];
                $existing->can_reply        = $payload['can_reply'];
                $existing->can_moderate     = $payload['can_moderate'];
                $existing->save();
            } else {
                forum_category_permission::create([
                    'category_id'      => $category->id,
                    'role_id'          => $role->id,
                    'can_view'         => $payload['can_view'],
                    'can_create_topic' => $payload['can_create_topic'],
                    'can_reply'        => $payload['can_reply'],
                    'can_moderate'     => $payload['can_moderate'],
                ]);
            }
        }
    }
}
