<?php

namespace MUCRM\http\middlewares;

use MUCRM\engine\http\middleware\authenticate_api as EngineAuthenticateApi;

/**
 * Alias HTTP do AuthenticateApi da Engine.
 *
 * Uso: middleware => ['auth:api']
 */
class authenticate_api extends EngineAuthenticateApi
{
    protected string $alias = 'auth:api';
}
