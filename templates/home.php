<?php
// home.php — динамическая главная страница
?>

<section class="hero hero-animate" id="hero">
    <div class="container hero__inner">
        <div class="hero__content">
            <span class="hero__badge">🚀 14 дней бесплатного доступа</span>
            <h1 class="hero__title">Наведите порядок в СНТ<br>без бумажных архивов и криков на собраниях</h1>
            <p class="hero__desc">
                «СНТ CMS» — это ваш электронный председатель, бухгалтер и секретарь в одном лице.
                Учёт взносов, юридически значимые голосования и общий чат, чтобы соседи слышали друг друга.
            </p>
            <div class="hero__buttons">
                <a href="#" class="btn btn--primary js-open-modal">Оставить заявку</a>
                <a href="#features" class="btn btn--outline">Узнать больше</a>
            </div>
            <p class="text-small" style="margin-top:10px; color:#4a5a4a;">Не нужно скачивать. Всё работает в браузере.</p>
        </div>
        <div class="hero__visual">
            <div class="hero__glow"></div>
            <div class="hero__illustration">🌳</div>
        </div>
    </div>
    <div class="hero__wave">
        <svg viewBox="0 0 1440 120" fill="none"><path d="M0 60L60 70C120 80 240 100 360 95C480 90 600 60 720 55C840 50 960 70 1080 75C1200 80 1320 60 1380 50L1440 40V120H0V60Z" fill="#e8f5e9"/></svg>
    </div>
</section>

<section class="section" id="features">
    <div class="container">
        <div class="section__header animate-on-scroll" data-animation="fadeUp">
            <span class="section__tag">Преимущества</span>
            <h2 class="section__title">Система, которая понимает ваши задачи</h2>
        </div>
        <div class="features__grid">
            <div class="feature-card glass animate-on-scroll" data-animation="fadeUp" style="transition-delay:0.05s">
                <div class="feature-card__icon">👨‍💼</div>
                <h3 class="feature-card__title">Председателю</h3>
                <p class="feature-card__desc">Контроль счетов в реальном времени, легальные онлайн‑собрания, архив документов для проверок, рассылка квитанций в один клик.</p>
            </div>
            <div class="feature-card glass animate-on-scroll" data-animation="fadeUp" style="transition-delay:0.15s">
                <div class="feature-card__icon">🧮</div>
                <h3 class="feature-card__title">Бухгалтеру</h3>
                <p class="feature-card__desc">Автоматический расчёт пеней, двойной контроль расходов, интеграция с 1С, история взносов за 5 лет в карточке садовода.</p>
            </div>
            <div class="feature-card glass animate-on-scroll" data-animation="fadeUp" style="transition-delay:0.25s">
                <div class="feature-card__icon">👨‍🌾</div>
                <h3 class="feature-card__title">Садоводу</h3>
                <p class="feature-card__desc">Мобильный кабинет как банк, онлайн‑голосование без собрания, оплата без комиссии, чат с соседями без рекламы.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" id="tariffs">
    <div class="container">
        <div class="section__header animate-on-scroll" data-animation="fadeUp">
            <span class="section__tag">Тарифы</span>
            <h2 class="section__title">Выберите свой план</h2>
        </div>
        <div class="tariffs__grid">
            <?php $i = 1; foreach ($tariffs as $t): ?>
            <div class="tariff-card glass animate-on-scroll <?= !empty($t['is_popular']) ? 'tariff-card--popular' : '' ?>" data-animation="blurIn" style="transition-delay:<?= 0.1*$i ?>s">
                <div class="tariff-card__badge"><?= Security::e($t['name']) ?></div>
                <h3 class="tariff-card__title"><?= Security::e($t['name']) ?></h3>
                <div class="tariff-card__price"><?= Security::e($t['price']) ?> <span><?= Security::e($t['period']) ?></span></div>
                <ul class="tariff-card__list">
                    <?php foreach ($t['modules'] as $mod): ?>
                    <li><?= Security::e($mod) ?></li>
                    <?php endforeach; ?>
                </ul>
                <a href="#" class="btn btn--primary btn--block js-open-modal">Купить</a>
            </div>
            <?php $i++; endforeach; ?>
        </div>
        <p class="text-center mt-2"><a href="/tariffs" class="btn btn--outline">Сравнить все тарифы</a></p>
    </div>
