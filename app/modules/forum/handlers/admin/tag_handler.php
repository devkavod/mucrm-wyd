<?php

namespace MUCRM\modules\forum\handlers\admin;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\forum\models\{forum_tag, forum_topic};
use MUCRM\modules\forum\support\forum_service;

class tag_handler extends handler
{
    protected string $layout = 'panels.admin._layouts.app';

    public function index()
    {
        forum_service::ensure_seeded();

        $tags = forum_tag::query()
            ->order_by('sort_order', 'ASC')
            ->order_by('name', 'ASC')
            ->get();

        return $this->view('forum.admin.tags.index', [
            'tags' => $tags,
        ])->title('Tags do fórum');
    }

    public function create()
    {
        return $this->view('forum.admin.tags.form', [
            'tag' => null,
        ])->title('Nova tag');
    }

    public function store(request $req, responder $res)
    {
        $data = $this->validate($req);

        forum_tag::create([
            'name'       => $data['name'],
            'slug'       => forum_service::unique_tag_slug($data['slug'] ?: $data['name']),
            'color'      => $this->normalize_color($data['color'] ?? null),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active'  => !empty($data['is_active']) ? 1 : 0,
        ]);

        return $res->success('Tag criada.')->to('admin.forum.tags');
    }

    public function edit(forum_tag $tag)
    {
        return $this->view('forum.admin.tags.form', [
            'tag' => $tag,
        ])->title('Editar tag');
    }

    public function update(request $req, responder $res, forum_tag $tag)
    {
        $data = $this->validate($req);

        $tag->name       = $data['name'];
        $tag->slug       = forum_service::unique_tag_slug($data['slug'] ?: $data['name'], $tag->id);
        $tag->color      = $this->normalize_color($data['color'] ?? null);
        $tag->sort_order = (int) ($data['sort_order'] ?? 0);
        $tag->is_active  = !empty($data['is_active']) ? 1 : 0;
        $tag->save();

        // Mantém label denormalizado dos tópicos
        foreach (forum_topic::query()->where('tag_id', $tag->id)->get() as $topic) {
            $topic->label = mb_substr((string) $tag->name, 0, 30);
            $topic->save();
        }

        return $res->success('Tag atualizada.')->to('admin.forum.tags');
    }

    public function delete(responder $res, forum_tag $tag)
    {
        $inUse = forum_topic::query()->where('tag_id', $tag->id)->count();
        if ($inUse > 0) {
            // Desativa em vez de apagar se estiver em uso
            $tag->is_active = 0;
            $tag->save();

            return $res->success('Tag em uso — foi desativada (tópicos existentes mantêm o rótulo).')->to('admin.forum.tags');
        }

        $tag->delete();

        return $res->success('Tag excluída.')->to('admin.forum.tags');
    }

    private function validate(request $req): array
    {
        return $req->check([
            'name'       => 'required|string|max:40',
            'slug'       => 'nullable|string|max:40',
            'color'      => 'nullable|string|max:20',
            'sort_order' => 'nullable|integer',
            'is_active'  => 'nullable',
        ]);
    }

    private function normalize_color(?string $color): string
    {
        $color = trim((string) $color);
        if ($color === '') {
            return '#4ade80';
        }
        if ($color[0] !== '#') {
            $color = '#' . $color;
        }
        if (!preg_match('/^#[0-9a-fA-F]{3,8}$/', $color)) {
            return '#4ade80';
        }

        return $color;
    }
}
