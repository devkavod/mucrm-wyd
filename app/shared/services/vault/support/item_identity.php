<?php

namespace MUCRM\shared\services\vault\support;

/**
 * Regras de identificação de itens que não podem ser deduzidas apenas pelo nome
 * cadastrado no shop (Fenrir, packs de joias e afins).
 */
class item_identity
{
    public const FENRIR_RED = 'red';

    public const FENRIR_BLACK = 'black';

    public const FENRIR_BLUE = 'blue';

    public const FENRIR_GOLDEN = 'golden';

    /**
     * Bits Excellent do Horn of Fenrir (13:37) — mesmo layout do ItemMaker:
     *   0x01 = +Damage     → Destruction (Black)
     *   0x02 = +Defense    → Protection  (Blue)
     *   0x04 = +Illusion   → Illusion    (Gold)
     *   0x01+0x02 (sem 0x04) também vira Gold em vários emuladores.
     */
    private const FENRIR_BIT_BLACK = 0x01;

    private const FENRIR_BIT_BLUE = 0x02;

    private const FENRIR_BIT_GOLDEN = 0x04;

    private const DEFAULT_FENRIR_CODE = '13:37';

    private const DEFAULT_BUNDLE_STEP = 10;

    /**
     * 1ª geração: sem opções excelentes padrão.
     * Índices alinhados ao ItemOption.txt do GameServer (12:x → 6144+x).
     */
    private const WINGS_1ST = [0, 1, 2];

    /**
     * 2ª geração / capas: HP, MP, Ignore, BP/Leadership, Speed.
     */
    private const WINGS_2ND = [3, 4, 5, 6, 41, 42, 49];

    /**
     * 3ª geração: Ignore, Reflect, Full HP/MP restore.
     */
    private const WINGS_3RD = [36, 37, 38, 39, 40, 43, 50, 266];

    /**
     * 4ª geração / especiais: Ignore/Double, Full HP restore, etc.
     */
    private const WINGS_4TH = [262, 263, 264, 265, 267];

    /**
     * Capes fora da seção 12 (Cape of Lord = 13:30 no ItemOption 6686).
     */
    private const CAPES = [
        '13:30',
    ];

    private const DEFAULT_BUNDLES = [
        '12:30', '12:31', '12:136', '12:137', '12:138',
        '12:139', '12:140', '12:141', '12:142', '12:143',
    ];

    private const DEFAULT_JEWELS = [
        '12:15',                             // Jewel of Chaos
        '14:13', '14:14', '14:16',           // Bless, Soul, Life
        '14:22', '14:31',                    // Creation, Guardian
        '14:41', '14:42', '14:43', '14:44',  // Gemstone, Harmony, Lower/Higher Refine Stone
    ];

    /**
     * 255 é a durabilidade cheia gravada por quem não empilha (inclusive pela loja
     * do site), então nunca vale como contagem.
     */
    private const JEWEL_STACK_MAX = 254;

    public static function code(int $section, int $index): string
    {
        return $section . ':' . $index;
    }

    public static function is_fenrir(int $section, int $index): bool
    {
        return self::code($section, $index) === self::DEFAULT_FENRIR_CODE;
    }

    /**
     * Resolve a variante do Fenrir a partir dos bits Excellent do hex (13:37).
     * ItemMaker: +Damage / +Defense / +Illusion.
     */
    public static function fenrir_type(int $excellentBits): string
    {
        $damage  = (bool) ($excellentBits & self::FENRIR_BIT_BLACK);
        $defense = (bool) ($excellentBits & self::FENRIR_BIT_BLUE);

        if (($excellentBits & self::FENRIR_BIT_GOLDEN) || ($damage && $defense)) {
            return self::FENRIR_GOLDEN;
        }

        if ($damage) {
            return self::FENRIR_BLACK;
        }

        if ($defense) {
            return self::FENRIR_BLUE;
        }

        return self::FENRIR_RED;
    }

    /**
     * Rótulo curto da variante (lista do mercado / cabeçalho do tooltip).
     * Textos em webshop/fenrir.php — editáveis por cliente.
     */
    public static function fenrirLabel(string $type): string
    {
        $labels = (array) config('webshop.fenrir.labels', []);

        return (string) ($labels[$type] ?? $labels['red'] ?? 'Horn of Fenrir');
    }

    /**
     * Linhas de atributo da variante (tooltip).
     *
     * @return list<string>
     */
    public static function fenrirStats(string $type): array
    {
        $stats = config('webshop.fenrir.stats.' . $type);

        if (is_array($stats) && $stats !== []) {
            return array_values(array_map('strval', $stats));
        }

        $fallback = config('webshop.fenrir.stats.red', ['Increases movement speed']);

        return is_array($fallback) ? array_values(array_map('strval', $fallback)) : [];
    }

    /**
     * Pacotes de joias do Lahap. O nome é apenas rede de segurança para servidores
     * que cadastraram os pacotes fora do índice padrão.
     */
    public static function isBundle(int $section, int $index, ?string $name = null): bool
    {
        if (in_array(self::code($section, $index), self::DEFAULT_BUNDLES, true)) {
            return true;
        }

        return in_array($section, [12, 14], true)
            && $name !== null
            && preg_match('/bundle|bundled|pacote|pack de/i', $name) === 1;
    }

