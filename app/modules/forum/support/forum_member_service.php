<?php

namespace MUCRM\modules\forum\support;

use MUCRM\modules\account\models\{character, user};
use MUCRM\modules\forum\models\{forum_member, forum_role};

class forum_member_service
{
    /** @var array<string, string> */
    private static array $membNameCache = [];

    public static function ensure_member(string $account): forum_member
    {
        $account = trim($account);
        if ($account === '') {
            throw new forum_exception('Conta inválida.');
        }

        $member = forum_member::query()->where('account', $account)->first();
        if ($member) {
            return $member;
        }

        $role = self::default_role();

        try {
            return forum_member::create([
                'account'      => $account,
                'role_id'      => $role->id,
                'topics_count' => 0,
                'posts_count'  => 0,
            ]);
        } catch (\Throwable $e) {
            // Corrida: dois requests da mesma conta nova (ex.: duplo clique no 1º post)
            // tentaram criar o membro juntos. O índice único (account) barrou o segundo —
            // o membro já existe, então é só usar o que foi criado.
            if (forum_errors::is_unique_violation($e)) {
                $member = forum_member::query()->where('account', $account)->first();
                if ($member) {
                    return $member;
                }
            }

            throw $e;
        }
    }

    public static function default_role(): forum_role
    {
        forum_permission_service::ensure_seeded();

        $role = forum_role::query()->where('is_default', 1)->order_by('sort_order', 'ASC')->first();
        if ($role) {
            return $role;
        }

        $role = forum_role::query()->where('slug', 'membro')->first();
        if ($role) {
            return $role;
        }

        throw new \RuntimeException('Role padrão do fórum não encontrada.');
    }

    public static function is_banned(forum_member $m): bool
    {
        if (!$m->banned_until) {
            return false;
        }

        try {
            $until = $m->banned_until instanceof \DateTimeInterface
                ? $m->banned_until
                : new \DateTimeImmutable((string) $m->banned_until);
        } catch (\Throwable) {
            return false;
        }

        return $until > new \DateTimeImmutable('now');
    }

    /**
     * Nick do fórum → memb_name (MEMB_INFO) → login (account).
     */
    public static function display_name(?forum_member $member = null, ?string $account = null): string
    {
        $account = trim((string) ($account ?? ($member->account ?? '')));
        $nick = trim((string) ($member->nickname ?? ''));
        if ($nick !== '') {
            return $nick;
        }

        $membName = self::memb_name_for($account);
        if ($membName !== '') {
            return $membName;
        }

        return $account !== '' ? $account : 'Anônimo';
    }

