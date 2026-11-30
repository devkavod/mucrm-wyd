<?php

namespace MUCRM\shared\services\vault;

use MUCRM\engine\support\config\config;
use MUCRM\modules\account\models\warehouse;
use MUCRM\modules\shop\models\shop_item;

class vault_service
{
    private string $accountId;

    private string $items = '';

    private int $vaultverify = -1;

    private array $vaultSlots = [];

    private ?int $binary = null;

    private ?int $line = null;

    private ?int $slot = 120;

    private int $diviser;

    private int $dbVersion;

    private string $serverType = 'NEW';

    private array $shopItemsCache = [];

    private bool $booted = false;

    private bool $collisionMapReady = false;

    /** @var int|null Tamanho da coluna warehouse.Items (não muda em runtime). */
    private static ?int $itemsColumnLength = null;

    /** @var array<string, object> Cache compartilhado por request. */
    private static array $sharedShopItemsCache = [];

    public function __construct(?string $accountId = null)
    {
        $this->dbVersion  = (int) config::get('webshop.db_version', 2);
        $this->diviser    = $this->dbVersion > 1 ? 32 : 20;
        $this->serverType = $this->dbVersion > 1 ? 'NEW' : 'OLD';
        $this->accountId  = $accountId ?? (auth()?->memb___id ?? '');
    }

    /**
     * Carrega o baú do banco para a memória uma única vez.
     * Só busca no shopping os itens que realmente estão no baú (não o catálogo inteiro).
     */
    public function initialize(string $accountId): void
    {
        $this->boot_slots($accountId);
        $this->warm_shop_items_from_vault();
        $this->parse_existing_items();
    }

    /**
     * Só lê warehouse + slots. Sem catálogo do shop e sem mapa de colisão.
     * Usado no anúncio (remover hex do baú não precisa do grid completo).
     */
    public function boot_slots(string $accountId): void
    {
        $this->accountId = $accountId;
        $this->boot_warehouse();
        $this->slot_vault();
        $this->booted = true;
    }

    /**
     * Varre os itens vindos do banco e gera o mapa de colisão inicial
     */
    public function parse_existing_items(): void
    {
        for ($i = 0; $i < $this->slot; $i++) {
            $slotHex = strtoupper($this->vaultSlots[$i]['hex'] ?? '');

            if (!$this->is_empty_slot_hex($slotHex)) {
                $details = $this->find_shop_item_by_vault_hex($slotHex);

                $this->vaultSlots[$i]['key']        = $details->id ?? null;
                $this->vaultSlots[$i]['width']      = (int) ($details->x ?? 0);
                $this->vaultSlots[$i]['height']     = (int) ($details->y ?? 0);
                $this->vaultSlots[$i]['name']       = $details->name ?? null;
                $this->vaultSlots[$i]['durability'] = $details->durability ?? null;
                $this->vaultSlots[$i]['free']       = false;
            } else {
                $this->vaultSlots[$i]['key']    = null;
                $this->vaultSlots[$i]['width']  = 0;
                $this->vaultSlots[$i]['height'] = 0;
                $this->vaultSlots[$i]['name']   = null;
                $this->vaultSlots[$i]['free']   = true;
                $this->vaultSlots[$i]['hex']    = str_repeat('F', $this->diviser);
            }
        }

        # Mapeamento de blocos ocupados por itens compostos (Ex: Asas, Armas)
        for ($i = 0; $i < $this->slot; $i++) {
            $slotHex = strtoupper($this->vaultSlots[$i]['hex'] ?? '');

            if (!$this->is_empty_slot_hex($slotHex)) {
                for ($width = 0; $width < $this->vaultSlots[$i]['width']; $width++) {
                    for ($height = 0; $height < $this->vaultSlots[$i]['height']; $height++) {
                        $target = $i + $width + (8 * $height);

                        if (isset($this->vaultSlots[$target])) {
                            $this->vaultSlots[$target]['free'] = false;
                        }
                    }
                }
            }
        }

        $this->collisionMapReady = true;
    }

