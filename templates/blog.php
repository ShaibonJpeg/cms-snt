<section class="section">
    <div class="container">
        <div class="section__header animate-on-scroll" data-animation="fadeUp">
            <span class="section__tag">Блог</span>
            <h1 class="section__title">Полезные статьи</h1>
        </div>
        <div class="features__grid">
            <?php foreach ($posts as $post): ?>
            <a href="/blog/<?= Security::e($post['slug']) ?>" class="feature-card glass animate-on-scroll" style="text-decoration:none; color:inherit;">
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
    </div>
</section>