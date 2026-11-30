<?php

namespace MUCRM\modules\raffle\handlers\admin;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\raffle\models\{raffle, raffle_participant, raffle_winner};
use MUCRM\modules\raffle\support\{raffle_execute_service, raffle_online_service};
use MUCRM\modules\shop\models\shop_item;

class raffle_handler extends handler
{
    protected string $layout = 'panels.admin._layouts.app';

    protected array $messages = [
        'name.required'           => 'Informe o nome do sorteio.',
        'winners_count.required'  => 'Informe a quantidade de ganhadores.',
        'winners_count.min'       => 'Deve haver ao menos 1 ganhador.',
        'prize_type.required'     => 'Informe o tipo de premiação.',
        'prize_type.in'           => 'Tipo de premiação inválido.',
        'prize_amount.required'   => 'Informe o valor da premiação.',
        'prize_amount.min'        => 'O valor da premiação deve ser maior que zero.',
        'scheduled_at.required'   => 'Informe a data do sorteio para o site.',
    ];

    public function __invoke()
    {
        $raffles = raffle::query()
            ->with(['proto'])
            ->order_by('created_at', 'DESC')
            ->paginate(20);

        return $this->view('Raffle.admin.index', [
            'raffles'     => $raffles,
            'onlineCount' => raffle_online_service::online_count(),
        ])->title('Sorteios');
    }

    public function create()
    {
        return $this->view('Raffle.admin.create', $this->formOptions())->title('Novo Sorteio');
    }

    public function store(request $req, responder $res)
    {
        $data = $this->validatePayload($req, $res);
        $raffle = raffle::create($data);

        return $res->success('Sorteio configurado. Agora é só Sortear ou Bonificar todos.')
            ->to('admin.raffles.show', ['raffle' => $raffle->id]);
    }

    public function show(raffle $raffle)
    {
        $raffle->load('proto');

        $winners = raffle_winner::query()
            ->where('raffle_id', $raffle->id)
            ->order_by('created_at', 'ASC')
            ->get();

        $participants = [];
        if ($raffle->is_completed()) {
            $participants = raffle_participant::query()
                ->where('raffle_id', $raffle->id)
                ->order_by('account', 'ASC')
                ->get();
        }

        return $this->view('Raffle.admin.show', array_merge($this->formOptions(), [
            'raffle'       => $raffle,
            'winners'      => $winners,
            'participants' => $participants,
            'onlineCount'  => raffle_online_service::online_count(),
        ]))->title('Sorteio: ' . $raffle->name);
    }

    public function edit(raffle $raffle, responder $res)
    {
        if (!$raffle->is_pending()) {
            return $res->error('Sorteios concluídos não podem ser editados.')
                ->to('admin.raffles.show', ['raffle' => $raffle->id]);
        }

        return $this->view('Raffle.admin.edit', array_merge($this->formOptions(), [
            'raffle' => $raffle,
        ]))->title('Editar Sorteio');
    }

    public function update(request $req, responder $res, raffle $raffle)
    {
        if (!$raffle->is_pending()) {
            return $res->error('Sorteios concluídos não podem ser alterados.')
                ->to('admin.raffles.show', ['raffle' => $raffle->id]);
        }

        $data = $this->validatePayload($req, $res);
        $raffle->update($data);

        return $res->success('Sorteio atualizado.')->to('admin.raffles.show', ['raffle' => $raffle->id]);
    }

    public function delete(responder $res, raffle $raffle)
    {
        if (!$raffle->is_pending()) {
            return $res->error('Não é possível remover um sorteio já executado.')->back();
        }

        $raffle->delete();

        return $res->success('Sorteio removido.')->to('admin.raffles');
    }

    public function execute(request $req, responder $res, raffle $raffle)
    {
        if (!$raffle->is_pending()) {
            return $res->error('Este sorteio já foi executado.')
                ->to('admin.raffles.show', ['raffle' => $raffle->id]);
        }

        $mode = (string) ($req->mode ?? raffle_execute_service::MODE_DRAW);
        if (!in_array($mode, [raffle_execute_service::MODE_DRAW, raffle_execute_service::MODE_ALL], true)) {
            return $res->error('Modo de execução inválido.')
                ->to('admin.raffles.show', ['raffle' => $raffle->id]);
        }

        try {
            $result = raffle_execute_service::run(
                $raffle,
                (string) (config('app.admin.username') ?: 'admin'),
                $mode
            );

            $delivered = 0;
            $failed = 0;
            foreach ($result['winners'] as $w) {
                if ($w->delivery_status === raffle_winner::DELIVERY_DELIVERED) {
                    $delivered++;
                } else {
                    $failed++;
                }
            }

            $label = $mode === raffle_execute_service::MODE_ALL
                ? 'Bonificação de todos os online'
                : 'Sorteio';

            $msg = "{$label} concluído · {$result['online']} online · {$delivered} entregue(s).";
            if ($failed > 0) {
                $msg .= " Falhas: {$failed}.";
            }

            return $res->success($msg)->to('admin.raffles.show', ['raffle' => $raffle->id]);
        } catch (\Throwable $e) {
            return $res->error($e->getMessage())->to('admin.raffles.show', ['raffle' => $raffle->id]);
        }
    }

