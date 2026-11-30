<?php

namespace MUCRM\modules\account\models;

use MUCRM\engine\database\schema;

/** WYD table: guilds. Column `guild` is the in-game guild number. */
class guild extends schema
{
    protected string $table = 'guilds';

    protected string $primaryKey = 'id';

    protected bool $timestamps = false;

    protected $fillable = [
        'guild',
        'name',
        'mark',
        'kingdom',
        'fame',
    ];

    public function characters(): mixed
    {
        return $this->has_many(character::class, 'guild_id', 'guild');
    }

    /** Mark file path: b0300 + 4-digit guild id */
    public function mark_file(): string
    {
        return 'guilds/b0300' . str_pad((string) (int) $this->guild, 4, '0', STR_PAD_LEFT) . '.bmp';
    }
}
