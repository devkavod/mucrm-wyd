<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\web\user\handlers\{
    account_handler,
    auth_handler,
    guild_handler,
    password_handler
};

uri::get('/conta', [account_handler::class, 'index'])->name('user.panel');
uri::get('/conta/senha', [password_handler::class, 'index'])->name('user.password');
uri::post('/conta/senha', [password_handler::class, 'update'])->name('user.password.update');
uri::post('/conta/numerica', [password_handler::class, 'update_pin'])->name('user.pin.update');
uri::get('/conta/guilda', [guild_handler::class, 'index'])->name('user.guild');
uri::post('/conta/guilda', [guild_handler::class, 'update_mark'])->name('user.guild.update');
uri::get('/sair', [auth_handler::class, 'logout'])->name('logout');
