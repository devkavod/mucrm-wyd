<?php
use MUCRM\modules\account\support\safe_query;

$conta = account();
$labels = \MUCRM\modules\account\support\labels::class;
$nome = (string) config('app.server.name', 'WYD');
$exp = trim((string) config('app.server.experience', ''));
$nivel = (int) config('app.server.max_level', 0);
$pontos = (int) config('app.server.max_points', 0);
$estiloHome = \MUCRM\modules\hall_fame\support\ranking_catalog::style('home_stats');
$artHero = theme_src('images/hero-art.jpg');
$artNews = theme_src('images/news-art.jpg');
$icon = static fn (string $n, int $s = 18, string $c = '') => view('_components.web.icon', ['n' => $n, 's' => $s, 'c' => $c]);
$rota = static function (string $nome, array $p = []): string {
    try {
        return (string) to($nome, $p);
    } catch (\Throwable $erro) {
        return '#';
    }
};
$wydData = static function ($valor, string $formato): string {
    if (is_object($valor) && method_exists($valor, 'format')) {
        return (string) $valor->format($formato);
    }
    if (is_string($valor) && $valor !== '' && ($ts = strtotime($valor))) {
        return date($formato, $ts);
    }
    return '';
};
$meses = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];

/* Slides do hero: arte padrão + sliders ativos do módulo */
$slides = safe_query::rows(function () {
    return \MUCRM\modules\slider\models\slider::query()
        ->where('type', 'slider')
        ->where('active', 1)
        ->get();
});

/* Perfil */
$perfil = null;
if ($conta) {
    $chars = safe_query::rows(function () use ($conta) {
        return \MUCRM\modules\account\models\character::query()
            ->where('account_id', $conta->id)
            ->where('nick', '!=', '')
            ->order_by('level', 'DESC')
            ->limit(1)
            ->get();
    });
    $perfil = $chars[0] ?? null;
}

/* Guia */
$guia = [];
try {
    $guia = array_slice(\MUCRM\modules\guide\support\guide_service::nav_tree(), 0, 4);
} catch (\Throwable $erro) {
    $guia = [];
}
$guiaPadrao = [
    ['Primeiros passos', 'Baixe o cliente, crie sua conta e entre no mundo de ' . $nome . '.', 'compass', $rota('download')],
    ['Classes e evolução', 'Conheça TK, FM, BM e HT e escolha seu caminho até a lenda.', 'swords', $rota('plugins.guide')],
    ['Eventos e guerras', 'Horários de Guerra de Torres, Reino x Reino e Arena.', 'calendar', $rota('events')],
    ['Drop list', 'Descubra onde cada monstro esconde os melhores itens.', 'gem', $rota('drop')],
];

/* Guerras */
$artesGuerra = [
    'arena' => ['war-arena.jpg', 'Prove sua força na arena!', 'swords'],
    'verid' => ['war-verid.jpg', 'A guerra continua!', 'shield'],
    'sombra' => ['war-sombra.jpg', 'Entre na batalha!', 'skull'],
];
$guerras = [];
foreach ($rankingsEvento as $i => $bloco) {
    $chave = strtolower((string) $bloco['titulo']);
    $arte = $artesGuerra[$chave] ?? array_values($artesGuerra)[$i % 3];
    $tipo = isset($artesGuerra[$chave]) ? $chave : array_keys($artesGuerra)[$i % 3];
    $guerras[] = [
        'titulo' => (string) $bloco['titulo'],
        'url' => (string) $bloco['url'],
        'img' => $arte[0],
        'texto' => $arte[1],
        'icone' => $arte[2],
        'tipo' => $tipo,
    ];
}
if ($guerras === []) {
    foreach ($artesGuerra as $chave => $arte) {
        $guerras[] = ['titulo' => ucfirst($chave), 'url' => $rota('events'), 'img' => $arte[0], 'texto' => $arte[1], 'icone' => $arte[2], 'tipo' => $chave];
    }
}
?>

