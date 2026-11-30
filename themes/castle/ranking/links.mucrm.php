
<div class="grid min-w-0 grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">

    <?php foreach (config('rankings.geral_stats.rankings') as $button): ?>

        <?php
        $url = to('rankings.show', ['slug' => $button['slug']]);
        $isActive = isset($ranking) && ($ranking['slug'] ?? '') === $button['slug'];
        ?>

        <a href="<?= e($url) ?>"
            <?= $isActive ? 'aria-current="page"' : '' ?>
            class="cs-tab cs-tab--block <?= $isActive ? 'is-active' : '' ?>">

            <span class="min-w-0 break-words">
                <?= e($button['title']) ?>
            </span>

        </a>

    <?php endforeach; ?>

</div>
