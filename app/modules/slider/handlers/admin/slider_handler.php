<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\slider\handlers\admin;

use MUCRM\engine\support\config\config_write;
use MUCRM\engine\support\{request, responder, uploaded_file};
use MUCRM\http\handler;
use MUCRM\modules\slider\models\slider;

class slider_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    protected array $messages = [];

    public function __construct()
    {
        $this->messages = [
            'type.required'   => 'O tipo é obrigatório.',
            'type.in'         => 'O tipo deve ser slider ou modal.',
            'url.url'         => 'A URL deve ser válida.',
            'description.min' => 'A descrição deve ter pelo menos 10 caracteres.',
            'description.max' => 'A descrição deve ter no máximo 150 caracteres.',
            'active.boolean'  => 'O status deve ser sim ou não.',
        ];
    }

    /**
     * Exibe a listagem geral de sliders/modals.
     *
     * @return mixed
     */
    public function __invoke()
    {
        $sliders = slider::get();

        return $this->view("Slider.admin.index", [
            'sliders' => $sliders,
        ])->title('Sliders e Modals');
    }

    /**
     * Exibe o formulário de criação de um novo slider.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->view("Slider.admin.create");
    }

    /**
     * Valida, realiza o upload da imagem em webp e armazena um novo slider.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function store(request $req, responder $res)
    {
        $validate = $req->check([
            'type'        => 'required|in:slider,modal',
            'url'         => 'nullable|url',
            'description' => 'nullable|string|min:10|max:150',
            'active'      => 'required|boolean',
        ], $this->messages);

        if (uploaded_file::has('image')) {
            $image = uploaded_file::resolve('image');

            if (!$image->is_valid_mime()) {
                return $res->with_input('image', 'Tipo de arquivo inválido!')->back();
            }

            if (!$image->is_valid_size(2)) {
                return $res->with_input('image', 'Tamanho do arquivo inválido!')->back();
            }

            $configImages = config('system.images');

            $fileName = md5($image->get_client_original_name() . time()) . '.webp';
            $image->store_as_webp(
                'platform/sliders',
                $fileName,
                $configImages[$validate['type']]['width'] ?? 800,
                $configImages[$validate['type']]['height'] ?? 600,
                $configImages['quality'] ?? 80
            );

            slider::create([
                'type'        => $validate['type'],
                'image'       => $fileName,
                'url'         => $validate['url'],
                'description' => $validate['description'],
                'active'      => true,
            ]);

            return $res->success('Criado com sucesso!')->back();
        }

        return $res->with_input("image", 'Você precisa selecionar uma imagem!')->back();
    }

    /**
     * Exibe o formulário de edição de um slider existente.
     *
     * @param request $req
     * @param responder $res
     * @param slider $slider
     * @return mixed
     */
    public function edit(request $req, responder $res, slider $slider)
    {
        return $this->view("Slider.admin.edit", [
            'slider' => $slider,
        ]);
    }

    /**
     * Valida, atualiza os dados e a imagem (se substituída) do slider.
     *
     * @param request $req
     * @param responder $res
     * @param slider $slider
     * @return mixed
     */
    public function update(request $req, responder $res, slider $slider)
    {
        $validate = $req->check([
            'type'        => 'required|in:slider,modal',
            'url'         => 'nullable|url',
            'description' => 'nullable|string|min:10|max:150',
            'active'      => 'required|boolean',
        ], $this->messages);

        if (uploaded_file::has('image')) {
            $image = uploaded_file::resolve('image');

            if (!$image->is_valid_mime()) {
                return $res->with_input('image', 'Tipo de arquivo inválido!')->back();
            }

            if (!$image->is_valid_size(2)) {
                return $res->with_input('image', 'Tamanho do arquivo inválido!')->back();
            }

            uploaded_file::delete('platform/sliders/' . $slider->image);

            $configImages = config('system.images');

            $fileName = md5($image->get_client_original_name() . time()) . '.webp';
            $image->store_as_webp(
                'platform/sliders',
                $fileName,
                $configImages[$validate['type']]['width'] ?? 800,
                $configImages[$validate['type']]['height'] ?? 600,
                $configImages['quality'] ?? 80
            );

            $validate['image'] = $fileName;
        }

        $slider->update([
            'type'        => $validate['type'],
            'image'       => $validate['image'] ?? $slider->image,
            'url'         => $validate['url'],
            'description' => $validate['description'],
            'active'      => $validate['active'],
        ]);

        return $res->success('Atualizado com sucesso!')->back();
    }

    /**
     * Exclui um slider e sua imagem associada do sistema.
     *
     * @param request $req
     * @param responder $res
     * @param slider $slider
     * @return mixed
     */
    public function delete(request $req, responder $res, slider $slider)
    {
        if (!$slider) {
            return $res->error('Slider não encontrado!')->back();
        }

        uploaded_file::delete('platform/sliders/' . $slider->image);

        $slider->delete();

        return $res->success('Deletado com sucesso!')->back();
    }

    /**
     * Alterna o status (ativo/inativo) do slider.
     *
     * @param request $req
     * @param responder $res
     * @param slider $slider
     * @return mixed
     */
    public function toggle_active(request $req, responder $res, slider $slider)
    {
        $slider->update([
            'active' => !$slider->active,
        ]);

        return $res->success('Alterado com sucesso!')->back();
    }

    public function updateConfig(request $req, responder $res)
    {
        $validate = $req->check([
            'modal_width'   => 'required|integer',
            'modal_height'  => 'required|integer',
            'slider_width'  => 'required|integer',
            'slider_height' => 'required|integer',
            'image_quality' => 'required|integer',
        ]);

        if ($validate['image_quality'] < 10 || $validate['image_quality'] > 100) {
            return $res->with_input('image_quality', 'A qualidade da imagem do slider é inválida.')->back();
        }

        config_write::set_many([
            'system.images.slider.width'  => $validate['slider_width'],
            'system.images.slider.height' => $validate['slider_height'],
            'system.images.modal.width'   => $validate['modal_width'],
            'system.images.modal.height'  => $validate['modal_height'],
            'system.images.quality'       => $validate['image_quality'],
        ]);

        return $res->success('Configurações do slider atualizadas com sucesso!')->back();
    }
}
