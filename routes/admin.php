<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\admin\handlers\{auth_handler, dashboard_handler, download_handler};
use MUCRM\http\admin\handlers\config\{
    app_handler as config_app_handler,
    theme_handler as config_theme_handler
};

uri::get("/admin/login", [auth_handler::class, "index"])->name("admin.auth");
uri::post("/admin/login", [auth_handler::class, "login"])->name("admin.auth.login");

uri::group(['prefix' => 'admin', 'middleware' => ['admin']], function () {
    uri::get("/", dashboard_handler::class)->name("admin.dashboard");
    uri::get("/player-online", [dashboard_handler::class, "players_online"])->name("admin.players.online");
    uri::get("/logout", [auth_handler::class, "logout"])->name("admin.logout");

    uri::get("/downloads", download_handler::class)->name("admin.downloads");
    uri::get("/downloads/create", [download_handler::class, 'create'])->name("admin.downloads.create");
    uri::post("/downloads/store", [download_handler::class, 'store'])->name("admin.downloads.store");
    uri::get("/downloads/edit/{download:id}", [download_handler::class, 'edit'])->name("admin.downloads.edit");
    uri::post("/downloads/update/{download:id}", [download_handler::class, 'update'])->name("admin.downloads.update");
    uri::delete("/downloads/delete/{download:id}", [download_handler::class, 'delete'])->name("admin.downloads.delete");
    uri::put("/downloads/toggle-active/{download:id}", [download_handler::class, 'toggle_active'])->name("admin.downloads.toggle_active");

    uri::get("/config/website", config_app_handler::class)->name("admin.config.website");
    uri::post("/config/website/update/{scope}", [config_app_handler::class, "update"])->name("admin.config.website.update");

    uri::get('/config/themes', config_theme_handler::class)->name('admin.config.themes');
    uri::post('/config/themes/activate', [config_theme_handler::class, 'activate'])->name('admin.config.themes.activate');
    uri::post('/config/themes/preview/{theme}', [config_theme_handler::class, 'preview'])->name('admin.config.themes.preview');
});
