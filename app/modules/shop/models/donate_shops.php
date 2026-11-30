<?php

namespace MUCRM\modules\shop\models;

class donate_shops
{
    public static function list(): array
    {
        return [
            1 => ['title' => 'Utilidades', 'model' => donate_shop::class],
            2 => ['title' => 'Montarias', 'model' => donate_shop_2::class],
            3 => ['title' => 'Trajes', 'model' => donate_shop_3::class],
        ];
    }
}
