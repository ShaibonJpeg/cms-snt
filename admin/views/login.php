<div class="admin-login">
    <h1>Вход в админ-панель</h1>
    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= Security::e($error) ?></div>
    <?php endif; ?>
    <form method="post">
        <div>
            <label>Логин</label>
            <input type="text" name="username" required>
        </div>
        <div>
            <label>Пароль</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit">Войти</button>
    </form>
</div>