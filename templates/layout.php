
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= Security::e($metaDescription ?? 'СНТ CMS — автоматизация СНТ, ТСН и ДНП') ?>">
    <meta property="og:title" content="<?= Security::e($metaTitle ?? 'СНТ CMS') ?>">
    <meta property="og:description" content="<?= Security::e($metaDescription ?? '') ?>">
    <link rel="canonical" href="<?= $config['base_url'] . ($_SERVER['REQUEST_URI'] ?? '') ?>">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz@14..32&display=swap" rel="stylesheet">
    <title><?= Security::e($metaTitle ?? 'СНТ CMS') ?></title>
    <?php if (!empty($config['analytics']['gtm'])): ?>
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','<?= $config['analytics']['gtm'] ?>');</script>
    <?php endif; ?>
    <?php if (!empty($config['analytics']['ym'])): ?>
    <script>(function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
    m[i].l=1*new Date();for(var j=0;j<document.scripts.length;j++){if(document.scripts[j].src===r)return;}
    k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
    (window,document,"script","https://mc.yandex.ru/metrika/tag.js","ym");
    ym(<?= $config['analytics']['ym'] ?>, "init", {clickmap:true,trackLinks:true,accurateTrackBounce:true});</script>
    <?php endif; ?>
</head>
<body>
    <?php if (!empty($config['analytics']['gtm'])): ?>
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= $config['analytics']['gtm'] ?>" height="0" width="0"></iframe></noscript>
    <?php endif; ?>
    <?php if (!empty($config['analytics']['ym'])): ?>
    <noscript><div><img src="https://mc.yandex.ru/watch/<?= $config['analytics']['ym'] ?>" style="position:absolute;left:-9999px"></div></noscript>
    <?php endif; ?>

    <header class="header">
        <div class="container header__inner">
            <a href="/" class="logo">
                <img src="/assets/img/logo.png" alt="СНТ CMS" class="logo__image" width="48" height="48">
            </a>

            <nav class="nav">
                <a href="/" class="nav__link<?= $_SERVER['REQUEST_URI'] === '/' ? ' active' : '' ?>">Главная</a>
                <a href="/tariffs" class="nav__link<?= strpos($_SERVER['REQUEST_URI'], '/tariffs') !== false ? ' active' : '' ?>">Тарифы</a>
                <a href="/blog" class="nav__link<?= strpos($_SERVER['REQUEST_URI'], '/blog') !== false ? ' active' : '' ?>">Блог</a>
                <a href="/faq" class="nav__link<?= strpos($_SERVER['REQUEST_URI'], '/faq') !== false ? ' active' : '' ?>">FAQ</a>
                <a href="/about" class="nav__link<?= strpos($_SERVER['REQUEST_URI'], '/about') !== false ? ' active' : '' ?>">О нас</a>
            </nav>

            <div class="header__contacts">
                <div class="header__phones">
                    <a href="tel:<?= preg_replace('/[^+0-9]/', '', $config['phone']) ?>" class="header__phone"><?= Security::e($config['phone']) ?></a>
                    <a href="mailto:<?= Security::e($config['email_to']) ?>" class="header__email"><?= Security::e($config['email_to']) ?></a>
                </div>
                <a href="/demo" class="btn btn--accent">Демонстрация</a>
            </div>

            <button class="menu-toggle" aria-label="Меню">
                <span class="menu-toggle__line"></span>
                <span class="menu-toggle__line"></span>
                <span class="menu-toggle__line"></span>
            </button>
        </div>
    </header>

    <div class="mobile-overlay"></div>
    <nav class="mobile-nav">
        <div class="mobile-nav__inner">
            <a href="/" class="mobile-nav__link">Главная</a>
            <a href="/tariffs" class="mobile-nav__link">Тарифы</a>
            <a href="/blog" class="mobile-nav__link">Блог</a>
            <a href="/faq" class="mobile-nav__link">FAQ</a>
            <a href="/about" class="mobile-nav__link">О нас</a>
            <div class="mobile-nav__contacts">
                <a href="tel:<?= preg_replace('/[^+0-9]/', '', $config['phone']) ?>"><?= Security::e($config['phone']) ?></a>
                <a href="mailto:<?= Security::e($config['email_to']) ?>"><?= Security::e($config['email_to']) ?></a>
                <a href="/demo" class="btn btn--accent" style="text-align:center;">Демонстрация</a>
            </div>
        </div>
    </nav>

    <main class="main">
        <?= $content ?>
    </main>

    <footer class="footer">
    <div class="container footer__inner">
        <!-- Бренд / Логотип -->
        <div class="footer__brand">
            <a href="/" class="footer__logo">
                <img src="/assets/img/logo.png" alt="СНТ CMS" class="logo__image" width="48" height="48">
            </a>
            <p class="footer__copy">© 2026 Все права защищены</p>
            <p class="footer__inn">ИНН: 160602222202</p>
        </div>

        <!-- Навигация (4 столбца) -->
        <div class="footer__links">
            <div class="footer__links-col">
                <h4>Продукт</h4>
                <a href="/">Главная</a>
                <a href="/tariffs">Тарифы</a>
                <a href="/demo">Демо</a>
                <a href="/docs">Документация</a>
            </div>
            <div class="footer__links-col">
                <h4>Компания</h4>
                <a href="/about">О нас</a>
                <a href="/blog">Блог</a>
                <a href="/faq">FAQ</a>
                <a href="/contacts">Контакты</a>
            </div>
            <div class="footer__links-col">
                <h4>Правовая информация</h4>
                <a href="/privacy">Политика конфиденциальности</a>
                <a href="/terms">Условия использования</a>
            </div>
            <div class="footer__links-col">
                <h4>Ресурсы</h4>
                <a href="/resources">Скачать материалы</a>
                <a href="/blog">Статьи</a>
            </div>
        </div>

        <!-- Социальные сети -->
        <div class="footer__social">
            <h4>Следите за нами</h4>
            <div class="footer__social-icons">
                <a href="https://t.me/snt_cms" target="_blank" rel="noopener" aria-label="Telegram">
                    <i class="fa-brands fa-telegram"></i>
                </a>
                <a href="https://vk.com/snt_cms" target="_blank" rel="noopener" aria-label="VK">
                    <i class="fa-brands fa-vk"></i>
                </a>
                <a href="https://ok.ru/snt_cms" target="_blank" rel="noopener" aria-label="Одноклассники">
                    <i class="fa-brands fa-odnoklassniki"></i>
                </a>
            </div>
        </div>
    </div>
</footer>
<!-- Модальное окно заявки -->
<div class="modal-overlay" id="leadModal">
    <div class="modal">
        <button class="modal__close" id="modalClose">&times;</button>
        <div class="modal__content">
            <h2 class="modal__title">Оставьте заявку</h2>
            <p class="modal__desc">Мы свяжемся с вами в ближайшее время</p>
            <div id="modalError" class="alert alert-error" style="display:none;"></div>
            <form id="leadForm" class="modal__form">
                <!-- Honeypot: скрытое поле для ботов -->
                <div style="display:none;" aria-hidden="true">
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </div>
                <!-- Метка времени для проверки скорости заполнения -->
                <input type="hidden" name="timestamp" id="form-timestamp" value="">

                <div class="form__group">
                    <label>Ваше имя</label>
                    <input type="text" name="name" class="form__input" required>
                </div>
                <div class="form__group">
                    <label>Email</label>
                    <input type="email" name="email" class="form__input" required>
                </div>
                <div class="form__group">
                    <label>Телефон (необязательно)</label>
                    <input type="tel" name="phone" class="form__input">
                </div>
                <div class="form__group">
                    <label>Сообщение</label>
                    <textarea name="message" class="form__input" rows="3"></textarea>
                </div>
                <div class="form__group">
                    <label style="display:flex; align-items:flex-start; gap:8px; font-weight:400;">
                        <input type="checkbox" name="consent" required>
                        <span>Я согласен на <a href="/privacy" target="_blank" style="color:var(--color-primary);">обработку персональных данных</a></span>
                    </label>
                </div>
                <button type="submit" class="btn btn--primary btn--block">Отправить</button>
            </form>
            <div class="modal__success" style="display:none;">
                <h3>Спасибо!</h3>
                <p>Ваша заявка принята. Мы свяжемся с вами.</p>
            </div>
        </div>
    </div>
</div>

<script>
    // Устанавливаем timestamp при загрузке страницы
    document.addEventListener('DOMContentLoaded', function() {
        var tsInput = document.getElementById('form-timestamp');
        if (tsInput) tsInput.value = Math.floor(Date.now() / 1000);
    });
</script>
    <script src="/assets/js/main.js"></script>
</body>
</html>