<!-- ============ HERO ============ -->
<section class="wyd-hero" data-wyd-rotator data-interval="7000" aria-label="Destaques">
    <div class="wyd-hero__slides">
        <div class="wyd-hero__slide is-active" data-slide>
            <img src="<?= e($artHero) ?>" alt="" fetchpriority="high" />
        </div>
        <?php foreach ($slides as $slide): ?>
            <div class="wyd-hero__slide wyd-hero__slide--cover" data-slide aria-hidden="true">
                <img src="<?= e(src('platform/sliders/' . $slide->image)) ?>" alt="" loading="lazy" />
            </div>
        <?php endforeach; ?>
    </div>
    <div class="wyd-hero__stars" aria-hidden="true"></div>
    <div class="wyd-hero__veil" aria-hidden="true"></div>

    <div class="wyd-shell wyd-hero__inner">
        <div class="wyd-hero__copy">
            <p class="wyd-hero__kicker">Bem-vindo ao</p>
            <h1 class="wyd-hero__title">
                <?php $letras = mb_str_split(mb_strtoupper($nome)); $ultima = array_pop($letras); ?>
                <span class="is-silver"><?= e(implode('', $letras)) ?></span><span class="is-gold"><?= e((string) $ultima) ?></span>
            </h1>
            <p class="wyd-hero__lead">Reviva a emoção de um dos maiores MMORPGs de todos os tempos!</p>
            <div class="wyd-hero__actions">
                <a class="wyd-btn wyd-btn--gold wyd-btn--lg" href="<?= e($rota('download')) ?>">
                    <?= $icon('play', 16) ?>
                    Jogar Agora
                </a>
                <?php if ($conta): ?>
                    <a class="wyd-btn wyd-btn--line wyd-btn--lg" href="<?= e($rota('user.panel')) ?>">
                        <?= $icon('user', 17) ?>
                        Minha Conta
                    </a>
                <?php else: ?>
                    <a class="wyd-btn wyd-btn--line wyd-btn--lg" href="<?= e($rota('register')) ?>">
                        <?= $icon('bars', 17) ?>
                        Criar Conta
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php foreach ($slides as $n => $slide): ?>
        <?php if (trim((string) $slide->description) !== '' || !empty($slide->url)): ?>
            <div class="wyd-hero__caption" data-caption="<?= $n + 1 ?>">
                <p><?= e($slide->description) ?></p>
                <?php if (!empty($slide->url)): ?>
                    <a class="wyd-btn wyd-btn--gold wyd-btn--sm" href="<?= e($slide->url) ?>">Saiba mais <?= $icon('arrow-right', 14) ?></a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>

    <?php if (count($slides) > 0): ?>
        <div class="wyd-hero__dots wyd-dots">
            <?php for ($i = 0; $i <= count($slides); $i++): ?>
                <button type="button" class="wyd-dot<?= $i === 0 ? ' is-active' : '' ?>" data-dot="<?= $i ?>" aria-label="Destaque <?= $i + 1 ?>"></button>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</section>

<!-- ============ STATS ============ -->
<ul class="wyd-stats">
    <li class="wyd-stat">
        <span class="wyd-stat__icon"><?= $icon('users', 24) ?></span>
        <div>
            <span>Contas Ativas</span>
            <strong data-count="<?= (int) $contas ?>"><?= number_format((int) $contas, 0, ',', '.') ?></strong>
        </div>
    </li>
    <li class="wyd-stat">
        <span class="wyd-stat__icon"><?= $icon('star', 24) ?></span>
        <div>
            <span>Experiência</span>
            <strong><?= e($exp !== '' ? $exp : '-') ?></strong>
        </div>
    </li>
    <li class="wyd-stat">
        <span class="wyd-stat__icon"><?= $icon('crown', 24) ?></span>
        <div>
            <span>Nível Máximo</span>
            <strong <?= $nivel > 0 ? 'data-count="' . $nivel . '"' : '' ?>><?= $nivel > 0 ? (int) $nivel : '-' ?></strong>
        </div>
    </li>
    <li class="wyd-stat">
        <span class="wyd-stat__icon"><?= $icon('bars', 24) ?></span>
        <div>
            <span>Pontos de Status</span>
            <strong <?= $pontos > 0 ? 'data-count="' . $pontos . '"' : '' ?>><?= $pontos > 0 ? number_format($pontos, 0, ',', '.') : '-' ?></strong>
        </div>
    </li>