    protected function formOptions(): array
    {
        $coins = [];
        foreach (config('user.coins', []) as $id => $coin) {
            $coins[(string) $id] = ($coin['name'] ?? ('Coin #' . $id));
        }

        $vipTypes = [];
        foreach (config('app.vip.types', []) as $id => $label) {
            if ((int) $id === 0) {
                continue;
            }
            $vipTypes[(string) $id] = $label;
        }

        $shopItems = [];
        foreach (shop_item::order_by('section', 'ASC')->order_by('name', 'ASC')->get() as $item) {
            $shopItems[] = [
                'id'    => (int) $item->id,
                'label' => sprintf(
                    '[%s] %s (S%s / I%s)',
                    config('webshop.categories_items.' . $item->section, $item->section),
                    $item->name,
                    $item->section,
                    $item->id_item
                ),
                'image' => item_image($item->image),
            ];
        }

        return [
            'coinOptions' => $coins,
            'vipOptions'  => $vipTypes,
            'shopItems'   => $shopItems,
        ];
    }

    protected function validatePayload(request $req, responder $res): array
    {
        $data = $req->check([
            'name'             => 'required|string|max:120',
            'description'      => 'nullable|string|max:1000',
            'winners_count'    => 'required|integer|min:1|max:500',
            'prize_type'       => 'required|in:coin,vip,item',
            'coin_id'          => 'nullable|integer',
            'prize_amount'     => 'required|integer|min:1|max:99',
            'vip_type'         => 'nullable|integer',
            'scheduled_at'     => 'required|string|max:30',
            'item_proto_id'    => 'nullable|integer',
            'item_level'       => 'nullable|integer|min:0|max:15',
            'item_luck'        => 'nullable|integer|in:0,1',
            'item_skill'       => 'nullable|integer|in:0,1',
            'item_aditional'   => 'nullable|integer|min:0',
            'item_excellent'   => 'nullable|integer|in:0,3,5,6',
            'item_380_active'  => 'nullable|integer|in:0,1',
            'item_harmony_opt' => 'nullable|integer|min:0',
            'item_ancient_opt' => 'nullable|integer|in:0,1,2',
            'socket_1'         => 'nullable|integer|min:0|max:255',
            'socket_2'         => 'nullable|integer|min:0|max:255',
            'socket_3'         => 'nullable|integer|min:0|max:255',
            'socket_4'         => 'nullable|integer|min:0|max:255',
            'socket_5'         => 'nullable|integer|min:0|max:255',
        ], $this->messages);

        $prizeType = (string) $data['prize_type'];
        $coinId = isset($data['coin_id']) && $data['coin_id'] !== '' ? (int) $data['coin_id'] : null;
        $vipType = isset($data['vip_type']) && $data['vip_type'] !== '' ? (int) $data['vip_type'] : null;
        $itemProtoId = isset($data['item_proto_id']) && $data['item_proto_id'] !== '' ? (int) $data['item_proto_id'] : null;
        $amount = (int) $data['prize_amount'];
        $winners = (int) $data['winners_count'];

        $itemFields = [
            'item_proto_id'    => null,
            'item_level'       => 0,
            'item_luck'        => 0,
            'item_skill'       => 0,
            'item_aditional'   => 0,
            'item_excellent'   => 0,
            'item_380_active'  => 0,
            'item_harmony_opt' => 0,
            'item_ancient_opt' => 0,
            'socket_1'         => 255,
            'socket_2'         => 255,
            'socket_3'         => 255,
            'socket_4'         => 255,
            'socket_5'         => 255,
        ];

        if ($prizeType === raffle::PRIZE_COIN) {
            $coins = config('user.coins', []);
            if ($coinId === null || !array_key_exists($coinId, $coins)) {
                $res->error('Selecione uma moeda válida.')->back();
            }
            $vipType = null;
            $itemProtoId = null;
        } elseif ($prizeType === raffle::PRIZE_VIP) {
            $types = config('app.vip.types', []);
            if (!$vipType || !array_key_exists($vipType, $types) || $vipType === 0) {
                $res->error('Selecione um plano VIP válido.')->back();
            }
            $coinId = null;
            $itemProtoId = null;
        } else {
            if (!$itemProtoId || !shop_item::query()->where('id', $itemProtoId)->exists()) {
                $res->error('Selecione um item válido do shopping.')->back();
            }
            $coinId = null;
            $vipType = null;
            $itemFields = [
                'item_proto_id'    => $itemProtoId,
                'item_level'       => (int) ($data['item_level'] ?? 0),
                'item_luck'        => (int) ($data['item_luck'] ?? 0),
                'item_skill'       => (int) ($data['item_skill'] ?? 0),
                'item_aditional'   => (int) ($data['item_aditional'] ?? 0),
                'item_excellent'   => (int) ($data['item_excellent'] ?? 0),
                'item_380_active'  => (int) ($data['item_380_active'] ?? 0),
                'item_harmony_opt' => (int) ($data['item_harmony_opt'] ?? 0),
                'item_ancient_opt' => (int) ($data['item_ancient_opt'] ?? 0),
                'socket_1'         => (int) ($data['socket_1'] ?? 255),
                'socket_2'         => (int) ($data['socket_2'] ?? 255),
                'socket_3'         => (int) ($data['socket_3'] ?? 255),
                'socket_4'         => (int) ($data['socket_4'] ?? 255),
                'socket_5'         => (int) ($data['socket_5'] ?? 255),
            ];
        }

        $scheduled = trim((string) ($data['scheduled_at'] ?? ''));
        $ts = strtotime(str_replace('T', ' ', $scheduled));
        if ($ts === false) {
            $res->error('Data do sorteio inválida.')->back();
        }

        return array_merge([
            'name'          => trim((string) $data['name']),
            'description'   => trim((string) ($data['description'] ?? '')) ?: null,
            'winners_count' => $winners,
            'prize_type'    => $prizeType,
            'coin_id'       => $coinId,
            'prize_amount'  => $amount,
            'vip_type'      => $vipType,
            'min_online'    => 1,
            'scheduled_at'  => date('Y-m-d H:i:s', $ts),
            'status'        => raffle::STATUS_PENDING,
        ], $itemFields);
    }
}
