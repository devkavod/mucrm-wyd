<?php

namespace MUCRM\modules\forum\support;

use MUCRM\engine\support\{log, str};
use MUCRM\modules\account\models\{memb_stat, user};
use MUCRM\modules\forum\models\{
    forum_ban_log,
    forum_category,
    forum_category_permission,
    forum_member,
    forum_post,
    forum_post_like,
    forum_role,
    forum_tag,
    forum_topic
};

class forum_service
{
    /** Seed já conferido neste request (ensure_seeded é chamado de vários handlers). */
    private static bool $seeded = false;

    /**
     * Garante cargos, Lorencia e tags padrão.
     *
     * Chamado em quase toda página do fórum, então precisa ser barato: roda uma vez
     * por request e só GRAVA quando falta algo ou um valor está diferente.
     * (O save() do ORM sempre preenche updated_at e grava mesmo sem mudança —
     * por isso cada escrita abaixo é condicional.)
     */
    public static function ensure_seeded(): void
    {
        if (self::$seeded) {
            return;
        }

        forum_permission_service::ensure_seeded();
        self::ensure_lorencia();
        self::ensure_tags();

        self::$seeded = true;
    }

    /**
     * Cria um registro de seed tolerando corrida: se outro request criou o mesmo
     * registro no mesmo instante (índice único), devolve o que já existe.
     *
     * @param callable():mixed $create
     * @param callable():mixed $find
     */
    private static function create_or_find(callable $create, callable $find): mixed
    {
        try {
            return $create();
        } catch (\Throwable $e) {
            if (forum_errors::is_unique_violation($e)) {
                $existing = $find();
                if ($existing) {
                    return $existing;
                }
            }

            throw $e;
        }
    }

    /** Tags padrão do fórum (admin pode editar/criar mais). */
    public static function ensure_tags(): void
    {
        if (forum_tag::query()->exists()) {
            return;
        }

        $defaults = [
            ['name' => 'Aviso',     'slug' => 'aviso',     'color' => '#4ade80', 'sort_order' => 10],
            ['name' => 'Evento',    'slug' => 'evento',    'color' => '#86efac', 'sort_order' => 20],
            ['name' => 'Promoção',  'slug' => 'promocao',  'color' => '#22c55e', 'sort_order' => 30],
            ['name' => 'Update',    'slug' => 'update',    'color' => '#a3e635', 'sort_order' => 40],
            ['name' => 'Tutorial',  'slug' => 'tutorial',  'color' => '#34d399', 'sort_order' => 50],
        ];

        foreach ($defaults as $row) {
            self::create_or_find(
                fn () => forum_tag::create([
                    'name'       => $row['name'],
                    'slug'       => $row['slug'],
                    'color'      => $row['color'],
                    'sort_order' => $row['sort_order'],
                    'is_active'  => 1,
                ]),
                fn () => forum_tag::query()->where('slug', $row['slug'])->first()
            );
        }
    }

    /** @return iterable<int, forum_tag> */
    public static function active_tags()
    {
        self::ensure_tags();

        return forum_tag::query()
            ->where('is_active', 1)
            ->order_by('sort_order', 'ASC')
            ->order_by('name', 'ASC')
            ->get();
    }

    /** @return array<string, forum_tag> */
    public static function tags_map(): array
    {
        $out = [];
        foreach (forum_tag::query()->get() as $tag) {
            $out[(string) $tag->id] = $tag;
        }

        return $out;
    }

    public static function unique_tag_slug(string $base, ?string $ignoreId = null): string
    {
        $slug = forum_html::slug($base);
        if ($slug === '') {
            $slug = 'tag';
        }
        $slug = mb_substr($slug, 0, 40);
        $candidate = $slug;
        $i = 2;
        while (true) {
            $q = forum_tag::query()->where('slug', $candidate);
            if ($ignoreId) {
                $q->where('id', '!=', $ignoreId);
            }
            if (!$q->first()) {
                return $candidate;
            }
            $suffix = '-' . $i;
            $candidate = mb_substr($slug, 0, 40 - mb_strlen($suffix)) . $suffix;
            $i++;
        }
    }

