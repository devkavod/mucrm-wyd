<?php

/**
 * Rotas de API.
 */

use MUCRM\engine\support\facades\uri;
use MUCRM\http\web\api\launcher_handler;

uri::group(['prefix' => 'api', 'without_csrf' => true], function () {
    uri::post('/sliders', [launcher_handler::class, 'sliders']);
    uri::post('/posts', [launcher_handler::class, 'posts']);
    uri::post('/info_server', [launcher_handler::class, 'info_server']);
});
