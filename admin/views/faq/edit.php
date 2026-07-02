<h1><?= isset($faq) ? 'Редактирование вопроса' : 'Новый вопрос' ?></h1>
<form method="post">
    <?= $csrfField ?? '' ?>
    <div>
        <label>Вопрос</label>
        <input type="text" name="question" value="<?= Security::e($faq['question'] ?? '') ?>" required>
    </div>
    <div>
        <label>Ответ (можно HTML)</label>
        <textarea name="answer" rows="5" id="faq-answer"><?= Security::e($faq['answer'] ?? '') ?></textarea>
    </div>
    <div>
        <label>Порядок сортировки</label>
        <input type="number" name="sort_order" value="<?= $faq['sort_order'] ?? 0 ?>">
    </div>
    <div>
        <label>Meta Title</label>
        <input type="text" name="meta_title" value="<?= Security::e($faq['meta_title'] ?? '') ?>">
    </div>
    <div>
        <label>Meta Description</label>
        <textarea name="meta_description"><?= Security::e($faq['meta_description'] ?? '') ?></textarea>
    </div>
    <button type="submit">Сохранить</button>
</form>
<!-- можно подключить Summernote для ответа, если нужно -->