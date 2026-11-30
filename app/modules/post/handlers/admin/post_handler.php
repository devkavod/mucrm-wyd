<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\post\handlers\admin;

use MUCRM\engine\foundation\f_controller;
use MUCRM\engine\support\{request, responder, str, uploaded_file};
use MUCRM\modules\post\models\{post, post_category};

class post_handler extends f_controller
{
    protected string $layout = "panels.admin._layouts.app";

    /**
     * Exibe a listagem de posts e categorias na mesma tela (abas).
     *
     * @return mixed
     */
    public function __invoke(request $req)
    {
        $tab = $req->input('tab', 'posts');

        if (!in_array($tab, ['posts', 'categories'], true)) {
            $tab = 'posts';
        }

        return $this->view("Post.admin.posts.index", [
            'tab'        => $tab,
            'posts'      => post::with_count('comments')->with('category')->order_by('created_at', 'desc')->paginate(10),
            'categories' => post_category::with_count('posts')->order_by('id', 'desc')->get(),
        ])->title("Notícias");
    }

    protected array $messages = [];

    public function __construct()
    {
        $this->messages = [
            'category_id.exists'      => 'A categoria selecionada não existe',
            'category_id.required'    => 'O campo categoria é obrigatório',
            'title.required'          => 'O campo título é obrigatório',
            'slug.required'           => 'O campo slug é obrigatório',
            'description.required'    => 'O campo descrição é obrigatório',
            'content.required'        => 'O campo conteúdo é obrigatório',
            'active.required'         => 'O campo ativo é obrigatório',
            'slug.unique'             => 'Este slug já existe',
            'title.max'               => 'O campo título deve ter no máximo 150 caracteres',
            'slug.max'                => 'O campo slug deve ter no máximo 150 caracteres',
            'description.max'         => 'O campo descrição deve ter no máximo 150 caracteres',
            'content.max'             => 'O campo conteúdo deve ter no máximo 10000 caracteres',
            'active_comment.required' => 'O campo ativar comentários é obrigatório',
        ];
    }

    /**
     * Exibe o formulário de criação de um novo post.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->view("Post.admin.posts.create", [
            'categories' => post_category::where('active', true)->get(),
        ])->title("Novo Post");
    }

    /**
     * Valida e armazena um novo post, incluindo o upload de imagem se aplicável.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function store(request $req, responder $res)
    {
        $validate = $req->check([
            'category_id'    => 'required|exists:mucrm_post_categories,id,active,true',
            'title'          => 'required|max:150',
            'description'    => 'nullable|min:4|max:150',
            'content'        => 'required|max:10000',
            'active'         => 'required|boolean',
            'active_comment' => 'required|boolean',
        ], $this->messages);

        $validate['slug'] = str::slugfy($validate['title']);

        if (uploaded_file::has('image')) {
            $file = uploaded_file::resolve('image');

            if (!$file->is_valid_mime(['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'])) {
                return $res->error('Selecione um formato correto (JPG,JPEG,PNG,GIF,WEBP)')->back();
            }

            if (!$file->is_valid_size(2)) {
                return $res->error('O arquivo excedeu o tamanho limite de 2MB')->back();
            }

            $extension = $file->get_mime_type_original() === 'image/gif' ? 'gif' : 'webp';

            $fileName = md5($file->get_client_original_name()) . '.' . $extension;
            ($extension == 'webp')
                ? $file->store_as_webp('platform/posts', $fileName, 1280, 720)
                : $file->store('platform/posts', $fileName);
            $validate['image'] = $fileName;
        }

        post::create($validate);

        return $res->success('Post criado com sucesso')->back();
    }

    /**
     * Exibe o formulário de edição de um post existente.
     *
     * @param post $post
     * @return mixed
     */
    public function edit(post $post)
    {
        return $this->view("Post.admin.posts.edit", [
            'post'       => $post,
            'categories' => post_category::where('active', true)->get(),
        ])->title("Editar Post");
    }

    /**
     * Valida e atualiza um post existente, gerenciando a imagem caso alterada.
     *
     * @param request $req
     * @param responder $res
     * @param post $post
     * @return mixed
     */
    public function update(request $req, responder $res, post $post)
    {
        $validate = $req->check([
            'category_id'    => 'required|exists:mucrm_post_categories,id,active,true',
            'title'          => "required|max:150|unique:mucrm_posts,title,{$post->id},id,category_id,{$post->category_id}",
            'description'    => 'nullable|min:4|max:150',
            'content'        => 'required|max:10000',
            'active'         => 'required|boolean',
            'active_comment' => 'required|boolean',
        ], $this->messages);

        $validate['slug'] = str::slugfy($validate['title']);

        if (uploaded_file::has('image')) {
            $file = uploaded_file::resolve('image');

            if (!$file->is_valid_mime(['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'])) {
                return $res->error('Selecione um formato correto (JPG,JPEG,PNG,GIF,WEBP)')->back();
            }

            if (!$file->is_valid_size(2)) {
                return $res->error('O arquivo excedeu o tamanho limite de 2MB')->back();
            }

            uploaded_file::delete("platform/posts/$post->image");

            $extension = $file->get_mime_type_original() === 'image/gif' ? 'gif' : 'webp';

            $fileName = md5($file->get_client_original_name()) . '.' . $extension;

            ($extension == 'webp')
                ? $file->store_as_webp('platform/posts', $fileName, 1280, 720)
                : $file->store('platform/posts', $fileName);

            $validate['image'] = $fileName;
        }
        $post->update($validate);

        return $res->success('Post atualizado com sucesso')->back();
    }

    /**
     * Exclui um post, seus comentários e sua imagem associada.
     *
     * @param request $req
     * @param responder $res
     * @param post $post
     * @return mixed
     */
    public function delete(request $req, responder $res, post $post)
    {
        uploaded_file::delete("platform/posts/$post->image");

        $post->comments()->delete();

        $post->delete();

        return $res->success('Post deletado com sucesso')->back();
    }

    /**
     * Alterna o status (ativo/inativo) do post.
     *
     * @param request $req
     * @param responder $res
     * @param post $post
     * @return mixed
     */
    public function toggle_active(request $req, responder $res, post $post)
    {
        $post->update([
            'active' => !$post->active,
        ]);

        return $res->success('Post atualizado com sucesso')->back();
    }

    /**
     * Exibe a listagem de comentários associados a um post específico.
     *
     * @param post $post
     * @return mixed
     */
    public function comments(post $post)
    {
        return $this->view("Post.admin.posts.comments", [
            'post'     => $post,
            'comments' => $post->comments()->paginate(10),
        ])->title("Comentários do Post");
    }

    /**
     * Exclui um comentário específico de um post.
     *
     * @param request $req
     * @param responder $res
     * @param post $post
     * @param post_comment $comment
     * @return mixed
     */
    public function deleteComment(request $req, responder $res, post $post, post_comment $comment)
    {
        if ($comment->post_id != $post->id) {
            return $res->error('Comentário não pertence ao post')->back();
        }

        $comment->delete();

        return $res->success('Comentário deletado com sucesso')->back();
    }
}
