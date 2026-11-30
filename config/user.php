<?php

return [
  'code_staff' => 32,
  'coins' => 
  [
    0 => 
    [
      'name' => 'Moedas',
      'table' => 'MEMB_INFO',
      'column' => 'amount',
    ],
    1 => 
    [
      'name' => 'BlessPoints',
      'table' => 'MEMB_INFO',
      'column' => 'BlessPoints',
    ],
  ],
  'donation' => 
  [
    'mp_token' => 'APP_USR-6628178157917844-092521-745daee7d9b938fc7857c63ddcb1594b-1491439294',
    'coin' => 0,
    'promotions_active' => true,
    'mercadopago_active' => true,
    'infinitepay_active' => false,
    'infinitepay_handle' => '',
    'infinitepay_api_key' => '',
  ],
  'character' => 
  [
    'previlegy' => 
    [
      'nickname' => 
      [
        'active' => true,
        'vip' => 0,
        'collect' => 
        [
          'active' => true,
          'coin' => 0,
          'price' => 500,
        ],
      ],
      'avatar' => 
      [
        'active' => true,
        'vip' => 0,
        'collect' => 
        [
          'active' => true,
          'coin' => 0,
          'price' => 1,
        ],
      ],
      'classe' => 
      [
        'active' => true,
        'vip' => 0,
        'collect' => 
        [
          'active' => true,
          'coin' => 1,
          'price' => 1,
        ],
      ],
      'move' => 
      [
        'active' => true,
        'vip' => 0,
        'collect' => 
        [
          'active' => true,
          'coin' => 1,
          'price' => 500,
        ],
      ],
    ],
    'columns_profile' => 
    [
      'resets' => 'ResetCount',
      'resets_daily' => 'ResetCount',
      'resets_weekly' => 'ResetCount',
      'resets_monthly' => 'ResetCount',
      'mresets' => 'MasterResetCount',
      'pk' => 'ResetCount',
      'hero' => 'ResetCount',
    ],
  ],
  'exchange' => 
  [
    'active' => true,
    'coin_discount' => 0,
    'coin_receive' => 1,
    'quantity_remove' => 100,
    'quantity_receive' => 1,
  ],
  'alter_email' => true,
  'alter_password' => true,
  'alter_personalid' => true,
];
