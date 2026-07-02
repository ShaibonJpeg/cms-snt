<h1><?= isset($tariff) ? 'Редактирование тарифа' : 'Новый тариф' ?></h1>
<form method="post">
    <?= $csrfField ?? '' ?>
    <div>
        <label>Название</label>
        <input type="text" name="name" value="<?= Security::e($tariff['name'] ?? '') ?>" required>
    </div>
    <div>
        <label>Цена (например, "590 ₽")</label>
        <input type="text" name="price" value="<?= Security::e($tariff['price'] ?? '') ?>">
    </div>
    <div>
        <label>Период (например, "в месяц")</label>
        <input type="text" name="period" value="<?= Security::e($tariff['period'] ?? '') ?>">
    </div>
    <div>
        <label>Список модулей (через запятую)</label>
        <input type="text" name="modules" value="<?= Security::e(implode(', ', json_decode($tariff['modules'] ?? '[]', true))) ?>">
    </div>
    <div>
        <label><input type="checkbox" name="is_popular" <?= !empty($tariff['is_popular']) ? 'checked' : '' ?>> Популярный тариф</label>
    </div>
    <div>
        <label>Meta Title</label>
        <input type="text" name="meta_title" value="<?= Security::e($tariff['meta_title'] ?? '') ?>">
    </div>
    <div>
        <label>Meta Description</label>
        <textarea name="meta_description"><?= Security::e($tariff['meta_description'] ?? '') ?></textarea>
    </div>
    <button type="submit">Сохранить</button>
</form>