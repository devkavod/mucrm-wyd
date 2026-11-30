<?php

namespace MUCRM\shared\services\vault\data;

use MUCRM\shared\services\vault\support\item_identity;

/**
 * Fonte única das opções de item do marketplace.
 *
 * Os arrays em bootstrap/config/webshop/ concentram as colunas MU Online.
 * Quando um servidor custom não cadastra o item na config, cada método cai
 * no default da categoria — assim o tooltip nunca fica sem atributos.
 */
class item_data_file_repository
{
    public function skill(int $index): ?array
    {
        $skill = $this->cfg("webshop.skills.{$index}");

        return is_array($skill) ? $skill : null;
    }

    /**
     * SkillIndex do Item.txt (coluna Skill), espelhado em webshop.item_skills.
     */
    public function item_skillId(int $section, int $index): ?int
    {
        $skillId = $this->cfg('webshop.item_skills.' . $section . ':' . $index);

        if ($skillId === null || $skillId === '') {
            return null;
        }

        $skillId = (int) $skillId;

        return $skillId > 0 ? $skillId : null;
    }

    public function excellent_options(int $section, int $index, array $enabledOptions): array
    {
        $table  = $this->excellent_table($section, $index);
        $names  = (array) $this->cfg('webshop.item_option_names.common', []);
        $result = [];
        // Asas 3ª/4ª: bits 5/6 marcam o tipo do Life (recuperação vs Full dano/defesa),
        // não excellent — ver item_tooltip_builder::resolveWingLifeText.
        // 2ª gen usa option_5 de verdade (Attack Speed).
        $wingLifeBits = item_identity::isWing($section, $index)
            && in_array(item_identity::wingGeneration($section, $index), [3, 4], true);

        for ($slot = 1; $slot <= 6; $slot++) {
            $key = "option_{$slot}";

            if (empty($enabledOptions[$key])) {
                continue;
            }

            if ($wingLifeBits && ($slot === 5 || $slot === 6)) {
                continue;
            }

            $rule = $table[$key] ?? null;

            // Bit ligado no hex mas sem regra na tabela da config.
            if (!is_array($rule)) {
                $result[] = 'Excellent Option #' . $slot;

                continue;
            }

            $result[] = $this->format_excellent_rule($rule, $names, $section, $index, $slot);
        }

        return $result;
    }

    /**
     * Labels de todas as opções excelentes possíveis (shop/admin), com fallback.
     *
     * @return array<string, string>
     */
    public function excellent_labels(int $section, int $index): array
    {
        $table  = $this->excellent_table($section, $index);
        $names  = (array) $this->cfg('webshop.item_option_names.common', []);
        $labels = [];

        for ($slot = 1; $slot <= 6; $slot++) {
            $key  = "option_{$slot}";
            $rule = $table[$key] ?? null;

            if (!is_array($rule)) {
                continue;
            }

            $labels[$key] = $this->format_excellent_rule($rule, $names, $section, $index, $slot);
        }

        return $labels;
    }

    public function ancient_item(int $section, int $index): ?array
    {
        $item = $this->cfg('webshop.ancient_items.' . $section . ':' . $index);

        return is_array($item) ? $item : null;
    }

    public function ancient_set(int $index): ?array
    {
        $set = $this->cfg("webshop.ancient_sets.{$index}");

        return is_array($set) ? $set : null;
    }

    public function ancient_option_name(int $index): ?string
    {
        $name = $this->cfg("webshop.item_option_names.ancient.{$index}");

        if (is_string($name) && $name !== '') {
            return $name;
        }

        return 'Ancient Option #' . $index;
    }

    public function harmony_option(int $type, int $index, int $level): ?array
    {
        $option = $this->cfg("webshop.harmony_options.{$type}.{$index}");

        if (!is_array($option)) {
            // Sem cadastro: ainda devolve um placeholder para o tooltip não sumir.
            return [
                'name'  => 'Harmony Option',
                'value' => max(1, $level + 1),
            ];
        }

        $values = (array) ($option['values'] ?? []);
        $lvl    = max(0, min(15, $level));

        return [
            'name'  => (string) ($option['name'] ?? 'Harmony Option'),
            'value' => $values[$lvl] ?? ($values[0] ?? null),
        ];
    }

    public function is_socket_item(int $section, int $index): bool
    {
        if (!(bool) $this->cfg('webshop.sockets_enabled', false)) {
            return false;
        }

        return $this->cfg('webshop.socket_items.' . $section . ':' . $index) !== null;
    }

