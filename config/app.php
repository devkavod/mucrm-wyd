<?php

/**
 * Está em dúvida? acesse agora https://mucrm.com.br/docs
 */

return [
  'admin' => 
  [
    'username' => 'admin2',
    'password' => 1234,
  ],
  'server' => 
  [
    'name' => 'WYD',
    'version' => '7.59',
    'experience' => '3000x',
    'bug_bless' => '/zen',
    'max_points' => 32767,
    'max_level' => 400,
    'type_reset' => 'Pontuativo ',
    'status' => 1,
  ],
  'sign_up_bonus' => 
  [
    'active' => 1,
    'time' => 15,
    'vip_type' => 1,
  ],
  'curr_info' => 1,
  'vip' => 
  [
    'column' => 'AccountLevel',
    'types' => 
    [
      0 => 'Free',
      1 => 'Vip',
    ],
  ],
  'castle_siege' => 
  [
    'active' => 1,
    'next_battle' => 'Domingo às 21:00',
  ],
  'top_class' => 
  [
    'active' => true,
  ],
  'plugins' => 
  [
    'shop_guardian' => false,
    'shopping' => true,
    'shopping_combo' => true,
    'gate' => true,
    'packages' => true,
    'market_character' => 
    [
      'active' => true,
      'discount_percentage' => 10,
      'coin' => 0,
    ],
    'market_items' => 
    [
      'active' => true,
      'discount_percentage' => 10,
      'price_min' => 10,
      'coin' => 0,
      'sell' => 
      [
        'allow_normal' => true,
        'allow_ancient' => true,
        'allow_harmony' => true,
        'allow_380' => true,
        'allow_socket' => true,
      ],
    ],
    'roulette' => 
    [
      'active' => true,
      'cost' => 5,
      'coin' => 0,
    ],
    'recycle' => 
    [
      'active' => true,
    ],
    'auction' => 
    [
      'active' => true,
    ],
    'finance' => 
    [
      'active' => true,
    ],
    'workshop' => 
    [
      'active' => true,
      'coin' => 0,
      'max_level' => 15,
      'max_excellent' => 6,
      'attrs' => 
      [
        'level' => 
        [
          'enabled' => true,
          'price' => 50,
        ],
        'option' => 
        [
          'enabled' => true,
          'price' => 100,
        ],
        'luck' => 
        [
          'enabled' => true,
          'price' => 200,
        ],
        'skill' => 
        [
          'enabled' => true,
          'price' => 200,
        ],
        'excellent' => 
        [
          'enabled' => true,
          'price' => 500,
        ],
        'ancient' => 
        [
          'enabled' => true,
          'price' => 1000,
        ],
        'harmony' => 
        [
          'enabled' => true,
          'price' => 300,
        ],
        'socket' => 
        [
          'enabled' => true,
          'price' => 400,
        ],
        'item_380' => 
        [
          'enabled' => true,
          'price' => 250,
        ],
      ],
    ],
  ],
];
