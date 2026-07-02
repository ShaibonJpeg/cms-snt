<section class="section">
    <div class="container">
        <?php if (!empty($post['featured_image'])): ?>
        <img src="<?= Security::e($post['featured_image']) ?>" alt="" style="width:100%; max-height:400px; object-fit:cover; border-radius:24px; margin-bottom:30px;">
        <?php endif; ?>
        <h1 class="section__title"><?= Security::e($post['title']) ?></h1>
        <p class="blog-meta" style="color:#666;"><?= date('d.m.Y', strtotime($post['published_at'])) ?></p>
        <div class="blog-content" style="margin:30px 0; line-height:1.7; font-size:1.1rem;">
            <?= $post['content'] ?> <!-- разрешённый HTML из редактора -->
        </div>
        <?php if (!empty($post['video_url'])): ?>
        <div class="blog-video" style="margin:30px 0;">
            <iframe width="100%" height="400" src="<?= Security::e($post['video_url']) ?>" frameborder="0" allowfullscreen></iframe>
        </div>
        <?php endif; ?>
        <?php if (!empty($post['attached_file'])): ?>
        <a href="<?= Security::e($post['attached_file']) ?>" class="btn btn--outline" download>📎 Скачать прикреплённый файл</a>
        <?php endif; ?>
        <a href="/blog" class="btn btn--outline mt-2">← Назад к блогу</a>
    </div>
</section>