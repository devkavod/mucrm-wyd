<?php

namespace MUCRM\http\middlewares;

use MUCRM\engine\http\middleware\middleware;
use MUCRM\engine\support\session;

/**
 * middleware de sessão do painel administrativo.
 *
 * Uso: middleware => ['admin']
 */
class subadm_auth extends middleware
{
    protected string $alias = 'subadmin';

    public function handle(): bool
    {
        if (!session::has('subadmin_auth')) {
            request()->redirect('subadmin.auth');

            return false;
        }

        return true;
    }
}
