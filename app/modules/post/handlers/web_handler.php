<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\post\handlers;

use MUCRM\engine\foundation\f_controller;
use MUCRM\engine\support\{rate_limiter, request, responder};
use MUCRM\modules\post\models\{post, post_category};

class web_handler extends f_controller
{
    protected string $layout = "_layouts.app";

    /**
     * Lista os posts ativos com suas categorias, limitados aos 5 mais recentes.
     *
     * @return mixed
     */
    public function index()
    {
        $posts = post::with('category')->where('active', true)
            ->limit(5)
            ->desc('created_at')->get();

        return $posts ?? [];
    }

    /**
     * Exibe o conteúdo de um post específico juntamente com seus comentários.
     *
     * @param post $post
     * @return mixed
     */
    public function show(post $post)
    {
        $comments = $post->comments()->paginate(10);

        return $this->view("Post.show", ["post" => $post, 'comments' => $comments]);
    }

    /**
     * @param request $req
     * @param responder $res
     */
    public function all(request $req, responder $res)
    {
        $query = post::query()->with('category')->where('active', true);
        $categories = post_category::query()->get();

        if ($req->has('search')) {
            $query->where('title', 'like', '%' . $req->input('search') . '%');
        }

        if ($req->has('category')) {
            $query->where_has('category', function ($q) use ($req) {
                $q->where('slug', $req->input('category'));
            });
        }

        $posts = $query->paginate(12);

        return $this->view("Post.all", ["posts" => $posts, "categories" => $categories]);
    }

    /**
     * Processa a adição de um novo comentário a um post, aplicando rate limit.
     *
     * @param request $req
     * @param responder $res
     * @param post $post
     * @return mixed
     */
    public function comment(request $req, responder $res, post $post)
    {
        if (!auth_check()) {
            return $res->error('Você precisa estar logado para comentar!')->back("posts.show", ['post' => $post->slug]);
        }

        $cooldownKey = 'comment_cooldown:' . auth()->memb___id;

        $rateLimiter = new rate_limiter();

        if ($rateLimiter->too_many_attempts($cooldownKey, 1)) {
            $segundos = $rateLimiter->available_in($cooldownKey);
            $tempoMsg = $segundos >= 60 ? floor($segundos / 60) . " " . 'minutos' : $segundos . " " . 'segundos';

            return $res->error('Aguarde ' . $tempoMsg . ' para comentar novamente.')->back("posts.show", ['post' => $post->slug]);
        }

        if (!$post->active) {
            return $res->error('Post desativado!')->back("posts.show", ['post' => $post->slug]);
        }

        if (!$post->active_comment) {
            return $res->error('Comentários desativados!')->back("posts.show", ['post' => $post->slug]);
        }

        $validated = $req->check([
            'comment' => 'required|string|min:4|max:1000',
        ], [
            "comment.required" => 'O comentário é obrigatório.',
            "comment.min" => 'O comentário deve ter pelo menos 4 caracteres.',
            "comment.max" => 'O comentário deve ter no máximo 1000 caracteres.',
        ]);

        $validated['memb___id'] = auth()->memb___id;
        $post->comments()->create($validated);

        $rateLimiter->hit($cooldownKey, 10);

        return $res->success('Comentário enviado com sucesso!')->back("posts.show", ['post' => $post->slug]);
    }
}
