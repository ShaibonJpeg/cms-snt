<?php
return [
    'site_name' => 'СНТ CMS — Управление товариществом',
    'base_url'  => 'https://cms-snt.ru',
    'demo_url'  => 'https://demo.cms-snt.ru',
    'email_to'  => 'info@cms-snt.ru',
    'phone' => '+7 (900) 123-45-67',
    'analytics' => [
        'gtm' => 'GTM-XXXXXXX',
        'ym'  => '109982927',
    ],
    'db' => [
        'host' => 'localhost',
        'dbname' => 'cms_snt_ru',
        'user' => 'cms_snt_ru',
        'password' => '0n9{>xyVYtI_,dDU',
        'charset' => 'utf8mb4',
    ],
    'admin' => [
        'username' => 'admin',
        // пароль: password
        'password_hash' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
    ],
    'csrf_token_name' => 'csrf_token',
];