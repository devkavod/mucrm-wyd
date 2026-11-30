
<?php
$serverInfo = [
    ['label' => 'Nome', 'value' => config('app.server.name')],
    ['label' => 'Versão', 'value' => config('app.server.version')],
    ['label' => 'Experiência', 'value' => config('app.server.experience') . 'x', 'highlight' => true],
    ['label' => 'Bug Bless', 'value' => config('app.server.bug_bless')],
    ['label' => 'Pontos Máximos', 'value' => number_format((float) config('app.server.max_points'), 0, ',', '.')],
    ['label' => 'Baús e Trocas', 'value' => 'Em todas as salas'],
    ['label' => 'Chaos Machine', 'value' => 'Ver vantagens'],
    ['label' => 'Drops', 'value' => '50'],
    ['label' => 'Monstros', 'value' => '40% Free - 60% VIP'],
    ['label' => 'PK', 'value' => 'Somente no NPC PK'],
    ['label' => 'Reset', 'value' => '/reset - Acumulativo'],
    ['label' => 'Spots', 'value' => 'Em todos os mapas'],
];

$mainEvents = [
    [
        'name' => 'Blood Castle',
        'description' => 'Invasão diária a cada 2 horas',
        'schedule' => 'Online',
        'color' => 'text-[#4CD07A]',
    ],
    [
        'name' => 'Castle Siege',
        'description' => 'Disputa pelo trono de Loren',
        'schedule' => 'Sábado 16h',
        'color' => 'text-[#FF4B57]',
    ],
    [
        'name' => 'Chaos Castle',
        'description' => 'Batalha de sobrevivência solo',
        'schedule' => 'Online',
        'color' => 'text-[#4CD07A]',
    ],
    [
        'name' => 'Crywolf Fortress',
        'description' => 'Batalha pela fortaleza de Crywolf',
        'schedule' => 'Desabilitado',
        'color' => 'text-[#CE583A]',
    ],
    [
        'name' => 'Devil Square',
        'description' => 'Evento de combate contra monstros',
        'schedule' => 'Habilitado',
        'color' => 'text-[#4CD07A]',
    ],
    [
        'name' => 'Red Dragon Invasion',
        'description' => 'Invasão de dragões vermelhos',
        'schedule' => 'Habilitado',
        'color' => 'text-[#4CD07A]',
    ],
    [
        'name' => 'Kalima',
        'description' => 'Acesso ao mapa de Kalima',
        'schedule' => 'Desabilitado',
        'color' => 'text-[#CE583A]',
    ],
    [
        'name' => 'Kantru / Maya',
        'description' => 'Batalha de Kantru',
        'schedule' => 'Desabilitado',
        'color' => 'text-[#CE583A]',
    ],
    [
        'name' => 'Loren Deep',
        'description' => 'Evento em Loren Deep',
        'schedule' => 'Desabilitado',
        'color' => 'text-[#CE583A]',
    ],
    [
        'name' => 'White Wizard',
        'description' => 'Invasão do White Wizard',
        'schedule' => 'Habilitado',
        'color' => 'text-[#4CD07A]',
    ],
];

$vipFeatures = [
    [
        'name' => 'Alterar Nickname',
        'free' => false,
        'silver' => true,
        'gold' => true,
    ],
    [
        'name' => 'Resets Acumulativos',
        'free' => true,
        'silver' => true,
        'gold' => true,
    ],
    [
        'name' => 'Master Reset',
        'free' => false,
        'silver' => false,
        'gold' => true,
    ],
];

$commands = [
    [
        'command' => '/online',
        'description' => 'Verifica se o servidor está online',
    ],
    [
        'command' => '/reset',
        'description' => 'Desabilitado.',
    ],
    [
        'command' => 'Reset',
        'description' => 'Reseta somente no NPC.',
    ],
    [
        'command' => '/attack',
        'description' => 'Habilitado.',
    ],
    [
        'command' => '/offattack',
        'description' => 'Desabilitado.',
    ],
    [
        'command' => '/Loja',
        'description' => 'ALT + Direito.',
    ],
    [
        'command' => '/zen',
        'description' => 'Habilitado.',
    ],
    [
        'command' => '/bau',
        'description' => 'Mudar baú. Ex: /bau 2.',
    ],
    [
        'command' => '/pkclear',
        'description' => 'Desabilitado.',
    ],
    [
        'command' => '/evo',
        'description' => 'Habilitado.',
    ],
    [
        'command' => '/skin',
        'description' => 'Somente GM/ADMs.',
    ],
];

