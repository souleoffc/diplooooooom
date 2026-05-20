<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <title>Башмачок — магазин обуви в Омске</title>
</head>
<body>
    <div class="top-bar">
        <div class="container top-bar-inner">
            <div class="top-bar-left">
                <span>г. Омск, ул. 10 лет Октября, 127</span>
                <span class="top-bar-divider">|</span>
                <span>Пн–Вс: 10:00 – 21:00</span>
            </div>
            <div class="top-bar-right">
                <a href="tel:+79131234567">+7 (913) 123-45-67</a>
                <span class="top-bar-divider">|</span>
                <a href="about.php">О компании</a>
                <a href="delivery.php">Доставка</a>
                <a href="contacts.php">Контакты</a>
            </div>
        </div>
    </div>

    <header class="site-header">
        <div class="container">
            <!-- ВЕРХНЯЯ СТРОКА: ЛОГО ПО ЦЕНТРУ + ИКОНКИ СПРАВА -->
            <div class="header-top">
                <div class="header-side header-side-left"></div>

                <a href="index.php" class="logo-center">
                    <span class="logo-mark">B</span>
                    <span class="logo-text">БАШМАЧОК</span>
                </a>

                <div class="header-side header-side-right">
                    <!-- Поиск -->
                    <button class="header-icon-btn" id="searchToggle" title="Поиск">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>

                    <!-- Профиль -->
                    <?php if(!isset($_SESSION['user'])){ ?>
                        <a href="login.php" class="header-icon-btn" title="Войти">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </a>
                    <?php }else{ ?>
                        <a href="profile.php" class="header-icon-btn" title="<?= htmlspecialchars($_SESSION['user']['fullname']) ?>">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </a>
                    <?php } ?>

                    <!-- Избранное -->
                    <a href="favorites.php" class="header-icon-btn" title="Избранное">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                        <?php
                            if(isset($_SESSION['user'])){
                                $fav_user_id = (int)$_SESSION['user']['id'];
                                $fav_count_q = $link->query("SELECT COUNT(*) AS `cnt` FROM `favorites` WHERE `user_id` = $fav_user_id");
                                $fav_count = $fav_count_q->fetch_assoc()['cnt'];
                                if($fav_count > 0){
                                    echo '<span class="header-icon-badge">'.$fav_count.'</span>';
                                }
                            }
                        ?>
                    </a>

                    <!-- Корзина -->
                    <a href="cart.php" class="header-icon-btn" title="Корзина">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <path d="M16 10a4 4 0 0 1-8 0"></path>
                        </svg>
                        <?php
                            $cart_count = 0;
                            if(isset($_SESSION['cart'])){
                                foreach($_SESSION['cart'] as $item){
                                    $cart_count += $item['quantity'];
                                }
                            }
                        ?>
                        <?php if($cart_count > 0){ ?>
                            <span class="header-icon-badge"><?= $cart_count ?></span>
                        <?php } ?>
                    </a>
                </div>
            </div>

            <!-- ПОИСКОВАЯ ПАНЕЛЬ (скрыта по умолчанию) -->
            <div class="search-panel" id="searchPanel">
                <form action="catalog.php" method="get" class="search-form">
                    <input type="text" name="search" class="search-input" placeholder="Поиск по каталогу: модель, бренд..." autocomplete="off" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                    <button type="submit" class="search-submit">Найти</button>
                </form>
            </div>

            <!-- НИЖНЯЯ СТРОКА: МЕНЮ -->
            <nav class="main-nav">
                <a href="index.php" <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'class="active"' : '' ?>>Главная</a>
                <a href="catalog.php" <?= basename($_SERVER['PHP_SELF']) == 'catalog.php' && !isset($_GET['sale']) ? 'class="active"' : '' ?>>Каталог</a>
                <a href="catalog.php?category=1">Кроссовки</a>
                <a href="catalog.php?category=2">Туфли</a>
                <a href="catalog.php?category=3">Ботинки</a>
                <a href="catalog.php?category=5">Кеды</a>
                <a href="catalog.php?sale=1" class="nav-accent">Скидки</a>
                <a href="about.php">О нас</a>
                <a href="delivery.php">Доставка</a>
                <a href="contacts.php">Контакты</a>
                <?php if(isset($_SESSION['user']) && $_SESSION['user']['role'] == 2){ ?>
                    <a href="admin.php" class="nav-admin">Админ</a>
                <?php } ?>
            </nav>
        </div>
    </header>

    <main class="main-content">
