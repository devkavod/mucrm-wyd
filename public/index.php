<?php

ob_start();

$app = require __DIR__ . '/../bootstrap/app.php';

/** @var class-string $app */
$app::handle_request();
