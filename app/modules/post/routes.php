<?php

use MUCRM\engine\support\facades\uri;
use MUCRM\http\middlewares\admin_auth;
use MUCRM\modules\post\handlers\admin\{category_handler, post_handler};
use MUCRM\modules\post\handlers\web_handler;

uri::get('/post/{post:slug}', [web_handler::class, 'show'])
    ->name('posts.show');

uri::get('/posts', [web_handler::class, 'all'])
    ->name('posts.all');

uri::group(['prefix' => 'admin', 'middleware' => [admin_auth::class]], function () {
    uri::get("/categories", category_handler::class)
    ->name("admin.categories");
    uri::get("/categories/create", [category_handler::class, 'create'])
    ->name("admin.categories.create");
    uri::post("/categories/store", [category_handler::class, 'store'])
    ->name("admin.categories.store");
    uri::get("/categories/edit/{category:id}", [category_handler::class, 'edit'])
    ->name("admin.categories.edit");
    uri::post("/categories/update/{category:id}", [category_handler::class, 'update'])
    ->name("admin.categories.update");
    uri::delete("/categories/delete/{category:id}", [category_handler::class, 'delete'])
    ->name("admin.categories.delete");

    uri::get("/posts", post_handler::class)
    ->name("admin.posts");
    uri::get("/posts/create", [post_handler::class, 'create'])
    ->name("admin.posts.create");
    uri::post("/posts/store", [post_handler::class, 'store'])
    ->name("admin.posts.store");
    uri::get("/posts/edit/{post:id}", [post_handler::class, 'edit'])
    ->name("admin.posts.edit");
    uri::post("/posts/update/{post:id}", [post_handler::class, 'update'])
    ->name("admin.posts.update");
    uri::delete("/posts/delete/{post:id}", [post_handler::class, 'delete'])
    ->name("admin.posts.delete");
    uri::put("/posts/toggle-active/{post:id}", [post_handler::class, 'toggle_active'])
    ->name("admin.posts.toggle_active");

    uri::get("/post/{post:id}/comments", [post_handler::class, 'comments'])
    ->name("admin.posts.comments");
    uri::delete("/post/{post:id}/comments/{comment:id}/delete", [post_handler::class, 'deleteComment'])
    ->name("admin.posts.comments.delete");
});