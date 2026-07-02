<!-- admin/views/blog/list.php -->
<h1>Управление блогом</h1>
<a href="/admin/blog/create" class="btn">Создать запись</a>
<table>
    <tr><th>Заголовок</th><th>Дата</th><th>Действия</th></tr>
    <?php foreach ($posts as $post): ?>
    <tr>
        <td><?= Security::e($post['title']) ?></td>
        <td><?= $post['published_at'] ?></td>
        <td>
            <a href="/admin/blog/edit/<?= $post['id'] ?>">Ред.</a>
            <a href="/admin/blog/delete/<?= $post['id'] ?>" onclick="return confirm('Удалить?')">Удалить</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>