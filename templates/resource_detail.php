<section class="section">
    <div class="container">
        <h1 class="section__title"><?= Security::e($resource['title']) ?></h1>
        <p><?= Security::e($resource['description']) ?></p>
        <a href="<?= Security::e($resource['file_url']) ?>" class="btn btn--primary" download>Скачать файл</a>
        <a href="/resources" class="btn btn--outline">← Назад к ресурсам</a>
    </div>
</section>