?>

<div class="min-w-0 border border-[#4A1418] bg-[#1A0709] p-4 text-[#E2CFC8]">

    <div>

        <?= view('_components.web.title', ['title' => 'Informações Gerais']) ?>

        <p class="mt-3 text-xs leading-5 text-[#A8877F]">
            Conheça as configurações, eventos e benefícios disponíveis no servidor.
        </p>

    </div>

    <div class="mt-5 space-y-5">

        <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">

            <section class="min-w-0 border border-[#4A1418] bg-[#1A0709]">

                <div class="flex items-center justify-between gap-3 border-b border-[#4A1418] bg-[#22090C] px-4 py-3">

                    <h2 class="text-sm font-semibold uppercase tracking-wide text-[#A8877F]">
                        Servidor
                    </h2>

                    <span class="text-xs font-semibold text-[#FF4B57]">
                        Informações
                    </span>

                </div>

                <div class="space-y-1 p-3">

                    <?php foreach ($serverInfo as $info): ?>

                        <div class="flex min-h-10 items-center justify-between gap-3 bg-[#260A0E] px-3 py-2">

                            <span class="min-w-0 text-xs text-[#E2CFC8]">
                                <?= e($info['label']) ?>
                            </span>

                            <span class="min-w-0 break-words text-right text-xs font-semibold <?= !empty($info['highlight']) ? 'text-[#FF4B57]' : 'text-[#F3E3DC]' ?>">
                                <?= e($info['value']) ?>
                            </span>

                        </div>

                    <?php endforeach; ?>

                </div>

            </section>

            <section class="min-w-0 border border-[#4A1418] bg-[#1A0709]">

                <div class="flex items-center justify-between gap-3 border-b border-[#4A1418] bg-[#22090C] px-4 py-3">

                    <h2 class="text-sm font-semibold uppercase tracking-wide text-[#A8877F]">
                        Eventos Principais
                    </h2>

                    <span class="text-xs font-semibold text-[#FF4B57]">
                        Eventos
                    </span>

                </div>

                <div class="space-y-1 p-3">

                    <?php foreach ($mainEvents as $event): ?>

                        <div class="flex min-h-14 items-center justify-between gap-3 bg-[#260A0E] px-3 py-2">

                            <div class="min-w-0 flex-1">

                                <h3 class="text-xs font-semibold text-[#F3E3DC]">
                                    <?= e($event['name']) ?>
                                </h3>

                                <p class="mt-1 text-xs leading-5 text-[#9A7A73]">
                                    <?= e($event['description']) ?>
                                </p>

                            </div>

                            <span class="shrink-0 text-right text-xs font-bold <?= $event['color'] ?>">
                                <?= e($event['schedule']) ?>
                            </span>

                        </div>

                    <?php endforeach; ?>

                </div>

            </section>

        </div>


        <section class="min-w-0 border border-[#4A1418] bg-[#1A0709]">

            <div class="border-b border-[#4A1418] bg-[#22090C] px-4 py-3">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#A8877F]">
                    Comandos Principais
                </h2>

                <p class="mt-1 text-xs leading-5 text-[#9A7A73]">
                    Comandos disponíveis para utilização dentro do jogo.
                </p>

            </div>

            <div class="space-y-1 p-3">

                <?php foreach ($commands as $command): ?>

                    <div class="flex flex-col gap-3 bg-[#260A0E] p-3 sm:flex-row sm:items-center sm:gap-4">

                        <div class="shrink-0 sm:w-28">

                            <span class="inline-flex min-h-9 items-center justify-center border border-[#6B2228] bg-[#3A0F14] px-3 py-2 font-mono text-xs font-semibold text-[#FF4B57]">
                                <?= e($command['command']) ?>
                            </span>

                        </div>

                        <p class="min-w-0 text-xs leading-5 text-[#E2CFC8]">
                            <?= e($command['description']) ?>
                        </p>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>

    </div>

</div>
