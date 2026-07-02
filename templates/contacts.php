<section class="contacts section">
    <div class="container">
        <div class="contacts__inner">
            <div class="contacts__info animate-on-scroll" data-animation="fadeLeft">
                <span class="section__tag">Контакты</span>
                <h2 class="section__title">Свяжитесь с нами</h2>
                <p>Email: <?= Security::e($config['email_to']) ?><br>Тел: +7 (900) 123-45-67</p>
            </div>
            <div class="contacts__form animate-on-scroll" data-animation="fadeRight">
                <?php if (isset($error)): ?><div class="alert alert-error"><?= Security::e($error) ?></div><?php endif; ?>
                <?php if (isset($success)): ?><div class="alert alert-success"><?= Security::e($success) ?></div><?php endif; ?>
                <form class="form" id="contactForm" method="post" action="/contacts">
                    <div class="form__group">
                        <label>Ваше имя</label>
                        <input type="text" name="name" class="form__input" required>
                    </div>
                    <div class="form__group">
                        <label>Email</label>
                        <input type="email" name="email" class="form__input" required>
                    </div>
                    <div class="form__group">
                        <label>Сообщение</label>
                        <textarea name="message" class="form__input" rows="5" required></textarea>
                    </div>
                    <?php if (isset($captcha_question)): ?>
                    <div class="form__group">
                        <label><?= Security::e($captcha_question) ?> (цифра)</label>
                        <input type="text" name="captcha" class="form__input" required>
                    </div>
                    <?php endif; ?>
                    <div class="form__group">
                        <label>
                            <input type="checkbox" name="consent" required> Я согласен на обработку персональных данных
                        </label>
                    </div>
                    <button type="submit" class="btn btn--primary btn--block">Отправить</button>
                </form>
            </div>
        </div>
    </div>
</section>