    private function is_empty_slot_hex(string $slotHex): bool
    {
        $slotHex = strtoupper($slotHex);

        return $slotHex === ''
            || $slotHex === str_repeat('F', $this->diviser)
            || $slotHex === str_repeat('0', $this->diviser);
    }
    /**
     * Trava o warehouse para operações transacionais.
     * Preferir chamar ANTES de initialize() para ler o baú já sob lock.
     */
    public function lock_warehouse(): void
    {
        if ($this->accountId === '') {
            throw new \RuntimeException('AccountID não definido para lock do warehouse.');
        }

        warehouse::where('AccountID', $this->accountId)->lock_for_update()->first();
    }

    public function count_item_hex(string $hex): int
    {
        $count = 0;

        foreach ($this->vaultSlots as $slot) {
            if (strtoupper($slot['hex'] ?? '') === strtoupper($hex)) {
                $count++;
            }
        }

        return $count;
    }

    public function has_item_hex(string $hex): bool
    {
        return $this->count_item_hex($hex) > 0;
    }

    /**
     * Checagem leve pra tooltip: 1 SELECT no warehouse + strpos no hex.
     * Evita boot_slots/parse de 120 slots a cada hover.
     */
    public static function account_owns_hex(string $accountId, string $hex): bool
    {
        $hex = strtoupper(preg_replace('/[^0-9A-Fa-f]/', '', $hex) ?? '');

        if ($hex === '' || !in_array(strlen($hex), [20, 32], true)) {
            return false;
        }

        $warehouse = warehouse::where('AccountID', $accountId)->first();

        if (!$warehouse || !isset($warehouse->Items)) {
            return false;
        }

        $blob = strtoupper(bin2hex($warehouse->Items));

        return str_contains($blob, $hex);
    }

    /**
     * Algoritmo de Verificação de Espaço Vago
     */
    public function has_free_space(int $width, int $height): bool
    {
        if (!$this->collisionMapReady) {
            $this->parse_existing_items();
        }

        for ($i = 0; $i < $this->slot; $i++) {
            $slotHex = strtoupper($this->vaultSlots[$i]['hex'] ?? '');

            if ($slotHex !== str_repeat('F', $this->diviser)) {
                continue;
            }

            $col = (int) ($this->vaultSlots[$i]['column'] ?? 0);
            $row = (int) ($this->vaultSlots[$i]['line'] ?? 0);

            $full = false;

            if (($col + $width) > 8) {
                $full = true;
            }

            if (($row + $height) > $this->line) {
                $full = true;
            }

            if (!$full) {
                for ($cTemp = 0; $cTemp < $width; $cTemp++) {
                    for ($rTemp = 0; $rTemp < $height; $rTemp++) {
                        $target = $i + $cTemp + (8 * $rTemp);

                        if (
                            !isset($this->vaultSlots[$target]) ||
                            (($this->vaultSlots[$target]['free'] ?? true) === false)
                        ) {
                            $full = true;

                            break 2;
                        }
                    }
                }
            }

            if (!$full) {
                return true;
            }
        }

        return false;
    }