    /**
     * Barzinho de Lorencia — seção + board fixos (sempre existem).
     * Qualquer cargo pode ver/criar/responder; admin só liga/desliga.
     */
    public static function ensure_lorencia(): void
    {
        forum_permission_service::ensure_seeded();

        $findSection = fn () => forum_category::query()
            ->where('slug', forum_category::LORENCIA_SECTION_SLUG)
            ->first();
        $section = $findSection();

        if (!$section) {
            $section = self::create_or_find(fn () => forum_category::create([
                'parent_id'   => null,
                'name'        => 'Lorencia',
                'slug'        => forum_category::LORENCIA_SECTION_SLUG,
                'description' => 'Praça principal do fórum',
                'icon'        => 'landmark',
                'sort_order'  => 0,
                'is_active'   => 1,
                'is_system'   => 1,
            ]), $findSection);
        } elseif ((int) $section->is_system !== 1 || !empty($section->parent_id)) {
            // Só corrige (e grava) se alguém mexeu na seção de sistema
            $section->is_system = 1;
            $section->parent_id = null;
            $section->save();
        }

        $findBoard = fn () => forum_category::query()
            ->where('slug', forum_category::LORENCIA_BOARD_SLUG)
            ->first();
        $board = $findBoard();

        if (!$board) {
            $board = self::create_or_find(fn () => forum_category::create([
                'parent_id'   => $section->id,
                'name'        => 'Praça de Lorencia',
                'slug'        => forum_category::LORENCIA_BOARD_SLUG,
                'description' => 'Espaço aberto — qualquer membro pode postar',
                'icon'        => 'messages-square',
                'sort_order'  => 0,
                'is_active'   => 1,
                'is_system'   => 1,
            ]), $findBoard);
        } elseif ((int) $board->is_system !== 1 || strcasecmp((string) $board->parent_id, (string) $section->id) !== 0) {
            // strcasecmp: o SQL Server devolve GUID em maiúsculas, o PHP pode ter em minúsculas
            $board->is_system = 1;
            $board->parent_id = $section->id;
            $board->save();
        }

        self::ensure_lorencia_open_permissions($board);
    }

    private static function ensure_lorencia_open_permissions(forum_category $board): void
    {
        $roles = forum_role::query()->get();
        foreach ($roles as $role) {
            $canMod = (int) $role->is_staff === 1
                || (string) $role->slug === 'moderador'
                || $role->has_perm('perm_manage_topic');

            $existing = forum_category_permission::query()
                ->where('category_id', $board->id)
                ->where('role_id', $role->id)
                ->first();

            $payload = [
                'can_view'         => 1,
                'can_create_topic' => 1,
                'can_reply'        => 1,
                'can_moderate'     => $canMod ? 1 : 0,
            ];

            if ($existing) {
                // Só grava se a permissão estiver diferente do esperado
                $differs = false;
                foreach ($payload as $col => $value) {
                    if ((int) $existing->{$col} !== $value) {
                        $existing->{$col} = $value;
                        $differs = true;
                    }
                }
                if ($differs) {
                    $existing->save();
                }
            } else {
                self::create_or_find(
                    fn () => forum_category_permission::create(array_merge([
                        'category_id' => $board->id,
                        'role_id'     => $role->id,
                    ], $payload)),
                    fn () => forum_category_permission::query()
                        ->where('category_id', $board->id)
                        ->where('role_id', $role->id)
                        ->first()
                );
            }
        }
    }

    public static function slugify(string $text): string
    {
        if (method_exists(str::class, 'slugfy')) {
            $slug = (string) str::slugfy($text);
            if ($slug !== '') {
                return $slug;
            }
        }

        return forum_html::slug($text) ?: 'item';
    }

    /** Tamanho da coluna mucrm_forum_topics.slug (migration 000031). */
    private const TOPIC_SLUG_MAX = 160;

    /** Hash do slug repetido: 6 caracteres hex (3 bytes aleatórios = 16,7 milhões de combinações). */
    private const SLUG_HASH_BYTES = 3;

    /**
     * Slug do tópico, ÚNICO NO FÓRUM INTEIRO.
     *
     * - Título ainda livre      → só o nome:        como-criar-tabela-de-resets
     * - Já existe esse título   → nome + hash:      como-criar-tabela-de-resets-a3f9c1
     *
     * A hash é aleatória (não sequencial como -2, -3): dois tópicos iguais criados no
     * mesmo instante sorteiam hashes diferentes, em vez de calcularem o mesmo "-2".
     *
     * A URL pública é /forum/t/{slug} — sem categoria nem id — então o slug sozinho
     * precisa identificar o tópico. $categoryId fica na assinatura só por compatibilidade
     * com quem já chama (create_topic, tests/smoke.php); não é mais usado no filtro.
     */
    public static function unique_topic_slug(string $categoryId, string $title, ?string $excludeId = null): string
    {
        $base = self::topic_slug_base($title);
        if (!self::topic_slug_taken($base, $excludeId)) {
            return $base;
        }

        // Corta o nome para caber "-" + hash no tamanho da coluna
        $prefix = rtrim(mb_substr($base, 0, self::TOPIC_SLUG_MAX - 1 - self::SLUG_HASH_BYTES * 2), '-');
        do {
            $candidate = $prefix . '-' . bin2hex(random_bytes(self::SLUG_HASH_BYTES));
        } while (self::topic_slug_taken($candidate, $excludeId));

        return $candidate;
    }

    private static function topic_slug_taken(string $slug, ?string $excludeId): bool
    {
        $q = forum_topic::query()->where('slug', $slug);
        if ($excludeId) {
            $q->where('id', '!=', $excludeId);
        }

        return $q->exists();
    }

