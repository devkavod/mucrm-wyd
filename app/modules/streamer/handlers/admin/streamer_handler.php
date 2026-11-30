<?php

namespace MUCRM\modules\streamer\handlers\admin;

use MUCRM\engine\support\{request, responder, uploaded_file};
use MUCRM\http\handler;
use MUCRM\modules\account\models\user;
use MUCRM\modules\donate\models\donation;
use MUCRM\modules\streamer\models\{streamer, streamer_withdrawal};
use MUCRM\modules\streamer\support\streamer_service;

class streamer_handler extends handler
{
    protected string $layout = 'panels.admin._layouts.app';

    public function __invoke(request $req)
    {
        $search = trim((string) ($req->search ?? ''));

        $query = streamer::query()->order_by('created_at', 'DESC');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('account', 'like', "%{$search}%")
                    ->or_where('token', 'like', "%{$search}%");
            });
        }

        $streamers = $query->paginate(20);

        $accounts = [];
        $stats = [];
        foreach ($streamers as $row) {
            $accounts[$row->account] = user::query()->where('memb___id', $row->account)->first();

            $approved = donation::query()
                ->where('streamer_id', $row->id)
                ->where('status', 'approved')
                ->get();

            $stats[$row->id] = [
                'count' => $approved->count(),
                'total' => (float) $approved->sum('price'),
            ];
        }

        return $this->view('Streamer.admin.index', [
            'streamers' => $streamers,
            'accounts'  => $accounts,
            'stats'     => $stats,
            'search'    => $search,
        ])->title('Streamers');
    }

    public function create()
    {
        return $this->view('Streamer.admin.create', [
            'generatedToken' => streamer_service::generate_token(),
        ])->title('Novo Streamer');
    }

    public function store(request $req, responder $res)
    {
        $data = $req->check([
            'account'             => 'required|string|max:10',
            'streamer_percentage' => 'required|numeric',
            'token'               => 'nullable|string|max:32',
            'streamer_active'     => 'required|boolean',
        ], [
            'account.required'             => 'Informe a conta.',
            'streamer_percentage.required' => 'Informe o percentual.',
            'streamer_percentage.numeric'  => 'Percentual inválido.',
        ]);

        $account = user::query()->where('memb___id', $data['account'])->first();
        if (!$account) {
            return $res->error('Conta não encontrada.')->back();
        }

        $percentage = round((float) $data['streamer_percentage'], 2);
        if ($percentage < 0 || $percentage > 100) {
            return $res->error('O percentual deve estar entre 0 e 100.')->back();
        }

        $token = trim((string) ($data['token'] ?? ''));
        if ($token === '') {
            $token = streamer_service::generate_token();
        }

        $token = strtoupper($token);
        if (!streamer_service::token_available($token)) {
            return $res->error('Este token já está em uso.')->back();
        }

        if (streamer::query()->where('account', $account->memb___id)->exists()) {
            return $res->error('Esta conta já possui perfil de streamer.')->back();
        }

        $account->streamer_active = (int) (bool) $data['streamer_active'];
        $account->streamer_percentage = $percentage;
        $account->save();

        streamer::create([
            'account' => $account->memb___id,
            'token'   => $token,
            'balance' => 0,
        ]);

        return $res->success('Streamer cadastrado com sucesso.')->to('admin.streamers');
    }

    public function edit(streamer $streamer)
    {
        $account = user::query()->where('memb___id', $streamer->account)->first();

        $donations = donation::query()
            ->where('streamer_id', $streamer->id)
            ->where('status', 'approved')
            ->order_by('created_at', 'DESC')
            ->paginate(15);

        $approvedAll = donation::query()
            ->where('streamer_id', $streamer->id)
            ->where('status', 'approved')
            ->get();

        $withdrawals = streamer_withdrawal::query()
            ->where('streamer_id', $streamer->id)
            ->order_by('created_at', 'DESC')
            ->limit(30)
            ->get();

        return $this->view('Streamer.admin.edit', [
            'streamer'       => $streamer,
            'account'        => $account,
            'donations'      => $donations,
            'donationsCount' => $approvedAll->count(),
            'donationsTotal' => (float) $approvedAll->sum('price'),
            'withdrawals'    => $withdrawals,
        ])->title('Editar Streamer');
    }

    public function update(request $req, responder $res, streamer $streamer)
    {
        $data = $req->check([
            'streamer_percentage' => 'required|numeric',
            'token'               => 'required|string|max:32',
            'streamer_active'     => 'required|boolean',
        ], [
            'streamer_percentage.required' => 'Informe o percentual.',
            'token.required'               => 'Informe o token.',
        ]);

        $percentage = round((float) $data['streamer_percentage'], 2);
        if ($percentage < 0 || $percentage > 100) {
            return $res->error('O percentual deve estar entre 0 e 100.')->back();
        }

        $token = strtoupper(trim((string) $data['token']));
        if ($token === '') {
            return $res->error('Token inválido.')->back();
        }

        if (!streamer_service::token_available($token, $streamer->id)) {
            return $res->error('Este token já está em uso por outro streamer.')->back();
        }

        $account = user::query()->where('memb___id', $streamer->account)->first();
        if (!$account) {
            return $res->error('Conta vinculada não encontrada.')->back();
        }

        $account->streamer_active = (int) (bool) $data['streamer_active'];
        $account->streamer_percentage = $percentage;
        $account->save();

        $streamer->token = $token;
        $streamer->save();

        return $res->success('Streamer atualizado com sucesso.')->to('admin.streamers');
    }

    public function regenerate_token(responder $res, streamer $streamer)
    {
        $streamer->token = streamer_service::generate_token();
        $streamer->save();

        return $res->success('Novo token gerado com sucesso.')->back();
    }

    public function toggle(responder $res, streamer $streamer)
    {
        $account = user::query()->where('memb___id', $streamer->account)->first();
        if (!$account) {
            return $res->error('Conta vinculada não encontrada.')->back();
        }

        $account->streamer_active = $account->streamer_active ? 0 : 1;
        $account->save();

        return $res->success('Acesso do streamer atualizado.')->back();
    }

    public function store_withdrawal(request $req, responder $res, streamer $streamer)
    {
        $data = $req->check([
            'amount' => 'required|numeric',
            'note'   => 'nullable|string|max:255',
        ], [
            'amount.required' => 'Informe o valor do saque.',
            'amount.numeric'  => 'Valor inválido.',
        ]);

        $amount = round((float) $data['amount'], 2);
        if ($amount <= 0) {
            return $res->error('O valor do saque deve ser maior que zero.')->back();
        }

        if (!uploaded_file::has('receipt')) {
            return $res->error('Anexe o comprovante do saque.')->back();
        }

        $receipt = $this->store_withdrawal_receipt($res);
        if ($receipt === false) {
            return;
        }

        try {
            \DB::transaction(function () use ($streamer, $amount, $data, $receipt) {
                $locked = streamer::query()
                    ->where('id', $streamer->id)
                    ->lock_for_update()
                    ->first();

                if (!$locked) {
                    throw new \RuntimeException('Streamer não encontrado.');
                }

                $balanceBefore = round((float) $locked->balance, 2);
                if ($amount > $balanceBefore) {
                    throw new \RuntimeException('Saldo insuficiente para este saque.');
                }

                $balanceAfter = round($balanceBefore - $amount, 2);

                streamer_withdrawal::create([
                    'streamer_id'    => $locked->id,
                    'account'        => $locked->account,
                    'amount'         => $amount,
                    'balance_before' => $balanceBefore,
                    'balance_after'  => $balanceAfter,
                    'receipt'        => $receipt,
                    'note'           => trim((string) ($data['note'] ?? '')) ?: null,
                    'status'         => 'sent',
                ]);

                $locked->balance = $balanceAfter;
                $locked->save();
            });
        } catch (\Throwable $e) {
            if ($receipt) {
                uploaded_file::delete('platform/streamer/' . $receipt);
            }

            return $res->error($e->getMessage())->back();
        }

        return $res->success('Saque registrado e saldo debitado.')->back();
    }

    /**
     * @return string|false
     */
    private function store_withdrawal_receipt(responder $res): string|false
    {
        try {
            $file = uploaded_file::resolve('receipt');

            if (!$file) {
                $res->error('Comprovante inválido.')->back();

                return false;
            }

            $ext = strtolower((string) $file->get_client_original_extension());

            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], true)) {
                $res->error('Comprovante deve ser imagem (JPG/PNG/WEBP) ou PDF.')->back();

                return false;
            }

            $fileName = md5($file->get_client_original_name() . microtime(true)) . '.' . $ext;

            if ($ext === 'pdf') {
                $file->store('platform/streamer', $fileName, ['pdf'], ['application/pdf']);
            } else {
                $file->store('platform/streamer', $fileName, ['jpg', 'jpeg', 'png', 'webp']);
            }

            return $fileName;
        } catch (\Throwable $e) {
            $res->error('Falha ao enviar comprovante: ' . $e->getMessage())->back();

            return false;
        }
    }
}
