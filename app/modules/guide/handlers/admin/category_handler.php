<?php

namespace MUCRM\modules\guide\handlers\admin;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\guide\models\guide_category;
use MUCRM\modules\guide\support\guide_service;

class category_handler extends handler
{
    protected string $layout = 'panels.admin._layouts.app';

    public function index()
    {
        $categories = guide_category::query()
            ->order_by('sort_order', 'ASC')
            ->order_by('name', 'ASC')
            ->get();

        return $this->view('guide.admin.categories.index', [
            'categories' => $categories,
            'options'    => guide_service::category_options(),
        ])->title('Categorias do Guia');
    }

    public function create()
    {
        return $this->view('guide.admin.categories.form', [
            'category' => null,
            'parents'  => guide_service::category_options(),
        ])->title('Nova categoria');
    }

    public function store(request $req, responder $res)
    {
        $data = $req->check([
            'name'        => 'required|string|max:100',
            'slug'        => 'nullable|string|max:100',
            'description' => 'nullable|string|max:255',
            'icon'        => 'nullable|string|max:50',
            'parent_id'   => 'nullable|string',
            'sort_order'  => 'nullable|integer',
        ]);

        $parentId = trim((string) ($data['parent_id'] ?? ''));
        if ($parentId !== '' && !guide_category::find($parentId)) {
            return $res->error('Categoria pai inválida.')->back();
        }

        $slugBase = $data['slug'] ?: $data['name'];
        guide_category::create([
            'name'        => $data['name'],
            'slug'        => guide_service::unique_category_slug($slugBase),
            'description' => $data['description'] ?? null,
            'icon'        => $data['icon'] ?? null,
            'parent_id'   => $parentId !== '' ? $parentId : null,
            'sort_order'  => (int) ($data['sort_order'] ?? 0),
        ]);

        guide_service::touch_cache();

        return $res->success('Categoria criada.')->to('admin.guide.categories');
    }

    public function edit(guide_category $category)
    {
        return $this->view('guide.admin.categories.form', [
            'category' => $category,
            'parents'  => guide_service::category_options($category->id),
        ])->title('Editar categoria');
    }

    public function update(request $req, responder $res, guide_category $category)
    {
        $data = $req->check([
            'name'        => 'required|string|max:100',
            'slug'        => 'nullable|string|max:100',
            'description' => 'nullable|string|max:255',
            'icon'        => 'nullable|string|max:50',
            'parent_id'   => 'nullable|string',
            'sort_order'  => 'nullable|integer',
        ]);

        $parentId = trim((string) ($data['parent_id'] ?? ''));
        if ($parentId === $category->id) {
            return $res->error('Uma categoria não pode ser pai de si mesma.')->back();
        }
        if ($parentId !== '' && !guide_category::find($parentId)) {
            return $res->error('Categoria pai inválida.')->back();
        }

        $oldPath = guide_service::category_path($category);
        $slugBase = $data['slug'] ?: $data['name'];
        $newSlug  = guide_service::unique_category_slug($slugBase, $category->id);

        $category->name        = $data['name'];
        $category->slug        = $newSlug;
        $category->description = $data['description'] ?? null;
        $category->icon        = $data['icon'] ?? null;
        $category->parent_id   = $parentId !== '' ? $parentId : null;
        $category->sort_order  = (int) ($data['sort_order'] ?? 0);
        $category->save();

        $newPath = guide_service::category_path($category);
        if ($oldPath !== $newPath) {
            guide_service::remember_redirect($oldPath, $newPath);
        }

        guide_service::touch_cache();

        return $res->success('Categoria atualizada.')->to('admin.guide.categories');
    }

    public function delete(responder $res, guide_category $category)
    {
        $childCount = guide_category::query()->where('parent_id', $category->id)->count();
        $pageCount  = $category->pages()->count();

        if ($childCount > 0) {
            return $res->error('Remova ou mova as subcategorias antes de excluir.')->back();
        }
        if ($pageCount > 0) {
            return $res->error('Remova ou mova as páginas desta categoria antes de excluir.')->back();
        }

        $category->delete();
        guide_service::touch_cache();

        return $res->success('Categoria excluída.')->to('admin.guide.categories');
    }
}
