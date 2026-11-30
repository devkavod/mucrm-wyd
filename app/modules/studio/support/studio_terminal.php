<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\modules\studio\support;

use MUCRM\engine\console\application;
use MUCRM\engine\console\output;
use MUCRM\engine\console\scaffolding;
use MUCRM\engine\support\log;
use MUCRM\engine\support\session;

/**
 * Terminal do MUCRM Studio: executa comandos do CLI pelo PHP web.
 *
 * NÃO existe aqui uma segunda implementação de comandos: a execução é sempre a
 * application de app/engine/console (a mesma do arquivo `mucrm`), com saída em memória
 * (output::buffer()) e reaproveitando o engine já inicializado na requisição.
 *
 * Esta classe só define a POLÍTICA do Studio: quais comandos podem ser chamados pelo
 * navegador, com quais argumentos, e quais exigem confirmação em duas etapas.
 * Nada que não esteja em COMMANDS é executado; nenhum shell é usado.
 */
final class studio_terminal
{
    private const MAX_LINE   = 300;
    private const MAX_TOKENS = 8;
    private const TOKEN_TTL  = 120;
    private const SESSION    = 'studio_terminal_confirm';

    /** Nomes de classes/arquivos (os comandos convertem para snake_case). */
    private const NAME = '/^[A-Za-z][A-Za-z0-9_]{0,63}$/';

    /**
     * Política do Studio. confirm: null | 'simple' | 'typed' (digitar o nome do comando).
     * risk: safe | low | medium | high | destructive.
     */
    private const COMMANDS = [
        'help'             => ['risk' => 'safe', 'confirm' => null, 'usage' => 'help', 'description' => 'Lista os comandos do CLI do MUCRM.'],
        'migrate:status'   => ['risk' => 'safe', 'confirm' => null, 'usage' => 'migrate:status', 'description' => 'Mostra quais migrations já foram executadas e quais estão pendentes.'],
        'migrate'          => ['risk' => 'high', 'confirm' => 'simple', 'usage' => 'migrate', 'description' => 'Executa as migrations pendentes.', 'warning' => 'Altera a estrutura do banco de dados. Migrations não são transacionais: se a execução for interrompida, o banco pode ficar parcialmente migrado.'],
        'migrate:rollback' => ['risk' => 'destructive', 'confirm' => 'typed', 'usage' => 'migrate:rollback [--step=1..10]', 'description' => 'Desfaz o último lote (ou N lotes) de migrations.', 'warning' => 'Remove as tabelas e colunas criadas pelas migrations revertidas, junto com os seus dados.'],
        'make:migration'   => ['risk' => 'low', 'confirm' => null, 'usage' => 'make:migration {nome} | --create=tabela | --table=tabela', 'description' => 'Cria um arquivo de migration em database/migrations.'],
        'make:model'       => ['risk' => 'low', 'confirm' => null, 'usage' => 'make:model [caminho] {nome} [-m] [--prefix=] [--table=] [--no-uuid]', 'description' => 'Cria um model (e opcionalmente a migration).'],
        'make:handler'     => ['risk' => 'low', 'confirm' => null, 'usage' => 'make:handler [caminho] {nome}', 'description' => 'Cria um handler.'],
        'make:middleware'  => ['risk' => 'low', 'confirm' => null, 'usage' => 'make:middleware {nome} [--alias=]', 'description' => 'Cria um middleware em app/http/middlewares.'],
        'make:job'         => ['risk' => 'low', 'confirm' => null, 'usage' => 'make:job {nome}', 'description' => 'Cria um job em app/shared/jobs.'],
        'make:data'        => ['risk' => 'low', 'confirm' => null, 'usage' => 'make:data {nome}', 'description' => 'Cria uma classe data em app/http/data.'],
        'cache:clear'      => ['risk' => 'medium', 'confirm' => null, 'usage' => 'cache:clear', 'description' => 'Limpa o cache de views e do framework.', 'warning' => 'O cache da licença é preservado.'],
        'cache:compile'    => ['risk' => 'medium', 'confirm' => null, 'usage' => 'cache:compile', 'description' => 'Gera o cache de rotas e configurações.', 'warning' => 'Em produção, alterações em config/ e em rotas só passam a valer depois de recompilar ou limpar o cache.'],
        'cron:run'         => ['risk' => 'low', 'confirm' => null, 'usage' => 'cron:run', 'description' => 'Coloca na fila os jobs agendados para este minuto.'],
        'jobs:run'         => ['risk' => 'medium', 'confirm' => null, 'usage' => 'jobs:run', 'description' => 'Processa os jobs pendentes da fila.', 'warning' => 'Processa até 100 jobs nesta requisição. Jobs demorados podem exceder o limite de tempo da hospedagem — o ideal é agendar no cron do cPanel.'],
    ];