</section>

<section class="section" id="reviews">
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

<section class="section" id="faq">
    <div class="container">
        <div class="section__header animate-on-scroll" data-animation="fadeUp">
            <span class="section__tag">Вопросы и ответы</span>
            <h2 class="section__title">Часто задаваемые вопросы</h2>
        </div>
        <div class="faq__list">
            <?php foreach ($faqs as $f): ?>
            <div class="faq-item glass animate-on-scroll" data-animation="fadeUp">
                <button class="faq-item__trigger">
                    <span><?= Security::e($f['question']) ?></span>
                    <span class="faq-item__icon">+</span>
                </button>
                <div class="faq-item__answer">
                    <p><?= Security::e($f['answer']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <p class="text-center mt-2"><a href="/faq" class="btn btn--outline">Все вопросы</a></p>
    </div>
</section>

<section class="section" id="blog">
    <div class="container">
        <div class="section__header animate-on-scroll" data-animation="fadeUp">
            <span class="section__tag">Блог</span>
            <h2 class="section__title">Последние статьи</h2>
        </div>
        <div class="features__grid">
            <?php foreach ($latestPosts as $post): ?>
            <a href="/blog/<?= Security::e($post['slug']) ?>" class="feature-card glass animate-on-scroll" data-animation="fadeUp" style="text-decoration:none; color:inherit;">
                <?php if (!empty($post['featured_image'])): ?>
                <img src="<?= Security::e($post['featured_image']) ?>" alt="" style="width:100%; height:160px; object-fit:cover; border-radius:16px; margin-bottom:16px;">
                <?php else: ?>
                <div class="feature-card__icon">📝</div>
                <?php endif; ?>
                <h3 class="feature-card__title"><?= Security::e($post['title']) ?></h3>
                <p class="feature-card__desc"><?= date('d.m.Y', strtotime($post['published_at'])) ?></p>
            </a>
            <?php endforeach; ?>
        </div>
        <p class="text-center mt-2"><a href="/blog" class="btn btn--outline">Читать все</a></p>
    </div>
</section>

<section class="section" id="resources">
    <div class="container">
        <div class="section__header animate-on-scroll" data-animation="fadeUp">
            <span class="section__tag">Ресурсы</span>
            <h2 class="section__title">Бесплатные инструменты</h2>
        </div>
        <div class="features__grid">
            <?php foreach ($resources as $res): ?>
            <div class="feature-card glass animate-on-scroll" data-animation="fadeUp">
                <div class="feature-card__icon"><?= Security::e($res['icon'] ?? '📄') ?></div>
                <h3 class="feature-card__title"><?= Security::e($res['title']) ?></h3>
                <p class="feature-card__desc"><?= Security::e($res['description']) ?></p>
                <a href="<?= Security::e($res['file_url']) ?>" class="btn btn--outline btn--block" download>Скачать</a>
            </div>
            <?php endforeach; ?>
        </div>
        <p class="text-center mt-2"><a href="/resources" class="btn btn--outline">Все ресурсы</a></p>
    </div>
</section>

<section class="cta section text-center" style="background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 100%); color: white; padding: 60px 0;">
    <div class="container animate-on-scroll" data-animation="fadeUp">
        <h2 style="color:white;">Готовы к цифровизации вашего СНТ?</h2>
        <p style="margin:20px 0;">Присоединяйтесь к 340+ товариществам, которые уже управляют с нами.</p>
        <a href="#" class="btn btn--primary js-open-modal" style="background:white; color:#1b5e20;">Узнать подробнее</a>
    </div>
</section>