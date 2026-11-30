<?php

namespace MUCRM\modules\forum\support;

use MUCRM\modules\forum\models\{forum_category, forum_category_permission, forum_member, forum_post, forum_role, forum_topic};

class forum_permission_service
{
    /** Cargos padrão já conferidos neste request. */
    private static bool $seeded = false;

    /**
     * Cria os cargos padrão na primeira execução do fórum.
     *
     * Dois acessos simultâneos logo após a instalação podem tentar criar os
     * mesmos cargos: o índice único (slug) barra o segundo, e esse erro é
     * ignorado — o cargo já existe, que é o que importa.
     */
    public static function ensure_seeded(): void
    {
        if (self::$seeded) {
            return;
        }

        if (forum_role::query()->exists()) {
            self::$seeded = true;

            return;
        }

        foreach (self::default_roles() as $role) {
            try {
                forum_role::create($role);
            } catch (\Throwable $e) {
                if (!forum_errors::is_unique_violation($e)) {
                    throw $e;
                }
            }
        }

        self::$seeded = true;
    }

    /** @return list<array<string, mixed>> */
    private static function default_roles(): array
    {
        return [[
            'name'              => 'Membro',
            'slug'              => 'membro',
            'badge_label'       => 'Membro',
            'color'             => '#6b7280',
            'is_default'        => 1,
            'is_staff'          => 0,
            'perm_edit'         => 1,
            'perm_ban'          => 0,
            'perm_create_topic' => 1,
            'perm_manage_topic' => 0,
            'perm_delete_post'  => 0,
            'sort_order'        => 10,
        ], [
            'name'              => 'Moderador',
            'slug'              => 'moderador',
            'badge_label'       => 'Mod',
            'color'             => '#2563eb',
            'is_default'        => 0,
            'is_staff'          => 0,
            'perm_edit'         => 1,
            'perm_ban'          => 1,
            'perm_create_topic' => 1,
            'perm_manage_topic' => 1,
            'perm_delete_post'  => 1,
            'sort_order'        => 20,
        ], [
            'name'              => 'Admin',
            'slug'              => 'admin',
            'badge_label'       => 'Admin',
            'color'             => '#dc2626',
            'is_default'        => 0,
            'is_staff'          => 1,
            'perm_edit'         => 1,
            'perm_ban'          => 1,
            'perm_create_topic' => 1,
            'perm_manage_topic' => 1,
            'perm_delete_post'  => 1,
            'sort_order'        => 30,
        ]];
    }

    public static function for_account(?string $account): ?forum_member
    {
        $account = trim((string) $account);
        if ($account === '') {
            return null;
        }

        return forum_member_service::ensure_member($account);
    }

