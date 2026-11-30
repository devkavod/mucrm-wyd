<?php
$avatarUrl = $member->avatar_path ? src($member->avatar_path) : null;
$role = $member->role ?? null;
$fallbackName = trim((string) ($memb_name ?? '')) !== '' ? (string) $memb_name : (string) $member->account;
?>

<div x-data="forumTrixEditor({ editorId: 'forum_sig_trix' })">

    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-[var(--forum-text)] sm:text-3xl">Perfil do fórum</h1>
        <p class="mt-1.5 text-sm text-[var(--forum-muted)]">Nick, avatar e assinatura — como você aparece nos posts.</p>
    </div>

    <div class="grid items-start gap-6 lg:grid-cols-[220px_minmax(0,1fr)]">
        <aside class="rounded-md border border-[var(--forum-border)] bg-[var(--forum-panel)] p-4">
            <p class="forum-section-bar mb-4 text-[11px] font-semibold uppercase tracking-wider text-[var(--forum-muted)]">Prévia</p>
            <div class="flex flex-col items-center text-center">
                <div class="flex size-20 items-center justify-center overflow-hidden rounded-md border border-[var(--forum-border)] bg-[var(--forum-elevated)]">
                    <?php if ($avatarUrl): ?>
                        <img loading="lazy" decoding="async" src="<?= e($avatarUrl) ?>" alt="" class="size-full object-cover">
                    <?php else: ?>
                        <i data-lucide="user" class="size-8 text-[var(--forum-muted)]"></i>
                    <?php endif; ?>
                </div>
                <p class="mt-3 text-sm font-semibold text-[var(--forum-text)]"><?= e($display ?? $fallbackName) ?></p>
                <p class="mt-0.5 text-[11px] text-[var(--forum-muted)]">conta <?= e($member->account) ?></p>
                <?= view('forum.web._role_badge', ['role' => $role, 'size' => 'md']) ?>
                <p class="mt-2 text-[11px] text-[var(--forum-muted)]">
                    <?= e((int) $member->topics_count) ?> tópicos · <?= e((int) $member->posts_count) ?> posts
                </p>
                <p class="mt-4 text-[11px] text-[var(--forum-muted)]">O cargo é definido pela administração.</p>
            </div>
        </aside>

        <form method="POST" action="<?= e(to('user.forum.profile.update')) ?>" enctype="multipart/form-data" class="space-y-4">
            <?= csrf() ?>

            <section class="rounded-md border border-[var(--forum-border)] bg-[var(--forum-panel)] p-4 sm:p-5">
                <p class="forum-section-bar mb-4 text-[11px] font-semibold uppercase tracking-wider text-[var(--forum-muted)]">Nick no fórum</p>
                <input type="text" name="nickname" maxlength="40"
                    value="<?= e(old('nickname', $member->nickname ?? '')) ?>"
                    placeholder="<?= e($fallbackName) ?>"
                    class="block h-10 w-full max-w-md rounded-md border border-[var(--forum-border)] bg-[var(--forum-elevated)] px-3 text-sm text-[var(--forum-text)] outline-none placeholder:text-[var(--forum-muted)] focus:border-[var(--forum-accent)]">
                <p class="mt-2 text-[12px] text-[var(--forum-muted)]">
                    Opcional. Se vazio, usa o nome da conta
                    (<span class="text-[var(--forum-subtle)]"><?= e($fallbackName) ?></span><?= trim((string) ($memb_name ?? '')) !== '' ? ' · memb_name' : '' ?>).
                </p>
            </section>

            <section class="rounded-md border border-[var(--forum-border)] bg-[var(--forum-panel)] p-4 sm:p-5">
                <p class="forum-section-bar mb-4 text-[11px] font-semibold uppercase tracking-wider text-[var(--forum-muted)]">Bio</p>
                <textarea name="bio" maxlength="300" rows="3"
                    placeholder="Uma frase sobre você no servidor…"
                    class="block w-full rounded-md border border-[var(--forum-border)] bg-[var(--forum-elevated)] px-3 py-2 text-sm text-[var(--forum-text)] outline-none placeholder:text-[var(--forum-muted)] focus:border-[var(--forum-accent)]"><?= e(old('bio', $member->bio ?? '')) ?></textarea>
                <p class="mt-2 text-[12px] text-[var(--forum-muted)]">Até 300 caracteres. Aparece no perfil público.</p>
            </section>

            <section class="rounded-md border border-[var(--forum-border)] bg-[var(--forum-panel)] p-4 sm:p-5">
                <p class="forum-section-bar mb-4 text-[11px] font-semibold uppercase tracking-wider text-[var(--forum-muted)]">Personagem principal</p>
                <select name="main_character"
                    class="block h-10 w-full max-w-md rounded-md border border-[var(--forum-border)] bg-[var(--forum-elevated)] px-3 text-sm text-[var(--forum-text)] outline-none focus:border-[var(--forum-accent)]">
                    <option value="">Nenhum</option>
                    <?php
                    $selectedChar = (string) old('main_character', $member->main_character ?? '');
                    foreach (($characters ?? []) as $ch):
                        $cname = (string) $ch->Name;
                        $cnameClass = \MUCRM\modules\forum\support\forum_member_service::class_name($ch->Class);
                    ?>
                        <option value="<?= e($cname) ?>" <?= strcasecmp($selectedChar, $cname) === 0 ? 'selected' : '' ?>>
                            <?= e($cname) ?> — <?= e($cnameClass) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <p class="mt-2 text-[12px] text-[var(--forum-muted)]">
                    Fica fixo ao lado dos seus posts. Clique leva ao perfil do personagem.
                    <?php if (empty($characters)): ?>
                        <span class="text-amber-300/90">Nenhum personagem encontrado nesta conta.</span>
                    <?php endif; ?>
                </p>
            </section>

            <section class="rounded-md border border-[var(--forum-border)] bg-[var(--forum-panel)] p-4 sm:p-5">
                <p class="forum-section-bar mb-4 text-[11px] font-semibold uppercase tracking-wider text-[var(--forum-muted)]">Avatar</p>
                <label class="forum-btn-ghost !cursor-pointer inline-flex">
                    <i data-lucide="image-up" class="size-4"></i>
                    Escolher imagem
                    <input type="file" name="avatar" accept="image/jpeg,image/png,image/gif,image/webp" class="hidden">
                </label>
                <p class="mt-2 text-[12px] text-[var(--forum-muted)]">
                    JPG, PNG, GIF ou WEBP · até 2 MB · imagem quadrada fica melhor (ex.: 200×200)
                </p>
            </section>

            <section class="rounded-md border border-[var(--forum-border)] bg-[var(--forum-panel)] p-4 sm:p-5">
                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                    <p class="forum-section-bar text-[11px] font-semibold uppercase tracking-wider text-[var(--forum-muted)]">Assinatura</p>
                    <?= view('forum.web._editor_tools') ?>
                </div>
                <input id="forum_signature" type="hidden" name="signature" value="<?= e(old('signature', \MUCRM\modules\forum\support\forum_html::for_editor($member->signature_html ?? ''))) ?>">
                <trix-editor input="forum_signature" id="forum_sig_trix" class="rounded-md text-sm"
                    placeholder="Aparece embaixo de todas as suas mensagens"></trix-editor>
                <p class="mt-2 text-[12px] text-[var(--forum-muted)]">
                    Até 500 caracteres. Cole a URL da imagem (https). Imagens na assinatura ficam com no máximo 90px de altura.
                </p>
                <p class="mt-1 text-[11px] text-red-400" x-show="error" x-text="error" x-cloak></p>
            </section>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap gap-3 text-[12px]">
                    <a href="<?= e(to('plugins.forum.member', ['account' => $member->account])) ?>"
                        class="font-semibold uppercase tracking-wide text-[var(--forum-accent)] hover:underline">
                        Ver perfil público →
                    </a>
                    <a href="<?= e(to('plugins.forum')) ?>" class="text-[var(--forum-muted)] hover:text-[var(--forum-text)] hover:underline">
                        Fórum
                    </a>
                </div>
                <button type="submit" class="forum-btn-primary">Salvar perfil</button>
            </div>
        </form>
    </div>
</div>
