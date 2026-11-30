<?php if ($paginator->lastPage > 1): ?>
    <nav class="wyd-pager" aria-label="Paginação">
        <?php if ($paginator->currentPage > 1): ?>
            <a href="<?= e($paginator->get_url($paginator->currentPage - 1)) ?>" aria-label="Anterior">&lsaquo;</a>
        <?php else: ?>
            <span class="is-off" aria-hidden="true">&lsaquo;</span>
        <?php endif; ?>

        <?php foreach ($paginator->get_page_numbers() as $page): ?>
            <?php if ($page === '...'): ?>
                <span class="is-gap">…</span>
            <?php elseif ($page == $paginator->currentPage): ?>
                <span class="is-on" aria-current="page"><?= (int) $page ?></span>
            <?php else: ?>
                <a href="<?= e($paginator->get_url((int) $page)) ?>"><?= (int) $page ?></a>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php if ($paginator->currentPage < $paginator->lastPage): ?>
            <a href="<?= e($paginator->get_url($paginator->currentPage + 1)) ?>" aria-label="Próxima">&rsaquo;</a>
        <?php else: ?>
            <span class="is-off" aria-hidden="true">&rsaquo;</span>
        <?php endif; ?>
    </nav>
<?php endif; ?>
