<section class="reviews section">
    <div class="container">
        <div class="section__header animate-on-scroll" data-animation="fadeUp">
            <span class="section__tag">Отзывы</span>
            <h2 class="section__title">Что говорят председатели</h2>
        </div>
        <div class="reviews__slider">
            <div class="reviews__track">
                <?php foreach ($reviews as $r): ?>
                <div class="review-card glass">
                    <div class="review-card__header">
                        <div class="review-card__avatar"><?= Security::e($r['avatar_letter']) ?></div>
                        <div>
                            <h4 class="review-card__name"><?= Security::e($r['author_name']) ?></h4>
                            <span class="review-card__role"><?= Security::e($r['author_role']) ?></span>
                        </div>
                    </div>
                    <p class="review-card__text">«<?= Security::e($r['text']) ?>»</p>
                    <div class="review-card__stars"><?= str_repeat('★', $r['stars']) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="reviews__controls">
                <button class="reviews__btn reviews__btn--prev">←</button>
                <button class="reviews__btn reviews__btn--next">→</button>
            </div>
        </div>
    </div>
</section>