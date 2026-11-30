<article>
    <?php if (!empty($isPreview)): ?>
        <div class="wyd-alert wyd-alert--warning">
            <span>Preview administrativo — esta página pode estar em rascunho.
                <a href="<?= e(to('admin.guide.pages.edit', ['page' => $page->id])) ?>" style="text-decoration:underline">Voltar à edição</a></span>
        </div>
    <?php endif; ?>

    <?php if (!empty($category)): ?>
        <p class="wyd-kicker"><?= e($category->name) ?></p>
    <?php endif; ?>
    <h1><?= e($page->title) ?></h1>
    <?php if (!empty($page->description)): ?>
        <p class="wyd-guide__lead"><?= e($page->description) ?></p>
    <?php endif; ?>

    <?php if (!empty($toc)): ?>
        <details class="wyd-card wyd-guide-mtoc">
            <summary>Nesta página</summary>
            <ul>
                <?php foreach ($toc as $item): ?>
                    <li class="<?= (int) $item['level'] > 2 ? 'is-sub' : '' ?>">
                        <a href="#<?= e($item['id']) ?>"><?= e($item['text']) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </details>
    <?php endif; ?>

    <div class="wyd-prose" style="margin-top:28px">
        <?= $contentHtml ?>
    </div>

    <?php if (!empty($adjacent['prev']) || !empty($adjacent['next'])): ?>
        <nav class="wyd-pn" aria-label="Navegação entre páginas">
            <?php if (!empty($adjacent['prev'])): ?>
                <a href="<?= e($adjacent['prev']['url']) ?>">
                    <small>← Anterior</small>
                    <strong><?= e($adjacent['prev']['title']) ?></strong>
                </a>
            <?php endif; ?>
            <?php if (!empty($adjacent['next'])): ?>
                <a class="is-next" href="<?= e($adjacent['next']['url']) ?>">
                    <small>Próxima →</small>
                    <strong><?= e($adjacent['next']['title']) ?></strong>
                </a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
</article>
