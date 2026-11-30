<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\middlewares\admin_auth;
use MUCRM\modules\guide\handlers\admin\{category_handler, dashboard_handler, page_handler, upload_handler};
use MUCRM\modules\guide\handlers\web\portal_handler;

// —— Portal público (layout próprio) ——
uri::get('/guia', [portal_handler::class, 'index'])
    ->name('plugins.guide');

uri::get('/guia/search', [portal_handler::class, 'search'])
    ->name('plugins.guide.search');

uri::get('/guia/preview/{page:id}', [portal_handler::class, 'preview'])
    ->name('plugins.guide.preview');

uri::get('/guia/{seg1}', [portal_handler::class, 'show'])
    ->name('plugins.guide.show');

uri::get('/guia/{seg1}/{seg2}', [portal_handler::class, 'show'])
    ->name('plugins.guide.show.2');

uri::get('/guia/{seg1}/{seg2}/{seg3}', [portal_handler::class, 'show'])
    ->name('plugins.guide.show.3');

uri::get('/guia/{seg1}/{seg2}/{seg3}/{seg4}', [portal_handler::class, 'show'])
    ->name('plugins.guide.show.4');

// —— Admin ——
uri::group(['prefix' => 'admin/guide', 'middleware' => [admin_auth::class]], function () {
    uri::get('/', dashboard_handler::class)
        ->name('admin.guide');

    // Categorias
    uri::get('/categories', [category_handler::class, 'index'])
        ->name('admin.guide.categories');
    uri::get('/categories/create', [category_handler::class, 'create'])
        ->name('admin.guide.categories.create');
    uri::post('/categories/store', [category_handler::class, 'store'])
        ->name('admin.guide.categories.store');
    uri::get('/categories/edit/{category:id}', [category_handler::class, 'edit'])
        ->name('admin.guide.categories.edit');
    uri::post('/categories/update/{category:id}', [category_handler::class, 'update'])
        ->name('admin.guide.categories.update');
    uri::delete('/categories/delete/{category:id}', [category_handler::class, 'delete'])
        ->name('admin.guide.categories.delete');

    // Páginas
    uri::get('/pages', [page_handler::class, 'index'])
        ->name('admin.guide.pages');
    uri::get('/pages/create', [page_handler::class, 'create'])
        ->name('admin.guide.pages.create');
    uri::post('/pages/store', [page_handler::class, 'store'])
        ->name('admin.guide.pages.store');
    uri::get('/pages/edit/{page:id}', [page_handler::class, 'edit'])
        ->name('admin.guide.pages.edit');
    uri::post('/pages/update/{page:id}', [page_handler::class, 'update'])
        ->name('admin.guide.pages.update');
    uri::delete('/pages/delete/{page:id}', [page_handler::class, 'delete'])
        ->name('admin.guide.pages.delete');
    uri::post('/pages/{page:id}/publish', [page_handler::class, 'publish'])
        ->name('admin.guide.pages.publish');
    uri::post('/pages/{page:id}/unpublish', [page_handler::class, 'unpublish'])
        ->name('admin.guide.pages.unpublish');

    uri::post('/upload-image', upload_handler::class)
        ->name('admin.guide.upload');
});
