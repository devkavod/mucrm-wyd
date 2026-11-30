<?php

/**
 * Bootstrap dos testes automatizados da MUCRM.
 *
 * Carrega o autoload do Composer e os helpers globais da Engine exatamente
 * como o runtime faz (autoload_runtime::load_helpers()).
 */

require dirname(__DIR__) . '/vendor/autoload.php';

require_once dirname(__DIR__) . '/app/engine/core/helpers.php';
