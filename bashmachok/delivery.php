<?php
    include "components/core.php";
    include "components/header.php";
?>

<div class="container">
    <div class="breadcrumbs">
        <a href="index.php">Главная</a>
        <span>/</span>
        <span>Доставка и оплата</span>
    </div>

    <div class="page-header">
        <h1>Доставка и оплата</h1>
        <p>Удобные способы получения заказа и оплаты — выбирайте подходящий</p>
    </div>

    <h2 style="margin-bottom: 32px;">Способы доставки</h2>
    <div class="delivery-grid">
        <div class="delivery-card">
            <div class="feature-num">01</div>
            <h3>Курьерская доставка по Москве</h3>
            <p>Доставка по Москве и ближайшему Подмосковью на следующий день после оформления заказа. Курьер свяжется с вами для согласования времени.</p>
            <div class="price-info">350 ₽ — бесплатно от 5 000 ₽</div>
        </div>

        <div class="delivery-card">
            <div class="feature-num">02</div>
            <h3>Доставка по России</h3>
            <p>Доставка транспортной компанией СДЭК или Boxberry в любой город России. Срок доставки от 2 до 7 рабочих дней в зависимости от региона.</p>
            <div class="price-info">от 450 ₽ — бесплатно от 7 000 ₽</div>
        </div>

        <div class="delivery-card">
            <div class="feature-num">03</div>
            <h3>Самовывоз из магазина</h3>
            <p>Бесплатно заберите ваш заказ из любого из наших магазинов в Москве, Санкт-Петербурге, Екатеринбурге или Новосибирске.</p>
            <div class="price-info">Бесплатно</div>
        </div>

        <div class="delivery-card">
            <div class="feature-num">04</div>
            <h3>Почта России</h3>
            <p>Доставка по всей России в любое почтовое отделение. Срок доставки от 3 до 14 дней. Оплата только онлайн.</p>
            <div class="price-info">от 300 ₽</div>
        </div>
    </div>

  
    <h2 style="margin-top: 60px; margin-bottom: 32px;">Способы оплаты</h2>
    <div class="delivery-grid">
        <div class="delivery-card">
            <div class="feature-num">A</div>
            <h3>Банковская карта</h3>
            <p>Visa, MasterCard, МИР. Безопасная онлайн-оплата через защищённый шлюз. Деньги списываются после подтверждения заказа.</p>
        </div>

        <div class="delivery-card">
            <div class="feature-num">B</div>
            <h3>Электронные кошельки</h3>
            <p>ЮMoney, QIWI, WebMoney. Быстрая и удобная оплата с любого устройства за пару минут.</p>
        </div>

        <div class="delivery-card">
            <div class="feature-num">C</div>
            <h3>Наличными при получении</h3>
            <p>Оплата наличными курьеру при доставке по Москве. Сумма заказа не должна превышать 30 000 ₽.</p>
        </div>

        <div class="delivery-card">
            <div class="feature-num">D</div>
            <h3>Рассрочка и кредит</h3>
            <p>Партнёрские программы рассрочки от 3 до 12 месяцев без переплаты. Решение по заявке за 2 минуты.</p>
        </div>
    </div>

   
    <div class="about-content" style="margin-top: 60px;">
        <h2>Возврат и обмен</h2>
        <p>Если вам не подошёл размер, цвет или модель — мы вернём деньги или поменяем товар. Вы можете вернуть товар в течение <strong>14 дней</strong> после получения.</p>

        <h3 style="margin-top: 24px; font-size: 18px;">Условия возврата</h3>
        <p>Товар должен быть в неношеном виде, в оригинальной упаковке, с биркой и кассовым чеком. Изделие не должно иметь следов носки.</p>

        <h3 style="margin-top: 24px; font-size: 18px;">Как вернуть товар</h3>
        <p>1. Свяжитесь с нами по телефону +7 (900) 123-45-67 или напишите на info@bashmachok.ru<br>
        2. Заполните заявление на возврат (вышлем на ваш email)<br>
        3. Отправьте товар обратно удобным для вас способом<br>
        4. Получите деньги на карту в течение 5–10 рабочих дней</p>

        <p style="margin-top: 24px; color: var(--color-text-light); font-size: 14px;">Подробные условия возврата регулируются Законом РФ «О защите прав потребителей».</p>
    </div>

    
    <div style="text-align: center; margin-top: 80px; padding: 60px 24px; background: var(--color-card); border-radius: var(--radius-md); border: 1px solid var(--color-border);">
        <h2>Остались вопросы?</h2>
        <p style="color: var(--color-text-light); margin-bottom: 24px; font-size: 16px;">Свяжитесь с нашей службой поддержки — поможем разобраться</p>
        <a href="contacts.php" class="btn btn-lg btn-accent">Написать нам</a>
    </div>
</div>

<?php include "components/footer.php"; ?>