    /** Slug "puro" do título (sem a hash de repetido), cortado no tamanho da coluna. */
    public static function topic_slug_base(string $title): string
    {
        $slug = self::slugify($title) ?: 'topico';

        return rtrim(mb_substr($slug, 0, self::TOPIC_SLUG_MAX), '-');
    }

    /**
     * O slug atual ainda corresponde ao título? Aceita "titulo", "titulo-a3f9c1" (hash)
     * e o formato antigo "titulo-2". Evita trocar a URL à toa quando o usuário edita
     * o tópico sem mudar o título.
     */
    public static function topic_slug_matches_title(string $currentSlug, string $title): bool
    {
        $base = self::topic_slug_base($title);
        if ($currentSlug === $base) {
            return true;
        }

        $prefix = rtrim(mb_substr($base, 0, self::TOPIC_SLUG_MAX - 1 - self::SLUG_HASH_BYTES * 2), '-');
        $hash   = '[0-9a-f]{' . (self::SLUG_HASH_BYTES * 2) . '}';

        return preg_match('/^' . preg_quote($prefix, '/') . '-' . $hash . '$/', $currentSlug) === 1
            || preg_match('/^' . preg_quote($base, '/') . '-\d+$/', $currentSlug) === 1;
    }

    public static function unique_category_slug(string $name, ?string $excludeId = null): string
    {
        $slug = self::slugify($name) ?: 'categoria';
        $candidate = $slug;
        $i = 2;
        while (true) {
            $q = forum_category::query()->where('slug', $candidate);
            if ($excludeId) {
                $q->where('id', '!=', $excludeId);
            }
            if (!$q->exists()) {
                return $candidate;
            }
            $candidate = $slug . '-' . $i++;
        }
    }

    /**
     * Árvore da home: seções (parent null) + categorias filhas com contagens e preview.
     *
     * @return list<array<string,mixed>>
     */
    public static function home_tree(?string $account = null): array
    {
        self::ensure_seeded();

        $sections = forum_category::query()
            ->where_null('parent_id')
            ->where('is_active', 1)
            ->order_by('sort_order', 'ASC')
            ->order_by('name', 'ASC')
            ->get();

        $out = [];
        foreach ($sections as $section) {
            if (!forum_permission_service::can_view($section, $account)) {
                continue;
            }

            $children = forum_category::query()
                ->where('parent_id', $section->id)
                ->where('is_active', 1)
                ->order_by('sort_order', 'ASC')
                ->order_by('name', 'ASC')
                ->get();

            $cats = [];
            foreach ($children as $child) {
                if (!forum_permission_service::can_view($child, $account)) {
                    continue;
                }

                $topicsCount = (int) forum_topic::query()->where('category_id', $child->id)->count();
                // 1º post por tópico + replies_count
                $repliesSum  = 0;
                foreach (forum_topic::query()->where('category_id', $child->id)->get() as $tRow) {
                    $repliesSum += (int) $tRow->replies_count;
                }
                $postsCount = $topicsCount + $repliesSum;

                $lastTopic = forum_topic::query()
                    ->where('category_id', $child->id)
                    ->order_by('last_post_at', 'DESC')
                    ->order_by('created_at', 'DESC')
                    ->first();

                // Cadeado: membros padrão não podem criar tópico (só equipe)
                $staffOnly = !forum_permission_service::default_role_can($child, 'can_create_topic');

                $cats[] = [
                    'category'     => $child,
                    'topics_count' => (int) $topicsCount,
                    'posts_count'  => (int) $postsCount,
                    'staff_only'   => $staffOnly,
                    'last_topic'   => $lastTopic ? [
                        'id'                => $lastTopic->id,
                        'title'             => $lastTopic->title,
                        'slug'              => $lastTopic->slug,
                        'last_post_at'      => $lastTopic->last_post_at,
                        'last_post_account' => $lastTopic->last_post_account,
                    ] : null,
                ];
            }

            $out[] = [
                'section'  => $section,
                'children' => $cats,
            ];
        }

        return $out;
    }

    /**
     * Lista paginada de tópicos da categoria (pinned primeiro).
     */
    public static function category_topics(forum_category $category, int $page = 1, int $perPage = 20)
    {
        $page = max(1, $page);

        return forum_topic::query()
            ->where('category_id', $category->id)
            ->order_by('is_pinned', 'DESC')
            ->order_by('last_post_at', 'DESC')
            ->order_by('created_at', 'DESC')
            ->paginate($perPage, $page);
    }

