<?php
class PageController
{
    private array $config;
    private PDO $db;

    public function __construct(array $config)
    {
        $this->config = $config;
        $this->db = Database::getInstance();
    }

    private function render(string $view, array $data = []): void
    {
        extract($data);
        $config = $this->config;
        $metaTitle = $data['metaTitle'] ?? $data['title'] ?? 'СНТ CMS';
        $metaDescription = $data['metaDescription'] ?? '';

        $viewPath = __DIR__ . "/../templates/{$view}.php";
        if (!file_exists($viewPath)) {
            http_response_code(500);
            echo "Template not found: {$view}";
            exit;
        }

        ob_start();
        include $viewPath;
        $content = ob_get_clean();

        $layoutPath = __DIR__ . '/../templates/layout.php';
        if (file_exists($layoutPath)) {
            include $layoutPath;
        } else {
            echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>' . Security::e($metaTitle) . '</title></head><body>';
            echo $content;
            echo '</body></html>';
        }
    }

    // Главная (динамическая)
    public function home(): void
    {
        $tariffs = $this->db->query("SELECT * FROM tariffs")->fetchAll();
        foreach ($tariffs as &$t) {
            $t['modules'] = json_decode($t['modules'], true) ?? [];
        }
        $reviews = $this->db->query("SELECT * FROM reviews")->fetchAll();
        $faqs = $this->db->query("SELECT * FROM faq_items ORDER BY sort_order")->fetchAll();
        $latestPosts = $this->db->query("SELECT id, title, slug, featured_image, published_at FROM blog_posts ORDER BY published_at DESC LIMIT 3")->fetchAll();
        $resources = $this->db->query("SELECT * FROM resources LIMIT 4")->fetchAll();

        $this->render('home', [
            'title' => 'СНТ CMS — Автоматизация товарищества',
            'metaTitle' => 'СНТ CMS — автоматизация СНТ, ТСН и ДНП | Учёт, голосования и документы онлайн',
            'metaDescription' => 'Система управления СНТ для председателей и бухгалтеров. Ведите учёт взносов, проводите легальные онлайн-голосования и общайтесь в едином чате. Личный кабинет для садоводов. Попробуйте 14 дней бесплатно.',
            'tariffs' => $tariffs,
            'reviews' => $reviews,
            'faqs' => $faqs,
            'latestPosts' => $latestPosts,
            'resources' => $resources,
        ]);
    }

    // Тарифы + возможности
    public function tariffs(): void
    {
        $tariffs = $this->db->query("SELECT * FROM tariffs")->fetchAll();
        foreach ($tariffs as &$t) {
            $t['modules'] = json_decode($t['modules'], true) ?? [];
        }
        $features = [
            ['icon' => '👨‍💼', 'title' => 'Председателю', 'desc' => 'Контроль счетов, легальные онлайн-собрания, архив документов.'],
            ['icon' => '🧮', 'title' => 'Бухгалтеру', 'desc' => 'Автоматический расчёт пеней, интеграция с 1С, история взносов.'],
            ['icon' => '👨‍🌾', 'title' => 'Садоводу', 'desc' => 'Мобильный кабинет, онлайн-голосование, чат с соседями.'],
        ];
        $this->render('tariffs', [
            'title' => 'Тарифы и возможности',
            'tariffs' => $tariffs,
            'features' => $features,
        ]);
    }