    /**
     * Tenta adicionar o item de forma virtual no mapa em memória
     */
    public function add_item(string $itemHex, int $itemX, int $itemY): bool
    {
        if (!$this->collisionMapReady) {
            $this->parse_existing_items();
        }

        $this->vaultverify = -1;

        for ($i = 0; $i < $this->slot; $i++) {
            $slotHex = strtoupper($this->vaultSlots[$i]['hex'] ?? '');

            if ($slotHex !== str_repeat('F', $this->diviser)) {
                continue;
            }

            $width  = $itemX;
            $height = $itemY;
            $column = (int) ($this->vaultSlots[$i]['column'] ?? 0);
            $line   = (int) ($this->vaultSlots[$i]['line'] ?? 0);

            $full = false;

            if (($column + $width) > 8) {
                $full = true;
            }

            if (($line + $height) > $this->line) {
                $full = true;
            }

            if (!$full) {
                for ($cTemp = 0; $cTemp < $width; $cTemp++) {
                    for ($lTemp = 0; $lTemp < $height; $lTemp++) {
                        $target = $i + $cTemp + (8 * $lTemp);

                        if (
                            !isset($this->vaultSlots[$target]) ||
                            ($this->vaultSlots[$target]['free'] ?? false) === false
                        ) {
                            $full = true;

                            break 2;
                        }
                    }
                }
            }

            if ($full === false) {
                $this->vaultverify = $i;

                break;
            }
        }

        if ($this->vaultverify < 0) {
            return false;
        }

        // Aloca o item na posição inicial encontrada
        $this->vaultSlots[$this->vaultverify]['free']   = false;
        $this->vaultSlots[$this->vaultverify]['hex']    = strtoupper($itemHex);
        $this->vaultSlots[$this->vaultverify]['width']  = $itemX;
        $this->vaultSlots[$this->vaultverify]['height'] = $itemY;

        // Varre todo o retângulo ocupado pelo novo item
        for ($width = 0; $width < $itemX; $width++) {
            for ($height = 0; $height < $itemY; $height++) {
                $target = $this->vaultverify + $width + (8 * $height);

                if (isset($this->vaultSlots[$target])) {
                    $this->vaultSlots[$target]['free'] = false;
                }
            }
        }

        return true;
    }

    public function add_item_and_save(string $itemHex, int $width, int $height): bool
    {
        if (!$this->add_item($itemHex, $width, $height)) {
            return false;
        }

        return $this->save();
    }

    /**
     * Remove um hex do baú em memória (sem gravar).
     * Usado pela reciclagem em lote — o save() é chamado uma vez no final.
     * Diferente de remove_item_safe: não valida active_in_market e não persiste.
     */
    /**
     * Substitui o hex de um item no mesmo slot (upgrade/workshop).
     * Mantém largura/altura — o item não muda de tamanho.
     */
    public function replace_item_hex(string $oldHex, string $newHex): bool
    {
        $oldHex = strtoupper(preg_replace('/[^0-9A-Fa-f]/', '', $oldHex) ?? '');
        $newHex = strtoupper(preg_replace('/[^0-9A-Fa-f]/', '', $newHex) ?? '');

        if ($oldHex === '' || $newHex === '' || strlen($newHex) !== $this->diviser) {
            return false;
        }

        foreach ($this->vaultSlots as $i => $slot) {
            if (strtoupper($slot['hex'] ?? '') !== $oldHex) {
                continue;
            }

            $this->vaultSlots[$i]['hex']  = $newHex;
            $this->vaultSlots[$i]['free'] = false;

            return true;
        }

        return false;
    }

    public function clear_item_hex(string $hex, int $width = 1, int $height = 1): bool
    {
        $hex    = strtoupper($hex);
        $width  = max(1, $width);
        $height = max(1, $height);
        $empty  = str_repeat('F', $this->diviser);
        $found  = false;

        foreach ($this->vaultSlots as $i => $slot) {
            if (strtoupper($slot['hex'] ?? '') !== $hex) {
                continue;
            }

            $this->vaultSlots[$i]['hex']  = $empty;
            $this->vaultSlots[$i]['free'] = true;
            $found                        = true;

            for ($w = 0; $w < $width; $w++) {
                for ($h = 0; $h < $height; $h++) {
                    $target = $i + $w + (8 * $h);

                    if (isset($this->vaultSlots[$target])) {
                        $this->vaultSlots[$target]['free'] = true;
                        $this->vaultSlots[$target]['hex']  = $empty;
                    }
                }
            }

            break;
        }

        return $found;
    }

