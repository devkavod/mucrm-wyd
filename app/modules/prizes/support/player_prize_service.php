<?php

namespace MUCRM\modules\prizes\support;

use MUCRM\modules\prizes\models\player_prize;
use MUCRM\modules\shop\models\shop_item;
use MUCRM\shared\services\vault\item_hex_service;
use MUCRM\shared\services\vault\vault_service;

class player_prize_service
{
    /**
     * Insere um prêmio pendente (1 item = 1 linha).
     */
    public static function grant_item(string $account, array $attrs): player_prize
    {
        return player_prize::create([
            'account'          => $account,
            'item_proto_id'    => (int) ($attrs['item_proto_id'] ?? 0),
            'item_level'       => (int) ($attrs['item_level'] ?? 0),
            'item_luck'        => (int) ($attrs['item_luck'] ?? 0),
            'item_skill'       => (int) ($attrs['item_skill'] ?? 0),
            'item_aditional'   => (int) ($attrs['item_aditional'] ?? 0),
            'item_excellent'   => (int) ($attrs['item_excellent'] ?? 0),
            'item_380_active'  => (int) ($attrs['item_380_active'] ?? 0),
            'item_harmony_opt' => (int) ($attrs['item_harmony_opt'] ?? 0),
            'item_ancient_opt' => (int) ($attrs['item_ancient_opt'] ?? 0),
            'socket_1'         => (int) ($attrs['socket_1'] ?? 255),
            'socket_2'         => (int) ($attrs['socket_2'] ?? 255),
            'socket_3'         => (int) ($attrs['socket_3'] ?? 255),
            'socket_4'         => (int) ($attrs['socket_4'] ?? 255),
            'socket_5'         => (int) ($attrs['socket_5'] ?? 255),
            'status'           => player_prize::STATUS_PENDING,
            'received_at'      => date('Y-m-d H:i:s'),
            'claimed_at'       => null,
        ]);
    }

    /**
     * Resgata um prêmio pendente para o baú. Idempotente sob lock.
     */
    public static function claim(player_prize $prize, $account): void
    {
        $locked = player_prize::query()
            ->where('id', $prize->id)
            ->where('account', $account->memb___id)
            ->lock_for_update()
            ->first();

        if (!$locked) {
            throw new \Exception('Prêmio não encontrado.');
        }

        if ($locked->status !== player_prize::STATUS_PENDING) {
            throw new \Exception('Este prêmio já foi resgatado.');
        }

        if ($account->account_is_connected()) {
            throw new \Exception('Você precisa deslogar sua conta no jogo para resgatar o prêmio.');
        }

        $proto = shop_item::find($locked->item_proto_id);

        if (!$proto) {
            throw new \Exception('Item do prêmio não encontrado no catálogo.');
        }

        $baseValidate = self::build_validate($locked);
        $itemData = (object) array_merge($proto->to_array(), [
            'aditional' => (int) $locked->item_aditional,
        ], $baseValidate);

        $hex = (new item_hex_service())->generate($itemData, $baseValidate);

        $vault = new vault_service();
        $vault->initialize($account->memb___id);
        $vault->lock_warehouse();

        $width  = max(1, (int) ($proto->x ?? 1));
        $height = max(1, (int) ($proto->y ?? 1));

        if (!$vault->add_item($hex, $width, $height)) {
            throw new \Exception('Não há espaço livre no baú. Limpe o baú e tente novamente.');
        }

        if (!$vault->save()) {
            throw new \Exception('Falha ao salvar o item no baú.');
        }

        $locked->status = player_prize::STATUS_CLAIMED;
        $locked->claimed_at = date('Y-m-d H:i:s');
        $locked->save();
    }

    public static function build_validate($source): array
    {
        $excellent = (int) ($source->item_excellent ?? 0);

        return [
            'level'       => (int) ($source->item_level ?? 0),
            'luck'        => (int) ($source->item_luck ?? 0),
            'skill'       => (int) ($source->item_skill ?? 0),
            'aditional'   => (int) ($source->item_aditional ?? 0),
            'item_380'    => (int) ($source->item_380_active ?? 0),
            'socket_1'    => (int) ($source->socket_1 ?? 255),
            'socket_2'    => (int) ($source->socket_2 ?? 255),
            'socket_3'    => (int) ($source->socket_3 ?? 255),
            'socket_4'    => (int) ($source->socket_4 ?? 255),
            'socket_5'    => (int) ($source->socket_5 ?? 255),
            'harmony'     => (int) ($source->item_harmony_opt ?? 0),
            'ancient_1'   => ((int) ($source->item_ancient_opt ?? 0) === 1) ? 1 : 0,
            'ancient_2'   => ((int) ($source->item_ancient_opt ?? 0) === 2) ? 1 : 0,
            'excellent_1' => $excellent >= 3 ? 1 : 0,
            'excellent_2' => $excellent >= 3 ? 1 : 0,
            'excellent_3' => $excellent >= 3 ? 1 : 0,
            'excellent_4' => $excellent >= 5 ? 1 : 0,
            'excellent_5' => $excellent >= 5 ? 1 : 0,
            'excellent_6' => $excellent == 6 ? 1 : 0,
        ];
    }
}