</ul>

<!-- ============ NOTÍCIAS + PERFIL ============ -->
<div class="wyd-home-grid">
    <section class="wyd-card wyd-news wyd-reveal">
        <header class="wyd-card__head">
            <div class="wyd-card__title">
                <?= $icon('megaphone', 24) ?>
                <h2>Notícias</h2>
            </div>
            <a class="wyd-link" href="<?= e($rota('posts.all')) ?>">Ver todas <?= $icon('arrow-right', 14) ?></a>
        </header>

        <?php if ($noticias === []): ?>
            <div class="wyd-carousel">
                <div class="wyd-carousel__track">
                    <article class="wyd-news__feature is-active">
                        <div class="wyd-news__media"><img src="<?= e($artNews) ?>" alt="" loading="lazy" /></div>
                        <div class="wyd-news__body">
                            <span class="wyd-chip-date"><?= $icon('calendar', 13) ?> <?= e(date('d') . ' ' . $meses[(int) date('n') - 1]) ?></span>
                            <h3>Bem-vindo ao <?= e($nome) ?>!</h3>
                            <p>A magia e a emoção do <?= e($nome) ?> estão de volta para você! Fique de olho: as próximas novidades aparecem aqui.</p>
                            <a class="wyd-btn wyd-btn--outline-gold wyd-btn--sm" href="<?= e($rota('download')) ?>">Começar <?= $icon('arrow-right', 14) ?></a>
                        </div>
                    </article>
                </div>
            </div>
        <?php else: ?>
            <div class="wyd-carousel" data-wyd-rotator data-interval="6000">
                <div class="wyd-carousel__track">
                    <?php foreach ($noticias as $n => $noticia): ?>
                        <?php
                        $img = !empty($noticia->image) ? src('platform/posts/' . $noticia->image) : $artNews;
                        $dia = $wydData($noticia->created_at ?? null, 'd');
                        $mes = (int) $wydData($noticia->created_at ?? null, 'n');
                        ?>
                        <article class="wyd-news__feature<?= $n === 0 ? ' is-active' : '' ?>" data-slide>
                            <a class="wyd-news__media" href="<?= e($rota('posts.show', ['post' => $noticia->slug])) ?>" tabindex="-1">
                                <img src="<?= e($img) ?>" alt="<?= e($noticia->title) ?>" loading="lazy" />
                            </a>
                            <div class="wyd-news__body">
                                <?php if ($dia !== ''): ?>
                                    <span class="wyd-chip-date"><?= $icon('calendar', 13) ?> <?= e($dia . ' ' . ($meses[$mes - 1] ?? '')) ?></span>
                                <?php endif; ?>
                                <h3><?= e($noticia->title) ?></h3>
                                <?php if (!empty($noticia->description)): ?>
                                    <p><?= e($noticia->description) ?></p>
                                <?php endif; ?>
                                <a class="wyd-btn wyd-btn--outline-gold wyd-btn--sm" href="<?= e($rota('posts.show', ['post' => $noticia->slug])) ?>">Ler mais <?= $icon('arrow-right', 14) ?></a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <?php if (count($noticias) > 1): ?>
                    <button type="button" class="wyd-carousel__arrow wyd-carousel__arrow--prev" data-prev aria-label="Anterior"><?= $icon('chevron-left', 16) ?></button>
                    <button type="button" class="wyd-carousel__arrow wyd-carousel__arrow--next" data-next aria-label="Próxima"><?= $icon('chevron-right', 16) ?></button>
                    <div class="wyd-dots">
                        <?php foreach ($noticias as $n => $noticia): ?>
                            <button type="button" class="wyd-dot<?= $n === 0 ? ' is-active' : '' ?>" data-dot="<?= $n ?>" aria-label="Notícia <?= $n + 1 ?>"></button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </section>

    <aside class="wyd-card wyd-profile wyd-reveal">
        <svg class="wyd-profile__emblem" viewBox="0 0 100 100" aria-hidden="true">
            <g fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="50" cy="50" r="40" /><circle cx="50" cy="50" r="30" />
                <path d="M50 4v92M4 50h92M18 18l64 64M82 18 18 82" />
                <path d="M50 20 58 50 50 80 42 50Z" fill="currentColor" />
            </g>
        </svg>
        <header class="wyd-card__head">
            <div class="wyd-card__title">
                <?= $icon('crown', 24) ?>
                <h2>Meu Perfil</h2>
            </div>
        </header>

        <?php if ($conta): ?>
            <div class="wyd-profile__body">
                <div class="wyd-avatar" aria-hidden="true">
                    <?= $icon('user', 62, 'wyd-avatar__ph') ?>
                </div>
                <div class="wyd-profile__who">
                    <strong><?= e($perfil ? $perfil->nick : $conta->username) ?></strong>
                    <div class="wyd-profile__tags">
                        <?php if ($perfil): ?>
                            <span class="wyd-class wyd-class--<?= e($labels::class_tone($perfil->class)) ?>"><b><?= e($labels::class_name($perfil->class)) ?></b></span>
                            <span><?= e($labels::evolution($perfil->evolution)) ?></span>
                            <span class="wyd-realm wyd-realm--<?= e($labels::kingdom_tone($perfil->kingdom ?? 0)) ?>"><?= e($labels::kingdom($perfil->kingdom ?? 0)) ?></span>
                        <?php else: ?>
                            <span>Sem personagem ainda</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="wyd-profile__foot">
                <div class="wyd-profile__score">
                    <strong><?= $perfil ? (int) $perfil->level : 0 ?></strong>
                    <span><?= $perfil ? 'Level do personagem' : 'Personagens' ?></span>
                </div>
                <a class="wyd-btn wyd-btn--outline-gold wyd-btn--sm" href="<?= e($rota('user.panel')) ?>">Ver meu perfil <?= $icon('arrow-right', 14) ?></a>
            </div>
        <?php else: ?>
            <div class="wyd-profile__body">
                <div class="wyd-avatar" aria-hidden="true"><?= $icon('user', 62) ?></div>
                <div class="wyd-profile__who">
                    <strong>Visitante</strong>
                    <div class="wyd-profile__tags"><span>Entre para ver seu personagem</span></div>
                </div>
            </div>
            <div class="wyd-profile__guest">
                <a class="wyd-btn wyd-btn--gold" href="<?= e($rota('login')) ?>"><?= $icon('log-in', 16) ?> Entrar</a>
                <a class="wyd-btn wyd-btn--line" href="<?= e($rota('register')) ?>"><?= $icon('user-plus', 16) ?> Criar Conta</a>
            </div>
        <?php endif; ?>
    </aside>
