<h1><?= isset($review) ? 'Редактирование отзыва' : 'Новый отзыв' ?></h1>
<form method="post">
    <?= $csrfField ?? '' ?>
    <div>
        <label>Имя автора</label>
        <input type="text" name="author_name" value="<?= Security::e($review['author_name'] ?? '') ?>" required>
    </div>
    <div>
        <label>Роль (например, "Председатель СНТ «Ромашка»")</label>
        <input type="text" name="author_role" value="<?= Security::e($review['author_role'] ?? '') ?>">
    </div>
    <div>
        <label>Текст отзыва</label>
        <textarea name="text" rows="5"><?= Security::e($review['text'] ?? '') ?></textarea>
    </div>
    <div>
        <label>Оценка (1-5)</label>
        <input type="number" name="stars" min="1" max="5" value="<?= $review['stars'] ?? 5 ?>">
    </div>
    <div>
        <label>Meta Title</label>
        <input type="text" name="meta_title" value="<?= Security::e($review['meta_title'] ?? '') ?>">
    </div>
    <div>
        <label>Meta Description</label>
        <textarea name="meta_description"><?= Security::e($review['meta_description'] ?? '') ?></textarea>
    </div>
    <button type="submit">Сохранить</button>
</form>