    public function remove_item_safe(string $hex): bool
    {
        $found = false;

        foreach ($this->vaultSlots as $i => $slot) {
            if (strtoupper($slot['hex'] ?? '') === strtoupper($hex) && !$found) {
                $shopItem = $this->find_shop_item_by_vault_hex($hex);

                if (!$shopItem) {
                    throw new \Exception('Não foi possível reconhecer este item no banco de dados do shopping.');
                }

                if (!$shopItem->active_in_market) {
                    throw new \Exception('Este item não pode ser adicionado ao mercado.');
                }

                $width  = max(1, (int) ($shopItem->x ?? 1));
                $height = max(1, (int) ($shopItem->y ?? 1));

                if (!$this->clear_item_hex($hex, $width, $height)) {
                    return false;
                }

                $found = true;
            }
        }

        if (!$found) {
            return false;
        }

        return $this->save();
    }

    /**
     * Comprime a matriz modificada de volta em Hex e salva em uma única query.
     * Não relê o banco: a memória já é a fonte da verdade do que foi gravado.
     */
    public function save(): bool
    {
        $x = '';

        for ($i = 0; $i < $this->slot; $i++) {
            $x .= strtoupper($this->vaultSlots[$i]['hex'] ?? str_repeat('F', $this->diviser));
        }

        if (!ctype_xdigit($x)) {
            throw new \RuntimeException('Dados do baú corrompidos: hex inválido.');
        }

        $result = \DB::prepare("UPDATE warehouse SET Items = 0x{$x} WHERE AccountID = ?")
            ->execute([$this->accountId]);

        if (!$result) {
            return false;
        }

        $this->items = $x;

        return true;
    }

    public function getVaultItems(): array
    {
        $this->accountId = $this->accountId ?: (auth()?->memb___id ?? '');

        if (!$this->booted) {
            $this->boot_slots($this->accountId);
        }

        $this->warm_shop_items_from_vault();

        $myItems = [];

        foreach ($this->vaultSlots as $slot) {
            $shopItem = $this->find_shop_item_by_vault_hex($slot['hex'] ?? '');

            if (!$shopItem) {
                continue;
            }

            // Tooltip montado na carga do baú — hover não dispara request.
            $described = item_presenter::describe($slot['hex'], $shopItem, true);

            if (empty($described['details'])) {
                continue;
            }

            $myItems[] = [
                'id'               => $shopItem->id,
                'name'             => $shopItem->name,
                'x'                => (int) $shopItem->x,
                'y'                => (int) $shopItem->y,
                'hex'              => $slot['hex'],
                'details'          => $described['details'],
                'strings'          => $described['tooltip'],
                'tooltip_html'     => item_presenter::tooltip_html($described['details'], $shopItem),
                'line'             => $slot['line'],
                'column'           => $slot['column'],
                'image'             => $shopItem->image,
                'active_in_market'  => (bool) $shopItem->active_in_market,
                'active_in_workshop' => (bool) ($shopItem->active_in_workshop ?? false),
            ];
        }

        return $myItems;
    }

    public function get_processed_vault(): array
    {
        $items = $this->getVaultItems();

        $lines         = $this->line ?? 15;
        $vaultGrid     = array_fill(0, $lines, array_fill(0, 8, false));
        $vaultItemsMap = [];

        foreach ($items as $it) {

            // Ativar somente se não quiser que o item apareça no baú do player (mercado de item)
            // if(!$it['active_in_market']) continue;

            $l = $it['line'] ?? 0;
            $c = $it['column'] ?? 0;
            $w = max(1, (int) ($it['x'] ?? 1));
            $h = max(1, (int) ($it['y'] ?? 1));

            $it['is_excellent']  = (bool) ($it['details']['is_excellent'] ?? false);
            $it['is_ancient']    = (bool) ($it['details']['is_ancient'] ?? false);
            $it['is_380']        = (bool) ($it['details']['is_380'] ?? false);
            $it['is_fenrir']     = (bool) ($it['details']['is_fenrir'] ?? false);
            $it['fenrir_type']   = $it['details']['fenrir_type'] ?? null;
            $it['is_stackable']  = (bool) ($it['details']['is_stackable'] ?? false);
            $it['quantity']      = (int) ($it['details']['quantity'] ?? 1);
            $it['level']         = (int) ($it['details']['level'] ?? 0);
            $it['active_market']  = $it['active_in_market'];
            $it['active_workshop'] = (bool) ($it['active_in_workshop'] ?? false);
            $it['display_name']   = \item_display_name($it['name'] ?? '', $it['details'] ?? []);

            $vaultItemsMap[$l][$c] = $it;

            for ($row = $l; $row < $l + $h; $row++) {
                for ($col = $c; $col < $c + $w; $col++) {
                    if ($row < $lines && $col < 8) {
                        $vaultGrid[$row][$col] = true;
                    }
                }
            }
        }

        return [
            'grid'  => $vaultGrid,
            'map'   => $vaultItemsMap,
            'lines' => $lines,
        ];
    }

