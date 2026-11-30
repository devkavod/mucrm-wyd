<?php

namespace MUCRM\modules\forum\handlers\web;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\forum\models\{forum_category, forum_post, forum_topic};
use MUCRM\modules\forum\support\{forum_errors, forum_html, forum_permission_service, forum_service};

class mod_handler extends handler
{
    protected string $layout = 'forum.layouts.portal';

    public function pin(responder $res, forum_topic $topic)
    {
        if (!$this->assert_manage($res, $topic)) {
            return;
        }

        try {
            // Alterna dentro de uma transação com lock: dois cliques simultâneos
            // não "desfazem" um ao outro com base num valor lido antes.
            $pinned = forum_service::toggle_pin($topic);
        } catch (\Throwable $e) {
            return $res->error(forum_errors::user_message($e, 'pin'))->back();
        }
        $msg = $pinned ? 'Tópico fixado.' : 'Tópico desafixado.';

        return $res->success($msg)->to('plugins.forum.topic', [
            'slug' => $topic->slug,
        ]);
    }

    public function lock(responder $res, forum_topic $topic)
    {
        $account = (string) auth()->memb___id;

        if (!forum_permission_service::can_lock_topic($topic, $account)) {
            return $res->error('Sem permissão para trancar este tópico.')->back();
        }

        $category = $topic->category ?? forum_category::find($topic->category_id);
        $staffLocked = $category
            ? forum_permission_service::can_manage_topic($category, $account)
            : false;

        // Dono trancando o próprio = tranca de membro (pode reabrir)
        // Equipe trancando = staff_locked (dono não reabre)
        try {
            forum_service::lock($topic, $account, $staffLocked);
        } catch (\Throwable $e) {
            return $res->error(forum_errors::user_message($e, 'lock'))->back();
        }

        return $res->success($staffLocked ? 'Tópico trancado pela equipe.' : 'Tópico trancado.')->to('plugins.forum.topic', [
            'slug' => $topic->slug,
        ]);
    }

    public function unlock(responder $res, forum_topic $topic)
    {
        $account = (string) auth()->memb___id;

        if (!forum_permission_service::can_unlock_topic($topic, $account)) {
            return $res->error(
                (int) ($topic->staff_locked ?? 0) === 1
                    ? 'Este tópico foi trancado pela equipe. Só a equipe pode reabrir.'
                    : 'Sem permissão para destrancar este tópico.'
            )->back();
        }

        try {
            forum_service::unlock($topic);
        } catch (\Throwable $e) {
            return $res->error(forum_errors::user_message($e, 'unlock'))->back();
        }

        return $res->success('Tópico destrancado.')->to('plugins.forum.topic', [
            'slug' => $topic->slug,
        ]);
    }

    public function delete_topic(responder $res, forum_topic $topic)
    {
        $category = $topic->category ?? forum_category::find($topic->category_id);
        $catSlug  = $category?->slug;

        if (!$this->assert_manage($res, $topic)) {
            return;
        }

        try {
            forum_service::delete_topic($topic);
        } catch (\Throwable $e) {
            return $res->error(forum_errors::user_message($e, 'delete_topic'))->back();
        }

        if ($catSlug) {
            return $res->success('Tópico excluído.')->to('plugins.forum.category', [
                'category' => $catSlug,
            ]);
        }

        return $res->success('Tópico excluído.')->to('plugins.forum');
    }

    public function delete_post(responder $res, forum_post $post)
    {
        $topic = $post->topic ?? forum_topic::find($post->topic_id);
        if (!$topic) {
            return $res->error('Tópico não encontrado.')->to('plugins.forum');
        }

        $account  = (string) auth()->memb___id;
        $category = $topic->category ?? forum_category::find($topic->category_id);

        if (!$category || !forum_permission_service::can_delete_post($category, $account)) {
            return $res->error('Sem permissão para excluir mensagens.')->back();
        }

        $wasFirst = (int) $post->is_first === 1;

        try {
            forum_service::delete_post($post);
        } catch (\Throwable $e) {
            return $res->error(forum_errors::user_message($e, 'delete_post'))->back();
        }

        if ($wasFirst) {
            if ($category) {
                return $res->success('Tópico excluído.')->to('plugins.forum.category', [
                    'category' => $category->slug,
                ]);
            }

            return $res->success('Tópico excluído.')->to('plugins.forum');
        }

        return $res->success('Post excluído.')->to('plugins.forum.topic', [
            'slug' => $topic->slug,
        ]);
    }

    public function edit_post(responder $res, forum_post $post)
    {
        $account = (string) auth()->memb___id;
        $topic = $post->topic ?? forum_topic::find($post->topic_id);
        $category = $topic?->category ?? ($topic ? forum_category::find($topic->category_id) : null);

        if (!$topic || !$category || !forum_permission_service::can_edit_post($post, $account)) {
            return $res->error('Sem permissão para editar.')->to('plugins.forum');
        }

        return $this->view('forum.web.post_edit', [
            'post'        => $post,
            'topic'       => $topic,
            'category'    => $category,
            'breadcrumbs' => [
                ['label' => 'Fórum', 'url' => to('plugins.forum')],
                ['label' => $category->name, 'url' => to('plugins.forum.category', ['category' => $category->slug])],
                ['label' => $topic->title, 'url' => to('plugins.forum.topic', ['slug' => $topic->slug])],
                ['label' => 'Editar mensagem', 'url' => ''],
            ],
        ])->title('Editar mensagem');
    }

