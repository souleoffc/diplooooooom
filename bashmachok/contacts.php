<?php
    include "components/core.php";

    if($_POST && isset($_POST['send_message'])){
        $name = $link->real_escape_string($_POST['name']);
        $email = $link->real_escape_string($_POST['email']);
        $phone = $link->real_escape_string($_POST['phone']);
        $subject = $link->real_escape_string($_POST['subject']);
        $message = $link->real_escape_string($_POST['message']);

        $link->query("INSERT INTO `messages` (`name`, `email`, `phone`, `subject`, `message`)
            VALUES ('$name', '$email', '$phone', '$subject', '$message')");

        $success = "Спасибо! Ваше сообщение отправлено. Мы свяжемся с вами в ближайшее время.";
    }

    include "components/header.php";
?>

<div class="container">
    <div class="breadcrumbs">
        <a href="index.php">Главная</a>
        <span>/</span>
        <span>Контакты</span>
    </div>

    <div class="page-header">
        <h1>Свяжитесь с нами</h1>
        <p>Мы всегда рады ответить на ваши вопросы</p>
    </div>

    <div class="contacts-grid">
      
        <div class="contacts-info">
            <h3 style="margin-bottom: 24px;">Наш магазин в Омске</h3>

            <div class="contact-block">
                <div class="contact-label">Адрес</div>
                <div class="contact-value">г. Омск, ул. 10 лет Октября, 127 (этаж 1)</div>
            </div>

            <div class="contact-block">
                <div class="contact-label">Телефон</div>
                <div class="contact-value"><a href="tel:+79131234567">+7 (913) 123-45-67</a></div>
            </div>

            <div class="contact-block">
                <div class="contact-label">Электронная почта</div>
                <div class="contact-value"><a href="mailto:info@bashmachok.ru">info@bashmachok.ru</a></div>
            </div>

            <div class="contact-block">
                <div class="contact-label">Режим работы</div>
                <div class="contact-value" style="font-size: 16px;">
                    Пн – Вс: с 10:00 до 21:00<br>
                    <span style="font-size: 13px; color: var(--color-text-light); font-weight: 400;">Без выходных и обеденного перерыва</span>
                </div>
            </div>

            <div class="contact-block">
                <div class="contact-label">Самовывоз</div>
                <div class="contact-value" style="font-size: 15px; font-weight: 500;">
                    Готовый заказ можно забрать самовывозом из нашего магазина.
                    <br><span style="font-size: 13px; color: var(--color-text-light); font-weight: 400;">Без оплаты доставки. Время сборки заказа — до 2 часов.</span>
                </div>
            </div>

            <div class="contact-block">
                <div class="contact-label">Реквизиты</div>
                <div class="contact-value" style="font-size: 14px; font-weight: 500;">
                    ИП Башмачок Евгений Сергеевич<br>
                    <span style="font-size: 13px; color: var(--color-text-light); font-weight: 400;">
                        ИНН: 550712345678<br>
                        ОГРНИП: 315554500078910<br>
                        р/с: 40802810800000123456<br>
                        Банк: ПАО "Сбербанк", г. Омск
                    </span>
                </div>
            </div>
        </div>

      
        <div>
            <div class="form-card" style="max-width: 100%;">
                <h3 style="margin-bottom: 24px;">Напишите нам</h3>

                <?php if(isset($success)){ ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php } ?>

                <form action="" method="post">
                    <div class="form-group">
                        <label class="form-label">Ваше имя</label>
                        <input type="text" name="name" class="form-control" required value="<?= isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']['fullname']) : '' ?>">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Телефон</label>
                            <input type="text" name="phone" id="phone" class="form-control">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Тема</label>
                        <select name="subject" class="form-control">
                            <option value="Вопрос по заказу">Вопрос по заказу</option>
                            <option value="Возврат товара">Возврат товара</option>
                            <option value="Подбор обуви">Подбор обуви</option>
                            <option value="Сотрудничество">Сотрудничество</option>
                            <option value="Другое">Другое</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Сообщение</label>
                        <textarea name="message" class="form-control" required placeholder="Опишите ваш вопрос..."></textarea>
                    </div>

                    <button type="submit" name="send_message" value="1" class="btn btn-block btn-lg">Отправить сообщение</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "components/footer.php"; ?>
