<?php

namespace MUCRM\modules\streamer\models;

use MUCRM\engine\database\schema;
use MUCRM\engine\eloquent\concerns\has_uuids;
use MUCRM\modules\account\models\user;
use MUCRM\modules\donate\models\donation;

class streamer extends schema
{
    use has_uuids;

    protected string $table = 'mucrm_streamer';

    protected string $primaryKey = 'id';

    protected $fillable = [
        'account',
        'token',
        'balance',
    ];

    protected $casts = [
        'balance' => 'float',
    ];

    public function user()
    {
        return $this->belongs_to(user::class, 'account', 'memb___id');
    }

    public function donations()
    {
        return $this->has_many(donation::class, 'streamer_id', 'id');
    }

    public function approved_donations()
    {
        return $this->donations()->where('status', 'approved');
    }

    public function withdrawals()
    {
        return $this->has_many(streamer_withdrawal::class, 'streamer_id', 'id');
    }
}
