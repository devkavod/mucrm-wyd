<?php if (($modals = plug('slider::slider@modals')) && $modals->is_not_empty()): ?>
    <?php
    $wydTotal = count($modals);
    $wydChave = '';
    foreach ($modals as $m) {
        $wydChave .= (string) $m->id;
    }
    $wydChave = substr(md5($wydChave), 0, 10);
    $wydLarg = (int) config('system.images.modal.width', 800);
    ?>
    <div class="wyd-modal" data-wyd-modal data-key="<?= e($wydChave) ?>" role="dialog" aria-modal="true" aria-label="Anúncio" hidden>
        <div class="wyd-modal__box" style="max-width: min(<?= $wydLarg ?>px, 92vw, 86vh)">
            <button type="button" class="wyd-modal__close" data-wyd-modal-close aria-label="Fechar"><?= view('_components.web.icon', ['n' => 'x', 's' => 18]) ?></button>
            <div class="wyd-slider" data-wyd-rotator data-interval="5000">
                <?php foreach ($modals as $index => $modal): ?>
                    <div class="wyd-slider__slide<?= $index === 0 ? ' is-active' : '' ?>" data-slide>
                        <img src="<?= e(src('platform/sliders/' . $modal->image)) ?>" alt="<?= e((string) $modal->description) ?>" />
                        <?php if (trim((string) $modal->description) !== '' || $modal->url): ?>
                            <div class="wyd-slider__cap">
                                <p><?= e($modal->description) ?></p>
                                <?php if ($modal->url): ?>
                                    <a class="wyd-btn wyd-btn--gold wyd-btn--sm" href="<?= e($modal->url) ?>">Saiba mais <?= view('_components.web.icon', ['n' => 'arrow-right', 's' => 14]) ?></a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                <?php if ($wydTotal > 1): ?>
                    <button type="button" class="wyd-carousel__arrow wyd-carousel__arrow--prev" data-prev aria-label="Anterior"><?= view('_components.web.icon', ['n' => 'chevron-left', 's' => 16]) ?></button>
                    <button type="button" class="wyd-carousel__arrow wyd-carousel__arrow--next" data-next aria-label="Próximo"><?= view('_components.web.icon', ['n' => 'chevron-right', 's' => 16]) ?></button>
                    <div class="wyd-dots">
                        <?php for ($i = 0; $i < $wydTotal; $i++): ?>
                            <button type="button" class="wyd-dot<?= $i === 0 ? ' is-active' : '' ?>" data-dot="<?= $i ?>" aria-label="Anúncio <?= $i + 1 ?>"></button>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
