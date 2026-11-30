<?php
$_SESSION['__page_title'] = (string) $post->title;
$_SESSION['__page_description'] = (string) ($post->description ?? '');
$wydArte = theme_src('images/news-art.jpg');
$wydMeses = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];
$wydQuando = static function ($valor, bool $hora = false) use ($wydMeses): string {
    $ts = null;
    if (is_object($valor) && method_exists($valor, 'getTimestamp')) {
        $ts = $valor->getTimestamp();
    } elseif (is_object($valor) && method_exists($valor, 'format')) {
        $ts = strtotime($valor->format('Y-m-d H:i:s'));
    } elseif (is_string($valor) && $valor !== '') {
        $ts = strtotime($valor);
    }
    if (!$ts) {
        return '';
    }
    return date('d', $ts) . ' de ' . $wydMeses[(int) date('n', $ts) - 1] . ' de ' . date('Y', $ts) . ($hora ? ' às ' . date('H:i', $ts) : '');
};
$wydCat = $post->category ?? null;
$wydCor = '#' . ltrim((string) (($wydCat->color_tag ?? '') ?: 'e9b949'), '#');
$wydRecentes = \MUCRM\modules\account\support\safe_query::rows(function () use ($post) {
    return \MUCRM\modules\post\models\post::query()
        ->where('active', 1)
        ->where('id', '!=', $post->id)
        ->order_by('created_at', 'DESC')
        ->limit(4)
        ->get();
});
$wydTexto = trim(strip_tags((string) $post->content));
$wydMinutos = max(1, (int) ceil(str_word_count($wydTexto) / 200));
$wydComentarios = [];
foreach ($comments as $c) {
    $wydComentarios[] = $c;
}
?>
<div class="wyd-page">
    <?= view('_components.web.page-head', [
        'kicker' => $wydCat ? $wydCat->name : 'Notícia',
        'title' => $post->title,
        'lead' => (string) ($post->description ?? ''),
        'art' => !empty($post->image) ? src('platform/posts/' . $post->image) : $wydArte,
        'crumbs' => ['Notícias' => to('posts.all')],
    ]) ?>

    <div class="wyd-article">
        <article class="wyd-card">
            <div class="wyd-article__meta" style="margin-bottom:20px">
                <span><?= view('_components.web.icon', ['n' => 'user', 's' => 14]) ?> Equipe <?= e(config('app.server.name', 'WYD')) ?></span>
                <span><?= view('_components.web.icon', ['n' => 'calendar', 's' => 14]) ?> <?= e($wydQuando($post->created_at ?? null, true)) ?></span>
                <span><?= view('_components.web.icon', ['n' => 'clock', 's' => 14]) ?> <?= $wydMinutos ?> min de leitura</span>
                <?php if ($wydCat): ?>
                    <span style="color: <?= e($wydCor) ?>; font-weight:600"><?= view('_components.web.icon', ['n' => 'folder', 's' => 14]) ?> <?= e($wydCat->name) ?></span>
                <?php endif; ?>
            </div>

            <?php if (!empty($post->image)): ?>
                <figure class="wyd-article__cover">
                    <img src="<?= e(src('platform/posts/' . $post->image)) ?>" alt="<?= e($post->title) ?>" />
                </figure>
            <?php endif; ?>

            <div class="wyd-prose">
                <?= $post->content ?>
            </div>

            <hr style="border:0;border-top:1px solid var(--line-soft);margin:32px 0 20px" />

            <section aria-labelledby="comentarios">
                <div class="wyd-panel__head">
                    <h2 id="comentarios" style="margin:0;font-size:18px">Comentários <span class="wyd-note" style="font-size:14px">(<?= count($wydComentarios) ?>)</span></h2>
                </div>

                <?php if ($wydComentarios === []): ?>
                    <div class="wyd-empty-box" style="padding:28px">
                        <?= view('_components.web.icon', ['n' => 'message', 's' => 28]) ?>
                        <span>Nenhum comentário por aqui ainda.</span>
                    </div>
                <?php else: ?>
                    <div>
                        <?php foreach ($wydComentarios as $comment): ?>
                            <div class="wyd-comment">
                                <div class="wyd-avatar" aria-hidden="true"><?= view('_components.web.icon', ['n' => 'user', 's' => 30]) ?></div>
                                <div>
                                    <div class="wyd-comment__meta">
                                        <strong>Jogador</strong>
                                        <span><?= e($wydQuando($comment->created_at ?? null, true)) ?></span>
                                    </div>
                                    <div class="wyd-comment__text"><?= e($comment->comment) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?= $comments->links() ?>
                <?php endif; ?>

                <?php if (empty($post->active_comment)): ?>
                    <p class="wyd-note" style="margin-top:16px;text-align:center">Os comentários estão encerrados para esta publicação.</p>
                <?php endif; ?>
            </section>
        </article>

        <aside class="wyd-aside">
            <section class="wyd-card">
                <div class="wyd-panel__head"><h2 style="margin:0;font-size:16px">Mais notícias</h2></div>
                <?php if ($wydRecentes === []): ?>
                    <p class="wyd-note">Sem outras notícias por enquanto.</p>
                <?php else: ?>
                    <?php foreach ($wydRecentes as $r): ?>
                        <a class="wyd-mini-post" href="<?= e(to('posts.show', ['post' => $r->slug])) ?>">
                            <?php if (!empty($r->image)): ?>
                                <img src="<?= e(src('platform/posts/' . $r->image)) ?>" alt="" loading="lazy" />
                            <?php else: ?>
                                <span class="wyd-mini-post__ph" style="background-image:url('<?= e($wydArte) ?>')"></span>
                            <?php endif; ?>
                            <span>
                                <strong><?= e($r->title) ?></strong>
                                <small><?= e($wydQuando($r->created_at ?? null)) ?></small>
                            </span>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
                <a class="wyd-btn wyd-btn--ghost wyd-btn--block wyd-btn--sm" style="margin-top:14px" href="<?= e(to('posts.all')) ?>">Ver todas as notícias</a>
            </section>

            <section class="wyd-card">
                <p class="wyd-kicker">Jogue agora</p>
                <h2 style="margin:0 0 8px;font-size:18px">Entre para a lenda</h2>
                <p class="wyd-note" style="margin-bottom:16px">Crie sua conta e baixe o cliente em poucos minutos.</p>
                <div style="display:grid;gap:10px">
                    <a class="wyd-btn wyd-btn--gold" href="<?= e(to('download')) ?>"><?= view('_components.web.icon', ['n' => 'download', 's' => 16]) ?> Baixar jogo</a>
                    <?php if (!account()): ?>
                        <a class="wyd-btn wyd-btn--line" href="<?= e(to('register')) ?>"><?= view('_components.web.icon', ['n' => 'user-plus', 's' => 16]) ?> Criar conta</a>
                    <?php endif; ?>
                </div>
            </section>
        </aside>
    </div>
</div>
