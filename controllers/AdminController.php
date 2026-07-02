<?php
// controllers/AdminController.php
class AdminController
{
    private array $config;
    private PDO $db;

    public function __construct(array $config)
    {
        $this->config = $config;
        $this->db = Database::getInstance();
    }

    private function isAuth(): bool
    {
        return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
    }

    private function requireAuth(): void
    {
        if (!$this->isAuth()) {
            header('Location: ' . $this->config['base_url'] . '/admin/login');
            exit;
        }
    }

    private function renderAdmin(string $view, array $data = []): void
    {
        extract($data);
        $viewPath = __DIR__ . "/../admin/views/{$view}.php";
        if (!file_exists($viewPath)) {
            echo "Admin view not found: {$view}";
            exit;
        }
        ob_start();
        include $viewPath;
        $content = ob_get_clean();
        include __DIR__ . '/../admin/views/layout.php';
    }

    // CSRF-токен для форм
    private function csrfField(): string
    {
        $token = Security::generateCsrfToken();
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }

    // Проверка CSRF
    private function checkCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!Security::validateCsrfToken($token)) {
            die('CSRF token validation failed');
        }
    }

    // Аутентификация
    public function login(): void
    {
        if ($this->isAuth()) {
            header('Location: /admin/dashboard');
            exit;
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            if ($username === $this->config['admin']['username'] && 
                password_verify($password, $this->config['admin']['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_logged_in'] = true;
                header('Location: /admin/dashboard');
                exit;
            } else {
                $error = 'Неверный логин или пароль';
            }
        }
        $this->renderGuest('login', ['error' => $error]);
    }

    private function renderGuest(string $view, array $data = []): void
    {
        extract($data);
        $viewPath = __DIR__ . "/../admin/views/{$view}.php";
        if (!file_exists($viewPath)) {
            echo "Admin view not found: {$view}";
            exit;
        }
        ob_start();
        include $viewPath;
        $content = ob_get_clean();
        include __DIR__ . '/../admin/views/layout_guest.php';
    }

    public function logout(): void
    {
        unset($_SESSION['admin_logged_in']);
        session_destroy();
        header('Location: /admin/login');
        exit;
    }

    public function dashboard(): void
    {
        $this->requireAuth();
        $this->renderAdmin('dashboard');
    }

    // --- БЛОГ ---
    public function blogList(): void
    {
        $this->requireAuth();
        $posts = $this->db->query("SELECT * FROM blog_posts ORDER BY published_at DESC")->fetchAll();
        $this->renderAdmin('blog/list', ['posts' => $posts]);
    }

    public function blogEdit(?int $id = null): void
    {
        $this->requireAuth();
        $post = null;
        if ($id) {
            $stmt = $this->db->prepare("SELECT * FROM blog_posts WHERE id = ?");
            $stmt->execute([$id]);
            $post = $stmt->fetch();
            if (!$post) {
                $this->notFound();
                return;
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrf();
            $title = trim($_POST['title'] ?? '');
            $slug = trim($_POST['slug'] ?? '');
            if (empty($slug)) $slug = Security::slugify($title);
            $content = $_POST['content'] ?? ''; // HTML от Summernote
            $metaTitle = trim($_POST['meta_title'] ?? '');
            $metaDesc = trim($_POST['meta_description'] ?? '');
            $videoUrl = trim($_POST['video_url'] ?? '');

            // Обработка featured image
            $featuredImage = $post['featured_image'] ?? '';
            if (!empty($_FILES['featured_image']['tmp_name'])) {
                $featuredImage = $this->uploadFile('featured_image', 'image', '/uploads/blog/');
            }

            // Прикреплённый файл
            $attachedFile = $post['attached_file'] ?? '';
            if (!empty($_FILES['attached_file']['tmp_name'])) {
                $attachedFile = $this->uploadFile('attached_file', 'document', '/uploads/blog/');
            }

            if ($id) {
                $stmt = $this->db->prepare("UPDATE blog_posts SET title=?, slug=?, content=?, featured_image=?, attached_file=?, video_url=?, meta_title=?, meta_description=? WHERE id=?");
                $stmt->execute([$title, $slug, $content, $featuredImage, $attachedFile, $videoUrl, $metaTitle, $metaDesc, $id]);
            } else {
                $stmt = $this->db->prepare("INSERT INTO blog_posts (title, slug, content, featured_image, attached_file, video_url, meta_title, meta_description) VALUES (?,?,?,?,?,?,?,?)");
                $stmt->execute([$title, $slug, $content, $featuredImage, $attachedFile, $videoUrl, $metaTitle, $metaDesc]);
            }
            header('Location: /admin/blog');
            exit;
        }
        $this->renderAdmin('blog/edit', ['post' => $post, 'csrfToken' => Security::generateCsrfToken()]);
    }

    public function blogDelete(int $id): void
    {
        $this->requireAuth();
        $this->db->prepare("DELETE FROM blog_posts WHERE id=?")->execute([$id]);
        header('Location: /admin/blog');
        exit;
    }

    // --- ТАРИФЫ ---
    public function tariffList(): void
    {
        $this->requireAuth();
        $tariffs = $this->db->query("SELECT * FROM tariffs")->fetchAll();
        $this->renderAdmin('tariffs/list', ['tariffs' => $tariffs]);
    }

    public function tariffEdit(?int $id = null): void
    {
        $this->requireAuth();
        $tariff = null;
        if ($id) {
            $stmt = $this->db->prepare("SELECT * FROM tariffs WHERE id=?");
            $stmt->execute([$id]);
            $tariff = $stmt->fetch();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrf();
            $name = trim($_POST['name'] ?? '');
            $price = trim($_POST['price'] ?? '');
            $period = trim($_POST['period'] ?? '');
            $modulesStr = $_POST['modules'] ?? '';
            $modules = array_filter(array_map('trim', explode(',', $modulesStr)));
            $isPopular = isset($_POST['is_popular']) ? 1 : 0;
            $metaTitle = trim($_POST['meta_title'] ?? '');
            $metaDesc = trim($_POST['meta_description'] ?? '');

            if ($id) {
                $stmt = $this->db->prepare("UPDATE tariffs SET name=?, price=?, period=?, modules=?, is_popular=?, meta_title=?, meta_description=? WHERE id=?");
                $stmt->execute([$name, $price, $period, json_encode($modules, JSON_UNESCAPED_UNICODE), $isPopular, $metaTitle, $metaDesc, $id]);
            } else {
                $stmt = $this->db->prepare("INSERT INTO tariffs (name, price, period, modules, is_popular, meta_title, meta_description) VALUES (?,?,?,?,?,?,?)");
                $stmt->execute([$name, $price, $period, json_encode($modules, JSON_UNESCAPED_UNICODE), $isPopular, $metaTitle, $metaDesc]);
            }
            header('Location: /admin/tariffs');
            exit;
        }
        $this->renderAdmin('tariffs/edit', ['tariff' => $tariff, 'csrfToken' => Security::generateCsrfToken()]);
    }

    public function tariffDelete(int $id): void
    {
        $this->requireAuth();
        $this->db->prepare("DELETE FROM tariffs WHERE id=?")->execute([$id]);
        header('Location: /admin/tariffs');
        exit;
    }

    // --- ОТЗЫВЫ ---
    public function reviewList(): void
    {
        $this->requireAuth();
        $reviews = $this->db->query("SELECT * FROM reviews")->fetchAll();
        $this->renderAdmin('reviews/list', ['reviews' => $reviews]);
    }

    public function reviewEdit(?int $id = null): void
    {
        $this->requireAuth();
        $review = null;
        if ($id) {
            $stmt = $this->db->prepare("SELECT * FROM reviews WHERE id=?");
            $stmt->execute([$id]);
            $review = $stmt->fetch();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrf();
            $author = trim($_POST['author_name'] ?? '');
            $role = trim($_POST['author_role'] ?? '');
            $text = trim($_POST['text'] ?? '');
            $stars = (int)($_POST['stars'] ?? 5);
            $avatarLetter = mb_strtoupper(mb_substr($author, 0, 1));
            $metaTitle = trim($_POST['meta_title'] ?? '');
            $metaDesc = trim($_POST['meta_description'] ?? '');

            if ($id) {
                $stmt = $this->db->prepare("UPDATE reviews SET author_name=?, author_role=?, text=?, stars=?, avatar_letter=?, meta_title=?, meta_description=? WHERE id=?");
                $stmt->execute([$author, $role, $text, $stars, $avatarLetter, $metaTitle, $metaDesc, $id]);
            } else {
                $stmt = $this->db->prepare("INSERT INTO reviews (author_name, author_role, text, stars, avatar_letter, meta_title, meta_description) VALUES (?,?,?,?,?,?,?)");
                $stmt->execute([$author, $role, $text, $stars, $avatarLetter, $metaTitle, $metaDesc]);
            }
            header('Location: /admin/reviews');
            exit;
        }
        $this->renderAdmin('reviews/edit', ['review' => $review, 'csrfToken' => Security::generateCsrfToken()]);
    }

    public function reviewDelete(int $id): void
    {
        $this->requireAuth();
        $this->db->prepare("DELETE FROM reviews WHERE id=?")->execute([$id]);
        header('Location: /admin/reviews');
        exit;
    }

    // --- FAQ ---
    public function faqList(): void
    {
        $this->requireAuth();
        $faqs = $this->db->query("SELECT * FROM faq_items ORDER BY sort_order")->fetchAll();
        $this->renderAdmin('faq/list', ['faqs' => $faqs]);
    }

    public function faqEdit(?int $id = null): void
    {
        $this->requireAuth();
        $faq = null;
        if ($id) {
            $stmt = $this->db->prepare("SELECT * FROM faq_items WHERE id=?");
            $stmt->execute([$id]);
            $faq = $stmt->fetch();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrf();
            $question = trim($_POST['question'] ?? '');
            $answer = $_POST['answer'] ?? '';
            $sortOrder = (int)($_POST['sort_order'] ?? 0);
            $metaTitle = trim($_POST['meta_title'] ?? '');
            $metaDesc = trim($_POST['meta_description'] ?? '');

            if ($id) {
                $stmt = $this->db->prepare("UPDATE faq_items SET question=?, answer=?, sort_order=?, meta_title=?, meta_description=? WHERE id=?");
                $stmt->execute([$question, $answer, $sortOrder, $metaTitle, $metaDesc, $id]);
            } else {
                $stmt = $this->db->prepare("INSERT INTO faq_items (question, answer, sort_order, meta_title, meta_description) VALUES (?,?,?,?,?)");
                $stmt->execute([$question, $answer, $sortOrder, $metaTitle, $metaDesc]);
            }
            header('Location: /admin/faq');
            exit;
        }
        $this->renderAdmin('faq/edit', ['faq' => $faq, 'csrfToken' => Security::generateCsrfToken()]);
    }

    public function faqDelete(int $id): void
    {
        $this->requireAuth();
        $this->db->prepare("DELETE FROM faq_items WHERE id=?")->execute([$id]);
        header('Location: /admin/faq');
        exit;
    }

    // --- РЕСУРСЫ ---
    public function resourceList(): void
    {
        $this->requireAuth();
        $resources = $this->db->query("SELECT * FROM resources")->fetchAll();
        $this->renderAdmin('resources/list', ['resources' => $resources]);
    }

    public function resourceEdit(?int $id = null): void
    {
        $this->requireAuth();
        $resource = null;
        if ($id) {
            $stmt = $this->db->prepare("SELECT * FROM resources WHERE id=?");
            $stmt->execute([$id]);
            $resource = $stmt->fetch();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrf();
            $title = trim($_POST['title'] ?? '');
            $description = $_POST['description'] ?? '';
            $icon = trim($_POST['icon'] ?? '📄');
            $fileUrl = $resource['file_url'] ?? '';
            if (!empty($_FILES['resource_file']['tmp_name'])) {
                $fileUrl = $this->uploadFile('resource_file', 'document', '/uploads/resources/');
            }
            $metaTitle = trim($_POST['meta_title'] ?? '');
            $metaDesc = trim($_POST['meta_description'] ?? '');

            if ($id) {
                $stmt = $this->db->prepare("UPDATE resources SET title=?, description=?, file_url=?, icon=?, meta_title=?, meta_description=? WHERE id=?");
                $stmt->execute([$title, $description, $fileUrl, $icon, $metaTitle, $metaDesc, $id]);
            } else {
                $stmt = $this->db->prepare("INSERT INTO resources (title, description, file_url, icon, meta_title, meta_description) VALUES (?,?,?,?,?,?)");
                $stmt->execute([$title, $description, $fileUrl, $icon, $metaTitle, $metaDesc]);
            }
            header('Location: /admin/resources');
            exit;
        }
        $this->renderAdmin('resources/edit', ['resource' => $resource, 'csrfToken' => Security::generateCsrfToken()]);
    }

    public function resourceDelete(int $id): void
    {
        $this->requireAuth();
        $this->db->prepare("DELETE FROM resources WHERE id=?")->execute([$id]);
        header('Location: /admin/resources');
        exit;
    }

    // Загрузка изображений в Summernote
    public function uploadImage(): void
    {
        $this->requireAuth();
        if (empty($_FILES['image'])) {
            http_response_code(400);
            echo 'No image uploaded';
            exit;
        }
        $url = $this->uploadFile('image', 'image', '/uploads/blog/');
        echo $url;
        exit;
    }

    // Универсальная безопасная загрузка файлов
    private function uploadFile(string $inputName, string $type, string $subDir): ?string
    {
        $file = $_FILES[$inputName] ?? null;
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) return null;

        $allowed = [
            'image' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
            'document' => ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt', 'zip']
        ];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed[$type] ?? [])) return null;

        // Проверка MIME-типа
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        $validMimes = [
            'image' => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
            'document' => ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'text/plain', 'application/zip']
        ];
        if (!in_array($mime, $validMimes[$type] ?? [])) return null;

        $uploadDir = __DIR__ . '/../public' . $subDir;
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $filename = uniqid() . '.' . $ext;
        $path = $uploadDir . $filename;
        if (!move_uploaded_file($file['tmp_name'], $path)) return null;

        return $this->config['base_url'] . $subDir . $filename;
    }

    public function notFound(): void
    {
        http_response_code(404);
        echo 'Admin page not found';
    }
}