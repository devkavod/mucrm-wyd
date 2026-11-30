<?php

namespace MUCRM\shared\services\vault;

use MUCRM\modules\shop\models\shop_item;

class item_txt_service
{
    private int $section = -1;

    private int $count = 0;

    public function import(string $filePath): array
    {
        if (!file_exists($filePath)) {
            return ['status' => false, 'message' => 'Arquivo não encontrado.'];
        }

        $file          = fopen($filePath, "rb");
        $this->count   = 0;
        $this->section = -1;
        set_time_limit(0);

        $pendingItems = [];
        $now          = date('Y-m-d H:i:s');

        // ETAPA 1: Processamento em memória
        while (($line = fgets($file)) !== false) {
            $line = str_replace("\xEF\xBB\xBF", "", $line);
            $line = trim($line);

            if ($line === "" || str_starts_with($line, "//") || str_starts_with($line, "#")) {
                continue;
            }

            if (is_numeric($line)) {
                $this->section = (int) $line;

                continue;
            }

            if (strtolower($line) == "end") {
                $this->section = -1;

                continue;
            }

            if ($this->section >= 0) {
                $parsedData = $this->parse_item_line_to_array($line, $now);

                if ($parsedData) {
                    $pendingItems[] = $parsedData;
                }
            }
        }
        fclose($file);

        if (empty($pendingItems)) {
            return ['status' => true, 'imported_count' => 0];
        }

        // Divisão em lotes seguros de 500 itens para não estourar a VPS
        try {
            $chunks = array_chunk($pendingItems, 500);

            foreach ($chunks as $chunk) {
                \DB::beginTransaction();

                // Busca os itens do chunk que já existem no banco
                $query = shop_item::query();

                foreach ($chunk as $item) {
                    $query->or_where(function ($q) use ($item) {
                        $q->where('section', $item['section'])
                            ->where('id_item', $item['id_item']);
                    });
                }

                $existingItems = $query->with(['offers', 'combo_items', 'market_items'])->get();

                $idsToDelete  = [];
                $ignoredItems = [];

                // Em uso (shop/combo/mercado) → não apaga (FK). Senão DELETE estoura no SQL Server.
                foreach ($existingItems as $existing) {
                    // Relações has_many carregadas via with() são Collections: (bool) de um
                    // objeto é sempre true, então a checagem usa count().
                    $inUse = count($existing->offers ?? []) > 0
                        || count($existing->combo_items ?? []) > 0
                        || count($existing->market_items ?? []) > 0;

                    if ($inUse) {
                        $ignoredItems[$existing->section][$existing->id_item] = true;
                    } else {
                        $idsToDelete[] = $existing->id;
                    }
                }

                // Apaga em LOTE apenas os que NÃO estão em uso
                if (!empty($idsToDelete)) {
                    shop_item::where_in('id', $idsToDelete)->destroy();
                }

                // Insere linha por linha (super rápido por estar dentro da Transaction)
                foreach ($chunk as $item) {
                    $sec = $item['section'];
                    $id  = $item['id_item'];

                    // Se o item estiver em uso, ignora e pula
                    if (isset($ignoredItems[$sec][$id])) {
                        continue;
                    }

                    // Insere individualmente via builder / model
                    shop_item::insert($item);
                    $this->count++;
                }

                \DB::commit();
            }
        } catch (\Exception $e) {
            \DB::rollBack();
            error_log("Erro crítico na importação: " . $e->getMessage());

            return ['status' => false, 'message' => $e->getMessage()];
        }

        return ['status' => true, 'imported_count' => $this->count];
    }

