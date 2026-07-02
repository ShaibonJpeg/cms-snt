<?php
declare(strict_types=1);
ini_set('display_errors', 0);
error_reporting(E_ALL);
session_start();

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Security.php';
require_once __DIR__ . '/controllers/PageController.php';
require_once __DIR__ . '/controllers/AdminController.php';

$config = require __DIR__ . '/config.php';

$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$requestUri = strtok($requestUri, '?');
$requestUri = '/' . trim($requestUri, '/');
if ($requestUri === '') $requestUri = '/';

// API маршруты
if ($requestUri === '/api/captcha') {
    (new PageController($config))->apiCaptcha();
    exit;
}
if ($requestUri === '/api/lead') {
    (new PageController($config))->apiLead();
    exit;
}

// Админка
$adminBase = '/admin';
if (strpos($requestUri, $adminBase) === 0) {
    $adminPath = substr($requestUri, strlen($adminBase));
    $adminPath = '/' . trim($adminPath, '/');
    if ($adminPath === '/') $adminPath = '/login';

    $admin = new AdminController($config);
    $parts = explode('/', trim($adminPath, '/'));
    $resource = $parts[0] ?? 'login';
    $action = $parts[1] ?? 'list';
    $id = $parts[2] ?? null;

    switch ($resource) {
        case 'login': $admin->login(); break;
        case 'logout': $admin->logout(); break;
        case 'dashboard': $admin->dashboard(); break;
        case 'blog':
            if ($action === 'create') $admin->blogEdit();
            elseif ($action === 'edit' && $id) $admin->blogEdit((int)$id);
            elseif ($action === 'delete' && $id) $admin->blogDelete((int)$id);
            else $admin->blogList();
            break;
        case 'tariffs':
            if ($action === 'create') $admin->tariffEdit();
            elseif ($action === 'edit' && $id) $admin->tariffEdit((int)$id);
            elseif ($action === 'delete' && $id) $admin->tariffDelete((int)$id);
            else $admin->tariffList();
            break;
        case 'reviews':
            if ($action === 'create') $admin->reviewEdit();
            elseif ($action === 'edit' && $id) $admin->reviewEdit((int)$id);
            elseif ($action === 'delete' && $id) $admin->reviewDelete((int)$id);
            else $admin->reviewList();
            break;
        case 'faq':
            if ($action === 'create') $admin->faqEdit();
            elseif ($action === 'edit' && $id) $admin->faqEdit((int)$id);
            elseif ($action === 'delete' && $id) $admin->faqDelete((int)$id);
            else $admin->faqList();
            break;
        case 'resources':
            if ($action === 'create') $admin->resourceEdit();
            elseif ($action === 'edit' && $id) $admin->resourceEdit((int)$id);
            elseif ($action === 'delete' && $id) $admin->resourceDelete((int)$id);
            else $admin->resourceList();
            break;
        case 'upload-image':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') $admin->uploadImage();
            else $admin->notFound();
            break;
        default: $admin->notFound();
    }
    exit;
}

// Публичные маршруты
$publicRoutes = [
    '/' => ['PageController', 'home'],
    '/tariffs' => ['PageController', 'tariffs'],
    '/blog' => ['PageController', 'blogList'],
    '/faq' => ['PageController', 'faq'],
    '/about' => ['PageController', 'about'],
    '/contacts' => ['PageController', 'contacts'],
    '/demo' => ['PageController', 'demo'],
    '/docs' => ['PageController', 'docs'],
    '/resources' => ['PageController', 'resources'],
    '/privacy' => ['PageController', 'privacy'],
    '/terms' => ['PageController', 'terms'],
    '/sitemap.xml' => ['PageController', 'sitemap'],
];

if (preg_match('#^/blog/([a-z0-9\-]+)$#', $requestUri, $m)) {
    (new PageController($config))->blogPost($m[1]);
} elseif (preg_match('#^/resources/([a-z0-9\-]+)$#', $requestUri, $m)) {
    (new PageController($config))->resourceDetail($m[1]);
} elseif (isset($publicRoutes[$requestUri])) {
    [$class, $method] = $publicRoutes[$requestUri];
    (new $class($config))->$method();
} else {
    (new PageController($config))->notFound();
}