    // О нас (отзывы + контакты)
    public function about(): void
    {
        $reviews = $this->db->query("SELECT * FROM reviews")->fetchAll();
        $contactData = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $contactData = $this->handleContactForm();
        }
        // Убираем блок с капчей
        $this->render('about', array_merge([
            'title' => 'О нас',
            'reviews' => $reviews,
        ], $contactData));
    }

    public function contacts(): void
    {
        $contactData = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $contactData = $this->handleContactForm();
        }
        $this->render('contacts', array_merge([
            'title' => 'Контакты',
        ], $contactData));
    }

    // Редирект со старой страницы
    public function features(): void
    {
        header('Location: ' . $this->config['base_url'] . '/tariffs', true, 301);
        exit;
    }

    // Блог
    public function blogList(): void
    {
        $posts = $this->db->query("SELECT id, title, slug, featured_image, published_at FROM blog_posts ORDER BY published_at DESC")->fetchAll();
        $this->render('blog', ['title' => 'Блог', 'posts' => $posts]);
    }

    public function blogPost(string $slug): void
    {
        $stmt = $this->db->prepare("SELECT * FROM blog_posts WHERE slug = ?");
        $stmt->execute([$slug]);
        $post = $stmt->fetch();
        if (!$post) {
            $this->notFound();
            return;
        }
        $this->render('blog_post', [
            'title' => $post['meta_title'] ?: $post['title'],
            'metaTitle' => $post['meta_title'],
            'metaDescription' => $post['meta_description'],
            'post' => $post
        ]);
    }

    // Ресурсы
    public function resources(): void
    {
        $resources = $this->db->query("SELECT * FROM resources")->fetchAll();
        $this->render('resources', ['title' => 'Полезные ресурсы', 'resources' => $resources]);
    }

    public function resourceDetail(string $slug): void
    {
        $stmt = $this->db->prepare("SELECT * FROM resources WHERE file_url = ?");
        $stmt->execute([$slug]);
        $resource = $stmt->fetch();
        if (!$resource) {
            $this->notFound();
            return;
        }
        $this->render('resource_detail', [
            'title' => $resource['meta_title'] ?: $resource['title'],
            'resource' => $resource
        ]);
    }

    // FAQ
    public function faq(): void
    {
        $faqs = $this->db->query("SELECT * FROM faq_items ORDER BY sort_order")->fetchAll();
        $this->render('faq', ['title' => 'FAQ', 'faqs' => $faqs]);
    }

    // Демо, документы, политика, условия, 404
    public function demo(): void { $this->render('demo', ['title' => 'Демо']); }
    public function docs(): void { $this->render('docs', ['title' => 'Документация']); }
    public function privacy(): void { $this->render('privacy', ['title' => 'Политика конфиденциальности']); }
    public function terms(): void { $this->render('terms', ['title' => 'Условия использования']); }
    public function notFound(): void
    {
        http_response_code(404);
        $this->render('404', ['title' => 'Страница не найдена']);
    }

    public function sitemap(): void
    {
        header('Content-Type: application/xml; charset=utf-8');
        echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        $pages = ['', 'tariffs', 'blog', 'faq', 'about', 'contacts', 'demo', 'docs', 'resources', 'privacy', 'terms'];
        foreach ($pages as $p) {
            echo "<url><loc>{$this->config['base_url']}/{$p}</loc><changefreq>monthly</changefreq><priority>0.8</priority></url>";
        }
        $stmt = $this->db->query("SELECT slug FROM blog_posts");
        while ($row = $stmt->fetch()) {
            echo "<url><loc>{$this->config['base_url']}/blog/{$row['slug']}</loc></url>";
        }
        echo '</urlset>';
        exit;
    }

    // API для капчи
    public function apiCaptcha(): void
    {
        header('Content-Type: application/json');
        $_SESSION['captcha_answer'] = (string)random_int(1, 20);
        // сессия автоматически запишется при завершении скрипта
        echo json_encode([
            'question' => 'Сколько будет 3 + ' . $_SESSION['captcha_answer'] . '?'
        ]);
        exit;
    }

    // API для лид-формы
    // Метод API для лид-формы
public function apiLead(): void
{
    header('Content-Type: application/json');
    $result = $this->handleContactForm();
    if (isset($result['success'])) {
        echo json_encode(['status' => 'success', 'message' => $result['success']]);
    } else {
        echo json_encode(['status' => 'error', 'message' => $result['error'] ?? 'Ошибка']);
    }
    exit;
}

// Обработка формы
private function handleContactForm(): array
{
    $name = trim($_POST['name'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $message = trim($_POST['message'] ?? '');
    $consent = isset($_POST['consent']);

    // Honeypot
    if (!empty($_POST['website'])) {
        return ['success' => 'Спасибо!'];
    }

    // Проверка времени заполнения (меньше 3 секунд – подозрительно)
    $timestamp = intval($_POST['timestamp'] ?? 0);
    if (time() - $timestamp < 3) {
        return ['error' => 'Пожалуйста, подождите несколько секунд перед отправкой.'];
    }

    if (!$name || !$email || !$message || !$consent) {
        return ['error' => 'Заполните все поля и дайте согласие на обработку данных.'];
    }

    // Отправка на почту
    $to = $this->config['email_to'];
    $subject = "Заявка с сайта от {$name}";
    $body = "Имя: {$name}\nEmail: {$email}\nСообщение:\n{$message}";
    mail($to, $subject, $body, "From: {$to}\r\nReply-To: {$email}");

    return ['success' => 'Сообщение отправлено!'];
}
}