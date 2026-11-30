<?php

namespace MUCRM\shared\services\vault\tooltip;

use MUCRM\shared\services\vault\calculators\item_stats_calculator;
use MUCRM\shared\services\vault\data\item_data_file_repository;
use MUCRM\shared\services\vault\support\item_identity;

class item_tooltip_builder
{
    private static ?item_data_file_repository $files = null;

    public static function build(array $itemDetails, ?object $shopItem = null): array
    {
        $html = [];

        $section = (int) ($itemDetails['section'] ?? 0);
        $index   = (int) ($itemDetails['id_item'] ?? 0);
        $level   = (int) ($itemDetails['level'] ?? 0);

        // --- 1. PILHA DE JOIAS ---
        // Pacote do Lahap tira a quantidade do level (+0 = 10, +1 = 20, +2 = 30) e joia
        // empilhada tira da durabilidade. Nenhuma outra opção se aplica a eles.
        if (self::isStackable($itemDetails, $shopItem, $section, $index)) {
            $html['quantity'] = 'Quantidade: ' . self::resolveQuantity($itemDetails, $section, $index, $level, $shopItem);

            return $html;
        }

        // --- 2. HORN OF FENRIR ---
        // Variante = bits Excellent (ItemMaker: +Damage / +Defense / +Illusion).
        // Não usa tabela excellent de arma/armadura nem ancient/380/socket.
        if (self::is_fenrir($itemDetails, $section, $index)) {
            $type    = (string) ($itemDetails['fenrir_type'] ?? item_identity::FENRIR_RED);
            $variant = self::resolveFenrirVariant($type);

            $html['fenrir_type_' . $type] = $variant['label'];
            $html['skill']                = (string) config(
                'webshop.fenrir.skill_label',
                'Habilidade Tempestade de plasma (Mana:50)'
            );
            $html['fenrir_stats'] = $variant['stats'];

            return $html + self::buildRequirements($shopItem, $level);
        }

        // --- 3. DANO / ATAQUE (ARMAS E CAJADOS) ---
        if ($section <= 5) {
            $power = item_stats_calculator::calculate_weapon_power($itemDetails);

            if ($power['min'] > 0 || $power['max'] > 0) {
                $finalLabel = ($section === 5) ? 'Two-handed attack power' : 'One-handed attack power';

                $html['attack_power'] = "{$finalLabel} : {$power['min']}~{$power['max']}";

                if (!empty($itemDetails['attackspeed'])) {
                    $html['attack_speed'] = "Attack speed : {$itemDetails['attackspeed']}";
                }
            }
        }

        // --- 4. DEFESA / ESCUDOS / ARMADURAS / ASAS ---
        $hasDefense = isset($itemDetails['defense']) && (int) $itemDetails['defense'] > 0;
        $isWingItem = item_identity::isWing($section, $index, $shopItem->name ?? null);

        if (($section >= 6 && $section <= 12 && $hasDefense) || ($isWingItem && $hasDefense)) {
            $finalDef        = item_stats_calculator::calculate_defense($itemDetails);
            $html['defense'] = "Defense : {$finalDef}";

            if ($section === 6) {
                $defenseRate = $itemDetails['attackspeed'] ?? floor(($itemDetails['defense'] + $level) * 5.5);

                if ($itemDetails['is_excellent'] ?? false) {
                    $defenseRate += 20;
                }
                $html['defense_rate'] = "Defense rate : {$defenseRate}";
            }
        }

        // --- 5. SKILL E LUCK ---
        // Bit do hex ligado + SkillIndex do Item.txt > 0.
        if (!empty($itemDetails['skill']) && (int) ($itemDetails['skill_id'] ?? 0) > 0) {
            $skillText = self::resolveSkillText($section, $itemDetails);

            if ($skillText !== '') {
                $html['skill'] = $skillText;
            }
        }

        if (!empty($itemDetails['luck'])) {
            $html['luck'] = [
                'Luck (success rate of Jewel of Soul +25%)',
                'Luck (critical damage rate +5%)',
            ];
        }

        // --- 6. REQUISITOS DE ATRIBUTOS ---
        $html += self::buildRequirements($shopItem, $level);

        // --- 7. PROPRIEDADES DE ASA / CAPA ---
        if ($isWingItem) {
            $base = item_identity::wingBaseStats($section, $index);

            if ($shopItem && isset($shopItem->damage_min) && (int) $shopItem->damage_min > 0) {
                $base['damage'] = (int) $shopItem->damage_min;
                $base['absorb'] = (int) ($shopItem->damage_max ?: $base['absorb']);
            }

            $html['wing_stats'] = [
                'damage' => sprintf('Increases damage by %d%%', ($base['damage'] + $level)),
                'absorb' => sprintf('Absorb %d%% of damage', ($base['absorb'] + $level)),
                'speed'  => 'Increases movement speed',
            ];
        }

        // --- 8. REQUISITO DE CLASSES PERMITIDAS ---
        if ($shopItem) {
            $classes = self::resolveEquipableClasses($shopItem);

            if (!empty($classes)) {
                $html['class_requirements'] = $classes;
            }
        }

        // --- 9. ADICIONAL DE LIFE ---
        $additional = (int) ($itemDetails['additional'] ?? 0);

        if ($additional > 0) {
            $html['additional'] = self::resolveAdditionalText($section, $index, $additional, $itemDetails, $shopItem);
        }

        // --- 10. BLOCO EXCELENTE ---
        if (!empty($itemDetails['is_excellent'])) {
            $excellent_options = self::resolveexcellent_options($section, $index, $itemDetails);

            if (!empty($excellent_options)) {
                $html['excellent'] = $excellent_options;
            }
        }

        // --- 11. BLOCO ANCIENT ---
        if (!empty($itemDetails['is_ancient'])) {
            $ancientInfo = self::resolveAncientOptions($section, $index, $itemDetails);

            if (!empty($ancientInfo)) {
                $html['ancient_header']  = $ancientInfo['title'];
                $html['ancient_options'] = $ancientInfo['options'];
            }
        }

        // --- 12. HARMONY ---
        if (!empty($itemDetails['harmony']['has_harmony'])) {
            $harmonyText = self::resolveharmony_option($section, $itemDetails);

            if (!empty($harmonyText)) {
                $html['harmony'] = $harmonyText;
            }
        }

        // --- 13. SOCKETS ---
        if (isset($itemDetails['sockets']) && !empty($itemDetails['sockets'])) {
            $socketResult = self::resolveSocketOptions($section, $index, $itemDetails['sockets']);

            if (!empty($socketResult['list'])) {
                $html['sockets'] = $socketResult['list'];
            }

            if (!empty($socketResult['bonus'])) {
                $html['bonus_socket'] = $socketResult['bonus'];
            }
        }

        // --- 14. OPÇÕES 380 ---
        if (!empty($itemDetails['is_380'])) {
            $opts380 = self::resolve380Options($section, $index);

            if (!empty($opts380)) {
                $html['options_380'] = $opts380;
            }
        }

        return $html;
    }