    /*
     * ===== Regras de concorrência das escritas do fórum =====
     *
     * 1. Toda escrita que lê-e-altera contadores roda em \DB::transaction com
     *    lock_for_update (SQL Server: WITH (UPDLOCK, ROWLOCK) · MySQL: FOR UPDATE).
     * 2. ORDEM DOS LOCKS é sempre: tópico → post → membro(s) (membros em ordem
     *    alfabética de conta). Mesma ordem em todas as funções = sem deadlock
     *    entre elas (ex.: excluir tópico x excluir post x curtir ao mesmo tempo).
     * 3. O ORM não suporta transação aninhada: funções públicas abrem a transação;
     *    os helpers apply_* só rodam DENTRO de uma transação já aberta.
     * 4. Regra de negócio violada DENTRO da transação não lança exceção lá dentro
     *    (o connection::transaction registraria como ERROR no log): a callback
     *    devolve o erro e ele é lançado depois do rollback/commit.
     * 5. Slug único global: dois tópicos com o mesmo título ao mesmo tempo podem
     *    ver o nome "livre" e tentar gravá-lo juntos; o índice único barra o
     *    segundo, que tenta de novo e já recebe nome + hash (SLUG_RETRIES).
     * 6. Envio duplicado (duplo clique / reenvio): a criação trava o MEMBRO autor
     *    e a resposta trava o TÓPICO; com o lock, o 2º envio idêntico dentro de
     *    DUPLICATE_WINDOW segundos encontra o 1º e devolve ele em vez de criar outro.
     *    (Criar tópico só trava o membro: as linhas novas não disputam lock com
     *    ninguém, então não há ciclo com a ordem tópico → post → membro.)
     */

    /** Tentativas quando outro request pegou o mesmo slug no mesmo instante. */
    private const SLUG_RETRIES = 3;

    /** Janela (segundos) em que um envio idêntico do mesmo autor é tratado como duplicado. */
    private const DUPLICATE_WINDOW = 15;

    /** Slug para a tentativa N de gravar um tópico (da 2ª em diante, o nome já está pego → hash). */
    private static function slug_for_attempt(int $attempt, string $categoryId, string $title, ?string $excludeId = null): string
    {
        return self::unique_topic_slug($categoryId, $title, $excludeId);
    }

    /** created_at mínimo para considerar um envio como duplicado do anterior. */
    private static function duplicate_since(): string
    {
        return date('Y-m-d H:i:s', time() - self::DUPLICATE_WINDOW);
    }

    public static function create_topic(
        string $account,
        forum_category $category,
        string $title,
        string $body,
        ?string $tagId = null
    ): forum_topic {
        $account = trim($account);
        $title   = trim($title);
        $body    = forum_html::sanitize($body);

        [$tagId, $label] = self::resolve_tag_choice($tagId);

        if ($account === '' || $title === '' || trim(strip_tags($body)) === '') {
            throw new forum_exception('Dados do tópico inválidos.');
        }

        if (!forum_permission_service::can_create_topic($category, $account)) {
            throw new forum_exception('Sem permissão para criar tópico nesta categoria.');
        }

        $member = forum_member_service::ensure_member($account);

        for ($attempt = 1; ; $attempt++) {
            $slug = self::slug_for_attempt($attempt, (string) $category->id, $title);
            $now  = date('Y-m-d H:i:s');

            try {
                return \DB::transaction(function () use ($account, $category, $title, $body, $label, $tagId, $member, $slug, $now) {
                    // Trava o autor: dois envios da mesma pessoa (duplo clique) passam aqui
                    // um de cada vez, e o segundo enxerga o tópico que o primeiro criou.
                    forum_member::query()->where('id', $member->id)->lock_for_update()->first();

                    $duplicate = forum_topic::query()
                        ->where('account', $account)
                        ->where('category_id', $category->id)
                        ->where('title', mb_substr($title, 0, 150))
                        ->where('created_at', '>=', self::duplicate_since())
                        ->order_by('created_at', 'DESC')
                        ->first();
                    if ($duplicate) {
                        return $duplicate;
                    }

                    $topic = forum_topic::create([
                        'category_id'       => $category->id,
                        'account'           => $account,
                        'title'             => mb_substr($title, 0, 150),
                        'slug'              => $slug,
                        'label'             => $label,
                        'tag_id'            => $tagId,
                        'is_pinned'         => 0,
                        'is_locked'         => 0,
                        'views_count'       => 0,
                        'replies_count'     => 0,
                        'last_post_at'      => $now,
                        'last_post_account' => $account,
                    ]);

                    forum_post::create([
                        'topic_id'    => $topic->id,
                        'account'     => $account,
                        'body_html'   => $body,
                        'is_first'    => 1,
                        'likes_count' => 0,
                    ]);

                    self::adjust_member_counters([$account => ['topics' => 1, 'posts' => 1]]);

                    return $topic;
                });
            } catch (\Throwable $e) {
                // Outro tópico com o mesmo título foi criado no mesmo instante → próximo sufixo
                if ($attempt < self::SLUG_RETRIES && forum_errors::is_unique_violation($e)) {
                    continue;
                }

                throw $e;
            }
        }
    }