    public function boot_warehouse(): void
    {
        $this->binary = $this->resolve_items_column_length();
        $totalDbSlots = (int) (($this->binary * 2) / $this->diviser);

        // Trava cravada no limite de 120 slots/15 linhas da interface
        $this->slot = min(120, $totalDbSlots);
        $this->line = (int) ($this->slot / 8);

        $warehouse = warehouse::where('AccountID', $this->accountId)->first();

        if (!$warehouse) {
            $emptyHex = str_repeat('F', $this->binary * 2);
            \DB::prepare(
                "INSERT INTO warehouse (AccountID, Items, Money, EndUseDate, DbVersion, pw) VALUES (?, 0x{$emptyHex}, 0, GETDATE(), {$this->dbVersion}, 0)"
            )->execute([$this->accountId]);

            $warehouse = warehouse::where('AccountID', $this->accountId)->first();
        }

        $this->items             = strtoupper(bin2hex($warehouse->Items));
        $this->collisionMapReady = false;
    }

    /**
     * Tamanho da coluna Items: query indexada + cache estático/arquivo.
     * Evita o scan clássico com OBJECT_NAME(id) em syscolumns.
     */
    private function resolve_items_column_length(): int
    {
        if (self::$itemsColumnLength !== null && self::$itemsColumnLength > 0) {
            return self::$itemsColumnLength;
        }

        $cacheKey = 'vault.warehouse.items_column_length';
        $cached   = cache()->get($cacheKey);

        if (is_numeric($cached) && (int) $cached > 0) {
            return self::$itemsColumnLength = (int) $cached;
        }

        $stmt = \DB::prepare(
            "SELECT c.max_length AS length
             FROM sys.columns c
             INNER JOIN sys.tables t ON c.object_id = t.object_id
             WHERE t.name = N'warehouse' AND c.name = N'Items'"
        );
        $stmt->execute();
        $length = $stmt->fetch()->length ?? null;

        // varbinary(max) retorna -1; baú MU usa tamanho fixo.
        if (!$length || (int) $length < 1) {
            throw new \RuntimeException('Não foi possível identificar o tamanho da coluna warehouse.Items');
        }

        self::$itemsColumnLength = (int) $length;
        cache()->put($cacheKey, self::$itemsColumnLength, 60 * 24);

        return self::$itemsColumnLength;
    }

    public function slot_vault(): array
    {
        $i                       = 0;
        $this->vaultSlots        = [];
        $this->collisionMapReady = false;

        for ($line = 0; $line < $this->line; $line++) {
            for ($column = 0; $column < 8; $column++) {
                $slotIndex = (int) ($i / $this->diviser);

                $this->vaultSlots[$slotIndex]['hex']    = strtoupper(substr($this->items, $i, $this->diviser));
                $this->vaultSlots[$slotIndex]['line']   = $line;
                $this->vaultSlots[$slotIndex]['column'] = $column;

                $i += $this->diviser;
            }
        }

        return $this->vaultSlots;
    }