    private function parse_item_line_to_array(string $line, string $now): ?array
    {
        $lineClean = preg_replace('/[\s\t]+/', ' ', $line);
        $cols      = str_getcsv($lineClean, ' ', '"');

        if (count($cols) < 5 || !is_numeric($cols[0])) {
            return null;
        }

        $map = $this->get_column_map($this->section);

        $name = $cols[$map['name']] ?? 'Item Desconhecido';
        $name = str_replace('_', ' ', $name);

        return [
            'name'           => $name,
            'image'          => "{$this->section}-{$cols[0]}.gif",
            'section'        => $this->section,
            'id_item'        => (int) $cols[0],
            'x'              => (int) ($cols[$map['x'] ?? null] ?? 1),
            'y'              => (int) ($cols[$map['y'] ?? null] ?? 1),
            'durability'     => (int) ($cols[$map['durability'] ?? null] ?? 0),
            'req_strength'   => (int) ($cols[$map['reqstrength'] ?? null] ?? 0),
            'req_dexterity'  => (int) ($cols[$map['reqdexterity'] ?? null] ?? 0),
            'req_energy'     => (int) ($cols[$map['reqenergy'] ?? null] ?? 0),
            'req_vitality'   => (int) ($cols[$map['reqvitality'] ?? null] ?? 0),
            'req_leadership' => (int) ($cols[$map['reqleadership'] ?? null] ?? 0),
            'req_level'      => (int) ($cols[$map['reqlevel'] ?? null] ?? 0),
            'damage_min'     => (int) ($cols[$map['damage_min'] ?? null] ?? 0),
            'damage_max'     => (int) ($cols[$map['damage_max'] ?? null] ?? 0),
            'attackspeed'    => (int) ($cols[$map['attackspeed'] ?? null] ?? 0),
            'defense'        => (int) ($cols[$map['defense'] ?? null] ?? 0),

            'dw' => (isset($map['dw'], $cols[$map['dw']]) && (int) $cols[$map['dw']] > 0) ? 1 : 0,
            'dk' => (isset($map['dk'], $cols[$map['dk']]) && (int) $cols[$map['dk']] > 0) ? 1 : 0,
            'fe' => (isset($map['fe'], $cols[$map['fe']]) && (int) $cols[$map['fe']] > 0) ? 1 : 0,
            'mg' => (isset($map['mg'], $cols[$map['mg']]) && (int) $cols[$map['mg']] > 0) ? 1 : 0,
            'dl' => (isset($map['dl'], $cols[$map['dl']]) && (int) $cols[$map['dl']] > 0) ? 1 : 0,
            'su' => (isset($map['su'], $cols[$map['su']]) && (int) $cols[$map['su']] > 0) ? 1 : 0,
            'rf' => (isset($map['rf'], $cols[$map['rf']]) && (int) $cols[$map['rf']] > 0) ? 1 : 0,
        ];
    }

    private function get_column_map(int $section): array
    {
        if (config('webshop.db_version') >= 2) {
            return $this->column_season($section);
        }

        return $this->column_classic($section);
    }

    private function column_season(int $section)
    {
        if ($section <= 5) {
            return [
                'x'             => 3,
                'y'             => 4,
                'name'          => 8,
                'damage_min'    => 10,
                'damage_max'    => 11,
                'attackspeed'   => 12,
                'durability'    => 13,
                'defense'       => 0,
                'reqlevel'      => 16,
                'reqstrength'   => 17,
                'reqdexterity'  => 18,
                'reqenergy'     => 19,
                'reqvitality'   => 20,
                'reqleadership' => 21,
                'dw'            => 23,
                'dk'            => 24,
                'fe'            => 25,
                'mg'            => 26,
                'dl'            => 27,
                'su'            => 28,
                'rf'            => 29,
            ];
        } else {
            return [
                'x'             => 3,
                'y'             => 4,
                'name'          => 8,
                'damage_min'    => 0,
                'damage_max'    => 0,
                'defense'       => 10,
                'attackspeed'   => 11,
                'durability'    => 12,
                'reqlevel'      => 13,
                'reqstrength'   => 14,
                'reqdexterity'  => 15,
                'reqenergy'     => 16,
                'reqvitality'   => 17,
                'reqleadership' => 18,
                'dw'            => 20,
                'dk'            => 21,
                'fe'            => 22,
                'mg'            => 23,
                'dl'            => 24,
                'su'            => 25,
                'rf'            => 26,
            ];
        }
    }

