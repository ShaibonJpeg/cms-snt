<?php
// Функция для генерации URL
function url(string $path = '/'): string {
    global $config;
    return $config['base_url'] . $path;
}