    public static function reply(string $account, forum_topic $topic, string $body): forum_post
    {
        $account = trim($account);
        $body    = forum_html::sanitize($body);

        if ($account === '' || trim(strip_tags($body)) === '') {
            throw new forum_exception('Resposta inválida.');
        }

        $category = $topic->category ?? forum_category::find($topic->category_id);
        if (!$category) {
            throw new forum_exception('Categoria do tópico não encontrada.');
        }

        if (!forum_permission_service::can_reply($category, $account)) {
            throw new forum_exception('Sem permissão para responder neste tópico.');
        }

        forum_member_service::ensure_member($account);
        $now = date('Y-m-d H:i:s');

        $result = \DB::transaction(function () use ($account, $topic, $body, $now) {
            // Lock 1: tópico (serializa respostas e garante que não foi trancado agora)
            $locked = forum_topic::query()
                ->where('id', $topic->id)
                ->lock_for_update()
                ->first();

            if (!$locked) {
                return 'Tópico não encontrado.';
            }

            if ((int) $locked->is_locked === 1) {
                return 'Este tópico está trancado.';
            }

            // Duplo clique / reenvio: mesma resposta do mesmo autor há poucos segundos →
            // devolve a que já existe. O lock do tópico garante que o 2º envio a enxerga.
            // (Compara o texto em PHP: body_html é coluna longa, comparar no SQL varia por banco.)
            $recent = forum_post::query()
                ->where('topic_id', $locked->id)
                ->where('account', $account)
                ->where('created_at', '>=', self::duplicate_since())
                ->order_by('created_at', 'DESC')
                ->first();
            if ($recent && (string) $recent->body_html === $body) {
                return $recent;
            }

            $post = forum_post::create([
                'topic_id'    => $locked->id,
                'account'     => $account,
                'body_html'   => $body,
                'is_first'    => 0,
                'likes_count' => 0,
            ]);

            $locked->replies_count     = (int) $locked->replies_count + 1;
            $locked->last_post_at      = $now;
            $locked->last_post_account = $account;
            $locked->save();

            // Lock 3: membro
            self::adjust_member_counters([$account => ['topics' => 0, 'posts' => 1]]);

            return $post;
        });

        if (is_string($result)) {
            throw new forum_exception($result);
        }

        return $result;
    }

