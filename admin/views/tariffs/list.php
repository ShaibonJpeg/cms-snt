<h1>Тарифы</h1>
<a href="/admin/tariffs/create" class="btn">Добавить тариф</a>
<table>
    <tr><th>Название</th><th>Цена</th><th>Период</th><th>Действия</th></tr>
    <?php foreach ($tariffs as $t): ?>
    <tr>
        <td><?= Security::e($t['name']) ?></td>
        <td><?= Security::e($t['price']) ?></td>
        <td><?= Security::e($t['period']) ?></td>
        <td>
            <a href="/admin/tariffs/edit/<?= $t['id'] ?>">Ред.</a>
            <a href="/admin/tariffs/delete/<?= $t['id'] ?>" onclick="return confirm('Удалить?')">Удалить</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>