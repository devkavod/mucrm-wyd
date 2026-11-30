<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\middlewares\admin_auth;
use MUCRM\modules\studio\handlers\fs_handler;
use MUCRM\modules\studio\handlers\studio_handler;
use MUCRM\modules\studio\handlers\terminal_handler;

uri::group(['prefix' => 'studio', 'middleware' => [admin_auth::class]], function () {
    uri::get('/', studio_handler::class)
    ->name('studio');
    uri::get('/api/fs/tree', [fs_handler::class, 'tree'])
    ->name('studio.fs.tree');
    uri::get('/api/fs/file', [fs_handler::class, 'file'])
    ->name('studio.fs.file');
    // POST (e não PUT): muitas hospedagens cPanel bloqueiam PUT via ModSecurity.
    uri::post('/api/fs/save', [fs_handler::class, 'save'])
    ->name('studio.fs.save');
    uri::post('/api/fs/create', [fs_handler::class, 'create'])
    ->name('studio.fs.create');
    uri::post('/api/fs/rename', [fs_handler::class, 'rename'])
    ->name('studio.fs.rename');
    uri::post('/api/fs/copy', [fs_handler::class, 'copy'])
    ->name('studio.fs.copy');
    uri::post('/api/fs/delete', [fs_handler::class, 'delete'])
    ->name('studio.fs.delete');
    uri::post('/api/fs/upload', [fs_handler::class, 'upload'])
    ->name('studio.fs.upload');
    uri::get('/api/fs/raw', [fs_handler::class, 'raw'])
    ->name('studio.fs.raw');
    uri::get('/api/fs/trash', [fs_handler::class, 'trash'])
    ->name('studio.fs.trash');
    uri::post('/api/fs/restore', [fs_handler::class, 'restore'])
    ->name('studio.fs.restore');
    uri::get('/api/terminal/commands', [terminal_handler::class, 'commands'])
    ->name('studio.terminal.commands');
    uri::post('/api/terminal/run', [terminal_handler::class, 'run'])
    ->name('studio.terminal.run');
});
