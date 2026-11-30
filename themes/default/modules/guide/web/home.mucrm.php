<?php $wydIcones = ['compass', 'swords', 'calendar', 'gem', 'map', 'shield', 'flame', 'sparkles']; ?>
<section>
    <p class="wyd-kicker">Bem-vindo</p>
    <h1>Tudo o que você precisa saber</h1>
    <p class="wyd-guide__lead">Tutoriais, classes, eventos e regras do servidor — organizados para leitura rápida.</p>

    <div class="wyd-gstats">
        <div class="wyd-chip">
            <span class="wyd-stat__icon" style="width:44px;height:44px"><?= view('_components.web.icon', ['n' => 'folder', 's' => 20]) ?></span>
            <div><span>Categorias</span><strong><?= (int) ($stats['categories'] ?? 0) ?></strong></div>
        </div>
        <div class="wyd-chip">
            <span class="wyd-stat__icon" style="width:44px;height:44px"><?= view('_components.web.icon', ['n' => 'file', 's' => 20]) ?></span>
            <div><span>Páginas publicadas</span><strong><?= (int) ($stats['pages'] ?? 0) ?></strong></div>
        </div>
    </div>

    <?php if (!empty($nav)): ?>
        <h2 class="wyd-gsec">Comece por aqui</h2>
        <div class="wyd-gcards">
            <?php foreach ($nav as $i => $node): ?>
                <a class="wyd-gcard" href="<?= e($node['url']) ?>">
                    <span class="wyd-gcard__icon"><?= view('_components.web.icon', ['n' => $wydIcones[$i % count($wydIcones)], 's' => 18]) ?></span>
                    <span>
                        <strong><?= e($node['name']) ?></strong>
                        <?php if (!empty($node['description'])): ?>
                            <p><?= e($node['description']) ?></p>
                        <?php endif; ?>
                        <small>
                            <?= count($node['pages'] ?? []) ?> página(s)
                            <?php if (!empty($node['children'])): ?> · <?= count($node['children']) ?> subcategoria(s)<?php endif; ?>
                        </small>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="wyd-empty-box" style="margin-top:28px">
            <?= view('_components.web.icon', ['n' => 'book', 's' => 40]) ?>
            <strong>O guia ainda não possui conteúdo publicado</strong>
            <span>Publique páginas no painel administrativo para começar.</span>
        </div>
    <?php endif; ?>
</section>