    private static function isStackable(array $itemDetails, ?object $shopItem, int $section, int $index): bool
    {
        if (array_key_exists('is_stackable', $itemDetails)) {
            return (bool) $itemDetails['is_stackable'];
        }

        return item_identity::isStackable(
            $section,
            $index,
            (int) ($itemDetails['level'] ?? 0),
            (int) ($itemDetails['durability'] ?? 0),
            $shopItem->name ?? null
        );
    }

    private static function resolveQuantity(array $itemDetails, int $section, int $index, int $level, ?object $shopItem): int
    {
        return (int) ($itemDetails['quantity'] ?? item_identity::stack_quantity(
            $section,
            $index,
            $level,
            (int) ($itemDetails['durability'] ?? 0),
            $shopItem->name ?? null
        ));
    }

    private static function is_fenrir(array $itemDetails, int $section, int $index): bool
    {
        if (array_key_exists('is_fenrir', $itemDetails)) {
            return (bool) $itemDetails['is_fenrir'];
        }

        return item_identity::is_fenrir($section, $index);
    }

    private static function resolveFenrirVariant(string $type): array
    {
        return [
            'label' => item_identity::fenrirLabel($type),
            'stats' => item_identity::fenrirStats($type),
        ];
    }

    private static function buildRequirements(?object $shopItem, int $level): array
    {
        if (!$shopItem) {
            return [];
        }

        $requirements = [];

        if (isset($shopItem->req_level) && $shopItem->req_level > 0) {
            $requirements['level'] = sprintf('Minimum level required: %d', $shopItem->req_level + ($level * 5));
        }

        $attributes = [
            'strength'   => ['req_strength', 'Strength available: %d'],
            'agility'    => ['req_dexterity', 'Agility available: %d'],
            'energy'     => ['req_energy', 'Energy available: %d'],
            'vitality'   => ['req_vitality', 'Vitality available: %d'],
            'leadership' => ['req_leadership', 'Command available: %d'],
        ];

        foreach ($attributes as $key => [$column, $label]) {
            if (isset($shopItem->{$column}) && $shopItem->{$column} > 0) {
                $requirements[$key] = sprintf($label, $shopItem->{$column});
            }
        }

        return $requirements ? ['requirements' => $requirements] : [];
    }