    private function column_classic(int $section)
    {
        // Padrão comum para não dar erro de índice caso o campo não exista na seção
        $default = [
            'x'            => 1,
            'y'            => 2,
            'name'         => 6,
            'damage_min'   => 0,
            'damage_max'   => 0,
            'defense'      => 0,
            'attackspeed'  => 0,
            'durability'   => 0,
            'reqlevel'     => 0,
            'reqstrength'  => 0,
            'reqdexterity' => 0,
            'reqenergy'    => 0,
            'dw'           => 0,
            'dk'           => 0,
            'fe'           => 0,
            'mg'           => 0,
            'dl'           => 0,
            'su'           => 0,
            'rf'           => 0,
        ];

        // SEÇÕES 0 A 5: Armas (Swords, Axes, Maces, Spears, Bows, Staffs)
        if ($section <= 5) {
            return [
                'x'            => 1,
                'y'            => 2,
                'name'         => 6,
                'damage_min'   => 8,
                'damage_max'   => 9,
                'attackspeed'  => 10,
                'durability'   => 11,
                'defense'      => 0,
                'reqlevel'     => 7, // Na 97, a coluna Level define o requerimento ou base do item
                'reqstrength'  => 13,
                'reqdexterity' => 14,
                'reqenergy'    => 0,
                'dw'           => 15,
                'dk'           => 16,
                'fe'           => 17,
                'mg'           => 18,
                'dl'           => 0, // Não existe na 97
                'su'           => 0, // Não existe na 97
                'rf'           => 0, // Não existe na 97
            ];
        }

        // SEÇÃO 6: Shields
        if ($section == 6) {
            return [
                'x'            => 1,
                'y'            => 2,
                'name'         => 6,
                'damage_min'   => 0,
                'damage_max'   => 0,
                'defense'      => 8,  // Def.
                'attackspeed'  => 0,
                'durability'   => 9,  // Durab.
                'reqlevel'     => 7,  // Level
                'reqstrength'  => 10, // ReqStr
                'reqdexterity' => 11, // ReqDex
                'reqenergy'    => 0,
                'dw'           => 12,
                'dk'           => 13,
                'fe'           => 14,
                'mg'           => 15,
                'dl'           => 0,
                'su'           => 0,
                'rf'           => 0,
            ];
        }

        // SEÇÕES 7 A 11: Sets (Helms, Armors, Pants, Gloves, Boots)
        if ($section >= 7 && $section <= 11) {
            return [
                'x'            => 1,
                'y'            => 2,
                'name'         => 6,
                'damage_min'   => 0,
                'damage_max'   => 0,
                'defense'      => 8,  // Def.
                'attackspeed'  => 0,  // Sets não têm velocidade de ataque
                'durability'   => 10, // Durab. (Note que pula a coluna MagDef que é índice 9)
                'reqlevel'     => 7,  // Level
                'reqstrength'  => 11, // ReqStr
                'reqdexterity' => 12, // ReqDex
                'reqenergy'    => 0,
                'dw'           => 13,
                'dk'           => 14,
                'fe'           => 15,
                'mg'           => 16,
                'dl'           => 0,
                'su'           => 0,
                'rf'           => 0,
            ];
        }

        // SEÇÃO 12: Wings, Orbs e Scrolls de BK
        if ($section == 12) {
            return [
                'x'            => 1,
                'y'            => 2,
                'name'         => 6,
                'damage_min'   => 0,
                'damage_max'   => 0,
                'defense'      => 8,  // Defence (usado em asas)
                'attackspeed'  => 0,
                'durability'   => 9,  // Durab.
                'reqlevel'     => 10, // ReqLev
                'reqstrength'  => 12, // ReqStr
                'reqdexterity' => 13, // ReqDex
                'reqenergy'    => 11, // ReqEng
                'dw'           => 14,
                'dk'           => 15,
                'fe'           => 16,
                'mg'           => 17,
                'dl'           => 0,
                'su'           => 0,
                'rf'           => 0,
            ];
        }

        // SEÇÃO 13: Rings, Pendants e Itens de Evento (Pots, Feather, etc)
        if ($section == 13) {
            return [
                'x'            => 1,
                'y'            => 2,
                'name'         => 6,
                'damage_min'   => 0,
                'damage_max'   => 0,
                'defense'      => 0,
                'attackspeed'  => 0,
                'durability'   => 8,  // Durab.
                'reqlevel'     => 7,  // Level
                'reqstrength'  => 0,
                'reqdexterity' => 0,
                'reqenergy'    => 0,
                'dw'           => 13, // DW/SM
                'dk'           => 14, // DK/BK
                'fe'           => 15, // ELF/ME
                'mg'           => 16, // MG
                'dl'           => 0,
                'su'           => 0,
                'rf'           => 0,
            ];
        }

        // SEÇÃO 14: Consumíveis (Pots, Jewels, Quests, Convites)
        if ($section == 14) {
            return [
                'x'            => 1,
                'y'            => 2,
                'name'         => 6,
                'damage_min'   => 0,
                'damage_max'   => 0,
                'defense'      => 0,
                'attackspeed'  => 0,
                'durability'   => 0,
                'reqlevel'     => 8,  // Level coluna aqui é o requerimento
                'reqstrength'  => 0,
                'reqdexterity' => 0,
                'reqenergy'    => 0,
                // Consumíveis geralmente são liberados para todas as classes na 97
                'dw' => 0,
                'dk' => 0,
                'fe' => 0,
                'mg' => 0,
                'dl' => 0,
                'su' => 0,
                'rf' => 0,
            ];
        }

        // SEÇÃO 15: Scrolls de SM (Magias) e Joias Custom
        if ($section == 15) {
            return [
                'x'            => 1,
                'y'            => 2,
                'name'         => 6,
                'damage_min'   => 0,
                'damage_max'   => 0,
                'defense'      => 0,
                'attackspeed'  => 0,
                'durability'   => 0,
                'reqlevel'     => 8,  // ReqLvl
                'reqstrength'  => 0,
                'reqdexterity' => 0,
                'reqenergy'    => 9,  // ReqEng (Início dos valores altos de energia do SM)
                'dw'           => 10,
                'dk'           => 11,
                'fe'           => 12,
                'mg'           => 13,
                'dl'           => 0,
                'su'           => 0,
                'rf'           => 0,
            ];
        }

        return $default;
    }
}
