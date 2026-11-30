<?php
/** @var iterable $tags */
/** @var string|null $selected */
$tags = $tags ?? [];
$selected = (string) ($selected ?? '');
?>
<div>
    <label class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-[var(--forum-muted)]">Tag (opcional)</label>
    <input type="hidden" name="tag_id" value="<?= e($selected) ?>" id="forum_tag_id">
    <div class="flex flex-wrap gap-2">
        <button type="button"
            class="forum-tag-pick <?= $selected === '' ? 'is-active' : '' ?>"
            data-tag-id=""
            onclick="forumPickTag(this)">
            Sem tag
        </button>
        <?php foreach ($tags as $tag): ?>
            <?php $color = $tag->css_color(); $id = (string) $tag->id; ?>
            <button type="button"
                class="forum-tag-pick <?= $selected === $id ? 'is-active' : '' ?>"
                data-tag-id="<?= e($id) ?>"
                style="--tag-color: <?= e($color) ?>"
                onclick="forumPickTag(this)">
                <?= e($tag->name) ?>
            </button>
        <?php endforeach; ?>
    </div>
    <?php if (count($tags) === 0): ?>
        <p class="mt-1.5 text-[11px] text-[var(--forum-muted)]">Nenhuma tag ativa — o admin pode criar no painel.</p>
    <?php endif; ?>
</div>
<script>
window.forumPickTag = function (btn) {
    const id = btn.getAttribute('data-tag-id') || '';
    const input = document.getElementById('forum_tag_id');
    if (input) input.value = id;
    btn.closest('div').querySelectorAll('.forum-tag-pick').forEach((el) => el.classList.remove('is-active'));
    btn.classList.add('is-active');
};
</script>