    /** Existem no CLI, mas são bloqueados no Studio. */
    private const BLOCKED = [
        'migrate:reset'   => 'apaga todos os dados do MUCRM',
        'migrate:refresh' => 'apaga todos os dados do MUCRM',
        'migrate:fresh'   => 'apaga e recria todas as tabelas do MUCRM',
    ];

    /** Comandos que só leem: não usam a trava do terminal. */
    private const READ_ONLY = ['help', 'migrate:status'];

    private readonly application $application;

    public function __construct(?application $application = null)
    {
        $this->application = $application ?? new application();
    }

    /**
     * Comandos que o Studio pode executar (para autocomplete e ajuda).
     *
     * @return list<array{name: string, description: string, usage: string, risk: string, confirmation: string, warning: string|null}>
     */
    public function commands(): array
    {
        $list = [];

        foreach (self::COMMANDS as $name => $policy) {
            if ($name !== 'help' && !$this->application->has($name)) {
                continue;
            }

            $list[] = [
                'name'         => $name,
                'description'  => $policy['description'],
                'usage'        => $policy['usage'],
                'risk'         => $policy['risk'],
                'confirmation' => $policy['confirm'] ?? 'none',
                'warning'      => $policy['warning'] ?? null,
            ];
        }

        return $list;
    }

    /**
     * Valida e executa uma linha de comando.
     *
     * Comandos com confirmação: a primeira chamada (sem token) devolve
     * ['confirmation' => [...]]; a segunda precisa do token e, se exigido, do nome
     * do comando digitado.
     *
     * @return array<string, mixed>
     */
    public function run(string $line, ?string $token = null, ?string $typed = null): array
    {
        [$command, $args] = $this->inspect($line);

        $normalized = trim($command . ' ' . implode(' ', $args));
        $policy     = self::COMMANDS[$command];

        if ($policy['confirm'] !== null) {
            if ($token === null || $token === '') {
                return ['confirmation' => $this->issue_token($normalized, $command, $policy)];
            }

            $this->consume_token($token, $normalized, $command, $policy['confirm'] === 'typed' ? $typed : null);
        }

        return $this->execute($command, $args, $normalized);
    }

    /**
     * Valida a linha sem executar nada: comando permitido e argumentos aceitos.
     * Tentativas recusadas são registradas no log.
     *
     * @return array{0: string, 1: list<string>}
     */
    public function inspect(string $line): array
    {
        try {
            [$command, $args] = $this->parse($line);
            $this->validate($command, $args);

            return [$command, $args];
        } catch (studio_exception $e) {
            $this->audit('blocked', mb_substr($line, 0, self::MAX_LINE), ['reason' => $e->getMessage()]);

            throw $e;
        }
    }

