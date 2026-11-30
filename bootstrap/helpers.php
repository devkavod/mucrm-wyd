<?php

/**
 * Retorna o avatar do usuário, caso não existe retorna o default.
 * Uso: avatar(caminho da imagem)
 *
 * @param string|null $imagem
 * @return string
 */
function avatar(?string $imagem): string
{
    return (!empty($imagem)) ? asset("platform/avatar/{$imagem}") : asset("platform/avatar/no-avatar.png");
}

/**
 * Retorna o emblema da guild.
 * Uso: mark(hexa da guild)
 *
 * @param string|null $hexa
 * @return string
 */
function mark(string $hexa, int $size): string
{
    if (class_exists(\MUCRM\shared\services\guild_mark::class)) {
        return \MUCRM\shared\services\guild_mark::get($hexa, $size);
    }

    return asset('platform/guildmark/default.gif');
}

/**
 * Retorna a imagem do item.
 * Uso: item_image(id do item)
 *
 * @param string|null $imagem
 * @return string
 */
function item_image(?string $imagem): string
{
    return (!empty($imagem)) ? asset("platform/items/{$imagem}") : asset("platform/items/no-photo.png");
}

/**
 * Nome de exibição do item (Fenrir usa Protection/Destruction/Illusion do hex).
 */
function item_display_name(?string $baseName, array $details = []): string
{
    if (!empty($details['is_fenrir'])) {
        return \MUCRM\shared\services\vault\support\item_identity::fenrirLabel(
            (string) ($details['fenrir_type'] ?? 'red')
        );
    }

    return $baseName ?: 'Item';
}

/**
 * Renderiza uma linha do tooltip de item já colorida conforme o tipo da opção.
 * Cores via style inline: o HTML é injetado com Alpine x-html e o Tailwind
 * (CDN/purge) não enxerga classes dinâmicas — por isso as cores “sumiam”.
 *
 * @param string $text Texto da opção.
 * @param string $key Chave retornada pelo ItemTooltipBuilder.
 * @param bool $isExcellent Se o item possui opções excelentes.
 * @return string
 */
function item_tooltip_line(string $text, string $key, bool $isExcellent = false): string
{
    $line = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');

    if (str_starts_with($key, 'fenrir_type')) {
        $color = match ($key) {
            'fenrir_type_golden' => '#facc15',
            'fenrir_type_black'  => '#d4d4d8',
            'fenrir_type_blue'   => '#60a5fa',
            default              => '#f87171',
        };

        return '<p style="color:' . $color . ';font-weight:700;letter-spacing:0.025em">' . $line . '</p>';
    }

    $color  = '#d4d4d8';
    $weight = '400';
    $extra  = '';

    switch (true) {
        case $key === 'fenrir_stats':
            $color  = '#fdba74';
            $weight = '600';
            break;
        case $key === 'wing_stats':
            $color = '#e4e4e7';
            break;
        case $key === 'skill':
            $color  = '#e4e4e7';
            $weight = '600';
            break;
        case $key === 'attack_power':
            $color = '#e4e4e7';
            break;
        case $key === 'ancient_header':
            $color  = '#eab308';
            $weight = '700';
            $extra  = 'margin-top:0.5rem;margin-bottom:0.125rem;font-size:0.75rem;letter-spacing:0.05em';
            break;
        case $key === 'ancient_options':
            $color  = '#67e8f9';
            $weight = '500';
            break;
        case $key === 'harmony':
            $color  = '#e879f9';
            $weight = '600';
            break;
        case $key === 'options_380':
            $color  = '#fcd34d';
            $weight = '600';
            break;
        case $key === 'quantity':
            $color  = '#d4af37';
            $weight = '700';
            break;
        case in_array($key, ['sockets', 'bonus_socket'], true):
            $color  = '#34d399';
            $weight = '600';
            break;
        case $key === 'class_requirements':
            $color = '#f87171';
            $extra = 'margin-top:0.25rem';
            break;
        case $key === 'excellent':
        case $key === 'luck':
        case $key === 'additional':
            $color  = '#60a5fa';
            $weight = '600';
            break;
        default:
            $color = '#d4d4d8';
            break;
    }

    $style = 'color:' . $color . ';font-weight:' . $weight;
    if ($extra !== '') {
        $style .= ';' . $extra;
    }

    return '<p style="' . $style . '">' . $line . '</p>';
}

/**
 * Summary of getStaffs
 * @return array{name: mixed, status: string[]}
 */
function get_staffs()
{
    return [];
}

/**
 * Retorna a quantidade de contas online.
 * Uso: get_accounts_online()
 *
 * @return array
 */
function get_accounts_online(): array
{
    return [];
}
