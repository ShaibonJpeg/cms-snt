<h1>FAQ</h1>
<a href="/admin/faq/create" class="btn">Добавить вопрос</a>
<table>
    <tr><th>Вопрос</th><th>Порядок</th><th>Действия</th></tr>
    <?php foreach ($faqs as $f): ?>
    <tr>
        <td><?= Security::e($f['question']) ?></td>
        <td><?= $f['sort_order'] ?></td>
        <td>
            <a href="/admin/faq/edit/<?= $f['id'] ?>">Ред.</a>
            <a href="/admin/faq/delete/<?= $f['id'] ?>" onclick="return confirm('Удалить?')">Удалить</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>