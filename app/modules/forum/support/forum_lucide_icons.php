<?php

namespace MUCRM\modules\forum\support;

/**
 * Catálogo de ícones Lucide para o select de categorias.
 * Lista curada (fórum/MU) + merge dinâmico via JS com lucide.icons no admin.
 */
class forum_lucide_icons
{
    /**
     * @return list<string> kebab-case
     */
    public static function all(): array
    {
        $icons = [
            'messages-square', 'message-circle', 'message-square', 'mail', 'send',
            'megaphone', 'bell', 'bell-ring', 'radio', 'rss',
            'users', 'user', 'user-round', 'user-cog', 'user-check', 'user-plus', 'crown',
            'shield', 'shield-check', 'shield-alert', 'sword', 'swords', 'target',
            'flame', 'zap', 'sparkles', 'star', 'award', 'trophy', 'medal',
            'gamepad-2', 'joystick', 'dices', 'puzzle', 'rocket',
            'map', 'map-pin', 'compass', 'globe', 'earth', 'landmark',
            'castle', 'home', 'building-2', 'store', 'shopping-bag', 'shopping-cart',
            'coins', 'wallet', 'gem', 'diamond', 'circle-dollar-sign', 'hand-coins',
            'book', 'book-open', 'library', 'scroll-text', 'file-text', 'newspaper',
            'help-circle', 'info', 'circle-alert', 'triangle-alert', 'badge-info',
            'settings', 'wrench', 'hammer', 'tool', 'cog', 'sliders-horizontal',
            'lock', 'lock-keyhole', 'unlock', 'key', 'key-round', 'eye', 'eye-off',
            'heart', 'thumbs-up', 'hand', 'handshake', 'party-popper', 'gift',
            'calendar', 'calendar-days', 'clock', 'timer', 'hourglass',
            'image', 'images', 'camera', 'video', 'film', 'clapperboard',
            'music', 'headphones', 'mic', 'volume-2',
            'link', 'external-link', 'paperclip', 'folder', 'folder-open', 'folders',
            'layout-grid', 'layout-list', 'list', 'list-ordered', 'tags', 'tag',
            'pin', 'bookmark', 'flag', 'activity', 'chart-bar', 'trending-up',
            'bug', 'code', 'terminal', 'cpu', 'server', 'database', 'hard-drive',
            'cloud', 'wifi', 'bluetooth', 'smartphone', 'monitor', 'laptop',
            'crosshair', 'skull', 'ghost', 'bot', 'cat', 'dog', 'bird', 'fish',
            'sun', 'moon', 'cloud-sun', 'snowflake', 'droplets', 'leaf', 'trees',
            'bike', 'car', 'plane', 'ship', 'anchor', 'mountain',
            'circle-help', 'circle-check', 'circle-x', 'check', 'x', 'plus', 'minus',
            'arrow-right', 'arrow-up-right', 'chevrons-up', 'move',
        ];

        $icons = array_values(array_unique($icons));
        sort($icons);

        return $icons;
    }

    /**
     * @return array<string,string> value => label
     */
    public static function options(?string $current = null): array
    {
        $out = ['' => '— Sem ícone —'];
        foreach (self::all() as $name) {
            $out[$name] = $name;
        }
        if ($current && !isset($out[$current])) {
            $out[$current] = $current . ' (atual)';
        }

        return $out;
    }
}
