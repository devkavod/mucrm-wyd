<?php

namespace MUCRM\engine\support\auth;

use MUCRM\engine\support\session;
use MUCRM\modules\account\models\user;

/**
 * Auth guards for MUCRM (user / admin).
 */
class auth
{
    /** @var array<string, object> */
    protected static array $cachedUsers = [];

    public static function init()
    {
        session::start();
    }

    public static function login(object $user, string $guard = 'user')
    {
        self::init();

        $primaryKeyName = $user->get_primary_key();
        $_SESSION[$guard . '_id'] = $user->{$primaryKeyName};

        unset($_SESSION[$guard . '_attributes']);

        session::regenerate();

        self::$cachedUsers[$guard] = $user;
    }

    public static function user(string $guard = 'user')
    {
        self::init();

        if (isset(self::$cachedUsers[$guard])) {
            return self::$cachedUsers[$guard];
        }

        $id = $_SESSION[$guard . '_id'] ?? null;

        if ($id === null || $id === '') {
            return null;
        }

        if ($guard !== 'user') {
            return null;
        }

        try {
            $model = user::find($id);
        } catch (\Throwable $e) {
            $model = null;
        }

        if (!$model) {
            unset($_SESSION[$guard . '_id']);

            return null;
        }

        return self::$cachedUsers[$guard] = $model;
    }

    public static function attempt(array $credentials, bool|string|null $remember = null, string $guard = 'user'): bool
    {
        return false;
    }

    public static function check(string $guard = 'user'): bool
    {
        return self::user($guard) !== null;
    }

    public static function logout(string $guard = 'user')
    {
        self::init();

        unset($_SESSION[$guard . '_id']);
        unset($_SESSION[$guard . '_attributes']);

        session::regenerate();

        unset(self::$cachedUsers[$guard]);
    }
}
