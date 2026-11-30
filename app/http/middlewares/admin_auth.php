<?php

namespace MUCRM\http\middlewares;

use MUCRM\engine\http\middleware\middleware;
use MUCRM\engine\support\session;

/**
 * middleware de sessão do painel administrativo.
 *
 * Uso: middleware => ['admin']
 */
class admin_auth extends middleware
{
    protected string $alias = 'admin';

    public function handle(): bool
    {
        if (!session::has('admin_session')) {
            request()->redirect('admin.auth');

            return false;
        }

        return true;
    }
}
