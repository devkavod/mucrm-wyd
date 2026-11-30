<div class="cs-card">
    <div class="cs-card__head">
        <?= view('_components.web.title', ['title' => $title]) ?>
    </div>
    <div class="cs-card__body">
        <?= $content ?? '' ?>
    </div>
</div>