    /**
     * @return list<string>
     */
    private function shop_item_select_columns(): array
    {
        return [
            'id',
            'id_item',
            'section',
            'x',
            'y',
            'image',
            'durability',
            'name',
            'damage_min',
            'damage_max',
            'defense',
            'attackspeed',
            'req_level',
            'req_strength',
            'req_dexterity',
            'req_energy',
            'req_vitality',
            'req_leadership',
            'dw',
            'dk',
            'fe',
            'mg',
            'dl',
            'su',
            'rf',
            'active_in_market',
            'active_in_workshop',
        ];
    }

    /**
     * Busca no shopping só os itens presentes no baú (1 query), não o catálogo inteiro.
     */
    public function warm_shop_items_from_vault(): void
    {
        if (!empty(self::$sharedShopItemsCache) && empty($this->shopItemsCache)) {
            $this->shopItemsCache = self::$sharedShopItemsCache;
        }

        $needed = [];

        foreach ($this->vaultSlots as $slot) {
            $hex = strtoupper((string) ($slot['hex'] ?? ''));

            if ($this->is_empty_slot_hex($hex)) {
                continue;
            }

            $identity = $this->hex_to_section_index($hex);

            if ($identity === null) {
                continue;
            }

            $key = $identity['section'] . ':' . $identity['index'];

            if (!isset($this->shopItemsCache[$key]) && !isset(self::$sharedShopItemsCache[$key])) {
                $needed[$key] = $identity;
            }
        }

        if ($needed === []) {
            $this->shopItemsCache = array_replace(self::$sharedShopItemsCache, $this->shopItemsCache);

            return;
        }

        $sqlParts = [];
        $bindings = [];

        foreach ($needed as $identity) {
            $sqlParts[] = '(section = ? AND id_item = ?)';
            $bindings[] = $identity['section'];
            $bindings[] = $identity['index'];
        }

        $items = shop_item::select(...$this->shop_item_select_columns())
            ->where_raw('(' . implode(' OR ', $sqlParts) . ')', $bindings)
            ->get();

        foreach ($items as $item) {
            $key                              = $item->section . ':' . $item->id_item;
            $this->shopItemsCache[$key]       = $item;
            self::$sharedShopItemsCache[$key] = $item;
        }
    }

    public function load_shop_items_cache(): void
    {
        $this->warm_shop_items_from_vault();
    }

    /**
     * @return array{section: int, index: int}|null
     */
    public function hex_to_section_index(string $slotHex): ?array
    {
        $slotHex = strtoupper($slotHex);

        if ($this->is_empty_slot_hex($slotHex) || strlen($slotHex) < 16) {
            return null;
        }

        if ($this->serverType === 'NEW') {
            if (strlen($slotHex) < 19) {
                return null;
            }

            $category  = hexdec(substr($slotHex, 18, 1));
            $index     = hexdec(substr($slotHex, 0, 2));
            $excellent = hexdec(substr($slotHex, 14, 2));

            if ($excellent >= 128) {
                $index += 256;
            }

            return ['section' => (int) $category, 'index' => (int) $index];
        }

        $index       = substr($slotHex, 0, 2);
        $unique      = substr($slotHex, 14, 2);
        $uniquevault = (hexdec($unique) >= 128 ? 8 : 0);
        $new         = substr($slotHex, 6, 2);

        $val = hexdec(substr($index, 0, 2));
        $sec = ($val >> 5) & 0x07;
        $idx = $val & 0x1F;

        if ($new === 'F9') {
            $idx += 32;
        }

        return [
            'section' => (int) ($sec + $uniquevault),
            'index'   => (int) $idx,
        ];
    }