</div>

<!-- ============ RANKINGS ============ -->
<?php if ($rankings !== []): ?>
    <section class="wyd-section wyd-reveal">
        <header class="wyd-section__head">
            <div class="wyd-section__title">
                <?= $icon('trophy-f', 28) ?>
                <h2>Os Melhores do Servidor</h2>
            </div>
            <a class="wyd-link" href="<?= e($rota('rankings')) ?>">Ver ranking completo <?= $icon('arrow-right', 14) ?></a>
        </header>
        <div class="wyd-hall">
            <?php foreach ($rankings as $bloco): ?>
                <?= view('_components.web.ranking-list', array_merge($bloco, [
                    'modo' => 'mini',
                    'estilo' => $estiloHome,
                    'preencher' => 5,
                ])) ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<!-- ============ GUERRAS ============ -->
<section class="wyd-section wyd-reveal">
    <header class="wyd-section__head">
        <div class="wyd-section__title">
            <?= $icon('swords', 26) ?>
            <h2>Guerras</h2>
        </div>
        <a class="wyd-link" href="<?= e($rota('events')) ?>">Horários <?= $icon('arrow-right', 14) ?></a>
    </header>
    <div class="wyd-wars">
        <?php foreach ($guerras as $guerra): ?>
            <article class="wyd-war wyd-war--<?= e($guerra['tipo']) ?>">
                <div class="wyd-war__art" style="--wyd-war: url('<?= e(theme_src('images/' . $guerra['img'])) ?>')"></div>
                <div class="wyd-war__veil"></div>
                <div class="wyd-war__body">
                    <span class="wyd-war__icon"><?= $icon($guerra['icone'], 44, '') ?></span>
                    <h3><?= e($guerra['titulo']) ?></h3>
                    <p><?= e($guerra['texto']) ?></p>
                    <a class="wyd-btn wyd-btn--outline-gold wyd-btn--sm" href="<?= e($guerra['url']) ?>">Acessar <?= $icon('arrow-right', 14) ?></a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<!-- ============ GUIA ============ -->
