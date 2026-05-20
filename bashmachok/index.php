<?php
    include "components/core.php";

    // Получаем избранное текущего пользователя
    $user_favorites = [];
    if(isset($_SESSION['user'])){
        $uid = (int)$_SESSION['user']['id'];
        $fav_q = $link->query("SELECT `product_id` FROM `favorites` WHERE `user_id` = $uid");
        while($f = $fav_q->fetch_assoc()){
            $user_favorites[] = (int)$f['product_id'];
        }
    }

    // Получаем слайды для слайдера
    $slides = $link->query("SELECT * FROM `slides` WHERE `is_active` = 1 ORDER BY `sort_order` ASC");

    // Получаем категории
    $categories = $link->query("SELECT * FROM `categories` ORDER BY `id` ASC");

    // Получаем рекомендуемые товары
    $featured = $link->query("SELECT `products`.*, `brands`.`name` AS `brand_name`
        FROM `products`
        LEFT JOIN `brands` ON `products`.`brand_id` = `brands`.`id`
        WHERE `products`.`is_featured` = 1
        ORDER BY `products`.`id` DESC
        LIMIT 8");

    // Получаем товары со скидкой
    $sale_products = $link->query("SELECT `products`.*, `brands`.`name` AS `brand_name`
        FROM `products`
        LEFT JOIN `brands` ON `products`.`brand_id` = `brands`.`id`
        WHERE `products`.`is_sale` = 1
        ORDER BY `products`.`id` DESC
        LIMIT 4");

    // Получаем активные промокоды
    $promos = $link->query("SELECT * FROM `promo_codes` WHERE `is_active` = 1 ORDER BY `discount_percent` DESC");

    include "components/header.php";
?>

<div class="container">
    <!-- СЛАЙДЕР -->
    <div class="slider" id="slider">
        <div class="slider-track" id="sliderTrack">
            <?php
                $slide_index = 0;
                while($slide = $slides->fetch_assoc()){
            ?>
                <div class="slide" style="background: <?= $slide['bg_gradient'] ?>;">
                    <div class="slide-content">
                        <span class="slide-tag">Новинки сезона</span>
                        <h2><?= htmlspecialchars($slide['title']) ?></h2>
                        <p><?= htmlspecialchars($slide['subtitle']) ?></p>
                        <a href="<?= htmlspecialchars($slide['button_link']) ?>" class="btn btn-accent btn-lg"><?= htmlspecialchars($slide['button_text']) ?></a>
                    </div>
                </div>
            <?php
                    $slide_index++;
                }
            ?>
        </div>
        <div class="slider-dots" id="sliderDots">
            <?php for($i = 0; $i < $slide_index; $i++){ ?>
                <button class="slider-dot <?= $i == 0 ? 'active' : '' ?>" data-slide="<?= $i ?>"></button>
            <?php } ?>
        </div>
        <div class="slider-controls">
            <button class="slider-btn" id="sliderPrev">‹</button>
            <button class="slider-btn" id="sliderNext">›</button>
        </div>
    </div>

    <!-- ПРОМОКОДЫ -->
    <div class="promo-block">
        <div class="promo-block-info">
            <h2>Промокоды на скидку</h2>
            <p>Используйте при оформлении заказа в корзине — нажмите на код, чтобы скопировать</p>
        </div>
        <div class="promo-codes-list">
            <?php while($promo = $promos->fetch_assoc()){ ?>
                <div class="promo-code-tag" data-code="<?= htmlspecialchars($promo['code']) ?>" title="Нажмите чтобы скопировать">
                    <span><?= htmlspecialchars($promo['code']) ?></span>
                    <span class="promo-code-tag-discount">−<?= $promo['discount_percent'] ?>% <?= htmlspecialchars($promo['description']) ?></span>
                </div>
            <?php } ?>
        </div>
    </div>

    <!-- ПРЕИМУЩЕСТВА -->
    <div class="features-strip">
        <div class="feature-item">
            <div class="feature-num">01</div>
            <div>
                <h4>Доставка по Омску</h4>
                <p>Курьером на следующий день или самовывоз</p>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-num">02</div>
            <div>
                <h4>Возврат 14 дней</h4>
                <p>Простой возврат без вопросов</p>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-num">03</div>
            <div>
                <h4>Только оригиналы</h4>
                <p>Гарантия подлинности на все товары</p>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-num">04</div>
            <div>
                <h4>Оплата как удобно</h4>
                <p>Карта, наличные, кошельки, рассрочка</p>
            </div>
        </div>
    </div>

    <!-- КАТЕГОРИИ -->
    <section class="categories-section">
        <div class="section-title">
            <h2>Категории обуви</h2>
            <a href="catalog.php" class="section-title-link">Смотреть всё →</a>
        </div>
        <div class="categories-grid">
            <?php while($cat = $categories->fetch_assoc()){ ?>
                <a href="catalog.php?category=<?= $cat['id'] ?>" class="category-card">
                    <h3><?= htmlspecialchars($cat['name']) ?></h3>
                    <p><?= htmlspecialchars($cat['description']) ?></p>
                </a>
            <?php } ?>
        </div>
    </section>

    <!-- ХИТЫ ПРОДАЖ -->
    <section class="featured-section">
        <div class="section-title">
            <h2>Хиты продаж</h2>
            <a href="catalog.php" class="section-title-link">Весь каталог →</a>
        </div>
        <div class="products-grid">
            <?php
                $delay = 0;
                while($product = $featured->fetch_assoc()){
                    $is_fav = in_array($product['id'], $user_favorites);
            ?>
                <div class="product-card" style="animation-delay: <?= $delay * 0.08 ?>s;">
                    <a href="product.php?id=<?= $product['id'] ?>" class="product-image">
                        <div class="product-badges">
                            <?php if($product['is_sale']){ ?>
                                <span class="product-badge sale">Скидка</span>
                            <?php } ?>
                            <?php if($product['is_featured']){ ?>
                                <span class="product-badge new">Хит</span>
                            <?php } ?>
                        </div>
                        <?php if($product['image'] && file_exists("images/products/" . $product['image'])){ ?>
                            <img src="images/products/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                        <?php }else{ ?>
                            <div class="product-image-placeholder"><?= mb_strtoupper(mb_substr($product['name'], 0, 1)) ?></div>
                        <?php } ?>
                    </a>
                    <button class="favorite-btn <?= $is_fav ? 'active' : '' ?>" data-id="<?= $product['id'] ?>" title="В избранное">
                        <svg viewBox="0 0 24 24" fill="<?= $is_fav ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                    </button>
                    <div class="product-info">
                        <div class="product-brand"><?= htmlspecialchars($product['brand_name']) ?></div>
                        <a href="product.php?id=<?= $product['id'] ?>" class="product-name"><?= htmlspecialchars($product['name']) ?></a>
                        <div class="product-price-block">
                            <span class="product-price"><?= number_format($product['price'], 0, '.', ' ') ?> ₽</span>
                            <?php if($product['old_price']){ ?>
                                <span class="product-price-old"><?= number_format($product['old_price'], 0, '.', ' ') ?> ₽</span>
                            <?php } ?>
                        </div>
                        <div class="product-card-actions">
                            <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-block">Подробнее</a>
                        </div>
                    </div>
                </div>
            <?php
                    $delay++;
                }
            ?>
        </div>
    </section>

    <!-- РАСПРОДАЖА -->
    <?php if($sale_products->num_rows > 0){ ?>
    <section class="featured-section" style="margin-top: 60px;">
        <div class="section-title">
            <h2>Распродажа</h2>
            <a href="catalog.php?sale=1" class="section-title-link">Все скидки →</a>
        </div>
        <div class="products-grid">
            <?php
                $delay = 0;
                while($product = $sale_products->fetch_assoc()){
                    $is_fav = in_array($product['id'], $user_favorites);
            ?>
                <div class="product-card" style="animation-delay: <?= $delay * 0.08 ?>s;">
                    <a href="product.php?id=<?= $product['id'] ?>" class="product-image">
                        <div class="product-badges">
                            <span class="product-badge sale">-<?= round((1 - $product['price'] / $product['old_price']) * 100) ?>%</span>
                        </div>
                        <?php if($product['image'] && file_exists("images/products/" . $product['image'])){ ?>
                            <img src="images/products/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                        <?php }else{ ?>
                            <div class="product-image-placeholder"><?= mb_strtoupper(mb_substr($product['name'], 0, 1)) ?></div>
                        <?php } ?>
                    </a>
                    <button class="favorite-btn <?= $is_fav ? 'active' : '' ?>" data-id="<?= $product['id'] ?>" title="В избранное">
                        <svg viewBox="0 0 24 24" fill="<?= $is_fav ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                    </button>
                    <div class="product-info">
                        <div class="product-brand"><?= htmlspecialchars($product['brand_name']) ?></div>
                        <a href="product.php?id=<?= $product['id'] ?>" class="product-name"><?= htmlspecialchars($product['name']) ?></a>
                        <div class="product-price-block">
                            <span class="product-price"><?= number_format($product['price'], 0, '.', ' ') ?> ₽</span>
                            <span class="product-price-old"><?= number_format($product['old_price'], 0, '.', ' ') ?> ₽</span>
                        </div>
                        <div class="product-card-actions">
                            <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-block">Подробнее</a>
                        </div>
                    </div>
                </div>
            <?php
                    $delay++;
                }
            ?>
        </div>
    </section>
    <?php } ?>
</div>

<?php include "components/footer.php"; ?>
