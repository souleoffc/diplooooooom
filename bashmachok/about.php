<?php
    include "components/core.php";
    include "components/header.php";
?>

<div class="container">
    <div class="breadcrumbs">
        <a href="index.php">Главная</a>
        <span>/</span>
        <span>О компании</span>
    </div>

    <div class="about-hero">
        <div class="container">
            <h1>О компании «Башмачок»</h1>
            <p>Мы знаем толк в обуви с 2010 года. За 15 лет мы прошли путь от небольшого магазина в Москве до федеральной сети с тысячами довольных клиентов.</p>
        </div>
    </div>

   
    <div class="about-stats">
        <div class="stat-card">
            <div class="stat-number">15+</div>
            <div class="stat-label">Лет на рынке</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">50 000+</div>
            <div class="stat-label">Довольных клиентов</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">200+</div>
            <div class="stat-label">Моделей в каталоге</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">7</div>
            <div class="stat-label">Магазинов в России</div>
        </div>
    </div>

   
    <div class="about-content">
        <h2>Наша история</h2>
        <p>Магазин «Башмачок» был основан в 2010 году в Москве. Мы начинали как небольшой семейный бизнес — наша первая точка занимала всего 30 квадратных метров и предлагала покупателям обувь нескольких европейских производителей.</p>
        <p>За годы работы мы выросли в крупную обувную сеть, но сохранили главный принцип — относиться к каждому покупателю как к близкому человеку. Мы внимательно отбираем поставщиков, тестируем каждую новую модель и не работаем с брендами, в качестве которых сомневаемся.</p>
        <p>Сегодня в каталоге «Башмачка» представлены лучшие мировые бренды: Nike, Adidas, Puma, New Balance, Converse, Vans — а также наша собственная марка обуви ручной работы. Мы гордимся тем, что предлагаем покупателям только качественные и проверенные товары.</p>

        <h2 style="margin-top: 32px;">Наша миссия</h2>
        <p>Помочь каждому человеку найти именно ту обувь, в которой он будет чувствовать себя уверенно и комфортно. Мы убеждены: правильная обувь меняет жизнь — даёт уверенность, поддерживает здоровье и подчёркивает индивидуальность.</p>
    </div>

   
    <h2 style="margin-top: 60px; margin-bottom: 32px; text-align: center;">Наши ценности</h2>
    <div class="values-grid">
        <div class="value-card">
            <div class="feature-num">01</div>
            <h3>Качество</h3>
            <p>Мы работаем только с проверенными брендами и тщательно отбираем каждую модель. Все товары имеют сертификаты качества.</p>
        </div>
        <div class="value-card">
            <div class="feature-num">02</div>
            <h3>Честность</h3>
            <p>Мы не используем скрытых платежей и всегда предоставляем достоверную информацию о товарах. Цена на сайте — это цена в чеке.</p>
        </div>
        <div class="value-card">
            <div class="feature-num">03</div>
            <h3>Забота о клиенте</h3>
            <p>Каждый покупатель важен для нас. Наша служба поддержки готова помочь с выбором, ответить на вопросы и решить любую проблему.</p>
        </div>
        <div class="value-card">
            <div class="feature-num">04</div>
            <h3>Скорость</h3>
            <p>Мы дорожим временем покупателей. Быстрая доставка, простой возврат и удобный сайт — то, чем мы гордимся.</p>
        </div>
    </div>

    <div style="text-align: center; margin-top: 80px; padding: 60px 24px; background: var(--color-card); border-radius: var(--radius-md); border: 1px solid var(--color-border);">
        <h2>Готовы найти идеальную пару?</h2>
        <p style="color: var(--color-text-light); margin-bottom: 24px; font-size: 16px;">Загляните в каталог — там более 200 моделей обуви для всех случаев жизни</p>
        <a href="catalog.php" class="btn btn-lg btn-accent">Перейти в каталог</a>
    </div>
</div>

<?php include "components/footer.php"; ?>