<section class="wyd-section wyd-reveal">
    <header class="wyd-section__head">
        <div class="wyd-section__title">
            <?= $icon('book', 26) ?>
            <h2>Guia do Jogo</h2>
        </div>
        <a class="wyd-link" href="<?= e($rota('plugins.guide')) ?>">Abrir guia <?= $icon('arrow-right', 14) ?></a>
    </header>
    <div class="wyd-guides">
        <?php if ($guia !== []): ?>
            <?php $iconesGuia = ['compass', 'swords', 'calendar', 'gem']; ?>
            <?php foreach ($guia as $g => $no): ?>
                <a class="wyd-guide-card" href="<?= e($no['url']) ?>">
                    <span class="wyd-guide-card__icon"><?= $icon($iconesGuia[$g % 4], 20) ?></span>
                    <h3><?= e($no['name']) ?></h3>
                    <p><?= e(!empty($no['description']) ? $no['description'] : count($no['pages'] ?? []) . ' página(s) neste tema.') ?></p>
                    <span class="wyd-link">Ler guia <?= $icon('arrow-right', 14) ?></span>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <?php foreach ($guiaPadrao as [$titulo, $texto, $ico, $url]): ?>
                <a class="wyd-guide-card" href="<?= e($url) ?>">
                    <span class="wyd-guide-card__icon"><?= $icon($ico, 20) ?></span>
                    <h3><?= e($titulo) ?></h3>
                    <p><?= e($texto) ?></p>
                    <span class="wyd-link">Saiba mais <?= $icon('arrow-right', 14) ?></span>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<!-- ============ CTA ============ -->
<section class="wyd-cta wyd-reveal" style="--wyd-cta: url('<?= e($artHero) ?>')">
    <div>
        <p class="wyd-kicker">A lenda continua</p>
        <h2>Sua jornada em <?= e($nome) ?> começa agora</h2>
        <p>Crie sua conta grátis, baixe o cliente e junte-se a milhares de guerreiros na disputa pelo topo do ranking.</p>
    </div>
    <div class="wyd-cta__actions">
        <a class="wyd-btn wyd-btn--gold wyd-btn--lg" href="<?= e($rota('download')) ?>"><?= $icon('download', 18) ?> Baixar Jogo</a>
        <?php if (!$conta): ?>
            <a class="wyd-btn wyd-btn--line wyd-btn--lg" href="<?= e($rota('register')) ?>"><?= $icon('user-plus', 18) ?> Criar Conta</a>
        <?php endif; ?>
    </div>
</section>

<?= module('slider.modal') ?>
