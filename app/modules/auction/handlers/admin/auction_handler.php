<?php

namespace MUCRM\modules\auction\handlers\admin;

use MUCRM\engine\support\{request, responder, uploaded_file};
use MUCRM\http\handler;
use MUCRM\modules\auction\models\auction;
use MUCRM\modules\auction\support\auction_settle_service;

class auction_handler extends handler
{
    protected string $layout = 'panels.admin._layouts.app';

    public function __invoke()
    {
        $auctions = auction::query()
            ->order_by('created_at', 'DESC')
            ->paginate(20);

        return $this->view('Auction.admin.index', compact('auctions'))
            ->title('Leilões');
    }

    public function create()
    {
        return $this->view('Auction.admin.create', $this->formData())
            ->title('Novo Leilão');
    }

    public function store(request $req, responder $res)
    {
        $data = $this->validateAuction($req);

        try {
            $endsAt = $this->normalize_datetime($data['ends_at']);
        } catch (\InvalidArgumentException $e) {
            return $res->error($e->getMessage())->back();
        }

        $fileName = null;

        if (uploaded_file::has('image')) {
            $image = uploaded_file::resolve('image');
            $fileName = md5($image->get_client_original_name() . time()) . '.webp';
            $image->store_as_webp('platform/auctions', $fileName, 640, 360, 85);
        }

        $row = auction::create([
            'name'        => $data['name'],
            'description' => $data['description'] ?? null,
            'image'       => $fileName,
            'coin'        => (int) $data['coin'],
            'min_bid'     => (int) $data['min_bid'],
            'ends_at'     => $endsAt,
            'status'      => $data['status'],
        ]);

        return $res->success('Leilão criado. Agora adicione os itens da premiação.')
            ->to('admin.auction.items', ['auction' => $row->id]);
    }

    public function edit(request $req, responder $res, auction $auction)
    {
        $auction->load(['items.proto', 'bids', 'bid_logs']);

        return $this->view('Auction.admin.edit', array_merge($this->formData(), [
            'auction' => $auction,
            'hasBids' => $auction->has_bids(),
        ]))->title('Editar Leilão');
    }

    public function update(request $req, responder $res, auction $auction)
    {
        $data = $this->validateAuction($req);
        $hasBids = $auction->has_bids();

        try {
            $endsAt = $this->normalize_datetime($data['ends_at']);
        } catch (\InvalidArgumentException $e) {
            return $res->error($e->getMessage())->back();
        }

        if ($hasBids) {
            if ((int) $data['coin'] !== (int) $auction->coin) {
                return $res->error('Não é possível alterar a moeda após lances.')->back();
            }

            if ((int) $data['min_bid'] < (int) $auction->min_bid) {
                return $res->error('Não é possível reduzir o lance mínimo após lances.')->back();
            }
        }

        if (uploaded_file::has('image')) {
            $image = uploaded_file::resolve('image');

            if (!empty($auction->image)) {
                uploaded_file::delete('platform/auctions/' . $auction->image);
            }

            $fileName = md5($image->get_client_original_name() . time()) . '.webp';
            $image->store_as_webp('platform/auctions', $fileName, 640, 360, 85);
            $auction->image = $fileName;
        }

        $auction->name = $data['name'];
        $auction->description = $data['description'] ?? null;
        $auction->coin = (int) $data['coin'];
        $auction->min_bid = (int) $data['min_bid'];
        $auction->ends_at = $endsAt;

        if (!in_array($auction->status, [auction::STATUS_FINISHED, auction::STATUS_CANCELLED], true)) {
            $auction->status = $data['status'];
        }

        $auction->save();

        return $res->success('Leilão atualizado.')->back();
    }

    public function delete(request $req, responder $res, auction $auction)
    {
        if ($auction->has_bids()) {
            return $res->error('Não é possível excluir um leilão que já possui lances. Cancele-o.')->back();
        }

        if (!empty($auction->image)) {
            uploaded_file::delete('platform/auctions/' . $auction->image);
        }

        $auction->items()->delete();
        $auction->delete();

        return $res->success('Leilão removido.')->to('admin.auction');
    }

    public function settle(request $req, responder $res, auction $auction)
    {
        try {
            $result = auction_settle_service::settle($auction);

            if ($result->winner_account) {
                return $res->success(
                    'Leilão finalizado. Vencedor: ' . $result->winner_account
                    . ' (lance ' . (int) $result->winning_bid . '). Prêmios enviados à Central.'
                )->back();
            }

            return $res->warning('Leilão finalizado sem vencedor (ninguém com saldo suficiente).')->back();
        } catch (\Exception $e) {
            return $res->error($e->getMessage())->back();
        }
    }

    public function cancel(request $req, responder $res, auction $auction)
    {
        try {
            auction_settle_service::cancel($auction);

            return $res->success('Leilão cancelado. Lances comprometidos liberados.')->back();
        } catch (\Exception $e) {
            return $res->error($e->getMessage())->back();
        }
    }

    protected function formData(): array
    {
        $coinIds = [];

        foreach (config('user.coins') ?? [] as $i => $coin) {
            $coinIds[(string) $i] = $coin['name'] ?? ('Moeda #' . $i);
        }

        return compact('coinIds');
    }

    protected function normalize_datetime(string $value): string
    {
        $value = str_replace('T', ' ', trim($value));

        if (preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/', $value)) {
            $value .= ':00';
        }

        $ts = strtotime($value);

        if ($ts === false) {
            throw new \InvalidArgumentException('Data de encerramento inválida.');
        }

        return date('Y-m-d H:i:s', $ts);
    }

    protected function validateAuction(request $req): array
    {
        return $req->check([
            'name'        => 'required|string|max:150',
            'description' => 'nullable|string|max:2000',
            'coin'        => 'required|integer|min:0',
            'min_bid'     => 'required|integer|min:1',
            'ends_at'     => 'required|string',
            'status'      => 'required|in:draft,active',
        ], [
            'name.required'    => 'Informe o nome do leilão.',
            'min_bid.min'      => 'O lance mínimo deve ser pelo menos 1.',
            'ends_at.required' => 'Informe a data de encerramento.',
            'status.in'        => 'Status inválido.',
        ]);
    }
}
