<?php

use MUCRM\engine\core\kernel;

require dirname(__DIR__) . '/vendor/autoload.php';

kernel::boot(dirname(__DIR__));

return kernel::class;
