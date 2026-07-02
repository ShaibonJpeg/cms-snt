<h1>Отзывы</h1>
<a href="/admin/reviews/create" class="btn">Добавить отзыв</a>
<table>
    <tr><th>Автор</th><th>Роль</th><th>Звёзды</th><th>Действия</th></tr>
    <?php foreach ($reviews as $r): ?>
    <tr>
        <td><?= Security::e($r['author_name']) ?></td>
        <td><?= Security::e($r['author_role']) ?></td>
        <td><?= $r['stars'] ?></td>
        <td>
            <a href="/admin/reviews/edit/<?= $r['id'] ?>">Ред.</a>
            <a href="/admin/reviews/delete/<?= $r['id'] ?>" onclick="return confirm('Удалить?')">Удалить</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>