    public function find_shop_item_by_vault_hex(string $slotHex): ?object
    {
        $identity = $this->hex_to_section_index($slotHex);

        if ($identity === null) {
            return null;
        }

        $key = $identity['section'] . ':' . $identity['index'];

        if (isset($this->shopItemsCache[$key])) {
            return $this->shopItemsCache[$key];
        }

        if (isset(self::$sharedShopItemsCache[$key])) {
            return $this->shopItemsCache[$key] = self::$sharedShopItemsCache[$key];
        }

        // Anunciar: 1 item só, sem aquecer o baú inteiro
        $item = shop_item::select(...$this->shop_item_select_columns())
            ->where('section', $identity['section'])
            ->where('id_item', $identity['index'])
            ->first();

        if ($item) {
            $this->shopItemsCache[$key]       = $item;
            self::$sharedShopItemsCache[$key] = $item;
        }

        return $item;
    }

    public function getLineCount(): int
    {
        return $this->line ?? 15;
    }

    public function getSlotCount(): int
    {
        return $this->slot ?? 120;
    }

    /**
     * Estado do baú para o Item Maker admin (itens conhecidos e hex bruto desconhecido).
     *
     * @return array{lines: int, columns: int, slots: int, grid: array, items: array}
     */
    public function get_editor_state(): array
    {
        if (!$this->booted) {
            throw new \RuntimeException('Baú não inicializado.');
        }

        if (!$this->collisionMapReady) {
            $this->parse_existing_items();
        }

        $this->warm_shop_items_from_vault();

        $lines   = (int) ($this->line ?? 15);
        $columns = 8;
        $grid    = array_fill(0, $lines, array_fill(0, $columns, false));
        $items   = [];

        foreach ($this->vaultSlots as $index => $slot) {
            $hex = strtoupper((string) ($slot['hex'] ?? ''));

            if ($this->is_empty_slot_hex($hex)) {
                continue;
            }

            $shopItem = $this->find_shop_item_by_vault_hex($hex);
            $width    = max(1, (int) ($shopItem->x ?? $slot['width'] ?? 1));
            $height   = max(1, (int) ($shopItem->y ?? $slot['height'] ?? 1));
            $line     = (int) ($slot['line'] ?? 0);
            $column   = (int) ($slot['column'] ?? 0);

            $described = $shopItem
                ? item_presenter::describe($hex, $shopItem, true)
                : item_presenter::describe($hex, null, false);

            $details = $described['details'] ?? [];
            $entry = [
                'slot'         => (int) $index,
                'hex'          => $hex,
                'line'         => $line,
                'column'       => $column,
                'x'            => $width,
                'y'            => $height,
                'known'        => (bool) $shopItem,
                'proto_id'     => $shopItem->id ?? null,
                'name'         => $shopItem->name ?? 'Item desconhecido',
                'display_name' => $shopItem
                    ? \item_display_name($shopItem->name ?? '', $details)
                    : 'Item desconhecido',
                'image'        => $shopItem->image ?? null,
                'image_url'    => item_image($shopItem->image ?? null),
                'details'      => $details,
                'tooltip_html' => $shopItem
                    ? item_presenter::tooltip_html($details, $shopItem)
                    : '',
                'level'        => (int) ($details['level'] ?? 0),
                'is_excellent' => (bool) ($details['is_excellent'] ?? false),
                'is_ancient'   => (bool) ($details['is_ancient'] ?? false),
            ];

            $items[] = $entry;
            $grid[$line][$column] = $entry;

            for ($row = $line; $row < $line + $height; $row++) {
                for ($col = $column; $col < $column + $width; $col++) {
                    if ($row === $line && $col === $column) {
                        continue;
                    }
                    if ($row < $lines && $col < $columns) {
                        $grid[$row][$col] = true;
                    }
                }
            }
        }

        return [
            'lines'   => $lines,
            'columns' => $columns,
            'slots'   => (int) ($this->slot ?? 0),
            'grid'    => $grid,
            'items'   => $items,
        ];
    }

    public function find_slot_index_by_hex(string $hex): ?int
    {
        $hex = strtoupper(preg_replace('/[^0-9A-Fa-f]/', '', $hex) ?? '');

        foreach ($this->vaultSlots as $index => $slot) {
            if (strtoupper((string) ($slot['hex'] ?? '')) === $hex) {
                return (int) $index;
            }
        }

        return null;
    }
}