    /**
     * Separa a linha em comando e argumentos. O prefixo "php mucrm" é opcional.
     *
     * @return array{0: string, 1: list<string>}
     */
    private function parse(string $line): array
    {
        $line = trim($line);

        if ($line === '' || strlen($line) > self::MAX_LINE || preg_match('/[\x00-\x1F\x7F]/', $line)) {
            throw studio_exception::terminal('Comando inválido.');
        }

        $tokens = preg_split('/\s+/', $line) ?: [];

        if (strtolower($tokens[0]) === 'php') {
            if (strtolower($tokens[1] ?? '') !== 'mucrm') {
                throw studio_exception::terminal('Somente comandos do MUCRM podem ser executados (php mucrm …).', 403);
            }

            $tokens = array_slice($tokens, 2);
        } elseif (strtolower($tokens[0]) === 'mucrm') {
            $tokens = array_slice($tokens, 1);
        }

        if ($tokens === []) {
            return ['help', []];
        }

        if (count($tokens) > self::MAX_TOKENS + 1) {
            throw studio_exception::terminal('Argumentos demais.');
        }

        foreach ($tokens as $token) {
            if (preg_match('/^[A-Za-z0-9_:.\/=\-]+$/', $token) !== 1) {
                throw studio_exception::terminal("Caractere não permitido em \"{$token}\".");
            }
        }

        $command = strtolower(array_shift($tokens));

        if (isset(self::BLOCKED[$command])) {
            throw studio_exception::terminal("O comando {$command} é bloqueado no MUCRM Studio (" . self::BLOCKED[$command] . '). Use o terminal do servidor se realmente precisar.', 403);
        }

        if (!isset(self::COMMANDS[$command]) || ($command !== 'help' && !$this->application->has($command))) {
            throw studio_exception::terminal("Comando desconhecido ou não permitido: {$command}. Digite help para ver os comandos.", 403);
        }

        return [$command, array_values($tokens)];
    }

    /**
     * Regras de argumentos por comando (o Studio é mais restritivo que o CLI).
     *
     * @param list<string> $args
     */
    private function validate(string $command, array $args): void
    {
        foreach ($args as $arg) {
            if (str_starts_with($arg, '--path')) {
                throw studio_exception::terminal('--path não é permitido no MUCRM Studio.', 403);
            }

            if (in_array($arg, ['--pretend', '--force'], true)) {
                throw studio_exception::terminal("{$arg} não é permitido no MUCRM Studio.", 403);
            }
        }

        [$positionals, $flags] = $this->split($args);

        match ($command) {
            'help', 'migrate:status', 'migrate', 'cache:clear', 'cache:compile', 'cron:run', 'jobs:run'
                => $this->expect($positionals, $flags, 0, 0, []),
            'migrate:rollback' => $this->validate_rollback($positionals, $flags),
            'make:migration'   => $this->validate_make_migration($positionals, $flags),
            'make:model'       => $this->validate_make_path('make:model', $positionals, $flags, ['-m' => null, '--migration' => null, '--no-uuid' => null, '--prefix' => self::NAME, '--table' => self::NAME]),
            'make:handler'     => $this->validate_make_path('make:handler', $positionals, $flags, []),
            'make:middleware'  => $this->validate_make_fixed('app/http/middlewares', $positionals, $flags, ['--alias' => '/^[a-z0-9_:.\-]{1,64}$/']),
            'make:job'         => $this->validate_make_fixed('app/shared/jobs', $positionals, $flags, []),
            'make:data'        => $this->validate_make_fixed('app/http/data', $positionals, $flags, []),
        };
    }

    /**
     * @param list<string> $args
     * @return array{0: list<string>, 1: array<string, string|null>}
     */
    private function split(array $args): array
    {
        $positionals = [];
        $flags       = [];

        foreach ($args as $arg) {
            if (str_starts_with($arg, '-')) {
                [$name, $value] = array_pad(explode('=', $arg, 2), 2, null);
                $flags[$name]   = $value;
            } else {
                $positionals[] = $arg;
            }
        }

        return [$positionals, $flags];
    }

    /**
     * @param list<string> $positionals
     * @param array<string, string|null> $flags
     * @param array<string, string|null> $allowed flag => regex do valor (null = flag sem valor)
     */
    private function expect(array $positionals, array $flags, int $min, int $max, array $allowed): void
    {
        if (count($positionals) < $min || count($positionals) > $max) {
            throw studio_exception::terminal('Quantidade de argumentos inválida. Consulte o uso do comando.');
        }

        foreach ($flags as $name => $value) {
            if (!array_key_exists($name, $allowed)) {
                throw studio_exception::terminal("Opção não permitida: {$name}.");
            }

            $pattern = $allowed[$name];

            if ($pattern === null ? $value !== null : ($value === null || preg_match($pattern, $value) !== 1)) {
                throw studio_exception::terminal("Valor inválido para {$name}.");
            }
        }
    }

    private function validate_rollback(array $positionals, array $flags): void
    {
        $this->expect($positionals, $flags, 0, 0, ['--step' => '/^(10|[1-9])$/']);
    }

