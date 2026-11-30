<?php

namespace MUCRM\modules\forum\handlers\admin;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\forum\models\{forum_ban_log, forum_member, forum_role};
use MUCRM\modules\forum\support\{forum_member_service, forum_permission_service, forum_service};

class member_handler extends handler
{
    protected string $layout = 'panels.admin._layouts.app';

    public function index(request $req)
    {
        forum_service::ensure_seeded();

        $search = trim((string) ($req->input('search') ?? ''));
        $q = forum_member::query()->order_by('updated_at', 'DESC');

        if ($search !== '') {
            $q->where('account', 'like', '%' . $search . '%');
        }

        return $this->view('forum.admin.members.index', [
            'members' => $q->paginate(30),
            'search'  => $search,
            'roles'   => $this->role_map(),
        ])->title('Membros do fórum');
    }

    public function edit(forum_member $member)
    {
        forum_permission_service::ensure_seeded();

        return $this->view('forum.admin.members.form', [
            'member' => $member,
            'roles'  => $this->role_options(),
        ])->title('Editar membro');
    }

    public function update(request $req, responder $res, forum_member $member)
    {
        $data = $req->check([
            'role_id'      => 'required|string',
            'banned_until' => 'nullable|string',
            'ban_reason'   => 'nullable|string|max:255',
        ]);

        if (!forum_role::find($data['role_id'])) {
            return $res->error('Cargo inválido.')->back();
        }

        $member->role_id = $data['role_id'];

        $wasBanned = forum_member_service::is_banned($member);
        $bannedUntil = trim((string) ($data['banned_until'] ?? ''));
        $banReason   = trim((string) ($data['ban_reason'] ?? ''));
        $moderator   = $this->admin_actor();

        // Vazio = unban
        if ($bannedUntil === '' && $banReason === '') {
            $member->banned_until = null;
            $member->ban_reason   = null;
            if ($wasBanned) {
                $this->write_admin_log($member->account, $moderator, 'unban', 'Desbanido pelo painel admin.', null, null);
            }
        } elseif ($bannedUntil === '') {
            $member->banned_until = null;
            $member->ban_reason   = $banReason !== '' ? $banReason : null;
            if ($wasBanned) {
                $this->write_admin_log(
                    $member->account,
                    $moderator,
                    'unban',
                    $banReason !== '' ? $banReason : 'Desbanido pelo painel admin.',
                    null,
                    null
                );
            }
        } else {
            try {
                $dt = new \DateTimeImmutable($bannedUntil);
                $untilStr = $dt->format('Y-m-d H:i:s');
            } catch (\Throwable) {
                return $res->error('Data de banimento inválida.')->back();
            }
            $member->banned_until = $untilStr;
            $member->ban_reason = $banReason !== '' ? $banReason : 'Banido pelo painel admin.';
            $this->write_admin_log(
                $member->account,
                $moderator,
                'ban',
                (string) $member->ban_reason,
                null,
                $untilStr
            );
        }

        $member->save();

        return $res->success('Membro atualizado.')->to('admin.forum.members');
    }

    private function admin_actor(): string
    {
        try {
            if (function_exists('auth_check') && auth_check()) {
                $id = trim((string) (auth()->memb___id ?? ''));
                if ($id !== '') {
                    return $id;
                }
            }
        } catch (\Throwable) {
        }

        return 'ADMIN';
    }

    private function write_admin_log(
        string $target,
        string $moderator,
        string $action,
        string $reason,
        ?int $days,
        ?string $until
    ): void {
        try {
            forum_ban_log::create([
                'target_account'    => $target,
                'moderator_account' => $moderator,
                'action'            => $action,
                'reason'            => mb_substr($reason, 0, 500),
                'duration_days'     => $days,
                'banned_until'      => $until,
                'created_at'        => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable) {
        }
    }

    /**
     * @return array<string,string>
     */
    private function role_options(): array
    {
        $out = [];
        foreach (forum_role::query()->order_by('sort_order', 'ASC')->get() as $role) {
            $out[$role->id] = $role->name;
        }

        return $out;
    }

    /**
     * @return array<string,forum_role>
     */
    private function role_map(): array
    {
        $out = [];
        foreach (forum_role::query()->get() as $role) {
            $out[$role->id] = $role;
        }

        return $out;
    }
}
