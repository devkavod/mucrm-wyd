<?php if (($sliders = plug('slider::slider@sliders')) && $sliders->is_not_empty()): ?>
    <?php $wydTotal = count($sliders); ?>
    <div class="wyd-slider" data-wyd-rotator data-interval="6000" aria-roledescription="carrossel">
        <?php foreach ($sliders as $index => $slider): ?>
            <div class="wyd-slider__slide<?= $index === 0 ? ' is-active' : '' ?>" data-slide>
                <img src="<?= e(src('platform/sliders/' . $slider->image)) ?>" alt="<?= e((string) $slider->description) ?>" loading="<?= $index === 0 ? 'eager' : 'lazy' ?>" />
                <?php if (trim((string) $slider->description) !== '' || $slider->url): ?>
                    <div class="wyd-slider__cap">
                        <p><?= e($slider->description) ?></p>
                        <?php if ($slider->url): ?>
                            <a class="wyd-btn wyd-btn--gold wyd-btn--sm" href="<?= e($slider->url) ?>">
                                Saiba mais <?= view('_components.web.icon', ['n' => 'arrow-right', 's' => 14]) ?>
                            </a>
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
                    <button type="button" class="wyd-dot<?= $i === 0 ? ' is-active' : '' ?>" data-dot="<?= $i ?>" aria-label="Slide <?= $i + 1 ?>"></button>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>