    private function validate_make_migration(array $positionals, array $flags): void
    {
        $this->expect($positionals, $flags, 0, 1, ['--create' => self::NAME, '--table' => self::NAME]);

        if ($positionals === [] && !isset($flags['--create']) && !isset($flags['--table'])) {
            throw studio_exception::terminal('Informe o nome da migration, --create=tabela ou --table=tabela.');
        }

        if ($positionals !== []) {
            $this->assert_name($positionals[0]);
        }

        $this->assert_destination('database/migrations');
    }

    private function validate_make_fixed(string $destination, array $positionals, array $flags, array $allowed): void
    {
        $this->expect($positionals, $flags, 1, 1, $allowed);
        $this->assert_name($positionals[0]);
        $this->assert_destination($destination);
    }

    /**
     * make:model / make:handler aceitam um caminho opcional. O destino é calculado
     * como os próprios comandos fazem e precisa ser permitido pela política do Studio
     * (ex.: modules/studio, engine/… são recusados).
     */
    private function validate_make_path(string $command, array $positionals, array $flags, array $allowed): void
    {
        $this->expect($positionals, $flags, 1, 2, $allowed);
        $this->assert_name($positionals[count($positionals) - 1]);

        if (count($positionals) === 1) {
            $this->assert_destination($command === 'make:model' ? 'app/shared/models' : 'app/http');

            return;
        }

        try {
            $segments = scaffolding::path_segments($positionals[0]);
        } catch (\InvalidArgumentException) {
            throw studio_exception::terminal('Caminho inválido.');
        }

        if ($segments === []) {
            throw studio_exception::terminal('Caminho inválido.');
        }

        if ($segments[0] === 'modules') {
            if (count($segments) < 2) {
                throw studio_exception::terminal("Use: {$command} modules/{modulo} {nome}");
            }

            $destination = 'app/modules/' . $segments[1] . '/' . ($command === 'make:model' ? 'models' : 'handlers')
                . (count($segments) > 2 ? '/' . implode('/', array_slice($segments, 2)) : '');
        } elseif ($command === 'make:model') {
            $destination = 'app/' . implode('/', $segments) . '/models';
        } else {
            $destination = 'app/http/' . implode('/', $segments);
        }

        $this->assert_destination($destination);
    }

    private function assert_name(string $name): void
    {
        if (preg_match(self::NAME, $name) !== 1) {
            throw studio_exception::terminal("Nome inválido: {$name}. Use letras, números e _ (ex.: user_data).");
        }
    }

    private function assert_destination(string $relative): void
    {
        if (!studio_policy::allows($relative, true)) {
            throw studio_exception::terminal("Destino não permitido pelo MUCRM Studio: {$relative}.", 403);
        }
    }

    /* ------------------------------------------------------------ confirmação */

    private function issue_token(string $normalized, string $command, array $policy): array
    {
        $tokens = $this->live_tokens();
        $token  = bin2hex(random_bytes(16));

        $tokens[$token] = [
            'hash'    => hash('sha256', $normalized),
            'expires' => time() + self::TOKEN_TTL,
        ];

        session::set(self::SESSION, $tokens);

        return [
            'token'      => $token,
            'command'    => $normalized,
            'typed'      => $policy['confirm'] === 'typed',
            'expires_in' => self::TOKEN_TTL,
            'message'    => $policy['warning'] ?? 'Confirme a execução do comando.',
            'expected'   => $policy['confirm'] === 'typed' ? $command : null,
        ];
    }

