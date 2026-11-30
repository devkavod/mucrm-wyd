<?php

if (file_exists(__DIR__ . '/install.lock')) {
    header('Location: /');

    exit;
}

$minPhpVersion   = '8.3';
$phpVersionValid = version_compare(PHP_VERSION, $minPhpVersion, '>=');
$ioncubeLoaded   = extension_loaded('ioncube') || function_exists('ioncube_loader_version');

$extensions = [
    'pdo_sqlsrv' => extension_loaded('pdo_sqlsrv'),
    'pdo_dblib'  => extension_loaded('pdo_dblib'),
    'pdo_mysql'  => extension_loaded('pdo_mysql'),
    'gd'         => extension_loaded('gd'),
    'intl'       => extension_loaded('intl'),
];

$sqlsrvReady = $extensions['pdo_sqlsrv'] || $extensions['pdo_dblib'];
$mysqlReady  = $extensions['pdo_mysql'];
?>
<!DOCTYPE html>
<html lang="pt-BR" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalador — MUCRM</title>
    <link rel="icon" href="./assets/images/favicon.png" type="image/png">
    <script src="../public/js/dist/tailwind.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Google Sans', sans-serif;
        }

        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-text-fill-color: #f4f4f5 !important;
            -webkit-box-shadow: 0 0 0px 1000px #09090b inset !important;
            transition: background-color 5000s ease-in-out 0s;t
        }

        .driver-card input:checked+.driver-face {
            border-color: rgba(244, 244, 245, 0.45);
            background: rgba(244, 244, 245, 0.04);
            box-shadow: 0 0 0 1px rgba(244, 244, 245, 0.08);
        }

        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fade-in 0.35s ease-out both;
        }
    </style>
</head>

