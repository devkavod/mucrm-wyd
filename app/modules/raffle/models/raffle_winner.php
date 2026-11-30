<?php

namespace MUCRM\modules\raffle\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class raffle_winner extends schema
{
    use has_uuids;

    public const DELIVERY_PENDING   = 'pending';
    public const DELIVERY_DELIVERED = 'delivered';
    public const DELIVERY_FAILED    = 'failed';

    protected string $table = 'mucrm_raffle_winners';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'raffle_id',
        'account',
        'character_name',
        'server_name',
        'prize_type',
        'coin_id',
        'prize_amount',
        'vip_type',
        'delivery_status',
        'delivery_error',
        'delivered_at',
    ];

    protected $casts = [
        'coin_id'      => 'integer',
        'prize_amount' => 'integer',
        'vip_type'     => 'integer',
        'delivered_at' => 'datetime',
    ];

    public function raffle()
    {
        return $this->belongs_to(raffle::class, 'raffle_id', 'id');
    }

    public function delivery_label(): string
    {
        return match ($this->delivery_status) {
            self::DELIVERY_PENDING   => 'Pendente',
            self::DELIVERY_DELIVERED => 'Entregue',
            self::DELIVERY_FAILED    => 'Falhou',
            default                  => (string) $this->delivery_status,
        };
    }
}
