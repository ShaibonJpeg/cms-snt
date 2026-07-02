<h1>Ресурсы</h1>
<a href="/admin/resources/create" class="btn">Добавить ресурс</a>
<table>
    <tr><th>Название</th><th>Файл</th><th>Действия</th></tr>
    <?php foreach ($resources as $res): ?>
    <tr>
        <td><?= Security::e($res['title']) ?></td>
        <td><?= Security::e($res['file_url']) ?></td>
        <td>
            <a href="/admin/resources/edit/<?= $res['id'] ?>">Ред.</a>
            <a href="/admin/resources/delete/<?= $res['id'] ?>" onclick="return confirm('Удалить?')">Удалить</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>