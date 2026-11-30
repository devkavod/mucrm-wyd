<?php $wydServ = \MUCRM\modules\guide\support\guide_service::class; ?>
<section>
    <p class="wyd-kicker">Categoria</p>
    <h1><?= e($category->name) ?></h1>
    <?php if (!empty($category->description)): ?>
        <p class="wyd-guide__lead"><?= e($category->description) ?></p>
    <?php endif; ?>

    <?php if (count($children) > 0): ?>
        <h2 class="wyd-gsec">Subcategorias</h2>
        <div class="wyd-gcards">
            <?php foreach ($children as $child): ?>
                <a class="wyd-gcard" href="<?= e($wydServ::category_url($child)) ?>">
                    <span class="wyd-gcard__icon"><?= view('_components.web.icon', ['n' => 'folder', 's' => 18]) ?></span>
                    <span>
                        <strong><?= e($child->name) ?></strong>
                        <?php if (!empty($child->description)): ?><p><?= e($child->description) ?></p><?php endif; ?>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (count($pages) > 0): ?>
        <h2 class="wyd-gsec">Páginas</h2>
        <ul class="wyd-glist">
            <?php foreach ($pages as $p): ?>
                <li>
                    <a href="<?= e($wydServ::page_url($p)) ?>">
                        <span class="wyd-gcard__icon"><?= view('_components.web.icon', ['n' => 'file', 's' => 17]) ?></span>
                        <span>
                            <strong><?= e($p->title) ?></strong>
                            <?php if (!empty($p->description)): ?><span><?= e($p->description) ?></span><?php endif; ?>
                        </span>
                        <span class="wyd-glist__go"><?= view('_components.web.icon', ['n' => 'chevron-right', 's' => 18]) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if (count($children) === 0 && count($pages) === 0): ?>
        <div class="wyd-empty-box" style="margin-top:28px">
            <?= view('_components.web.icon', ['n' => 'folder', 's' => 36]) ?>
            <span>Esta categoria ainda não tem conteúdo publicado.</span>
        </div>
    <?php endif; ?>
</section>
