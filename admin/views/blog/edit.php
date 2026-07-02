<!-- admin/views/blog/edit.php -->
<h1><?= isset($post) ? 'Редактирование' : 'Новая запись' ?></h1>
<form method="post" enctype="multipart/form-data">
    <?= $csrfField ?? '' ?>
    <div>
        <label>Заголовок</label>
        <input type="text" name="title" value="<?= Security::e($post['title'] ?? '') ?>" required>
    </div>
    <div>
        <label>Slug</label>
        <input type="text" name="slug" value="<?= Security::e($post['slug'] ?? '') ?>">
    </div>
    <div>
        <label>Содержание</label>
        <textarea id="summernote" name="content"><?= Security::e($post['content'] ?? '') ?></textarea>
    </div>
    <div>
        <label>Изображение</label>
        <?php if (!empty($post['featured_image'])): ?>
            <img src="<?= Security::e($post['featured_image']) ?>" style="max-width:200px;">
        <?php endif; ?>
        <input type="file" name="featured_image" accept="image/*">
    </div>
    <div>
        <label>Файл для скачивания</label>
        <?php if (!empty($post['attached_file'])): ?>
            <a href="<?= Security::e($post['attached_file']) ?>">Текущий файл</a>
        <?php endif; ?>
        <input type="file" name="attached_file">
    </div>
    <div>
        <label>Видео URL</label>
        <input type="text" name="video_url" value="<?= Security::e($post['video_url'] ?? '') ?>">
    </div>
    <div>
        <label>Meta Title</label>
        <input type="text" name="meta_title" value="<?= Security::e($post['meta_title'] ?? '') ?>">
    </div>
    <div>
        <label>Meta Description</label>
        <textarea name="meta_description"><?= Security::e($post['meta_description'] ?? '') ?></textarea>
    </div>
    <button type="submit">Сохранить</button>
</form>
<script>
$(document).ready(function() {
    $('#summernote').summernote({
        height: 300,
        callbacks: {
            onImageUpload: function(files) {
                uploadImage(files[0]);
            }
        }
    });
    function uploadImage(file) {
        let formData = new FormData();
        formData.append('image', file);
        $.ajax({
            url: '/admin/upload-image',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(url) {
                $('#summernote').summernote('insertImage', url);
            },
            error: function() {
                alert('Ошибка загрузки изображения');
            }
        });
    }
});
</script>