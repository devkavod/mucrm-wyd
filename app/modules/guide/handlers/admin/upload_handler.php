<?php

namespace MUCRM\modules\guide\handlers\admin;

use MUCRM\engine\support\{request, responder, uploaded_file};
use MUCRM\http\handler;

/**
 * Upload de imagens do editor do Guia → public/platform/guide/
 */
class upload_handler extends handler
{
    public function __invoke(request $req, responder $res)
    {
        if (!uploaded_file::has('file') && !uploaded_file::has('image')) {
            return $res->json(['ok' => false, 'error' => 'Nenhum arquivo enviado.'], 422);
        }

        $field = uploaded_file::has('file') ? 'file' : 'image';
        $file  = uploaded_file::resolve($field);

        if (!$file) {
            return $res->json(['ok' => false, 'error' => 'Arquivo inválido.'], 422);
        }

        if (!$file->is_valid_mime(['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'])) {
            return $res->json(['ok' => false, 'error' => 'Formato inválido. Use JPG, PNG, GIF ou WEBP.'], 422);
        }

        if (!$file->is_valid_size(3)) {
            return $res->json(['ok' => false, 'error' => 'Arquivo maior que 3MB.'], 422);
        }

        $mime = $file->get_mime_type_original();
        $ext  = match ($mime) {
            'image/gif'  => 'gif',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            default      => 'webp',
        };
        $name = 'guide_' . bin2hex(random_bytes(8)) . '.' . $ext;

        try {
            $ok = false;
            if ($ext === 'gif' || $ext === 'png') {
                $ok = $file->store('platform/guide', $name);
            } else {
                $ok = $file->store_as_webp('platform/guide', $name, 1600, 1200, 85);
            }

            if (!$ok) {
                return $res->json(['ok' => false, 'error' => 'Falha ao gravar imagem.'], 500);
            }
        } catch (\Throwable $e) {
            return $res->json(['ok' => false, 'error' => 'Falha ao gravar imagem.'], 500);
        }

        $url = src('platform/guide/' . $name);

        return $res->json([
            'ok'   => true,
            'url'  => $url,
            'href' => $url,
        ]);
    }
}
