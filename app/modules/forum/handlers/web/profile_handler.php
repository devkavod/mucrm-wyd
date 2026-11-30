<?php

namespace MUCRM\modules\forum\handlers\web;

use MUCRM\engine\support\{request, responder, uploaded_file};
use MUCRM\http\handler;
use MUCRM\modules\forum\support\{forum_errors, forum_html, forum_member_service, forum_service};

class profile_handler extends handler
{
    protected string $layout = 'forum.layouts.portal';

    public function edit()
    {
        forum_service::ensure_seeded();

        $account = (string) auth()->memb___id;
        $member  = forum_member_service::ensure_member($account);
        // força relação role (badge sob o perfil)
        $member->role;

        return $this->view('forum.web.profile', [
            'member'      => $member,
            'characters'  => forum_member_service::characters_for_account($account),
            'memb_name'   => forum_member_service::memb_name_for($account),
            'display'     => forum_member_service::display_name($member, $account),
            'breadcrumbs' => [
                ['label' => 'Fórum', 'url' => to('plugins.forum')],
                ['label' => 'Perfil', 'url' => ''],
            ],
        ])->title('Perfil do fórum');
    }

    public function update(request $req, responder $res)
    {
        forum_service::ensure_seeded();

        $account = (string) auth()->memb___id;
        $member  = forum_member_service::ensure_member($account);

        $data = $req->check([
            'nickname'        => 'nullable|string|max:40',
            'bio'             => 'nullable|string|max:300',
            'main_character'  => 'nullable|string|max:10',
            'signature'       => 'nullable|string',
        ]);

        $nickname = forum_member_service::normalize_nickname((string) ($data['nickname'] ?? ''));
        if ($nickname !== '' && !preg_match('/^[\p{L}\p{N} _.\-]{2,40}$/u', $nickname)) {
            return $res->error('Nick inválido. Use 2–40 caracteres (letras, números, espaço, _ . -).')->back();
        }
        if ($nickname !== '' && forum_member_service::nickname_in_use($nickname, $account)) {
            return $res->error('O nick "' . $nickname . '" já está em uso por outro membro. Escolha outro.')->back();
        }

        $bio = trim((string) ($data['bio'] ?? ''));
        $bio = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $bio) ?? '';
        if (mb_strlen($bio) > 300) {
            $bio = mb_substr($bio, 0, 300);
        }

        $mainChar = trim((string) ($data['main_character'] ?? ''));
        if ($mainChar !== '') {
            $owned = false;
            foreach (forum_member_service::characters_for_account($account) as $ch) {
                if (strcasecmp((string) $ch->Name, $mainChar) === 0) {
                    $owned = true;
                    $mainChar = (string) $ch->Name;
                    break;
                }
            }
            if (!$owned) {
                return $res->error('Personagem inválido para esta conta.')->back();
            }
        }

        $member->nickname = $nickname !== '' ? $nickname : null;
        $member->bio = $bio !== '' ? $bio : null;
        $member->main_character = $mainChar !== '' ? $mainChar : null;
        $member->signature_html = forum_html::sanitize_signature($data['signature'] ?? '');

        if (uploaded_file::has('avatar')) {
            $file = uploaded_file::resolve('avatar');
            if (!$file) {
                return $res->error('Avatar inválido.')->back();
            }
            if (!$file->is_valid_mime(['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'])) {
                return $res->error('Formato de avatar inválido.')->back();
            }
            if (!$file->is_valid_size(2)) {
                return $res->error('Avatar maior que 2MB.')->back();
            }

            $name = 'avatar_' . preg_replace('/[^a-zA-Z0-9_-]/', '', $account) . '_' . bin2hex(random_bytes(4)) . '.webp';

            try {
                $ok = $file->store_as_webp('platform/forum', $name, 400, 400, 85);
                if (!$ok) {
                    return $res->error('Falha ao salvar avatar.')->back();
                }
            } catch (\Throwable) {
                return $res->error('Falha ao salvar avatar.')->back();
            }

            // O avatar antigo só é apagado DEPOIS do save dar certo (senão o perfil
            // ficaria apontando para um arquivo que não existe mais)
            $oldAvatar = $member->avatar_path ?: null;
            $member->avatar_path = 'platform/forum/' . $name;
        }

        try {
            $member->save();
        } catch (\Throwable $e) {
            // Dois membros salvaram o mesmo nick no mesmo instante: o índice único barrou este
            if (forum_errors::is_unique_violation($e)) {
                return $res->error('O nick "' . $nickname . '" acabou de ser escolhido por outro membro. Escolha outro.')->back();
            }

            return $res->error(forum_errors::user_message($e, 'profile'))->back();
        }

        if (!empty($oldAvatar)) {
            try {
                uploaded_file::delete($oldAvatar);
            } catch (\Throwable) {
            }
        }

        return $res->success('Perfil do fórum atualizado.')->to('user.forum.profile');
    }
}