    /**
     * Quantidade de joias do pacote: o level é o degrau (+0 = 10, +1 = 20, +2 = 30).
     */
    public static function bundleQuantity(int $level): int
    {
        return max(1, $level + 1) * self::DEFAULT_BUNDLE_STEP;
    }

    /**
     * Joias avulsas (Soul, Life, Chaos e cia).
     */
    public static function isJewel(int $section, int $index, ?string $name = null): bool
    {
        if (in_array(self::code($section, $index), self::DEFAULT_JEWELS, true)) {
            return true;
        }

        return in_array($section, [12, 14], true)
            && $name !== null
            && !self::isWing($section, $index) // sem nome: só índices conhecidos
            && preg_match('/^(jewel|gemstone|j[oó]ia)\b/i', trim($name)) === 1;
    }

    /**
     * Parte dos servidores empilha joia avulsa no próprio slot e grava a contagem no
     * byte de durabilidade, já que joia não tem durabilidade real. Quem não empilha
     * deixa esse byte em 0, 1 ou 255, e aí o slot vale por uma unidade.
     */
    public static function jewelQuantity(int $durability): int
    {
        return ($durability > 1 && $durability <= self::JEWEL_STACK_MAX) ? $durability : 1;
    }

    /**
     * Quantidade que o slot representa: pacote do Lahap lê o level, joia empilhada lê
     * a durabilidade e qualquer outro item vale sempre 1.
     */
    public static function stack_quantity(int $section, int $index, int $level, int $durability, ?string $name = null): int
    {
        if (self::isBundle($section, $index, $name)) {
            return self::bundleQuantity($level);
        }

        if (self::isJewel($section, $index, $name)) {
            return self::jewelQuantity($durability);
        }

        return 1;
    }

    /**
     * Só exibe quantidade quem de fato empilha mais de uma unidade no slot.
     */
    public static function isStackable(int $section, int $index, int $level, int $durability, ?string $name = null): bool
    {
        return self::stack_quantity($section, $index, $level, $durability, $name) > 1;
    }

    /**
     * Asa / capa / manto. Índices conhecidos + detecção por nome para custom wings
     * de servidores que cadastaram fora da faixa padrão.
     */
    public static function isWing(int $section, int $index, ?string $name = null): bool
    {
        if (in_array(self::code($section, $index), self::CAPES, true)) {
            return true;
        }

        if ($section === 12) {
            if (in_array($index, self::allWingIndexes(), true)) {
                return true;
            }

            // Faixas típicas de asas custom (Season 6+ / IGCN).
            if (($index >= 130 && $index <= 150) || ($index >= 260 && $index <= 280)) {
                return true;
            }
        }

        if ($name !== null && preg_match('/\b(wing|wings|cape|cloak|mantle|asa|capa|manto)\b/i', $name) === 1) {
            // Não chama isJewel() aqui — evitaria recursão com a checagem inversa.
            return in_array($section, [12, 13], true)
                && !in_array(self::code($section, $index), self::DEFAULT_JEWELS, true)
                && preg_match('/^(jewel|gemstone|j[oó]ia)\b/i', trim($name)) !== 1;
        }

        return false;
    }

    /**
     * Geração da asa para escolher a tabela de bits excelentes.
     * 0 = sem excellent padrão (1ª gen), 2/3/4 = tabelas do ItemOption.txt.
     */
    public static function wingGeneration(int $section, int $index): int
    {
        if (in_array(self::code($section, $index), self::CAPES, true)) {
            return 2;
        }

        if (in_array($index, self::WINGS_1ST, true)) {
            return 1;
        }

        if (in_array($index, self::WINGS_2ND, true)) {
            return 2;
        }

        if (in_array($index, self::WINGS_3RD, true)) {
            return 3;
        }

        if (in_array($index, self::WINGS_4TH, true)) {
            return 4;
        }

        // Custom wings: assume 3ª gen (mais comum em seasons atuais).
        if ($section === 12 && (($index >= 36 && $index <= 50) || ($index >= 130 && $index <= 150))) {
            return 3;
        }

        if ($section === 12 && $index >= 260) {
            return 4;
        }

        return 2;
    }

    /**
     * Stats base de dmg%/absorb% da asa quando o shop não cadastrou damage_min/max.
     *
     * @return array{damage: int, absorb: int}
     */
    public static function wingBaseStats(int $section, int $index): array
    {
        return match (self::wingGeneration($section, $index)) {
            1 => ['damage' => 12, 'absorb' => 12],
            2 => ['damage' => 32, 'absorb' => 25],
            3, 4 => ['damage' => 39, 'absorb' => 39],
            default => ['damage' => 32, 'absorb' => 25],
        };
    }

    private static function allWingIndexes(): array
    {
        return array_values(array_unique(array_merge(
            self::WINGS_1ST,
            self::WINGS_2ND,
            self::WINGS_3RD,
            self::WINGS_4TH
        )));
    }
}