    public function update_post(request $req, responder $res, forum_post $post)
    {
        $account = (string) auth()->memb___id;
        $topic = $post->topic ?? forum_topic::find($post->topic_id);

        $data = $req->check([
            'body' => 'required|string|min:1',
        ]);

        try {
            forum_service::update_post($account, $post, $data['body']);
        } catch (\Throwable $e) {
            return $res->error(forum_errors::user_message($e, 'moderation'))->back();
        }

        return $res->success('Mensagem atualizada.')->to('plugins.forum.topic', [
            'slug' => $topic->slug,
        ]);
    }

    public function edit_topic(responder $res, forum_topic $topic)
    {
        $account = (string) auth()->memb___id;
        $category = $topic->category ?? forum_category::find($topic->category_id);

        if (!$category || !forum_permission_service::can_edit_topic($topic, $account)) {
            return $res->error('Sem permissão para editar.')->to('plugins.forum');
        }

        $first = forum_post::query()
            ->where('topic_id', $topic->id)
            ->where('is_first', 1)
            ->first();

        return $this->view('forum.web.topic_edit', [
            'topic'       => $topic,
            'category'    => $category,
            'first'       => $first,
            'tags'        => forum_service::active_tags(),
            'breadcrumbs' => [
                ['label' => 'Fórum', 'url' => to('plugins.forum')],
                ['label' => $category->name, 'url' => to('plugins.forum.category', ['category' => $category->slug])],
                ['label' => $topic->title, 'url' => to('plugins.forum.topic', ['slug' => $topic->slug])],
                ['label' => 'Editar tópico', 'url' => ''],
            ],
        ])->title('Editar tópico');
    }

    public function update_topic(request $req, responder $res, forum_topic $topic)
    {
        $account = (string) auth()->memb___id;

        $data = $req->check([
            'title'  => 'required|string|min:3|max:150',
            'body'   => 'nullable|string',
            'tag_id' => 'nullable|string',
        ]);

        $body = isset($data['body']) ? forum_html::sanitize($data['body']) : null;
        if ($body !== null && trim(strip_tags($body)) === '') {
            $body = null;
        }

        try {
            forum_service::update_topic(
                $account,
                $topic,
                $data['title'],
                $body,
                $data['tag_id'] ?? null
            );
        } catch (\Throwable $e) {
            return $res->error(forum_errors::user_message($e, 'moderation'))->back();
        }

        $topic = forum_topic::find($topic->id) ?? $topic;

        return $res->success('Tópico atualizado.')->to('plugins.forum.topic', [
            'slug' => $topic->slug,
        ]);
    }

    public function ban(request $req, responder $res)
    {
        $moderator = (string) auth()->memb___id;

        $data = $req->check([
            'account'   => 'required|string|max:10',
            'duration'  => 'nullable|string|max:20',
            'days'      => 'nullable|integer|min:1|max:3650',
            'reason'    => 'required|string|max:500',
            'topic_id'  => 'nullable|string',
            'return_to' => 'nullable|string|max:20',
        ]);

        $duration = strtolower(trim((string) ($data['duration'] ?? '')));
        $days = match ($duration) {
            '1'         => 1,
            '3'         => 3,
            '7'         => 7,
            '30'        => 30,
            '90'        => 90,
            'permanent' => 3650,
            default     => (int) ($data['days'] ?? 7),
        };
        if ($days < 1) {
            $days = 7;
        }
        if ($days > 3650) {
            $days = 3650;
        }

        try {
            $until = new \DateTimeImmutable('+' . $days . ' days');
            forum_service::ban_member(
                $moderator,
                $data['account'],
                $until,
                $data['reason'] ?? null,
                $duration === 'permanent' ? null : $days
            );
        } catch (\Throwable $e) {
            return $res->error(forum_errors::user_message($e, 'moderation'))->back();
        }

        if (($data['return_to'] ?? '') === 'profile') {
            return $res->success('Membro banido do fórum.')->to('plugins.forum.member', [
                'account' => $data['account'],
            ]);
        }

        if (!empty($data['topic_id'])) {
            $topic = forum_topic::find($data['topic_id']);
            if ($topic) {
                return $res->success('Membro banido do fórum.')->to('plugins.forum.topic', [
                    'slug' => $topic->slug,
                ]);
            }
        }

        return $res->success('Membro banido do fórum.')->to('plugins.forum.member', [
            'account' => $data['account'],
        ]);
    }

    public function unban(request $req, responder $res)
    {
        $moderator = (string) auth()->memb___id;

        $data = $req->check([
            'account' => 'required|string|max:10',
            'reason'  => 'nullable|string|max:500',
        ]);

        try {
            forum_service::unban_member($moderator, $data['account'], $data['reason'] ?? null);
        } catch (\Throwable $e) {
            return $res->error(forum_errors::user_message($e, 'moderation'))->back();
        }

        return $res->success('Membro desbanido.')->to('plugins.forum.member', [
            'account' => $data['account'],
        ]);
    }

    private function assert_manage(responder $res, forum_topic $topic): bool
    {
        $account  = (string) auth()->memb___id;
        $category = $topic->category ?? forum_category::find($topic->category_id);

        if (!$category || !forum_permission_service::can_manage_topic($category, $account)) {
            $res->error('Sem permissão para gerenciar tópicos.')->back();

            return false;
        }

        return true;
    }
}
