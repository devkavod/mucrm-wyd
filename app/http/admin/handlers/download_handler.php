<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\admin\handlers;

use MUCRM\engine\support\{request, responder};

use MUCRM\http\admin\models\download;
use MUCRM\http\handler;

class download_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    /**
     * Exibe a lista de todos os downloads cadastrados.
     *
     * @return mixed
     */
    protected array $messages = [];

    public function __construct()
    {
        $this->messages = [
            'name.required'    => 'O nome é obrigatório.',
            'name.min'         => 'O nome deve ter pelo menos 10 caracteres.',
            'name.max'         => 'O nome deve ter no máximo 150 caracteres.',
            'name.unique'      => 'O nome já existe.',
            'description.min'  => 'A descrição deve ter pelo menos 10 caracteres.',
            'description.max'  => 'A descripción deve ter no máximo 150 caracteres.',
            'url.required'     => 'A URL é obrigatória.',
            'url.url'          => 'A URL deve ser válida.',
            'version.required' => 'A versão é obrigatória.',
            'size.required'    => 'O tamanho é obrigatório.',
            'size.integer'     => 'O tamanho deve ser um número inteiro.',
            'active.boolean'   => 'O status deve ser sim ou não.',
        ];
    }

    /**
     * Exibe a lista de todos os downloads cadastrados.
     *
     * @return mixed
     */
    public function __invoke()
    {
        $downloads = download::get();

        return $this->view("panels.admin.download.index", compact('downloads'))->title('Downloads');
    }

    /**
     * Exibe o formulário para criar um novo link de download.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->view("panels.admin.download.create")->title('Criar Download');
    }

    /**
     * Valida e armazena um novo download no banco de dados.
     *
     * @param request $req
     * @param responder $res
     * @return void
     */
    public function store(request $req, responder $res)
    {
        $validate = $req->check([
            'name'        => 'required|string|min:10|max:150|unique:mucrm_downloads,name',
            'description' => 'nullable|string|min:10|max:150',
            'url'         => 'required|url',
            'version'     => 'required|string',
            'size'        => 'required|integer',
            'active'      => 'boolean',
        ], $this->messages);

        $download = download::create($validate);

        $res->success('Download cadastrado com sucesso!')->back();
    }

    /**
     * Exibe o formulário de edição de um download específico.
     *
     * @param download $download
     * @return mixed
     */
    public function edit(download $download)
    {
        return $this->view("panels.admin.download.edit", compact('download'))->title('Editando: ' . $download->name);
    }

    /**
     * Atualiza os dados de um download existente.
     *
     * @param request $req
     * @param responder $res
     * @param download $download
     * @return void
     */
    public function update(request $req, responder $res, download $download)
    {
        $validate = $req->check([
            'name'        => 'required|string|min:10|max:150|unique:mucrm_downloads,name,' . $download->id,
            'description' => 'nullable|string|min:10|max:150',
            'url'         => 'required|url',
            'version'     => 'required|string',
            'size'        => 'required|integer',
            'active'      => 'boolean',
        ], $this->messages);

        $download->update($validate);

        $res->success('Download atualizado com sucesso!')->back();
    }

    /**
     * Exclui um download do banco de dados.
     *
     * @param request $req
     * @param responder $res
     * @param download $download
     * @return mixed
     */
    public function delete(request $req, responder $res, download $download)
    {
        if (!$download) {
            return $res->error('Download não encontrado!')->back();
        }

        $download->delete();

        $res->success('Download deletado com sucesso!')->back();
    }

    /**
     * Alterna o status de visibilidade/atividade do download.
     *
     * @param request $req
     * @param responder $res
     * @param download $download
     * @return void
     */
    public function toggle_active(request $req, responder $res, download $download)
    {
        $download->active = !$download->active;
        $download->save();

        $res->success('Download atualizado com sucesso!')->back();
    }
}
