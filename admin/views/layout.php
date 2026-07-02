<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель СНТ CMS</title>
    <link rel="stylesheet" href="/assets/css/admin.css">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <aside class="admin-sidebar">
            <div class="sidebar-brand">
                <i class="fa-solid fa-leaf"></i>
                <span>СНТ CMS</span>
            </div>
            <nav class="sidebar-nav">
                <a href="/admin/dashboard" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/dashboard') !== false ? 'active' : '' ?>">
                    <i class="fa-solid fa-gauge"></i> Панель управления
                </a>
                <a href="/admin/blog" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/blog') !== false ? 'active' : '' ?>">
                    <i class="fa-solid fa-newspaper"></i> Блог
                </a>
                <a href="/admin/tariffs" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/tariffs') !== false ? 'active' : '' ?>">
                    <i class="fa-solid fa-tag"></i> Тарифы
                </a>
                <a href="/admin/reviews" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/reviews') !== false ? 'active' : '' ?>">
                    <i class="fa-solid fa-star"></i> Отзывы
                </a>
                <a href="/admin/faq" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/faq') !== false ? 'active' : '' ?>">
                    <i class="fa-solid fa-question-circle"></i> FAQ
                </a>
                <a href="/admin/resources" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/resources') !== false ? 'active' : '' ?>">
                    <i class="fa-solid fa-folder-open"></i> Ресурсы
                </a>
                <a href="/admin/logout" class="sidebar-link" style="margin-top: auto;">
                    <i class="fa-solid fa-right-from-bracket"></i> Выход
                </a>
            </nav>
        </aside>

        <main class="admin-main">
            <header class="admin-topbar">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="admin-user">
                    <i class="fa-solid fa-user-shield"></i> Администратор
                </div>
            </header>
            <div class="admin-content">
                <?= $content ?>
            </div>
        </main>
    </div>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
    <script>
        const toggle = document.getElementById('sidebarToggle');
        const sidebar = document.querySelector('.admin-sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        toggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('open');
        });
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('open');
            overlay.classList.remove('open');
        });
    </script>
</body>
</html>