<section class="section">
    <div class="container">
        <div class="section__header animate-on-scroll" data-animation="fadeUp">
            <span class="section__tag">Преимущества</span>
            <h2 class="section__title">Почему выбирают СНТ CMS</h2>
        </div>
        <div class="features__grid">
            <?php foreach ($features as $f): ?>
            <div class="feature-card glass animate-on-scroll" data-animation="fadeUp">
                <div class="feature-card__icon"><?= Security::e($f['icon']) ?></div>
                <h3 class="feature-card__title"><?= Security::e($f['title']) ?></h3>
                <p class="feature-card__desc"><?= Security::e($f['desc']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="tariffs section">
    <div class="container">
        <div class="section__header animate-on-scroll" data-animation="fadeUp">
            <span class="section__tag">Тарифы</span>
            <h2 class="section__title">Выберите свой план</h2>
        </div>
        <div class="tariffs__grid">
            <?php foreach ($tariffs as $t): ?>
            <div class="tariff-card glass animate-on-scroll <?= !empty($t['is_popular']) ? 'tariff-card--popular' : '' ?>" data-animation="blurIn">
                <div class="tariff-card__badge"><?= Security::e($t['name']) ?></div>
                <h3 class="tariff-card__title"><?= Security::e($t['name']) ?></h3>
                <div class="tariff-card__price"><?= Security::e($t['price']) ?> <span><?= Security::e($t['period']) ?></span></div>
                <ul class="tariff-card__list">
                    <?php foreach ($t['modules'] as $mod): ?>
                    <li><?= Security::e($mod) ?></li>
                    <?php endforeach; ?>
                </ul>
                <a href="/contacts" class="btn btn--primary btn--block">Купить</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>