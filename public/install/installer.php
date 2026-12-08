<?php

/**
 * Instalador MUCRM — grava a conexão e executa database/migrations.
 */

header('Content-Type: application/json; charset=utf-8');

/**
 * Resposta JSON padronizada do instalador.
 */
function installResponse(
    string $title,
    string $message,
    string $icon = 'error',
    bool $clear = false,
    string $redirect = ''
): void {
    echo json_encode([
        'title'    => $title,
        'message'  => $message,
        'icon'     => $icon,
        'clear'    => $clear,
        'refresh'  => false,
        'redirect' => $redirect,
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

/**
 * Resolve o driver PDO efetivo (sqlsrv|dblib|mysql).
 */
function resolvePdoDriver(string $selected): string
{
    if ($selected === 'mysql') {
        if (!extension_loaded('pdo_mysql')) {
            throw new Exception('Extensão pdo_mysql não está disponível neste PHP.');
        }

        return 'mysql';
    }

    if (extension_loaded('pdo_dblib')) {
        return 'dblib';
    }

    if (extension_loaded('pdo_sqlsrv')) {
        return 'sqlsrv';
    }

    throw new Exception('Nenhum driver SQL Server disponível (pdo_sqlsrv / pdo_dblib).');
}

/**
 * Cria a conexão PDO (smoke test antes de gravar config).
 */
function createPdoConnection(
    string $pdoDriver,
    string $host,
    string $port,
    string $database,
    string $username,
    string $password
): PDO {
    if ($pdoDriver === 'mysql') {
        $dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";
    } elseif ($pdoDriver === 'dblib') {
        $dsn = "dblib:host={$host}:{$port};dbname={$database}";
    } else {
        $dsn = "sqlsrv:Server={$host},{$port};Database={$database}";
    }

    return new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
}

/**
 * Atualiza config/system.php com a conexão e gera a app_key da instalação.
 */
function updateSystemConfigFile(
    string $configDriver,
    string $host,
    string $port,
    string $database,
    string $username,
    string $password
): void {
    $configPath = dirname(__DIR__, 2) . '/config/system.php';

    if (!file_exists($configPath)) {
        throw new Exception('Arquivo config/system.php não encontrado.');
    }

    $config = include $configPath;

    if (!is_array($config)) {
        throw new Exception('O arquivo system.php não retornou um array válido.');
    }

    // Chave própria de cada instalação: assina os jobs da fila (system.app_key).
    unset($config['license']);
    $config['app_key']             = bin2hex(random_bytes(32));
    $config['database']['default'] = $configDriver;

    $connection = [
        'driver'   => $configDriver === 'dblib' ? 'dblib' : $configDriver,
        'host'     => $host,
        'port'     => (string) $port,
        'database' => $database,
        'username' => $username,
        'password' => (string) $password,
    ];

    if ($configDriver === 'mysql') {
        $config['database']['mysql']['connection'] = $connection;
    } else {
        $config['database']['sqlsrv']['connection'] = array_merge($connection, [
            'driver' => 'sqlsrv',
        ]);

        if ($configDriver === 'dblib') {
            if (!isset($config['database']['dblib'])) {
                $config['database']['dblib'] = ['connection' => []];
            }
            $config['database']['dblib']['connection'] = $connection;
        }
    }

    $export = var_export($config, true);
    $export = preg_replace("/array\s*\(/", '[', $export);
    $export = preg_replace("/\),/", '],', $export);
    $export = rtrim($export, ')') . ']';

    file_put_contents($configPath, "<?php\n\nreturn " . $export . ";\n");
}

/**
 * Evita boot com config.php compilado desatualizado.
 */
function clearCompiledConfigCache(): void
{
    $cacheFile = dirname(__DIR__, 2) . '/storage/framework/cache/config.php';

    if (is_file($cacheFile)) {
        @unlink($cacheFile);
    }
}

/**
 * Boot mínimo do Engine + execução das migrations pendentes.
 *
 * @return list<string>
 */
function runInstallMigrations(): array
{
    // O instalador fica em public/install: a raiz do projeto está dois níveis acima.
    $base = dirname(__DIR__, 2);
    $autoload = $base . '/vendor/autoload.php';

    if (!is_file($autoload)) {
        throw new Exception('vendor/autoload.php não encontrado. Rode composer install antes de instalar.');
    }

    require_once $autoload;

    clearCompiledConfigCache();

    MUCRM\engine\foundation\autoload_runtime::boot($base);

    $migrator = new MUCRM\engine\database\migrations\migrator();

    return $migrator->run();
}

// ---------------------------------------------------------------------------
// Entry
// ---------------------------------------------------------------------------

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    installResponse('Erro', 'Método não permitido. Use POST.', 'error');
}

if (file_exists(__DIR__ . '/install.lock')) {
    installResponse('Já instalado', 'O sistema já foi instalado. Remova install.lock para reinstalar.', 'error');
}

$selectedDriver = strtolower(trim((string) ($_POST['driver'] ?? 'sqlsrv')));
$host           = trim((string) ($_POST['ip'] ?? ''));
$port           = trim((string) ($_POST['port'] ?? ''));
$database       = trim((string) ($_POST['dbname'] ?? ''));
$username       = trim((string) ($_POST['username'] ?? ''));
$password       = (string) ($_POST['password'] ?? '');

if (!in_array($selectedDriver, ['sqlsrv', 'mysql'], true)) {
    installResponse('Erro', 'Driver inválido. Selecione SQL Server ou MySQL.', 'error');
}

if ($host === '' || $port === '' || $database === '' || $username === '') {
    installResponse('Erro', 'Preencha todos os campos obrigatórios (incluindo usuário).', 'error');
}

try {
    $pdoDriver = resolvePdoDriver($selectedDriver);
    createPdoConnection($pdoDriver, $host, $port, $database, $username, $password);

    $configDriver = $pdoDriver;
    updateSystemConfigFile($configDriver, $host, $port, $database, $username, $password);

    runInstallMigrations();

    file_put_contents(__DIR__ . '/install.lock', date('Y-m-d\TH:i:s'));

    installResponse(
        'Tudo certo',
        'Instalação concluída com sucesso.',
        'success',
        true,
        '/'
    );
} catch (PDOException $e) {
    installResponse(
        'Erro na conexão',
        'Não foi possível conectar ou executar SQL. ' . $e->getMessage(),
        'error'
    );
} catch (Throwable $e) {
    installResponse('Erro', $e->getMessage(), 'error');
}