    public function max_sockets(int $section, int $index): int
    {
        if (!(bool) $this->cfg('webshop.sockets_enabled', false)) {
            return 0;
        }

        $configured = $this->cfg('webshop.socket_items.' . $section . ':' . $index);

        if ($configured !== null) {
            return max(0, (int) $configured);
        }

        // Sem cadastro em socket_items.php → item não é socketável.
        // Não inventar 5 slots: bytes 00 do hex antigo viram seed Fire falsa.
        return 0;
    }

    public function socket_seed(int $index): ?array
    {
        $seed = $this->cfg("webshop.socket_options.seeds.{$index}");

        if (is_array($seed)) {
            return $seed;
        }

        return [
            'element' => 0,
            'type'    => 'Socket',
            'name'    => 'Socket Option #' . $index,
            'values'  => [1, 2, 3, 4, 5],
        ];
    }

    public function socket_bonuses(): array
    {
        return (array) $this->cfg('webshop.socket_options.bonus', []);
    }

    public function options_380(int $section, int $index): array
    {
        $type    = $this->cfg('webshop.refine380_items.' . $section . ':' . $index);
        $options = (array) $this->cfg('webshop.refine380_options', []);
        $result  = [];

        if (!is_array($type) || $type === []) {
            // Hex marca 380 mas item não está na lista: mostra default genérico.
            return [
                ['name' => 'Additional options of level 380 item', 'value' => ''],
            ];
        }

        foreach ($type as $optionIndex) {
            if ($optionIndex > 0 && isset($options[$optionIndex])) {
                $result[] = $options[$optionIndex];
            }
        }

        if ($result === []) {
            return [
                ['name' => 'Additional options of level 380 item', 'value' => ''],
            ];
        }

        return $result;
    }

    /**
     * Escolhe a tabela excelente pela categoria MU Online, com fallback em cadeia.
     */
    public function excellent_table(int $section, int $index): array
    {
        $tables = (array) $this->cfg('webshop.excellent_options', []);

        // Fenrir: excellent_1/2/3 = Damage / Defense / Illusion (não usa defense).
        if (item_identity::is_fenrir($section, $index)) {
            return (array) ($tables['fenrir'] ?? []);
        }

        if (item_identity::isWing($section, $index)) {
            $generation = item_identity::wingGeneration($section, $index);

            $key = match ($generation) {
                3       => 'wings_3rd',
                4       => 'wings_4th',
                1       => null, // 1ª gen sem excellent padrão
                default => 'wings_2nd',
            };

            if ($key === null) {
                return [];
            }

            return (array) ($tables[$key] ?? $tables['wings_2nd'] ?? $tables['defense'] ?? []);
        }

        if ($section <= 4) {
            return (array) ($tables['weapons'] ?? []);
        }

        if ($section === 5) {
            if ($index >= 20 && $index <= 29) {
                return (array) ($tables['books'] ?? $tables['staffs'] ?? $tables['weapons'] ?? []);
            }

            return (array) ($tables['staffs'] ?? $tables['weapons'] ?? []);
        }

        // Rings/pendants (13) e armaduras (6–11) usam defense.
        return (array) ($tables['defense'] ?? []);
    }

    /**
     * Lê config e devolve default quando a chave não existe ou está vazia.
     */
    private function cfg(string $key, mixed $default = null): mixed
    {
        $value = config($key, $default);

        if ($value === null || $value === '' || $value === []) {
            return $default;
        }

        return $value;
    }

    private function format_excellent_rule(array $rule, array $names, int $section, int $index, int $slot): string
    {
        $mode = (string) $this->cfg('webshop.excellent_text_mode', 'classic');

        // classic: só o `label` da config (editável por cliente/season)
        if ($mode !== 'named') {
            if (!empty($rule['label'])) {
                return (string) $rule['label'];
            }

            return 'Excellent Option #' . $slot;
        }

        // named: OptionIndex → item_option_names; senão label da config
        $value = (int) ($rule['value'] ?? 0);
        $name  = $names[(int) ($rule['index'] ?? 0)] ?? null;

        if (is_string($name) && $name !== '') {
            return $name . ($value > 0 ? " +{$value}" : '');
        }

        if (!empty($rule['label'])) {
            return (string) $rule['label'];
        }

        return 'Excellent Option #' . $slot;
    }
}
