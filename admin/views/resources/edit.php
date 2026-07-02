<h1><?= isset($resource) ? 'Редактирование ресурса' : 'Новый ресурс' ?></h1>
<form method="post" enctype="multipart/form-data">
    <?= $csrfField ?? '' ?>
    <div>
        <label>Название</label>
        <input type="text" name="title" value="<?= Security::e($resource['title'] ?? '') ?>" required>
    </div>
    <div>
        <label>Описание</label>
        <textarea name="description" rows="5"><?= Security::e($resource['description'] ?? '') ?></textarea>
    </div>
    <div>
        <label>Иконка (эмодзи)</label>
        <input type="text" name="icon" value="<?= Security::e($resource['icon'] ?? '📄') ?>">
    </div>
    <div>
        <label>Файл (PDF, документ и т.п.)</label>
        <?php if (!empty($resource['file_url'])): ?>
            <p>Текущий: <a href="<?= Security::e($resource['file_url']) ?>"><?= Security::e(basename($resource['file_url'])) ?></a></p>
        <?php endif; ?>
        <input type="file" name="resource_file">
    </div>
    <div>
        <label>Meta Title</label>
        <input type="text" name="meta_title" value="<?= Security::e($resource['meta_title'] ?? '') ?>">
    </div>
    <div>
        <label>Meta Description</label>
        <textarea name="meta_description"><?= Security::e($resource['meta_description'] ?? '') ?></textarea>
    </div>
    <button type="submit">Сохранить</button>
</form>