    public static function role_for(?string $account): ?forum_role
    {
        $member = self::for_account($account);
        if ($member) {
            return $member->role ?? forum_role::find($member->role_id);
        }

        try {
            return forum_member_service::default_role();
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Cargo padrão (Membro) tem a flag nesta categoria?
     * Usado p/ cadeado "só equipe" na home.
     */
    public static function default_role_can(forum_category $cat, string $flag): bool
    {
        try {
            $role = forum_member_service::default_role();
        } catch (\Throwable) {
            return false;
        }

        if ((int) $role->is_staff === 1) {
            return true;
        }

        // create_topic também exige perm do cargo
        if ($flag === 'can_create_topic' && !$role->has_perm('perm_create_topic')) {
            return false;
        }

        $perm = forum_category_permission::query()
            ->where('category_id', $cat->id)
            ->where('role_id', $role->id)
            ->first();

        if (!$perm) {
            return $flag === 'can_view';
        }

        return (int) ($perm->{$flag} ?? 0) === 1;
    }

    public static function can_view(forum_category $cat, ?string $account): bool
    {
        return self::check_category($cat, $account, 'can_view');
    }

    public static function can_create_topic(forum_category $cat, ?string $account): bool
    {
        if (!self::role_allows($account, 'perm_create_topic')) {
            return false;
        }

        return self::check_category($cat, $account, 'can_create_topic');
    }

    public static function can_reply(forum_category $cat, ?string $account): bool
    {
        return self::check_category($cat, $account, 'can_reply');
    }

    /** @deprecated use can_manage_topic / can_delete_post / can_ban */
    public static function can_moderate(forum_category $cat, ?string $account): bool
    {
        return self::can_manage_topic($cat, $account)
            || self::can_delete_post($cat, $account)
            || self::can_ban($account);
    }

    public static function can_manage_topic(forum_category $cat, ?string $account): bool
    {
        if (!self::role_allows($account, 'perm_manage_topic')) {
            return false;
        }

        return self::check_category($cat, $account, 'can_moderate')
            || self::is_staff($account);
    }

    public static function can_delete_post(forum_category $cat, ?string $account): bool
    {
        if (!self::role_allows($account, 'perm_delete_post')) {
            return false;
        }

        return self::check_category($cat, $account, 'can_moderate')
            || self::is_staff($account);
    }

    public static function can_ban(?string $account): bool
    {
        return self::role_allows($account, 'perm_ban');
    }

    public static function can_edit_post(forum_post $post, ?string $account): bool
    {
        $account = trim((string) $account);
        if ($account === '') {
            return false;
        }

        $topic = $post->topic ?? forum_topic::find($post->topic_id);
        $category = $topic?->category ?? ($topic ? forum_category::find($topic->category_id) : null);
        if (!$category || !self::can_view($category, $account)) {
            return false;
        }

        if (self::is_banned($account)) {
            return false;
        }

        // Moderador com manage_topic pode editar qualquer post
        if ($topic && self::can_manage_topic($category, $account)) {
            return true;
        }

        if (!self::role_allows($account, 'perm_edit')) {
            return false;
        }

        return strcasecmp((string) $post->account, $account) === 0;
    }

    public static function can_edit_topic(forum_topic $topic, ?string $account): bool
    {
        $account = trim((string) $account);
        if ($account === '') {
            return false;
        }

        $category = $topic->category ?? forum_category::find($topic->category_id);
        if (!$category || !self::can_view($category, $account)) {
            return false;
        }

        if (self::is_banned($account)) {
            return false;
        }

        if (self::can_manage_topic($category, $account)) {
            return true;
        }

        if (!self::role_allows($account, 'perm_edit')) {
            return false;
        }

        return strcasecmp((string) $topic->account, $account) === 0;
    }

    public static function is_topic_owner(forum_topic $topic, ?string $account): bool
    {
        $account = trim((string) $account);
        if ($account === '') {
            return false;
        }

        return strcasecmp((string) $topic->account, $account) === 0;
    }

    /**
     * Dono ou quem tem perm de gerenciar tópico pode trancar.
     */
    public static function can_lock_topic(forum_topic $topic, ?string $account): bool
    {
        $account = trim((string) $account);
        if ($account === '' || self::is_banned($account)) {
            return false;
        }

        if ((int) $topic->is_locked === 1) {
            return false;
        }

        $category = $topic->category ?? forum_category::find($topic->category_id);
        if (!$category || !self::can_view($category, $account)) {
            return false;
        }

        if (self::can_manage_topic($category, $account)) {
            return true;
        }

        return self::is_topic_owner($topic, $account);
    }

    /**
     * Reabrir:
     * - se equipe trancou (staff_locked): só quem tem perm de gerenciar
     * - se dono trancou: dono ou equipe
     */
    public static function can_unlock_topic(forum_topic $topic, ?string $account): bool
    {
        $account = trim((string) $account);
        if ($account === '' || self::is_banned($account)) {
            return false;
        }

        if ((int) $topic->is_locked !== 1) {
            return false;
        }

        $category = $topic->category ?? forum_category::find($topic->category_id);
        if (!$category || !self::can_view($category, $account)) {
            return false;
        }

        if (self::can_manage_topic($category, $account)) {
            return true;
        }

        // Tranca da equipe: membro/dono não reabre
        if ((int) ($topic->staff_locked ?? 0) === 1) {
            return false;
        }

        return self::is_topic_owner($topic, $account);
    }

    public static function is_staff(?string $account): bool
    {
        $role = self::role_for($account);

        return $role ? $role->is_staff_role() : false;
    }

    public static function is_banned(?string $account): bool
    {
        $member = self::for_account($account);

        return $member ? forum_member_service::is_banned($member) : false;
    }

    public static function role_allows(?string $account, string $flag): bool
    {
        if (self::is_banned($account)) {
            return false;
        }

        $role = self::role_for($account);
        if (!$role) {
            return false;
        }

        return $role->has_perm($flag);
    }

    /**
     * Resolve a categoria folha usada na matriz de permissões.
     */
    public static function resolve_category_for_permission(forum_category $cat): forum_category
    {
        return $cat;
    }

    private static function check_category(forum_category $cat, ?string $account, string $flag): bool
    {
        $leaf = self::resolve_category_for_permission($cat);

        $member = self::for_account($account);
        $banned = $member ? forum_member_service::is_banned($member) : false;

        if ($banned && $flag !== 'can_view') {
            return false;
        }

        $role = null;
        if ($member) {
            $role = $member->role ?? forum_role::find($member->role_id);
        } else {
            try {
                $role = forum_member_service::default_role();
            } catch (\Throwable) {
                $role = null;
            }
        }

        if ($role && (int) $role->is_staff === 1 && !$banned) {
            return true;
        }

        if (!$role) {
            return $flag === 'can_view';
        }

        $perm = forum_category_permission::query()
            ->where('category_id', $leaf->id)
            ->where('role_id', $role->id)
            ->first();

        if (!$perm) {
            return $flag === 'can_view';
        }

        return (int) ($perm->{$flag} ?? 0) === 1;
    }
}
