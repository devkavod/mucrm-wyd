<?php

namespace MUCRM\Tests\orm;

use MUCRM\engine\eloquent\model;
use MUCRM\engine\eloquent\relations\collection;
use MUCRM\engine\support\auth\auth;
use MUCRM\modules\account\models\{character, user};
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * auth() + models reais (user → characters).
 *
 * Cada teste roda em processo separado: auth guarda o usuário em cache estático
 * e inicia a sessão.
 */
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
class auth_integration_test extends orm_case
{
    private function login(): user
    {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.use_cookies', '0');
            ini_set('session.cache_limiter', '');
        }

        $this->boot('mysql');

        $this->pdo->exec('CREATE TABLE MEMB_INFO (memb___id TEXT PRIMARY KEY COLLATE NOCASE, memb_name TEXT, mail_addr TEXT)');
        $this->pdo->exec('CREATE TABLE Character (Name TEXT PRIMARY KEY, AccountID TEXT COLLATE NOCASE, CtlCode INTEGER, cLevel INTEGER)');
        $this->pdo->exec("INSERT INTO MEMB_INFO VALUES ('mago', 'Mago', 'mago@x.com'), ('outro', 'Outro', 'o@x.com')");
        $this->pdo->exec("INSERT INTO Character VALUES ('MagoX', 'mago', 0, 400), ('MagoGM', 'MAGO', 32, 1), ('Alt', 'outro', 0, 10)");

        $user = user::query()->where('memb___id', 'mago')->first();
        auth::login($user);

        $this->pdo->reset_statements();

        return $user;
    }

    public function test_auth_characters_without_manual_load_in_debug(): void
    {
        $this->login();
        model::strict_mode(true);

        // Antes: em debug era obrigatório auth()->load('characters').
        $characters = auth()->characters;

        $this->assertInstanceOf(collection::class, $characters);
        $this->assertSame(['MagoX', 'MagoGM'], $this->names($characters, 'Name'));
    }

    public function test_auth_relation_is_cached_for_the_request(): void
    {
        $this->login();

        $queries = $this->count_queries(function () {
            auth()->characters;
            auth()->characters;
            auth()->characters->filter(fn ($c) => $c->CtlCode == 0);
        });

        $this->assertSame(1, $queries);
        $this->assertSame(auth(), auth(), 'auth() devolve a mesma instância na requisição.');
    }

    public function test_auth_relation_method_builds_custom_query(): void
    {
        $this->login();

        $active = auth()->characters()->where('CtlCode', 0)->get();

        $this->assertSame(['MagoX'], $this->names($active, 'Name'));
        $this->assertFalse(auth()->relation_loaded('characters'));
    }

    public function test_existing_manual_load_keeps_working(): void
    {
        $this->login();
        model::strict_mode(true);

        // Mesmo padrão de app/modules/market/handlers/character/user_handler.php
        auth()->load('characters');
        $characters = auth()->characters->filter(fn ($character) => $character->CtlCode == 0);

        $this->assertSame(['MagoX'], $this->names($characters, 'Name'));
    }

    public function test_nested_access_from_auth_characters_without_n_plus_one(): void
    {
        $this->login();
        model::strict_mode(true);

        $characters = auth()->characters;

        // Em debug, os personagens vieram de uma lista: $c->account seria N+1 e é bloqueado...
        try {
            $characters->first()->account;
            $this->fail('Lazy loading deveria ser bloqueado em models de lista.');
        } catch (\Exception $e) {
            $this->assertStringContainsString('Lazy loading bloqueado para [account]', $e->getMessage());
        }

        // ...e a forma correta carrega todos de uma vez.
        $queries = $this->count_queries(fn () => $characters->load('account'));

        $this->assertSame(1, $queries);
        $this->assertSame(['mago', 'mago'], array_map(fn (character $c) => $c->account?->memb___id, $characters->get_items()));
    }

    public function test_eager_loading_users_with_characters(): void
    {
        $this->login();

        $users = user::query()->with('characters')->order_by('memb___id')->get()->get_items();

        $this->assertSame([['MagoX', 'MagoGM'], ['Alt']], array_map(fn ($u) => $this->names($u->characters, 'Name'), $users));
    }
}
