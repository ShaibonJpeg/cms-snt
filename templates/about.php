<section class="section">
    <div class="container">
        <div class="section__header animate-on-scroll" data-animation="fadeUp">
            <span class="section__tag">О нас</span>
            <h2 class="section__title">Мы создаём будущее садоводческих товариществ</h2>
            <p class="section__desc">СНТ CMS — команда профессионалов, объединивших IT и опыт управления СНТ.</p>
        </div>
        <div class="about__inner">
            <div class="about__content animate-on-scroll" data-animation="fadeLeft">
                <div class="about__stats">
                    <div class="stat"><span class="stat__number">5 000+</span><span class="stat__label">садоводов</span></div>
                    <div class="stat"><span class="stat__number">340+</span><span class="stat__label">товариществ</span></div>
                    <div class="stat"><span class="stat__number">98%</span><span class="stat__label">довольных</span></div>
                </div>
            </div>
            <div class="about__visual animate-on-scroll" data-animation="fadeRight">
                <div class="about__image-placeholder">🌱</div>
            </div>
        </div>
    </div>
</section>

<!-- Отзывы -->
<section class="section">
    <div class="container">
        <div class="section__header animate-on-scroll" data-animation="fadeUp">
            <span class="section__tag">Отзывы</span>
            <h2 class="section__title">Что говорят председатели</h2>
        </div>
        <div class="reviews__slider">
            <div class="reviews__track">
                <?php foreach ($reviews as $r): ?>
                <div class="review-card glass animate-on-scroll" data-animation="fadeUp">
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

<!-- Контакты / Форма -->
<section class="contacts section">
    <div class="container">
        <div class="contacts__inner">
            <div class="contacts__info animate-on-scroll" data-animation="fadeLeft">
                <span class="section__tag">Контакты</span>
                <h2 class="section__title">Свяжитесь с нами</h2>
                <div class="contact-item"><span class="contact-item__icon">📧</span><?= Security::e($config['email_to']) ?></div>
                <div class="contact-item"><span class="contact-item__icon">📞</span><?= Security::e($config['phone']) ?></div>
            </div>
            <div class="contacts__form animate-on-scroll" data-animation="fadeRight">
                <?php if (isset($error)): ?><div class="alert alert-error"><?= Security::e($error) ?></div><?php endif; ?>
                <?php if (isset($success)): ?><div class="alert alert-success"><?= Security::e($success) ?></div><?php endif; ?>
                <form class="form" method="post" action="/about">
                    <!-- Honeypot -->
                    <div style="display:none;" aria-hidden="true">
                        <input type="text" name="website" tabindex="-1" autocomplete="off">
                    </div>
                    <!-- Метка времени -->
                    <input type="hidden" name="timestamp" value="<?= time() ?>">

                    <div class="form__group">
                        <label>Ваше имя</label>
                        <input type="text" name="name" class="form__input" required>
                    </div>
                    <div class="form__group">
                        <label>Email</label>
                        <input type="email" name="email" class="form__input" required>
                    </div>
                    <div class="form__group">
                        <label>Сообщение</label>
                        <textarea name="message" class="form__input" rows="5" required></textarea>
                    </div>
                    <div class="form__group">
                        <label style="display:flex; align-items:flex-start; gap:8px; font-weight:400;">
                            <input type="checkbox" name="consent" required>
                            <span>Я согласен на <a href="/privacy" target="_blank" style="color:var(--color-primary);">обработку персональных данных</a></span>
                        </label>
                    </div>
                    <button type="submit" class="btn btn--primary btn--block">Отправить</button>
                </form>
            </div>
        </div>
    </div>
</section>