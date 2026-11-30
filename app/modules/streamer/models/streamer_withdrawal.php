<?php

namespace MUCRM\modules\streamer\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;

class streamer_withdrawal extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_streamer_withdrawals';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'streamer_id',
        'account',
        'amount',
        'balance_before',
        'balance_after',
        'receipt',
        'note',
        'status',
    ];

    protected $casts = [
        'amount'          => 'float',
        'balance_before'  => 'float',
        'balance_after'   => 'float',
    ];

    public function streamer()
    {
        return $this->belongs_to(streamer::class, 'streamer_id', 'id');
    }

    public function receipt_url(): ?string
    {
        if (!$this->receipt) {
            return null;
        }

        return (string) src('platform/streamer/' . $this->receipt);
    }

    public function status_label(): string
    {
        return match ($this->status) {
            'sent' => 'Saque enviado',
            default => (string) $this->status,
        };
    }
}
