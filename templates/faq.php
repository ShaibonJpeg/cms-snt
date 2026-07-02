<section class="faq section">
    <div class="container">
        <div class="section__header animate-on-scroll" data-animation="fadeUp">
            <span class="section__tag">Вопросы и ответы</span>
            <h2 class="section__title">Часто задаваемые вопросы</h2>
        </div>
        <div class="faq__list">
            <?php foreach ($faqs as $f): ?>
            <div class="faq-item glass animate-on-scroll" data-animation="fadeUp">
                <button class="faq-item__trigger">
                    <span><?= Security::e($f['question']) ?></span>
                    <span class="faq-item__icon">+</span>
                </button>
                <div class="faq-item__answer">
                    <p><?= Security::e($f['answer']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>