    /**
     * Resolve o texto da skill: skill_id vem do proto/Item.txt (coluna Skill) ou
     * do mapa estático webshop.item_skills (SkillIndex do Item.txt).
     */
    private static function resolveSkillText(int $section, array $itemDetails): string
    {
        $skillId = $itemDetails['skill_id'] ?? null;

        if ($skillId === null || (int) $skillId <= 0) {
            $index   = (int) ($itemDetails['id_item'] ?? 0);
            $skillId = self::files()->item_skillId($section, $index);
        }

        $skill = $skillId !== null && (int) $skillId > 0
            ? self::files()->skill((int) $skillId)
            : null;

        if ($skill) {
            $mana = (int) ($skill['mp'] ?? 0);

            return $mana > 0
                ? "{$skill['name']} (Mana : {$mana})"
                : (string) $skill['name'];
        }

        // Hex com bit de skill ligado, mas sem SkillIndex conhecido no Item.txt.
        return 'Skill';
    }

    /**
     * Jewel of Life (+4 … +28).
     *
     * Asas (bits 5/6 no hex):
     *   bit 5 sem 6 → recuperação HP (valor/4 %)
     *   bit 5 + 6   → Additional Damage +valor
     *   só bit 6    → Additional Defense +valor
     */
    private static function resolveAdditionalText(
        int $section,
        int $index,
        int $additional,
        array $itemDetails = [],
        ?object $shopItem = null
    ): string {
        $wingName = $shopItem->name ?? null;

        if (item_identity::isWing($section, $index, $wingName)
            || ($section === 13 && in_array($index, [8, 9, 10, 11, 21, 22, 23, 24, 30], true))) {
            return self::resolveWingLifeText($additional, $itemDetails, $shopItem);
        }

        if ($section === 6) {
            $val = (int) (($additional / 4) * 5);

            return "Additional Defense Rate +{$val}";
        }

        if (($section >= 7 && $section <= 11) || $section === 12) {
            return "Additional Defense +{$additional}";
        }

        return "Additional Damage +{$additional}";
    }

    /**
     * Life da asa (3ª/4ª gen): bits 5/6 do excellent no hex.
     *   bit 5 sem bit 6     → Automatic HP recovery (valor/4)%
     *   bit 5 + bit 6       → Additional Damage +valor (+4…+28)
     *   só bit 6            → Additional Defense +valor (+4…+28)
     * 2ª gen / anéis: sempre recuperação clássica.
     */
    private static function resolveWingLifeText(int $additional, array $itemDetails, ?object $shopItem): string
    {
        $section = (int) ($itemDetails['section'] ?? 0);
        $index   = (int) ($itemDetails['id_item'] ?? 0);
        $gen     = item_identity::wingGeneration($section, $index);
        $exe     = (array) ($itemDetails['exe_options'] ?? []);
        $opt5    = !empty($exe['option_5']);
        $opt6    = !empty($exe['option_6']);

        if (in_array($gen, [3, 4], true) && $opt6) {
            // #5 + #6 = dano adicional | só #6 = defesa adicional
            if ($opt5) {
                return "Additional Damage +{$additional}";
            }

            return "Additional Defense +{$additional}";
        }

        // 5 add (bit 5) ou Life clássico: 1% por tier (+4 → 1% … +28 → 7%).
        $recoveryPercent = (int) ($additional / 4);

        return "Automatic HP recovery {$recoveryPercent}%";
    }

