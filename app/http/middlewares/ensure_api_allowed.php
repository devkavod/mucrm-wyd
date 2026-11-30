<?php

namespace MUCRM\http\middlewares;

use MUCRM\engine\http\middleware\ensure_api_allowed as EngineEnsureApiAllowed;

/**
 * Alias HTTP da allowlist de origem da API.
 *
 * Rodado automaticamente pelo dispatch em toda rota /api/*
 * (não precisa declarar no grupo de rotas).
 *
 * config: bootstrap/config/auth.php → allowed (lista de IPs/domínios ou ['*'])
 */
class ensure_api_allowed extends EngineEnsureApiAllowed
{
    protected string $alias = 'api.allow';
}
