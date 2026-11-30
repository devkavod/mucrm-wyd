<?php

namespace MUCRM\Tests\studio;

use MUCRM\modules\studio\support\studio_exception;
use MUCRM\modules\studio\support\studio_terminal;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Política do terminal do MUCRM Studio: parsing, allowlist, argumentos, destinos e
 * confirmação em duas etapas. Nenhum teste aqui executa comandos que alteram banco
 * ou arquivos (a execução real é testada à parte, no PHP web).
 */
class studio_terminal_test extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
    }

    private function terminal(): studio_terminal
    {
        return new studio_terminal();
    }

    /** @return array<string, array{string, string, list<string>}> */
    public static function accepted(): array
    {
        return [
            'com prefixo'            => ['php mucrm migrate:status', 'migrate:status', []],
            'sem prefixo'            => ['migrate:status', 'migrate:status', []],
            'prefixo mucrm'          => ['mucrm help', 'help', []],
            'só php mucrm'           => ['php mucrm', 'help', []],
            'espaços extras'         => ['  php   mucrm   cache:clear  ', 'cache:clear', []],
            'rollback com step'      => ['migrate:rollback --step=3', 'migrate:rollback', ['--step=3']],
            'make:model simples'     => ['make:model UserData', 'make:model', ['UserData']],
            'make:model em módulo'   => ['make:model modules/finance entry -m --prefix=mucrm', 'make:model', ['modules/finance', 'entry', '-m', '--prefix=mucrm']],
            'make:model em http'     => ['make:model http/admin report', 'make:model', ['http/admin', 'report']],
            'make:handler em módulo' => ['make:handler modules/slider/admin banner', 'make:handler', ['modules/slider/admin', 'banner']],
            'make:handler web'       => ['make:handler web/user home', 'make:handler', ['web/user', 'home']],
            'make:middleware alias'  => ['make:middleware ensure_active --alias=auth:active', 'make:middleware', ['ensure_active', '--alias=auth:active']],
            'make:migration create'  => ['make:migration --create=players', 'make:migration', ['--create=players']],
            'make:migration nome'    => ['make:migration add_score_to_users --table=users', 'make:migration', ['add_score_to_users', '--table=users']],
            'make:job'               => ['make:job send_report', 'make:job', ['send_report']],
            'make:data'              => ['make:data user', 'make:data', ['user']],
            'jobs e cron'            => ['jobs:run', 'jobs:run', []],
        ];
    }

    #[DataProvider('accepted')]
    public function test_inspect_accepts(string $line, string $command, array $args): void
    {
        $this->assertSame([$command, $args], $this->terminal()->inspect($line));
    }

    /** @return array<string, array{string, int}> */
    public static function rejected(): array
    {
        return [
            'vazio'                     => ['', 422],
            'outro programa'            => ['ls -la', 403],
            'outro php'                 => ['php artisan migrate', 403],
            'php puro'                  => ['php -r phpinfo();', 403],
            'encadeamento ;'            => ['migrate:status; rm -rf /', 422],
            'pipe'                      => ['help | cat', 422],
            'substituição'              => ['help $(whoami)', 422],
            'aspas'                     => ['make:model "x y"', 422],
            'quebra de linha'           => ["help\nmigrate:fresh", 422],
            'comando inexistente'       => ['optimize', 403],
            'migrate:fresh'             => ['php mucrm migrate:fresh', 403],
            'migrate:reset'             => ['migrate:reset', 403],
            'migrate:refresh'           => ['migrate:refresh', 403],
            '--pretend'                 => ['migrate --pretend', 403],
            '--force'                   => ['migrate --force', 403],
            '--force com valor'         => ['migrate --force=1', 422],
            '--path'                    => ['migrate --path=storage', 403],
            '--path no make:migration'  => ['make:migration x --path=public', 403],
            'step acima do limite'      => ['migrate:rollback --step=11', 422],
            'step zero'                 => ['migrate:rollback --step=0', 422],
            'argumento a mais'          => ['migrate:status extra', 422],
            'opção desconhecida'        => ['cache:clear --all', 422],
            'make:model no studio'      => ['make:model modules/studio x', 403],
            'make:model no STUDIO'      => ['make:model modules/Studio x', 403],
            'make:model no engine'      => ['make:model engine/core x', 403],
            'make:model traversal'      => ['make:model ../app x', 422],
            'make:handler no studio'    => ['make:handler modules/studio hack', 403],
            'make:handler traversal'    => ['make:handler web/../../config x', 422],
            'nome inválido'             => ['make:job 1abc', 422],
            'make sem nome'             => ['make:job', 422],
            'make:migration sem nada'   => ['make:migration', 422],
            'alias inválido'            => ['make:middleware x --alias=A B', 422],
            'linha longa'               => [str_repeat('a', 301), 422],
        ];
    }

    #[DataProvider('rejected')]
    public function test_inspect_rejects(string $line, int $status): void
    {
        try {
            $this->terminal()->inspect($line);
            $this->fail("Deveria recusar: {$line}");
        } catch (studio_exception $e) {
            $this->assertSame($status, $e->getCode(), $e->getMessage());
        }
    }

    public function test_commands_list_has_no_blocked_commands(): void
    {
        $names = array_column($this->terminal()->commands(), 'name');

        $this->assertContains('migrate:status', $names);
        $this->assertContains('migrate:rollback', $names);
        $this->assertNotContains('migrate:fresh', $names);
        $this->assertNotContains('migrate:reset', $names);
        $this->assertNotContains('migrate:refresh', $names);
        $this->assertCount(14, $names);
    }

    public function test_confirmation_policy(): void
    {
        $by = array_column($this->terminal()->commands(), 'confirmation', 'name');

        $this->assertSame('simple', $by['migrate']);
        $this->assertSame('typed', $by['migrate:rollback']);
        $this->assertSame('none', $by['migrate:status']);
        $this->assertSame('none', $by['make:model']);
    }

    public function test_first_call_returns_token_without_running(): void
    {
        $result = $this->terminal()->run('php mucrm migrate:rollback --step=2');

        $this->assertArrayHasKey('confirmation', $result);
        $this->assertArrayNotHasKey('exit_code', $result);
        $this->assertTrue($result['confirmation']['typed']);
        $this->assertSame('migrate:rollback', $result['confirmation']['expected']);
        $this->assertSame('migrate:rollback --step=2', $result['confirmation']['command']);
        $this->assertMatchesRegularExpression('/^[a-f0-9]{32}$/', $result['confirmation']['token']);
    }

    public function test_wrong_typed_text_is_rejected_and_token_is_consumed(): void
    {
        $terminal = $this->terminal();
        $token    = $terminal->run('migrate:rollback')['confirmation']['token'];

        try {
            $terminal->run('migrate:rollback', $token, 'migrate');
            $this->fail('Deveria exigir o nome exato do comando.');
        } catch (studio_exception $e) {
            $this->assertSame(422, $e->getCode());
        }

        // Uso único: o mesmo token não vale de novo, nem com o texto correto.
        try {
            $terminal->run('migrate:rollback', $token, 'migrate:rollback');
            $this->fail('Token reutilizado deveria ser recusado.');
        } catch (studio_exception $e) {
            $this->assertSame(409, $e->getCode());
        }
    }

    public function test_typed_confirmation_requires_text(): void
    {
        $terminal = $this->terminal();
        $token    = $terminal->run('migrate:rollback')['confirmation']['token'];

        $this->expectExceptionCode(422);
        $terminal->run('migrate:rollback', $token);
    }

    public function test_token_of_other_command_is_rejected(): void
    {
        $terminal = $this->terminal();
        $token    = $terminal->run('migrate')['confirmation']['token'];

        $this->expectExceptionCode(409);
        $terminal->run('migrate:rollback', $token, 'migrate:rollback');
    }

    public function test_token_of_other_arguments_is_rejected(): void
    {
        $terminal = $this->terminal();
        $token    = $terminal->run('migrate:rollback --step=1')['confirmation']['token'];

        $this->expectExceptionCode(409);
        $terminal->run('migrate:rollback --step=5', $token, 'migrate:rollback');
    }

    public function test_expired_token_is_rejected(): void
    {
        $terminal = $this->terminal();
        $token    = $terminal->run('migrate:rollback')['confirmation']['token'];

        $_SESSION['studio_terminal_confirm'][$token]['expires'] = time() - 1;

        $this->expectExceptionCode(409);
        $terminal->run('migrate:rollback', $token, 'migrate:rollback');
    }

    public function test_token_from_another_session_is_rejected(): void
    {
        $token = $this->terminal()->run('migrate:rollback')['confirmation']['token'];

        $_SESSION = []; // outra sessão

        $this->expectExceptionCode(409);
        $this->terminal()->run('migrate:rollback', $token, 'migrate:rollback');
    }

    public function test_forged_token_is_rejected(): void
    {
        $this->expectExceptionCode(409);
        $this->terminal()->run('migrate:rollback', str_repeat('a', 32), 'migrate:rollback');
    }
}
