<?php

/**
 * Bootstrap dos testes automatizados do Core V5.
 *
 * Carrega o autoload do Composer e os helpers globais da Engine exatamente
 * como o runtime faz (autoload_runtime::load_helpers()).
 *
 * Os testes do próprio Engine (query builder, ORM, helpers) ficam no pacote
 * devkavod/mucrm-framework; aqui ficam só os do Core (Studio, temas, auth com
 * os models do projeto).
 */

require dirname(__DIR__) . '/vendor/autoload.php';

// Engine do pacote devkavod/mucrm-framework (vendor/).
$engine = dirname((new ReflectionClass(\MUCRM\engine\core\kernel::class))->getFileName(), 2);

require_once $engine . '/core/helpers.php';
