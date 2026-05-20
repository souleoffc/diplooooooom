    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="footer-logo">
                        <span class="logo-mark">B</span>
                        <span>БАШМАЧОК</span>
                    </div>
                    <p class="footer-about">
                        Магазин качественной обуви в Омске. Работаем с 2015 года. Только оригинальная продукция от ведущих мировых брендов и собственного производства.
                    </p>
                </div>

                <div>
                    <div class="footer-title">Каталог</div>
                    <ul class="footer-list">
                        <li><a href="catalog.php?category=1">Кроссовки</a></li>
                        <li><a href="catalog.php?category=2">Туфли</a></li>
                        <li><a href="catalog.php?category=3">Ботинки</a></li>
                        <li><a href="catalog.php?category=4">Сандалии</a></li>
                        <li><a href="catalog.php?category=5">Кеды</a></li>
                        <li><a href="catalog.php?sale=1">Распродажа</a></li>
                    </ul>
                </div>

                <div>
                    <div class="footer-title">Покупателям</div>
                    <ul class="footer-list">
                        <li><a href="about.php">О компании</a></li>
                        <li><a href="delivery.php">Доставка и оплата</a></li>
                        <li><a href="contacts.php">Контакты</a></li>
                        <li><a href="favorites.php">Избранное</a></li>
                        <li><a href="cart.php">Корзина</a></li>
                        <?php if(isset($_SESSION['user'])){ ?>
                            <li><a href="profile.php">Личный кабинет</a></li>
                        <?php }else{ ?>
                            <li><a href="login.php">Вход</a></li>
                            <li><a href="register.php">Регистрация</a></li>
                        <?php } ?>
                    </ul>
                </div>

                <div>
                    <div class="footer-title">Контакты</div>
                    <div class="footer-contact">
                        <a href="tel:+79131234567">+7 (913) 123-45-67</a><br>
                        <span>Ежедневно с 10:00 до 21:00</span>
                    </div>
                    <div class="footer-contact">
                        <a href="mailto:info@bashmachok.ru">info@bashmachok.ru</a>
                    </div>
                    <div class="footer-contact">
                        г. Омск,<br>
                        ул. 10 лет Октября, 127<br>
                        (этаж 1)
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <div>© 2015 – <?= date('Y') ?> Башмачок. Все права защищены.</div>
                <div>ИП Башмачок Е. С. | ИНН 550712345678 | ОГРНИП 315554500078910</div>
            </div>
        </div>
    </footer>

    <!-- jQuery с CDN (не нужно скачивать вручную) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.maskedinput/1.4.1/jquery.maskedinput.min.js"></script>
    <script src="scripts/main.js"></script>
</body>
</html>