<body class="min-h-screen bg-[#05060a] text-zinc-200 antialiased">
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -top-32 left-1/2 h-72 w-[42rem] -translate-x-1/2 rounded-full bg-zinc-100/[0.03] blur-3xl"></div>
        <div class="absolute bottom-0 right-0 h-64 w-64 rounded-full bg-emerald-500/[0.04] blur-3xl"></div>
    </div>

    <main class="relative mx-auto flex min-h-screen max-w-5xl items-center px-4 py-10">
        <div class="w-full animate-fade-in rounded-2xl border border-zinc-800/80 bg-zinc-950/90 shadow-[0_0_60px_rgba(0,0,0,0.55)] backdrop-blur">
            <div class="border-b border-zinc-800/80 px-6 py-6 sm:px-8">
                <div class="flex flex-col items-start gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-4">
                        <img src="assets/images/logo.png" alt="MUCRM" class="h-12 w-auto drop-shadow-[0_0_20px_rgba(255,255,255,0.06)]">
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-zinc-500">MUCRM Game Framework</p>
                            <h1 class="text-xl font-semibold tracking-tight text-zinc-50">Assistente de instalação</h1>
                        </div>
                    </div>
                    <p class="max-w-sm text-xs leading-relaxed text-zinc-500">
                        Escolha o banco, informe a conexão e a licença. O instalador grava a config e roda as migrations do Engine.
                    </p>
                </div>
            </div>

            <div class="grid gap-0 lg:grid-cols-[0.95fr_1.35fr]">
                <aside class="border-b border-zinc-800/80 p-6 lg:border-b-0 lg:border-r lg:p-8">
                    <h2 class="mb-4 text-[10px] font-bold uppercase tracking-[0.18em] text-zinc-500">Pré-requisitos</h2>

                    <div class="space-y-2">
                        <div class="flex items-center justify-between  rounded border <?= $phpVersionValid ? 'border-emerald-500/20 bg-emerald-500/[0.03]' : 'border-rose-500/20 bg-rose-500/[0.03]' ?> px-3.5 py-3">
                            <div>
                                <p class="text-xs font-medium text-zinc-300">PHP <?= $minPhpVersion ?>+</p>
                                <p class="text-[11px] text-zinc-500"><?= PHP_VERSION ?></p>
                            </div>
                            <span class=" rounded px-2 py-0.5 text-[10px] font-bold uppercase <?= $phpVersionValid ? 'bg-emerald-500/10 text-emerald-400' : 'bg-rose-500/10 text-rose-400' ?>">
                                <?= $phpVersionValid ? 'OK' : 'Fail' ?>
                            </span>
                        </div>

                        <?php foreach ($extensions as $ext => $loaded): ?>
                            <div class="flex items-center justify-between  rounded border <?= $loaded ? 'border-emerald-500/15 bg-zinc-900/50' : 'border-zinc-800 bg-zinc-900/30' ?> px-3.5 py-2.5">
                                <span class=" text-[11px] text-zinc-400"><?= $ext ?></span>
                                <span class="text-[10px] font-bold uppercase <?= $loaded ? 'text-emerald-400' : 'text-zinc-600' ?>">
                                    <?= $loaded ? 'Ativa' : 'Off' ?>
                                </span>
                            </div>
                        <?php endforeach; ?>

                        <div class="flex items-center justify-between  rounded border <?= $ioncubeLoaded ? 'border-emerald-500/15 bg-zinc-900/50' : 'border-zinc-800 bg-zinc-900/30' ?> px-3.5 py-2.5">
                            <span class=" text-[11px] text-zinc-400">ioncube_loader</span>
                            <span class="text-[10px] font-bold uppercase <?= $ioncubeLoaded ? 'text-emerald-400' : 'text-zinc-600' ?>">
                                <?= $ioncubeLoaded ? 'Ativa' : 'Off' ?>
                            </span>
                        </div>
                    </div>
                </aside>

                <section class="p-6 lg:p-8">
                    <form action="installer.php" method="POST" id="install-form" class="space-y-6">
                        <div>
                            <h2 class="mb-3 text-[10px] font-bold uppercase tracking-[0.18em] text-zinc-500">1. Banco de dados</h2>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <label class="driver-card cursor-pointer">
                                    <input type="radio" name="driver" value="sqlsrv" class="peer sr-only" <?= $sqlsrvReady ? 'checked' : ($mysqlReady ? '' : 'checked') ?> <?= $sqlsrvReady ? '' : 'disabled' ?>>
                                    <div class="driver-face  rounded border border-zinc-800 bg-zinc-900/40 p-4 transition">
                                        <div class="flex items-center justify-between">
                                            <p class="text-sm font-semibold text-zinc-100">SQL Server</p>
                                            <span class=" rounded px-1.5 py-0.5 text-[9px] font-bold uppercase <?= $sqlsrvReady ? 'bg-emerald-500/10 text-emerald-400' : 'bg-rose-500/10 text-rose-400' ?>">
                                                <?= $sqlsrvReady ? 'Pronto' : 'Sem driver' ?>
                                            </span>
                                        </div>
                                        <p class="mt-1.5 text-[11px] leading-relaxed text-zinc-500">sqlsrv / dblib · porta 1433</p>
                                    </div>
                                </label>

                                <label class="driver-card cursor-pointer">
                                    <input type="radio" name="driver" value="mysql" class="peer sr-only" <?= (!$sqlsrvReady && $mysqlReady) ? 'checked' : '' ?> <?= $mysqlReady ? '' : 'disabled' ?>>
                                    <div class="driver-face  rounded border border-zinc-800 bg-zinc-900/40 p-4 transition">
                                        <div class="flex items-center justify-between">
                                            <p class="text-sm font-semibold text-zinc-100">MySQL</p>
                                            <span class=" rounded px-1.5 py-0.5 text-[9px] font-bold uppercase <?= $mysqlReady ? 'bg-emerald-500/10 text-emerald-400' : 'bg-rose-500/10 text-rose-400' ?>">
                                                <?= $mysqlReady ? 'Pronto' : 'Sem driver' ?>
                                            </span>
                                        </div>
                                        <p class="mt-1.5 text-[11px] leading-relaxed text-zinc-500">pdo_mysql · porta 3306</p>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div>
                            <h2 class="mb-3 text-[10px] font-bold uppercase tracking-[0.18em] text-zinc-500">2. Conexão</h2>
                            <div class="grid gap-3 sm:grid-cols-3">
                                <div class="sm:col-span-2">
                                    <label for="ip" class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-zinc-400">Host / IP</label>
                                    <input type="text" id="ip" name="ip" value="127.0.0.1" required
                                        class="w-full rounded border border-zinc-800 bg-zinc-900 px-3 py-2.5 text-xs text-zinc-100 placeholder-zinc-600 outline-none transition focus:border-zinc-500">
                                </div>
                                <div>
                                    <label for="port" class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-zinc-400">Porta</label>
                                    <input type="text" id="port" name="port" value="1433" required
                                        class="w-full rounded border border-zinc-800 bg-zinc-900 px-3 py-2.5 text-center text-xs text-zinc-100 outline-none transition focus:border-zinc-500">
                                </div>
                            </div>

                            <div class="mt-3 grid gap-3 sm:grid-cols-3">
                                <div>
                                    <label for="dbname" class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-zinc-400">Database</label>
                                    <input type="text" id="dbname" name="dbname" value="MuOnline" required
                                        class="w-full rounded border border-zinc-800 bg-zinc-900 px-3 py-2.5 text-xs text-zinc-100 outline-none transition focus:border-zinc-500">
                                </div>
                                <div>
                                    <label for="username" class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-zinc-400">Usuário</label>
                                    <input type="text" id="username" name="username" value="sa" required
                                        class="w-full rounded border border-zinc-800 bg-zinc-900 px-3 py-2.5 text-xs text-zinc-100 outline-none transition focus:border-zinc-500">
                                </div>
                                <div>
                                    <label for="password" class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-zinc-400">Senha</label>
                                    <input type="password" id="password" name="password" placeholder="••••••••"
                                        class="w-full rounded border border-zinc-800 bg-zinc-900 px-3 py-2.5 text-xs text-zinc-100 placeholder-zinc-700 outline-none transition focus:border-zinc-500">
                                </div>
                            </div>
                        </div>

                        <div>
                            <h2 class="mb-3 text-[10px] font-bold uppercase tracking-[0.18em] text-zinc-500">3. Licença</h2>
                            <label for="license_key" class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-zinc-400">License Master Key</label>
                            <input type="text" id="license_key" name="license_key" placeholder="mucrm-key-..." required
                                class="w-full rounded border border-zinc-800 bg-zinc-900 px-3 py-2.5  text-xs text-zinc-100 placeholder-zinc-600 outline-none transition focus:border-zinc-500">
                        </div>

                        <button type="submit"
                            class="w-full  rounded bg-zinc-100 px-4 py-3.5 text-xs font-bold uppercase tracking-[0.14em] text-zinc-950 shadow-lg shadow-black/20 transition hover:bg-white">
                            Instalar MUCRM
                        </button>
                    </form>
                </section>
            </div>
        </div>
    </main>

    <script src="./assets/js/jquery.js"></script>
    <script src="./assets/js/install.js"></script>
</body>

</html>