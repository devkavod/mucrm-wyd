<?php

namespace MUCRM\modules\guide\handlers\admin;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\guide\models\{guide_category, guide_page};
use MUCRM\modules\guide\support\{guide_html, guide_service};

class page_handler extends handler
{
    protected string $layout = 'panels.admin._layouts.app';

    public function index(request $req)
    {
        $status = trim((string) ($req->status ?? ''));
        $q = guide_page::query()->with('category')->order_by('updated_at', 'DESC');
        if (in_array($status, [guide_page::STATUS_DRAFT, guide_page::STATUS_PUBLISHED, guide_page::STATUS_UNPUBLISHED], true)) {
            $q->where('status', $status);
        }

        return $this->view('guide.admin.pages.index', [
            'pages'  => $q->paginate(20),
            'status' => $status,
        ])->title('Páginas do Guia');
    }

    public function create()
    {
        return $this->view('guide.admin.pages.form', [
            'page'       => null,
            'categories' => guide_service::category_options(),
            'statuses'   => guide_page::statuses(),
        ])->title('Nova página');
    }

    public function store(request $req, responder $res)
    {
        $data = $this->validate($req);

        if (!guide_category::find($data['category_id'])) {
            return $res->error('Categoria inválida.')->back();
        }

        $status = $data['status'] ?? guide_page::STATUS_DRAFT;
        $page = guide_page::create([
            'category_id'  => $data['category_id'],
            'title'        => $data['title'],
            'slug'         => guide_service::unique_page_slug($data['category_id'], $data['slug'] ?: $data['title']),
            'description'  => $data['description'] ?? null,
            'content'      => guide_html::sanitize($data['content'] ?? ''),
            'status'       => $status,
            'sort_order'   => (int) ($data['sort_order'] ?? 0),
            'published_at' => $status === guide_page::STATUS_PUBLISHED ? date('Y-m-d H:i:s') : null,
        ]);

        guide_service::touch_cache();

        if (!empty($req->preview)) {
            return $res->success('Página salva.')->to('plugins.guide.preview', ['page' => $page->id]);
        }

        return $res->success('Página criada.')->to('admin.guide.pages.edit', ['page' => $page->id]);
    }

    public function edit(guide_page $page)
    {
        return $this->view('guide.admin.pages.form', [
            'page'       => $page,
            'categories' => guide_service::category_options(),
            'statuses'   => guide_page::statuses(),
        ])->title('Editar página');
    }

    public function update(request $req, responder $res, guide_page $page)
    {
        $data = $this->validate($req);

        if (!guide_category::find($data['category_id'])) {
            return $res->error('Categoria inválida.')->back();
        }

        $oldPath = guide_service::page_path($page);
        $status  = $data['status'] ?? $page->status;

        $page->category_id = $data['category_id'];
        $page->title       = $data['title'];
        $page->slug        = guide_service::unique_page_slug($data['category_id'], $data['slug'] ?: $data['title'], $page->id);
        $page->description = $data['description'] ?? null;
        $page->content     = guide_html::sanitize($data['content'] ?? '');
        $page->sort_order  = (int) ($data['sort_order'] ?? 0);

        if ($status === guide_page::STATUS_PUBLISHED && $page->status !== guide_page::STATUS_PUBLISHED) {
            $page->published_at = date('Y-m-d H:i:s');
        }
        $page->status = $status;
        $page->save();

        $newPath = guide_service::page_path($page);
        if ($oldPath !== $newPath) {
            guide_service::remember_redirect($oldPath, $newPath);
        }

        guide_service::touch_cache();

        if (!empty($req->preview)) {
            return $res->success('Página salva.')->to('plugins.guide.preview', ['page' => $page->id]);
        }

        return $res->success('Página atualizada.')->to('admin.guide.pages.edit', ['page' => $page->id]);
    }

    public function delete(responder $res, guide_page $page)
    {
        $page->delete();
        guide_service::touch_cache();

        return $res->success('Página excluída.')->to('admin.guide.pages');
    }

    public function publish(responder $res, guide_page $page)
    {
        $page->status = guide_page::STATUS_PUBLISHED;
        $page->published_at = $page->published_at ?: date('Y-m-d H:i:s');
        $page->save();
        guide_service::touch_cache();

        return $res->success('Página publicada.')->back();
    }

    public function unpublish(responder $res, guide_page $page)
    {
        $page->status = guide_page::STATUS_UNPUBLISHED;
        $page->save();
        guide_service::touch_cache();

        return $res->success('Página despublicada.')->back();
    }

    private function validate(request $req): array
    {
        return $req->check([
            'category_id' => 'required|string',
            'title'       => 'required|string|max:150',
            'slug'        => 'nullable|string|max:150',
            'description' => 'nullable|string|max:255',
            'content'     => 'nullable|string',
            'status'      => 'required|string',
            'sort_order'  => 'nullable|integer',
        ]);
    }
}
