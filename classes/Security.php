<?php
// classes/Security.php (CSRF-защита, очистка)
class Security
{
    /**
     * Генерирует CSRF-токен и сохраняет в сессии
     */
    public static function generateCsrfToken(): string
    {
        $config = require __DIR__ . '/../config.php';
        $tokenName = $config['csrf_token_name'];
        if (empty($_SESSION[$tokenName])) {
            $_SESSION[$tokenName] = bin2hex(random_bytes(32));
        }
        return $_SESSION[$tokenName];
    }

    /**
     * Проверяет CSRF-токен из POST-запроса
     */
    public static function validateCsrfToken(string $token): bool
    {
        $config = require __DIR__ . '/../config.php';
        $tokenName = $config['csrf_token_name'];
        if (!isset($_SESSION[$tokenName]) || !hash_equals($_SESSION[$tokenName], $token)) {
            return false;
        }
        // Одноразовый токен для дополнительной защиты (опционально)
        // unset($_SESSION[$tokenName]);
        return true;
    }

    /**
     * Безопасный вывод в HTML
     */
    public static function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Генерация slug из строки
     */
    public static function slugify(string $text): string
    {
        // Транслитерация и замена пробелов
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/[^a-z0-9а-яё\s-]/u', '', $text);
        $text = preg_replace('/[\s-]+/', '-', $text);
        return trim($text, '-');
    }
}