    /**
     * Resolve opções excelentes pelo padrão MU em bootstrap/config/webshop.
     */
    private static function resolveexcellent_options(int $section, int $index, array $itemDetails): array
    {
        return self::files()->excellent_options(
            $section,
            $index,
            (array) ($itemDetails['exe_options'] ?? [])
        );
    }

    /**
     * Resolve o Bloco Ancient. Se o item não estiver na config, ainda mostra
     * um cabeçalho genérico para o bit ancient do hex não “sumir”.
     */
    private static function resolveAncientOptions(int $section, int $index, array $itemDetails): array
    {
        $itemTypeInfo = self::files()->ancient_item($section, $index);

        if (!$itemTypeInfo) {
            return [
                'title'   => 'Ancient Item',
                'options' => [],
            ];
        }

        $ancientTier = $itemDetails['ancient_tier'] ?? ($itemDetails['ancient_discriminator'] ?? ($itemDetails['ancient_type'] ?? 1));
        $targetTier  = ($ancientTier == 2) ? $itemTypeInfo[1] : $itemTypeInfo[0];

        if (!$targetTier) {
            return [
                'title'   => 'Ancient Item',
                'options' => [],
            ];
        }

        $setInfo = self::files()->ancient_set((int) $targetTier);

        if (!$setInfo) {
            return [
                'title'   => 'Ancient Item',
                'options' => [],
            ];
        }

        $setName     = $setInfo['name'] ?? 'Ancient';
        $optionsList = [];

        foreach (($setInfo['options'] ?? []) as $opt) {
            $optId   = $opt['opt'] ?? 0;
            $optVal  = $opt['val'] ?? 0;
            $optName = self::files()->ancient_option_name((int) $optId);

            if ($optName !== null) {
                $optionsList[] = "{$optName} +{$optVal}";
            }
        }

        return [
            'title'   => 'Set Ancient: ' . $setName,
            'options' => $optionsList,
        ];
    }

    /**
     * Resolve opção de Harmony lendo configurações estáticas
     */
    private static function resolveharmony_option(int $section, array $itemDetails): string
    {
        $type = match (true) {
            ($section <= 4)  => 1,
            ($section === 5) => 2,
            default          => 3,
        };

        $optId = (int) ($itemDetails['harmony']['type'] ?? 0);
        $lvl   = (int) ($itemDetails['harmony']['level'] ?? 0);

        if ($optId <= 0) {
            return 'Harmony Option';
        }

        $opt = self::files()->harmony_option($type, $optId, $lvl);

        if ($opt && $opt['value'] !== null) {
            return "{$opt['name']} +{$opt['value']}";
        }

        return $opt['name'] ?? 'Harmony Option';
    }

