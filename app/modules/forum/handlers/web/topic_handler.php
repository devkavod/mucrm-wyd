<?php

namespace MUCRM\modules\forum\handlers\web;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\forum\models\{forum_category, forum_member, forum_post, forum_post_like, forum_topic};
use MUCRM\modules\forum\support\{forum_errors, forum_html, forum_member_service, forum_permission_service, forum_service};

class topic_handler extends handler
{
    protected string $layout = 'forum.layouts.portal';

    /**
     * Página pública do tópico: /forum/t/{slug}.
     *
     * Aceita também o uuid no lugar do slug (/forum/t/{uuid}, formato antigo) e
     * redireciona para a URL canônica com o nome do tópico.
     */
    public function show(request $req, responder $res, string $slug)
    {
        forum_service::ensure_seeded();

        $topic = forum_topic::query()->where('slug', $slug)->first();
        if (!$topic && self::is_uuid($slug)) {
            $topic = forum_topic::find($slug);
        }
        if (!$topic) {
            return $res->error('Tópico não encontrado.')->to('plugins.forum');
        }

        // Uuid, maiúsculas etc. → sempre a mesma URL canônica (/forum/t/{slug}).
        // 302 e não 301: o slug muda quando o título é editado, e um 301 ficaria
        // em cache no navegador apontando para o slug velho.
        if ($slug !== (string) $topic->slug) {
            redirect(self::topic_url($topic), 302);
        }

        $account  = auth_check() ? (string) auth()->memb___id : null;
        $category = $topic->category ?? forum_category::find($topic->category_id);

        if (!$category || !forum_permission_service::can_view($category, $account)) {
            return $res->error('Tópico não disponível.')->to('plugins.forum');
        }

        forum_service::bump_views($topic);
        $topic = forum_topic::find($topic->id) ?? $topic;

        // is_first DESC garante a mensagem de abertura no topo: created_at tem precisao
        // de segundos, e uma resposta no mesmo segundo empatava com ela (ordem aleatoria
        // no SQL Server). id e so o desempate estavel entre respostas do mesmo segundo.
        $posts = forum_post::query()
            ->where('topic_id', $topic->id)
            ->order_by('is_first', 'DESC')
            ->order_by('created_at', 'ASC')
            ->order_by('id', 'ASC')
            ->get();

        $accounts = [];
        foreach ($posts as $p) {
            $accounts[(string) $p->account] = true;
        }
        $accounts[(string) $topic->account] = true;

        $members = [];
        if ($accounts !== []) {
            foreach (forum_member::query()
                ->with('role')
                ->where_in('account', array_keys($accounts))
                ->get() as $m) {
                $members[(string) $m->account] = $m;
            }
        }

        $liked = [];
        if ($account) {
            $postIds = [];
            foreach ($posts as $p) {
                $postIds[] = $p->id;
            }
            if ($postIds !== []) {
                foreach (forum_post_like::query()
                    ->where('account', $account)
                    ->where_in('post_id', $postIds)
                    ->get() as $like) {
                    $liked[$like->post_id] = true;
                }
            }
        }

        $displayNames = forum_member_service::map_display_names(array_keys($accounts));
        $mainCharacters = forum_member_service::map_main_characters(array_keys($accounts));
        $myDisplay = $account
            ? forum_member_service::display_name($members[$account] ?? forum_member_service::ensure_member($account), $account)
            : '';

        $canManage = forum_permission_service::can_manage_topic($category, $account);
        $canDeletePost = forum_permission_service::can_delete_post($category, $account);
        $canBan = forum_permission_service::can_ban($account);
        $canEditTopic = $account ? forum_permission_service::can_edit_topic($topic, $account) : false;
        $canLock = $account ? forum_permission_service::can_lock_topic($topic, $account) : false;
        $canUnlock = $account ? forum_permission_service::can_unlock_topic($topic, $account) : false;

        $topicTag = null;
        if (!empty($topic->tag_id)) {
            $topicTag = forum_service::tags_map()[(string) $topic->tag_id] ?? null;
        }

        return $this->view('forum.web.topic', [
            'topic'          => $topic,
            'topic_tag'      => $topicTag,
            'category'       => $category,
            'posts'          => $posts,
            'members'        => $members,
            'liked'          => $liked,
            'display_names'  => $displayNames,
            'main_characters'=> $mainCharacters,
            'my_display'     => $myDisplay,
            'can_reply'      => forum_permission_service::can_reply($category, $account)
                && !(int) $topic->is_locked,
            'can_manage'     => $canManage,
            'can_delete_post'=> $canDeletePost,
            'can_ban'        => $canBan,
            'can_edit_topic' => $canEditTopic,
            'can_lock'       => $canLock,
            'can_unlock'     => $canUnlock,
            'can_moderate'   => $canManage || $canDeletePost || $canBan || $canLock || $canUnlock,
            'account'        => $account,
            'breadcrumbs'   => [
                ['label' => 'Fórum', 'url' => to('plugins.forum')],
                ['label' => $category->name, 'url' => to('plugins.forum.category', ['category' => $category->slug])],
                ['label' => $topic->title, 'url' => ''],
            ],
        ])->title($topic->title);
    }