    /** Apara e junta espaços repetidos: "  João   Silva " → "João Silva". */
    public static function normalize_nickname(string $nick): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', $nick));
    }

    /**
     * O nome já aparece no fórum para OUTRA conta? (sem diferenciar maiúsculas)
     *
     * Bloqueia:
     *  1. nick igual ao de outro membro;
     *  2. nick igual ao nome padrão de outro membro que não definiu nick — o fórum
     *     mostra o memb_name (ou o login) dele, então seria se passar por ele.
     *
     * O índice único (migration 000042) é a garantia final contra dois saves simultâneos.
     */
    public static function nickname_in_use(string $nick, string $ownAccount): bool
    {
        $lower = mb_strtolower(self::normalize_nickname($nick));
        if ($lower === '') {
            return false;
        }

        $nickTaken = forum_member::query()
            ->where_raw('LOWER(nickname) = ?', [$lower])
            ->where('account', '!=', $ownAccount)
            ->exists();
        if ($nickTaken) {
            return true;
        }

        try {
            $sameName = user::query()
                ->select('memb___id')
                ->where_raw('(LOWER(memb_name) = ? OR LOWER(memb___id) = ?)', [$lower, $lower])
                ->where('memb___id', '!=', $ownAccount)
                ->limit(50)
                ->get();
        } catch (\Throwable) {
            return false; // tabela de contas indisponível: fica só a checagem de nicks
        }

        $accounts = [];
        foreach ($sameName as $u) {
            $accounts[] = (string) $u->memb___id;
        }
        if ($accounts === []) {
            return false;
        }

        // Só conta quem é membro do fórum e aparece com esse nome (sem nick próprio)
        return forum_member::query()
            ->where_in('account', $accounts)
            ->where_raw("(nickname IS NULL OR nickname = '')")
            ->exists();
    }

    public static function memb_name_for(string $account): string
    {
        $account = trim($account);
        if ($account === '') {
            return '';
        }

        if (array_key_exists($account, self::$membNameCache)) {
            return self::$membNameCache[$account];
        }

        try {
            $row = user::query()
                ->select('memb___id, memb_name')
                ->where('memb___id', $account)
                ->first();
            $name = trim((string) ($row->memb_name ?? ''));
        } catch (\Throwable) {
            $name = '';
        }

        return self::$membNameCache[$account] = $name;
    }

    /**
     * @param  array<int, string|null>  $accounts
     * @return array<string, string> account => display name
     */
    public static function map_display_names(array $accounts): array
    {
        $accounts = array_values(array_unique(array_filter(array_map(
            static fn ($a) => trim((string) $a),
            $accounts
        ), static fn ($a) => $a !== '')));

        $out = [];
        if ($accounts === []) {
            return $out;
        }

        $members = forum_member::query()->where_in('account', $accounts)->get();
        $byAcc = [];
        foreach ($members as $m) {
            $byAcc[(string) $m->account] = $m;
        }

        $needMemb = [];
        foreach ($accounts as $acc) {
            $m = $byAcc[$acc] ?? null;
            $nick = trim((string) ($m->nickname ?? ''));
            if ($nick !== '') {
                $out[$acc] = $nick;
            } else {
                $needMemb[] = $acc;
            }
        }

        if ($needMemb !== []) {
            try {
                $users = user::query()
                    ->select('memb___id, memb_name')
                    ->where_in('memb___id', $needMemb)
                    ->get();
                foreach ($users as $u) {
                    $id = (string) $u->memb___id;
                    $n = trim((string) ($u->memb_name ?? ''));
                    self::$membNameCache[$id] = $n;
                }
            } catch (\Throwable) {
            }

            foreach ($needMemb as $acc) {
                $n = self::$membNameCache[$acc] ?? '';
                $out[$acc] = $n !== '' ? $n : $acc;
            }
        }

        return $out;
    }

    /**
     * Personagens da conta (Name + Class) para o seletor do fórum.
     *
     * @return list<object{Name:string,Class:mixed}>
     */
    public static function characters_for_account(string $account): array
    {
        $account = trim($account);
        if ($account === '') {
            return [];
        }

        try {
            $rows = character::query()
                ->select('Name, Class')
                ->where('AccountID', $account)
                ->order_by('Name', 'ASC')
                ->get();
        } catch (\Throwable) {
            return [];
        }

        $out = [];
        foreach ($rows as $row) {
            $name = trim((string) ($row->Name ?? ''));
            if ($name === '') {
                continue;
            }
            $out[] = $row;
        }

        return $out;
    }

    public static function class_name(mixed $classId): string
    {
        $classes = config('character.classes') ?: [];
        $id = is_numeric($classId) ? (int) $classId : $classId;
        $name = $classes[$id]['name'] ?? $classes[(string) $id]['name'] ?? null;

        return is_string($name) && $name !== '' ? $name : 'Classe ' . (string) $classId;
    }

    /**
     * Dados do personagem principal do membro (ou null).
     *
     * @return array{name:string,class_id:mixed,class_name:string,url:string}|null
     */
    public static function main_character_info(?forum_member $member): ?array
    {
        if (!$member) {
            return null;
        }
        $name = trim((string) ($member->main_character ?? ''));
        if ($name === '') {
            return null;
        }

        try {
            $char = character::query()
                ->select('Name, Class, AccountID')
                ->where('Name', $name)
                ->where('AccountID', (string) $member->account)
                ->first();
        } catch (\Throwable) {
            $char = null;
        }

        if (!$char) {
            return null;
        }

        return [
            'name'       => (string) $char->Name,
            'class_id'   => $char->Class,
            'class_name' => self::class_name($char->Class),
            'url'        => (string) to('profile.show', ['type' => 'char', 'name' => $char->Name]),
        ];
    }

    /**
     * @param  array<int, string>  $accounts
     * @return array<string, array{name:string,class_id:mixed,class_name:string,url:string}>
     */
    public static function map_main_characters(array $accounts): array
    {
        $accounts = array_values(array_unique(array_filter(array_map(
            static fn ($a) => trim((string) $a),
            $accounts
        ), static fn ($a) => $a !== '')));

        if ($accounts === []) {
            return [];
        }

        $members = forum_member::query()
            ->where_in('account', $accounts)
            ->get();

        $wanted = [];
        foreach ($members as $m) {
            $n = trim((string) ($m->main_character ?? ''));
            if ($n !== '') {
                $wanted[(string) $m->account] = $n;
            }
        }
        if ($wanted === []) {
            return [];
        }

        try {
            $chars = character::query()
                ->select('Name, Class, AccountID')
                ->where_in('Name', array_values($wanted))
                ->get();
        } catch (\Throwable) {
            return [];
        }

        $byName = [];
        foreach ($chars as $c) {
            $byName[(string) $c->Name] = $c;
        }

        $out = [];
        foreach ($wanted as $acc => $charName) {
            $c = $byName[$charName] ?? null;
            if (!$c || strcasecmp((string) $c->AccountID, $acc) !== 0) {
                continue;
            }
            $out[$acc] = [
                'name'       => (string) $c->Name,
                'class_id'   => $c->Class,
                'class_name' => self::class_name($c->Class),
                'url'        => (string) to('profile.show', ['type' => 'char', 'name' => $c->Name]),
            ];
        }

        return $out;
    }
}