    /**
     * Só mostra socket se o item estiver em socket_items.php e sockets_enabled=true.
     * Bytes 00 no fim do hex (comum em seasons sem socket) NÃO são seed — no decoder
     * 0 vira "equipped" seed #0 (Fire Add Damage By Level +20); por isso filtramos aqui.
     */
    private static function resolveSocketOptions(int $section, int $index, array $sockets): array
    {
        $equippedElements = [];
        $result           = ['list' => [], 'bonus' => null];

        $max_sockets = self::files()->max_sockets($section, $index);

        if ($max_sockets <= 0 || !self::files()->is_socket_item($section, $index)) {
            return $result;
        }

        $hasAnySocket = false;

        foreach ($sockets as $sock) {
            $status = $sock['status'] ?? '';

            if (in_array($status, ['equipped', 'empty_socket'], true)) {
                $hasAnySocket = true;

                break;
            }
        }

        if (!$hasAnySocket) {
            return $result;
        }

        foreach (array_slice($sockets, 0, $max_sockets) as $slotIdx => $sock) {
            if (($sock['status'] ?? '') === 'equipped') {
                $rawSeedValue  = $sock['seed_id'] ?? 0;
                $realSeedIndex = $rawSeedValue % 50;
                $sphereLevel   = $sock['sphere_level'] ?? (intdiv($rawSeedValue, 50) + 1);
                $seedLevelIdx  = max(0, min(4, $sphereLevel - 1));
                $seedInfo      = self::files()->socket_seed($realSeedIndex);

                if ($seedInfo) {
                    $val = $seedInfo['values'][$seedLevelIdx] ?? ($seedInfo['values'][0] ?? 0);

                    $result['list'][$slotIdx] = "[{$seedInfo['type']}] {$seedInfo['name']} +{$val}";
                    $equippedElements[]       = $seedInfo['element'];
                } else {
                    $result['list'][$slotIdx] = 'Socket Option #' . ($slotIdx + 1);
                }
            } elseif (($sock['status'] ?? '') === 'empty_socket') {
                $result['list'][$slotIdx] = 'Slot de Socket Vazio';
            }
        }

        if (!empty($equippedElements)) {
            foreach (self::files()->socket_bonuses() as $bonus) {
                if ($section >= $bonus['min_sec'] && $section <= $bonus['max_sec']) {
                    $reqElements = $bonus['req_elements'];
                    $reqCount    = 0;

                    foreach ($reqElements as $reqType) {
                        if ($reqType > 0) {
                            $reqCount++;
                        }
                    }

                    if (count($equippedElements) >= $reqCount) {
                        $equippedCounts = array_count_values($equippedElements);
                        $match          = true;

                        $reqCounts = array_count_values(array_filter($reqElements, fn ($v) => $v > 0));

                        foreach ($reqCounts as $reqType => $reqQty) {
                            if (($equippedCounts[$reqType] ?? 0) < $reqQty) {
                                $match = false;

                                break;
                            }
                        }

                        if ($match) {
                            $result['bonus'] = [
                                'label' => 'Bonus socket option',
                                'value' => "{$bonus['name']} +{$bonus['value']}",
                            ];

                            break;
                        }
                    }
                }
            }
        }

        return $result;
    }

    /**
     * Resolve opções de itens 380-level lendo as configurações estáticas
     */
    private static function resolve380Options(int $section, int $index): array
    {
        return array_values(array_filter(array_map(
            static function (array $option): string {
                $name  = trim((string) ($option['name'] ?? ''));
                $value = $option['value'] ?? '';

                if ($name === '') {
                    return '';
                }

                if ($value === '' || $value === null) {
                    return $name;
                }

                return "{$name} +{$value}";
            },
            self::files()->options_380($section, $index)
        )));
    }

    private static function files(): item_data_file_repository
    {
        return self::$files ??= new item_data_file_repository();
    }

    private static function resolveEquipableClasses(object $shopItem): array
    {
        $classes = [];

        if (!empty($shopItem->dw)) {
            $classes[] = match ((int) $shopItem->dw) {
                1       => 'Can be equipped with: Dark Wizard, Soul Master, Grand Master',
                2       => 'Can be equipped with: Soul Master, Grand Master',
                3       => 'Can be equipped with: Grand Master',
                default => 'Can be equipped with: Dark Wizard'
            };
        }

        if (!empty($shopItem->dk)) {
            $classes[] = match ((int) $shopItem->dk) {
                1       => 'Can be equipped with: Dark Knight, Blade Knight, Blade Master',
                2       => 'Can be equipped with: Blade Knight, Blade Master',
                3       => 'Can be equipped with: Blade Master',
                default => 'Can be equipped with: Dark Knight'
            };
        }

        if (!empty($shopItem->fe)) {
            $classes[] = match ((int) $shopItem->fe) {
                1       => 'Can be equipped with: Fairy Elf, Muse Elf, High Elf',
                2       => 'Can be equipped with: Muse Elf, High Elf',
                3       => 'Can be equipped with: High Elf',
                default => 'Can be equipped with: Fairy Elf'
            };
        }

        if (!empty($shopItem->mg)) {
            $classes[] = 'Can be equipped with: Magic Gladiator, Duel Master';
        }

        if (!empty($shopItem->dl)) {
            $classes[] = 'Can be equipped with: Dark Lord, Lord Emperor';
        }

        if (!empty($shopItem->su)) {
            $classes[] = 'Can be equipped with: Summoner, Bloody Summoner, Dimension Master';
        }

        if (!empty($shopItem->rf)) {
            $classes[] = 'Can be equipped with: Rage Fighter, Fist Master';
        }

        return $classes;
    }
}