    /**
     * Formato antigo /forum/t/{uuid}/{slug} → redireciona para /forum/t/{slug}.
     * Mantém funcionando links já compartilhados/indexados.
     */
    public function legacy(responder $res, string $topic, string $old_slug)
    {
        $found = self::is_uuid($topic) ? forum_topic::find($topic) : null;
        if (!$found) {
            return $res->error('Tópico não encontrado.')->to('plugins.forum');
        }

        redirect(self::topic_url($found), 302);
    }

    /** URL pública canônica do tópico. */
    public static function topic_url(forum_topic $topic): string
    {
        return (string) to('plugins.forum.topic', ['slug' => $topic->slug]);
    }

    /**
     * Valida o formato antes de buscar por id: o id é UNIQUEIDENTIFIER no SQL Server,
     * e um texto qualquer na consulta gera erro de conversão (HTTP 500).
     */
    private static function is_uuid(string $value): bool
    {
        return preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $value) === 1;
    }

    public function create(responder $res, forum_category $category)
    {
        forum_service::ensure_seeded();

        $account = (string) auth()->memb___id;

        if (!forum_permission_service::can_create_topic($category, $account)) {
            return $res->error('Sem permissão para criar tópico nesta categoria.')->to('plugins.forum.category', [
                'category' => $category->slug,
            ]);
        }

        $member = forum_member_service::ensure_member($account);

        return $this->view('forum.web.topic_create', [
            'category'    => $category,
            'tags'        => forum_service::active_tags(),
            'my_display'  => forum_member_service::display_name($member, $account),
            'breadcrumbs' => [
                ['label' => 'Fórum', 'url' => to('plugins.forum')],
                ['label' => $category->name, 'url' => to('plugins.forum.category', ['category' => $category->slug])],
                ['label' => 'Novo tópico', 'url' => ''],
            ],
        ])->title('Novo tópico — ' . $category->name);
    }

    public function store(request $req, responder $res, forum_category $category)
    {
        forum_service::ensure_seeded();

        $account = (string) auth()->memb___id;

        if (!forum_permission_service::can_create_topic($category, $account)) {
            return $res->error('Sem permissão para criar tópico nesta categoria.')->back();
        }

        $data = $req->check([
            'title'  => 'required|string|min:3|max:150',
            'body'   => 'required|string|min:1',
            'tag_id' => 'nullable|string',
        ]);

        $body = forum_html::sanitize($data['body'] ?? '');
        if (trim(strip_tags($body)) === '') {
            return $res->error('O conteúdo do tópico é obrigatório.')->back();
        }

        try {
            $topic = forum_service::create_topic(
                $account,
                $category,
                $data['title'],
                $body,
                $data['tag_id'] ?? null
            );
        } catch (\Throwable $e) {
            return $res->error(forum_errors::user_message($e, 'create_topic'))->back();
        }

        return $res->success('Tópico criado.')->to('plugins.forum.topic', [
            'slug' => $topic->slug,
        ]);
    }
}