    /**
     * Valida e consome o token: uso único, vinculado à sessão e ao comando exato.
     */
    private function consume_token(string $token, string $normalized, string $command, ?string $typed): void
    {
        $tokens = $this->live_tokens();
        $entry  = $tokens[$token] ?? null;

        // Uso único: removido mesmo se a validação falhar.
        unset($tokens[$token]);
        session::set(self::SESSION, $tokens);

        if ($entry === null) {
            $this->audit('blocked', $normalized, ['reason' => 'token inválido, expirado ou já utilizado']);

            throw studio_exception::terminal('Confirmação expirada ou inválida. Execute o comando novamente.', 409);
        }

        if (!hash_equals($entry['hash'], hash('sha256', $normalized))) {
            $this->audit('blocked', $normalized, ['reason' => 'token de outro comando']);

            throw studio_exception::terminal('A confirmação não corresponde a este comando. Execute o comando novamente.', 409);
        }

        if ($typed !== null && trim($typed) !== $command) {
            $this->audit('blocked', $normalized, ['reason' => 'confirmação digitada incorreta']);

            throw studio_exception::terminal("Para confirmar, digite exatamente: {$command}", 422);
        }

        // Comando com confirmação digitada exige o texto (não basta omitir o campo).
        if (self::COMMANDS[$command]['confirm'] === 'typed' && $typed === null) {
            throw studio_exception::terminal("Para confirmar, digite exatamente: {$command}", 422);
        }
    }

    /** @return array<string, array{hash: string, expires: int}> */
    private function live_tokens(): array
    {
        $tokens = session::get(self::SESSION, []);

        if (!is_array($tokens)) {
            return [];
        }

        return array_filter($tokens, static fn ($entry): bool => is_array($entry) && ($entry['expires'] ?? 0) >= time());
    }

    /* ------------------------------------------------------------ execução */

    /**
     * @param list<string> $args
     * @return array{command: string, exit_code: int, duration_ms: int, lines: list<array{stream: string, text: string}>}
     */
    private function execute(string $command, array $args, string $normalized): array
    {
        $lock = null;

        if (!in_array($command, self::READ_ONLY, true)) {
            $lock = $this->acquire_lock();

            if ($lock === null) {
                $this->audit('blocked', $normalized, ['reason' => 'outra execução em andamento']);

                throw studio_exception::terminal('Outro comando está em execução no terminal. Aguarde ele terminar.', 409);
            }

            // Navegador fechado no meio de uma migration não deve interromper o PHP.
            ignore_user_abort(true);
        }

        $argv = array_merge(['mucrm', $command], $args);

        // O migrate_command exige --force em produção; o Studio só chega aqui depois da
        // confirmação nos comandos que alteram o banco (migrate:status é só leitura).
        if ($this->is_production() && in_array($command, ['migrate', 'migrate:rollback', 'migrate:status'], true)) {
            $argv[] = '--force';
        }

        $out   = output::buffer();
        $start = hrtime(true);

        try {
            $code = $this->application->run($argv, $out);
        } finally {
            if (is_resource($lock)) {
                flock($lock, LOCK_UN);
                fclose($lock);
            }
        }

        $duration = (int) round((hrtime(true) - $start) / 1e6);

        $this->audit($code === 0 ? 'executed' : 'failed', $normalized, ['exit_code' => $code, 'duration_ms' => $duration]);

        return [
            'command'     => $normalized,
            'exit_code'   => $code,
            'duration_ms' => $duration,
            'lines'       => $out->lines(),
        ];
    }

    /** @return resource|null */
    private function acquire_lock()
    {
        $handle = @fopen(storage_path('framework/studio-terminal.lock'), 'c');

        if ($handle === false) {
            throw studio_exception::terminal('Não foi possível criar a trava do terminal em storage/framework (verifique a permissão de escrita).', 500);
        }

        if (!flock($handle, LOCK_EX | LOCK_NB)) {
            fclose($handle);

            return null;
        }

        return $handle;
    }

    private function is_production(): bool
    {
        return strtolower((string) config('system.environment', 'local')) === 'production';
    }

    /**
     * Registro no log do MUCRM (storage/logs/studio_terminal.log). Sem tokens nem conteúdo sensível.
     */
    private function audit(string $result, string $command, array $context = []): void
    {
        try {
            $method = $result === 'executed' ? 'info' : 'warning';

            log::channel('studio_terminal')->{$method}("terminal {$result}: {$command}", $context + [
                // O login do admin do MUCRM não guarda identidade na sessão (apenas admin_session).
                'user' => session::has('admin_session') ? 'admin' : 'desconhecido',
                'ip'   => $_SERVER['REMOTE_ADDR'] ?? 'cli',
            ]);
        } catch (\Throwable) {
            // Falha ao gravar o log não interrompe o comando.
        }
    }
}
