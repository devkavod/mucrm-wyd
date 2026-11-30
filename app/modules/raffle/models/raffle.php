<?php

namespace MUCRM\modules\raffle\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;
use MUCRM\modules\shop\models\shop_item;

class raffle extends schema
{
    use has_uuids;

    public const STATUS_PENDING   = 'pending';
    public const STATUS_COMPLETED = 'completed';

    public const PRIZE_COIN = 'coin';
    public const PRIZE_VIP  = 'vip';
    public const PRIZE_ITEM = 'item';

    protected string $table = 'mucrm_raffles';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'name',
        'description',
        'winners_count',
        'prize_type',
        'coin_id',
        'prize_amount',
        'vip_type',
        'min_online',
        'scheduled_at',
        'status',
        'participants_count',
        'executed_at',
        'executed_by',
        'error_message',
        'item_proto_id',
        'item_level',
        'item_luck',
        'item_skill',
        'item_aditional',
        'item_excellent',
        'item_380_active',
        'item_harmony_opt',
        'item_ancient_opt',
        'socket_1',
        'socket_2',
        'socket_3',
        'socket_4',
        'socket_5',
    ];

    protected $casts = [
        'winners_count'      => 'integer',
        'coin_id'            => 'integer',
        'prize_amount'       => 'integer',
        'vip_type'           => 'integer',
        'min_online'         => 'integer',
        'participants_count' => 'integer',
        'scheduled_at'       => 'datetime',
        'executed_at'        => 'datetime',
        'item_proto_id'      => 'integer',
        'item_level'         => 'integer',
        'item_luck'          => 'integer',
        'item_skill'         => 'integer',
        'item_aditional'     => 'integer',
        'item_excellent'     => 'integer',
        'item_380_active'    => 'integer',
        'item_harmony_opt'   => 'integer',
        'item_ancient_opt'   => 'integer',
        'socket_1'           => 'integer',
        'socket_2'           => 'integer',
        'socket_3'           => 'integer',
        'socket_4'           => 'integer',
        'socket_5'           => 'integer',
    ];

    public function winners()
    {
        return $this->has_many(raffle_winner::class, 'raffle_id', 'id');
    }

    public function participants()
    {
        return $this->has_many(raffle_participant::class, 'raffle_id', 'id');
    }

    public function proto()
    {
        return $this->belongs_to(shop_item::class, 'item_proto_id', 'id');
    }

    public function is_pending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function is_completed(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function status_label(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING   => 'Pendente',
            self::STATUS_COMPLETED => 'Concluído',
            default                => (string) $this->status,
        };
    }

    public function attribute_payload(): array
    {
        return [
            'item_proto_id'    => (int) $this->item_proto_id,
            'item_level'       => (int) $this->item_level,
            'item_luck'        => (int) $this->item_luck,
            'item_skill'       => (int) $this->item_skill,
            'item_aditional'   => (int) $this->item_aditional,
            'item_excellent'   => (int) $this->item_excellent,
            'item_380_active'  => (int) $this->item_380_active,
            'item_harmony_opt' => (int) $this->item_harmony_opt,
            'item_ancient_opt' => (int) $this->item_ancient_opt,
            'socket_1'         => (int) ($this->socket_1 ?? 255),
            'socket_2'         => (int) ($this->socket_2 ?? 255),
            'socket_3'         => (int) ($this->socket_3 ?? 255),
            'socket_4'         => (int) ($this->socket_4 ?? 255),
            'socket_5'         => (int) ($this->socket_5 ?? 255),
        ];
    }

    public function prize_label(): string
    {
        if ($this->prize_type === self::PRIZE_COIN) {
            $coin = config('user.coins.' . (int) $this->coin_id);
            $name = $coin['name'] ?? ('Coin #' . (int) $this->coin_id);

            return (int) $this->prize_amount . ' × ' . $name;
        }

        if ($this->prize_type === self::PRIZE_VIP) {
            $plan = config('app.vip.types.' . (int) $this->vip_type, 'VIP');

            return (int) $this->prize_amount . ' dia(s) · ' . $plan;
        }

        if ($this->prize_type === self::PRIZE_ITEM) {
            $name = $this->proto->name ?? ('Item #' . (int) $this->item_proto_id);
            $qty = max(1, (int) $this->prize_amount);

            return $qty . 'x ' . $name;
        }

        return (string) $this->prize_type;
    }

    public function prize_image(): ?string
    {
        if ($this->prize_type !== self::PRIZE_ITEM) {
            return null;
        }

        $image = $this->proto->image ?? null;

        return $image ? item_image($image) : null;
    }
}
