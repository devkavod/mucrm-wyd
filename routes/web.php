<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\web\handlers\{
    download_handler,
    drop_handler,
    events_handler,
    home_handler,
    info_handler,
    ranking_handler,
    register_handler
};
use MUCRM\http\web\user\handlers\auth_handler;
use MUCRM\modules\shop\handlers\web_handler as shop_handler;

uri::get('/', [home_handler::class, 'index'])->name('home');
uri::get('/online', [home_handler::class, 'online'])->name('players.online');

uri::get('/ranking', [ranking_handler::class, 'index'])->name('rankings');
uri::get('/ranking/{slug}', [ranking_handler::class, 'show'])->name('rankings.show');

uri::get('/drop', [drop_handler::class, 'index'])->name('drop');
uri::get('/eventos', [events_handler::class, 'index'])->name('events');

uri::get('/loja', [shop_handler::class, 'index'])->name('shop');
uri::post('/loja/comprar', [shop_handler::class, 'buy'])->name('shop.buy');

uri::get('/servidor', [info_handler::class, 'index'])->name('info');
uri::get('/download', [download_handler::class, 'index'])->name('download');

uri::get('/entrar', [auth_handler::class, 'index'])->name('login');
uri::post('/login', [auth_handler::class, 'login'])->name('login.store');

uri::get('/cadastrar', [register_handler::class, 'index'])->name('register');
uri::post('/cadastrar', [register_handler::class, 'store'])->name('register.store');
