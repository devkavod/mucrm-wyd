<?php

namespace MUCRM\modules\raffle\support;

use MUCRM\modules\raffle\models\{raffle, raffle_participant, raffle_winner};

class raffle_execute_service
{
    public const MODE_DRAW = 'draw';
    public const MODE_ALL  = 'all';

    /**
     * Executa imediatamente (lock + transação).
     * mode=draw → sorteia N ganhadores entre os online.
     * mode=all  → bonifica todos os online.
     *
     * @return array{raffle: raffle, winners: array, online: int, mode: string}
     */
    public static function run(raffle $raffle, string $executedBy, string $mode = self::MODE_DRAW): array
    {
        $mode = $mode === self::MODE_ALL ? self::MODE_ALL : self::MODE_DRAW;

        return \DB::transaction(function () use ($raffle, $executedBy, $mode) {
            $locked = raffle::query()
                ->where('id', $raffle->id)
                ->lock_for_update()
                ->first();

            if (!$locked) {
                throw new \RuntimeException('Sorteio não encontrado.');
            }

            if ($locked->status === raffle::STATUS_COMPLETED) {
                throw new \RuntimeException('Este sorteio já foi executado e não pode ser repetido.');
            }

            $eligible = raffle_online_service::eligible_accounts();
            $onlineCount = count($eligible);

            if ($onlineCount < 1) {
                throw new \RuntimeException('Não há jogadores online no momento.');
            }

            if ($mode === self::MODE_DRAW) {
                $winnersCount = (int) $locked->winners_count;
                if ($winnersCount < 1) {
                    throw new \RuntimeException('Quantidade de ganhadores inválida.');
                }
                if ($onlineCount < $winnersCount) {
                    throw new \RuntimeException(
                        "Online insuficiente para {$winnersCount} ganhador(es). Online agora: {$onlineCount}."
                    );
                }
                $picked = self::pick_winners($eligible, $winnersCount);
            } else {
                $picked = $eligible;
                $locked->winners_count = $onlineCount;
            }

            foreach ($eligible as $row) {
                raffle_participant::create([
                    'raffle_id'      => $locked->id,
                    'account'        => $row['account'],
                    'character_name' => $row['character_name'],
                    'server_name'    => $row['server_name'],
                    'created_at'     => date('Y-m-d H:i:s'),
                ]);
            }

            $winnerModels = [];

            foreach ($picked as $row) {
                $winner = raffle_winner::create([
                    'raffle_id'       => $locked->id,
                    'account'         => $row['account'],
                    'character_name'  => $row['character_name'],
                    'server_name'     => $row['server_name'],
                    'prize_type'      => $locked->prize_type,
                    'coin_id'         => $locked->coin_id,
                    'prize_amount'    => $locked->prize_amount,
                    'vip_type'        => $locked->vip_type,
                    'delivery_status' => raffle_winner::DELIVERY_PENDING,
                ]);

                // Sem swallow: se a entrega falhar (moeda/VIP/item), a TX inteira dá rollback.
                // Evita crédito parcial marcado como failed + sorteio completed sem retry seguro.
                raffle_reward_service::deliver($locked, $winner);
                $winnerModels[] = $winner;
            }

            $locked->status = raffle::STATUS_COMPLETED;
            $locked->participants_count = $onlineCount;
            $locked->executed_at = date('Y-m-d H:i:s');
            $locked->executed_by = mb_substr($executedBy, 0, 50);
            $locked->error_message = $mode === self::MODE_ALL ? 'mode:all' : 'mode:draw';
            $locked->save();

            return [
                'raffle'  => $locked,
                'winners' => $winnerModels,
                'online'  => $onlineCount,
                'mode'    => $mode,
            ];
        });
    }

    /**
     * @param array<int, array{account: string, character_name: ?string, server_name: ?string}> $eligible
     * @return array<int, array{account: string, character_name: ?string, server_name: ?string}>
     */
    public static function pick_winners(array $eligible, int $count): array
    {
        $pool = array_values($eligible);
        $n = count($pool);
        $count = min($count, $n);

        for ($i = 0; $i < $count; $i++) {
            $j = random_int($i, $n - 1);
            [$pool[$i], $pool[$j]] = [$pool[$j], $pool[$i]];
        }

        return array_slice($pool, 0, $count);
    }
}