    /**
     * Curtida única: uma vez marcado, não remove.
     *
     * @return array{liked:bool,likes_count:int,already:bool}
     */
    public static function toggle_like(string $account, forum_post $post): array
    {
        $account = trim($account);
        if ($account === '') {
            throw new forum_exception('Conta inválida.');
        }

        forum_member_service::ensure_member($account);

        $result = \DB::transaction(function () use ($account, $post) {
            // Lock 1: tópico — se um moderador estiver excluindo o tópico agora,
            // a curtida espera e depois vê que o post sumiu (não sobra curtida órfã).
            $topic = forum_topic::query()
                ->where('id', $post->topic_id)
                ->lock_for_update()
                ->first();

            // Lock 2: post
            $lockedPost = $topic
                ? forum_post::query()->where('id', $post->id)->lock_for_update()->first()
                : null;

            if (!$lockedPost) {
                return 'Post não encontrado.';
            }

            $existing = forum_post_like::query()
                ->where('post_id', $lockedPost->id)
                ->where('account', $account)
                ->first();

            if ($existing) {
                return [
                    'liked'       => true,
                    'likes_count' => (int) $lockedPost->likes_count,
                    'already'     => true,
                ];
            }

            forum_post_like::create([
                'post_id'    => $lockedPost->id,
                'account'    => $account,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            $lockedPost->likes_count = (int) $lockedPost->likes_count + 1;
            $lockedPost->save();

            return [
                'liked'       => true,
                'likes_count' => (int) $lockedPost->likes_count,
                'already'     => false,
            ];
        });

        if (is_string($result)) {
            throw new forum_exception($result);
        }

        return $result;
    }

    /** Fixa o tópico. */
    public static function pin(forum_topic $topic): forum_topic
    {
        return self::set_topic_flags($topic, ['is_pinned' => 1]);
    }

    /**
     * Alterna fixado/desafixado lendo o valor ATUAL com lock (não o que a página leu).
     *
     * @return bool true = ficou fixado
     */
    public static function toggle_pin(forum_topic $topic): bool
    {
        $pinned = \DB::transaction(function () use ($topic) {
            $locked = forum_topic::query()->where('id', $topic->id)->lock_for_update()->first();
            if (!$locked) {
                return null;
            }

            $locked->is_pinned = (int) $locked->is_pinned === 1 ? 0 : 1;
            $locked->save();

            return (int) $locked->is_pinned === 1;
        });

        if ($pinned === null) {
            throw new forum_exception('Tópico não encontrado.');
        }

        $topic->is_pinned = $pinned ? 1 : 0;

        return $pinned;
    }

    public static function lock(forum_topic $topic, ?string $byAccount = null, bool $staffLocked = false): forum_topic
    {
        return self::set_topic_flags($topic, [
            'is_locked'    => 1,
            'locked_by'    => $byAccount !== null && trim($byAccount) !== '' ? trim($byAccount) : null,
            'staff_locked' => $staffLocked ? 1 : 0,
        ]);
    }

    public static function unlock(forum_topic $topic): forum_topic
    {
        return self::set_topic_flags($topic, [
            'is_locked'    => 0,
            'locked_by'    => null,
            'staff_locked' => 0,
        ]);
    }

    /**
     * Grava flags do tópico com lock (mesma ordem de lock das outras escritas e
     * com o lock-timeout da transação, em vez de esperar indefinidamente).
     * Atualiza também o objeto recebido, para quem chamou já ver o valor novo.
     *
     * @param array<string, mixed> $flags
     */
    private static function set_topic_flags(forum_topic $topic, array $flags): forum_topic
    {
        $found = \DB::transaction(function () use ($topic, $flags) {
            $locked = forum_topic::query()->where('id', $topic->id)->lock_for_update()->first();
            if (!$locked) {
                return false;
            }

            foreach ($flags as $col => $value) {
                $locked->{$col} = $value;
            }
            $locked->save();

            return true;
        });

        if (!$found) {
            throw new forum_exception('Tópico não encontrado.');
        }

        foreach ($flags as $col => $value) {
            $topic->{$col} = $value;
        }

        return $topic;
    }

    public static function update_post(string $account, forum_post $post, string $body): forum_post
    {
        $account = trim($account);
        $body    = self::validated_body($body);

        if (!forum_permission_service::can_edit_post($post, $account)) {
            throw new forum_exception('Sem permissão para editar esta mensagem.');
        }

        $found = \DB::transaction(function () use ($post, $body) {
            // Mesma ordem de lock: tópico → post
            forum_topic::query()->where('id', $post->topic_id)->lock_for_update()->first();

            return self::apply_post_body($post, $body);
        });

        if (!$found) {
            throw new forum_exception('Mensagem não encontrada.');
        }

        $post->body_html = $body;

        return $post;
    }

    /** Sanitiza e valida o corpo de uma mensagem. */
    private static function validated_body(string $body): string
    {
        $body = forum_html::sanitize($body);
        if (trim(strip_tags($body)) === '') {
            throw new forum_exception('Conteúdo inválido.');
        }

        return $body;
    }

    /**
     * Grava o corpo do post. SÓ chamar dentro de uma transação aberta
     * (com o tópico já travado) — não abre transação própria.
     */
    private static function apply_post_body(forum_post $post, string $body): bool
    {
        $locked = forum_post::query()->where('id', $post->id)->lock_for_update()->first();
        if (!$locked) {
            return false;
        }

        $locked->body_html = $body;
        $locked->save();

        return true;
    }

    /**
     * Edita título/tag e, se informado, o corpo da 1ª mensagem — tudo numa
     * transação só: ou salva tudo, ou nada (antes o título podia mudar e o corpo não).
     */
    public static function update_topic(
        string $account,
        forum_topic $topic,
        string $title,
        ?string $body = null,
        mixed $tagId = false
    ): forum_topic {
        $account = trim($account);
        $title   = mb_substr(trim($title), 0, 150);

        if ($account === '' || mb_strlen($title) < 3) {
            throw new forum_exception('Título inválido.');
        }

        if (!forum_permission_service::can_edit_topic($topic, $account)) {
            throw new forum_exception('Sem permissão para editar este tópico.');
        }

        // Validações (e consultas de tag/permissão) ANTES da transação: lá dentro só escrita.
        $tagChange = null;
        if ($tagId !== false) {
            $tagChange = self::resolve_tag_choice(is_string($tagId) ? $tagId : null);
        }

        $first = null;
        if ($body !== null) {
            $body  = self::validated_body($body);
            $first = forum_post::query()
                ->where('topic_id', $topic->id)
                ->where('is_first', 1)
                ->first();
            if ($first && !forum_permission_service::can_edit_post($first, $account)) {
                throw new forum_exception('Sem permissão para editar esta mensagem.');
            }
        }

        for ($attempt = 1; ; $attempt++) {
            try {
                $saved = \DB::transaction(function () use ($topic, $title, $tagChange, $first, $body, $attempt) {
                    $locked = forum_topic::query()->where('id', $topic->id)->lock_for_update()->first();
                    if (!$locked) {
                        return null;
                    }

                    $locked->title = $title;

                    // Título mudou de verdade → URL acompanha (/forum/t/{novo-slug}).
                    // Se o slug atual já bate com o título (ex.: só mudou o corpo), mantém o link.
                    if (!self::topic_slug_matches_title((string) $locked->slug, $title)) {
                        $locked->slug = self::slug_for_attempt($attempt, (string) $locked->category_id, $title, (string) $locked->id);
                    }

                    // null = não alterar tag; [id, label] = setar (id pode ser null = sem tag)
                    if ($tagChange !== null) {
                        [$locked->tag_id, $locked->label] = $tagChange;
                    }

                    $locked->save();

                    if ($first) {
                        self::apply_post_body($first, $body);
                    }

                    return $locked;
                });
            } catch (\Throwable $e) {
                if ($attempt < self::SLUG_RETRIES && forum_errors::is_unique_violation($e)) {
                    continue;
                }

                throw $e;
            }

            break;
        }

        if (!$saved) {
            throw new forum_exception('Tópico não encontrado.');
        }

        foreach (['title', 'slug', 'tag_id', 'label'] as $col) {
            $topic->{$col} = $saved->{$col};
        }

        return $topic;
    }

    /**
     * Soma/subtrai contadores de membros. SÓ chamar dentro de transação aberta.
     * Trava os membros em ordem alfabética de conta (ordem fixa = sem deadlock
     * quando duas operações mexem nos mesmos membros).
     *
     * @param array<string, array{topics:int, posts:int}> $deltas conta => variação
     */
    private static function adjust_member_counters(array $deltas): void
    {
        ksort($deltas, SORT_STRING | SORT_FLAG_CASE);

        foreach ($deltas as $acc => $delta) {
            $m = forum_member::query()->where('account', (string) $acc)->lock_for_update()->first();
            if (!$m) {
                continue;
            }

            $m->topics_count = max(0, (int) $m->topics_count + (int) $delta['topics']);
            $m->posts_count  = max(0, (int) $m->posts_count + (int) $delta['posts']);
            $m->save();
        }
    }

    /**
     * @return array{0:?string,1:?string} [tag_id, label]
     */
    public static function resolve_tag_choice(?string $tagId): array
    {
        $tagId = trim((string) ($tagId ?? ''));
        if ($tagId === '') {
            return [null, null];
        }

        $tag = forum_tag::query()
            ->where('id', $tagId)
            ->where('is_active', 1)
            ->first();

        if (!$tag) {
            throw new forum_exception('Tag inválida ou inativa.');
        }

        return [(string) $tag->id, mb_substr((string) $tag->name, 0, 30)];
    }

    public static function ban_member(
        string $moderator,
        string $targetAccount,
        ?\DateTimeInterface $until,
        ?string $reason = null,
        ?int $durationDays = null
    ): forum_member {
        $moderator = trim($moderator);
        $targetAccount = trim($targetAccount);

        if ($moderator === '' || $targetAccount === '') {
            throw new forum_exception('Conta inválida.');
        }

        if (strcasecmp($moderator, $targetAccount) === 0) {
            throw new forum_exception('Você não pode banir a si mesmo.');
        }

        if (!forum_permission_service::can_ban($moderator)) {
            throw new forum_exception('Sem permissão para banir.');
        }

        $reason = trim((string) ($reason ?? ''));
        if ($reason === '') {
            throw new forum_exception('Informe o motivo do banimento.');
        }
        if (mb_strlen($reason) > 500) {
            $reason = mb_substr($reason, 0, 500);
        }

        $target = forum_member_service::ensure_member($targetAccount);
        $targetRole = $target->role ?? forum_role::find($target->role_id);
        if ($targetRole && $targetRole->is_staff_role() && !forum_permission_service::is_staff($moderator)) {
            throw new forum_exception('Não é possível banir staff.');
        }

        $untilStr = $until ? $until->format('Y-m-d H:i:s') : null;

        // Ban + registro no log juntos: nunca fica um sem o outro
        return \DB::transaction(function () use ($target, $targetAccount, $moderator, $reason, $durationDays, $untilStr) {
            $locked = forum_member::query()->where('id', $target->id)->lock_for_update()->first() ?? $target;
            $locked->banned_until = $untilStr;
            $locked->ban_reason   = $reason;
            $locked->save();

            forum_ban_log::create([
                'target_account'    => $targetAccount,
                'moderator_account' => $moderator,
                'action'            => 'ban',
                'reason'            => $reason,
                'duration_days'     => $durationDays,
                'banned_until'      => $untilStr,
                'created_at'        => date('Y-m-d H:i:s'),
            ]);

            return $locked;
        });
    }

    public static function unban_member(string $moderator, string $targetAccount, ?string $reason = null): forum_member
    {
        $moderator = trim($moderator);
        $targetAccount = trim($targetAccount);

        if ($moderator === '' || $targetAccount === '') {
            throw new forum_exception('Conta inválida.');
        }

        if (!forum_permission_service::can_ban($moderator)) {
            throw new forum_exception('Sem permissão para desbanir.');
        }

        $target = forum_member_service::ensure_member($targetAccount);

        $note = trim((string) ($reason ?? ''));
        if ($note === '') {
            $note = 'Desbanido pela moderação.';
        }

        // Desban + registro no log juntos
        return \DB::transaction(function () use ($target, $targetAccount, $moderator, $note) {
            $locked = forum_member::query()->where('id', $target->id)->lock_for_update()->first() ?? $target;
            $locked->banned_until = null;
            $locked->ban_reason   = null;
            $locked->save();

            forum_ban_log::create([
                'target_account'    => $targetAccount,
                'moderator_account' => $moderator,
                'action'            => 'unban',
                'reason'            => mb_substr($note, 0, 500),
                'duration_days'     => null,
                'banned_until'      => null,
                'created_at'        => date('Y-m-d H:i:s'),
            ]);

            return $locked;
        });
    }

    /** Tamanho dos lotes de where_in (SQL Server aceita no máximo ~2100 parâmetros por query). */
    private const DELETE_CHUNK = 500;

    public static function delete_topic(forum_topic $topic): void
    {
        \DB::transaction(function () use ($topic) {
            // Lock 1: tópico. Respostas, curtidas e exclusão de posts deste tópico
            // ficam esperando até o fim — ninguém insere nada no meio da exclusão.
            $locked = forum_topic::query()
                ->where('id', $topic->id)
                ->lock_for_update()
                ->first();

            if (!$locked) {
                return;
            }

            $posts = forum_post::query()->where('topic_id', $locked->id)->get();
            $postIds = [];
            $authorDeltas = [];

            foreach ($posts as $post) {
                $postIds[] = $post->id;
                $acc = (string) $post->account;
                $authorDeltas[$acc] ??= ['topics' => 0, 'posts' => 0];
                $authorDeltas[$acc]['posts']--;
            }

            $author = (string) $locked->account;
            $authorDeltas[$author] ??= ['topics' => 0, 'posts' => 0];
            $authorDeltas[$author]['topics']--;

            // Exclusão em lote via builder::destroy() = DELETE ... WHERE (antes: um DELETE por linha)
            foreach (array_chunk($postIds, self::DELETE_CHUNK) as $chunk) {
                forum_post_like::query()->where_in('post_id', $chunk)->destroy();
            }
            forum_post::query()->where('topic_id', $locked->id)->destroy();
            $locked->delete();

            // Lock 3: membros (ordem alfabética)
            self::adjust_member_counters($authorDeltas);
        });
    }

    public static function delete_post(forum_post $post): void
    {
        if ((int) $post->is_first === 1) {
            $topic = $post->topic ?? forum_topic::find($post->topic_id);
            if ($topic) {
                self::delete_topic($topic);
            }

            return;
        }

        \DB::transaction(function () use ($post) {
            // Lock 1: tópico (mesma ordem de delete_topic/reply → sem deadlock entre eles)
            $topic = forum_topic::query()
                ->where('id', $post->topic_id)
                ->lock_for_update()
                ->first();

            // Lock 2: post (pode ter sido apagado por outro moderador enquanto esperávamos)
            $lockedPost = $topic
                ? forum_post::query()->where('id', $post->id)->lock_for_update()->first()
                : null;

            if (!$lockedPost) {
                return;
            }

            forum_post_like::query()->where('post_id', $lockedPost->id)->destroy();

            $account = (string) $lockedPost->account;
            $lockedPost->delete();

            $topic->replies_count = max(0, (int) $topic->replies_count - 1);

            // is_first ASC no desempate: no mesmo segundo, a resposta é mais nova que a abertura
            $last = forum_post::query()
                ->where('topic_id', $topic->id)
                ->order_by('created_at', 'DESC')
                ->order_by('is_first', 'ASC')
                ->first();

            if ($last) {
                $topic->last_post_at      = $last->created_at;
                $topic->last_post_account = $last->account;
            } else {
                $topic->last_post_at      = $topic->created_at;
                $topic->last_post_account = $topic->account;
            }
            $topic->save();

            // Lock 3: membro
            self::adjust_member_counters([$account => ['topics' => 0, 'posts' => -1]]);
        });
    }

    /**
     * +1 visualização. Um único UPDATE atômico (views_count = views_count + 1):
     * sem transação nem lock de leitura, então acessos simultâneos não se enfileiram.
     * Contador de views é acessório — se falhar, registra no log e a página abre normal.
     */
    public static function bump_views(forum_topic $topic): void
    {
        try {
            forum_topic::query()->where('id', $topic->id)->increment('views_count');
        } catch (\Throwable $e) {
            log::warning('Fórum: falha ao contar visualização', [
                'topic'   => (string) $topic->id,
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * @return array{members:int,topics:int,posts:int,online:int}
     */
    public static function stats(): array
    {
        $members = forum_member::query()->count();
        if ($members < 1) {
            try {
                $members = user::query()->count();
            } catch (\Throwable) {
                $members = 0;
            }
        }

        $online = 0;
        try {
            $online = (int) memb_stat::query()->where('ConnectStat', 1)->count();
        } catch (\Throwable) {
            $online = 0;
        }

        return [
            'members' => (int) $members,
            'topics'  => (int) forum_topic::query()->count(),
            'posts'   => (int) forum_post::query()->count(),
            'online'  => $online,
        ];
    }
}
