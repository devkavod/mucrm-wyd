<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\castle_siege\handlers;

use MUCRM\modules\castle_siege\models\castle_data;
use MUCRM\shared\services\platform_cache;

class home_handler
{
    /**
     * Busca informações do dono do castelo.
     * @return mixed|null
     */
    public static function index(): mixed
    {
        $owner = platform_cache::remember('castle_siege', 'owner', function () {
            $row = castle_data::query()->select(
                "OWNER_GUILD",
                "G_Master",
                "G_Mark",
                "Avatar"
            )
                ->join("Guild", 'Guild.G_Name', '=', "MuCastle_DATA.OWNER_GUILD")
                ->join("Character", "Character.Name", "=", "Guild.G_Master")
                ->group_by("OWNER_GUILD, G_Master, G_Mark, Avatar, MAP_SVR_GROUP")
                ->order_by("MAP_SVR_GROUP", "DESC")
                ->first();

            if (!$row) {
                return null;
            }

            return (object) [
                'OWNER_GUILD' => $row->OWNER_GUILD,
                'G_Master'    => $row->G_Master,
                'G_Mark'      => $row->G_Mark,
                'Avatar'      => $row->Avatar,
            ];
        });

        return $owner;
    }
}
