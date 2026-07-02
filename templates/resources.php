<section class="section">
    <div class="container">
        <div class="section__header animate-on-scroll" data-animation="fadeUp">
            <span class="section__tag">Ресурсы</span>
            <h1 class="section__title">Бесплатные инструменты для вашего СНТ</h1>
        </div>
        <div class="features__grid">
            <?php foreach ($resources as $res): ?>
            <div class="feature-card glass animate-on-scroll">
                <div class="feature-card__icon"><?= Security::e($res['icon'] ?? '📄') ?></div>
                <h3 class="feature-card__title"><?= Security::e($res['title']) ?></h3>
                <p class="feature-card__desc"><?= Security::e($res['description']) ?></p>
                <a href="<?= Security::e($res['file_url']) ?>" class="btn btn--outline btn--block" download>Скачать</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>