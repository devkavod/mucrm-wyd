<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\middlewares\admin_auth;
use MUCRM\modules\slider\handlers\admin\slider_handler;

uri::group(['prefix' => 'admin/sliders', 'middleware' => [admin_auth::class]], function () {
    uri::get("/", slider_handler::class)
    ->name("admin.sliders");
    uri::get("/create", [slider_handler::class, 'create'])
    ->name("admin.sliders.create");
    uri::get("/edit/{slider:id}", [slider_handler::class, 'edit'])
    ->name("admin.sliders.edit");
    uri::put("/update/{slider:id}", [slider_handler::class, 'update'])
    ->name("admin.sliders.update");
    uri::post("/store", [slider_handler::class, 'store'])
    ->name("admin.sliders.store");
    uri::delete("/delete/{slider:id}", [slider_handler::class, 'delete'])
    ->name("admin.sliders.delete");
    uri::put("/toggle_active/{slider:id}", [slider_handler::class, 'toggle_active'])
    ->name("admin.sliders.toggle_active");
    uri::put("/update_config", [slider_handler::class, 'updateConfig'])
    ->name("admin.sliders.update_config");

});
