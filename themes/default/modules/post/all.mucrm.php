<?php
$_SESSION['__page_title'] = 'Notícias';
$_SESSION['__page_description'] = '';
$wydArte = theme_src('images/news-art.jpg');
$wydMeses = ['jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];
$wydQuando = static function ($valor) use ($wydMeses): string {
    if (is_object($valor) && method_exists($valor, 'format')) {
        return $valor->format('d') . ' ' . $wydMeses[(int) $valor->format('n') - 1] . ' ' . $valor->format('Y');
    }
    if (is_string($valor) && ($ts = strtotime($valor))) {
        return date('d', $ts) . ' ' . $wydMeses[(int) date('n', $ts) - 1] . ' ' . date('Y', $ts);
    }
    return '';
};
$wydCor = static fn ($cor) => '#' . ltrim((string) ($cor ?: 'e9b949'), '#');
$wydBusca = (string) (request('search') ?? '');
$wydCat = (string) (request('category') ?? '');
$wydLista = [];
foreach ($posts as $p) {
    $wydLista[] = $p;
}
$wydPrimeiraPagina = (int) ($posts->currentPage ?? 1) === 1 && $wydBusca === '' && $wydCat === '';
?>
<div class="wyd-page">
    <?= view('_components.web.page-head', [
        'kicker' => 'Fique por dentro',
        'title' => 'Notícias',
        'lead' => 'Atualizações, eventos, patches e tudo o que acontece em ' . config('app.server.name', 'WYD') . '.',
        'art' => $wydArte,
    ]) ?>

    <form class="wyd-search" action="<?= e(to('posts.all')) ?>" method="get" role="search">
        <input type="search" name="search" placeholder="Pesquisar notícias…" autocomplete="off" value="<?= e($wydBusca) ?>" />
        <select name="category" aria-label="Categoria">
            <option value="">Todas as categorias</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= e($category->slug) ?>" <?= $wydCat === (string) $category->slug ? 'selected' : '' ?>><?= e($category->name) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="wyd-btn wyd-btn--gold">
            <?= view('_components.web.icon', ['n' => 'search', 's' => 15]) ?> Filtrar
        </button>
    </form>

    <?php if (count($categories) > 0): ?>
        <nav class="wyd-tabs" aria-label="Categorias">
            <a href="<?= e(to('posts.all')) ?>" <?= $wydCat === '' ? 'class="is-on"' : '' ?>>Todas</a>
            <?php foreach ($categories as $category): ?>
                <a href="<?= e(to('posts.all')) ?>?category=<?= e(urlencode((string) $category->slug)) ?>" <?= $wydCat === (string) $category->slug ? 'class="is-on"' : '' ?>><?= e($category->name) ?></a>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>

    <?php if ($wydLista === []): ?>
        <div class="wyd-empty-box">
            <?= view('_components.web.icon', ['n' => 'newspaper', 's' => 40]) ?>
            <strong>Nenhuma notícia encontrada</strong>
            <span><?= $wydBusca !== '' || $wydCat !== '' ? 'Tente outro termo ou categoria.' : 'As novidades do servidor aparecerão aqui em breve.' ?></span>
        </div>
    <?php else: ?>
        <div class="wyd-posts">
            <?php foreach ($wydLista as $i => $post): ?>
                <?php
                $img = !empty($post->image) ? src('platform/posts/' . $post->image) : $wydArte;
                $cat = $post->category ?? null;
                $url = to('posts.show', ['post' => $post->slug]);
                ?>
                <article class="wyd-post<?= $i === 0 && $wydPrimeiraPagina ? ' wyd-post--wide' : '' ?>">
                    <a class="wyd-post__media" href="<?= e($url) ?>" tabindex="-1">
                        <?php if ($cat): ?>
                            <span class="wyd-post__tag" style="color: <?= e($wydCor($cat->color_tag)) ?>"><?= e($cat->name) ?></span>
                        <?php endif; ?>
                        <img src="<?= e($img) ?>" alt="<?= e($post->title) ?>" loading="lazy" />
                    </a>
                    <div class="wyd-post__body">
                        <div class="wyd-post__meta">
                            <?= view('_components.web.icon', ['n' => 'calendar', 's' => 14]) ?>
                            <span><?= e($wydQuando($post->created_at ?? null)) ?></span>
                            <?php if ((int) ($post->view_count ?? 0) > 0): ?>
                                <span>·</span>
                                <?= view('_components.web.icon', ['n' => 'eye', 's' => 14]) ?>
                                <span><?= (int) $post->view_count ?></span>
                            <?php endif; ?>
                        </div>
                        <h2><a href="<?= e($url) ?>"><?= e($post->title) ?></a></h2>
                        <?php if (!empty($post->description)): ?>
                            <p><?= e($post->description) ?></p>
                        <?php endif; ?>
                        <a class="wyd-link" href="<?= e($url) ?>">Ler notícia <?= view('_components.web.icon', ['n' => 'arrow-right', 's' => 14]) ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?= $posts->links() ?>
</div>
