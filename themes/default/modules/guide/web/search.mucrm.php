<section>
    <p class="wyd-kicker">Pesquisa</p>
    <h1><?= $q !== '' ? 'Resultados para “' . e($q) . '”' : 'Pesquisar no guia' ?></h1>

    <?php if ($q === ''): ?>
        <p class="wyd-guide__lead">Digite um termo no campo de busca acima para encontrar páginas e categorias.</p>
    <?php elseif (count($results) === 0): ?>
        <div class="wyd-empty-box" style="margin-top:28px">
            <?= view('_components.web.icon', ['n' => 'search', 's' => 36]) ?>
            <strong>Nada encontrado</strong>
            <span>Tente outro termo ou navegue pelas categorias.</span>
        </div>
    <?php else: ?>
        <p class="wyd-note" style="margin-top:10px"><?= count($results) ?> resultado(s)</p>
        <ul class="wyd-glist">
            <?php foreach ($results as $row): ?>
                <li>
                    <a href="<?= e($row['url']) ?>">
                        <span class="wyd-gcard__icon"><?= view('_components.web.icon', ['n' => 'file', 's' => 17]) ?></span>
                        <span>
                            <strong><?= e($row['title']) ?></strong>
                            <span><?= e($row['category']) ?><?= !empty($row['excerpt']) ? ' — ' . e($row['excerpt']) : '' ?></span>
                        </span>
                        <span class="wyd-glist__go"><?= view('_components.web.icon', ['n' => 'chevron-right', 's' => 18]) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
