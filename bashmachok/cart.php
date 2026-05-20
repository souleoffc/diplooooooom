<?php
    include "components/core.php";

    // Удаление товара из корзины
    if(isset($_GET['remove'])){
        $remove_key = $_GET['remove'];
        if(isset($_SESSION['cart'][$remove_key])){
            unset($_SESSION['cart'][$remove_key]);
        }
        header("Location: cart.php");
        exit;
    }

    // Очистка корзины
    if(isset($_GET['clear'])){
        unset($_SESSION['cart']);
        unset($_SESSION['promo']);
        header("Location: cart.php");
        exit;
    }

    // Собираем товары из корзины
    $cart_products = [];
    $total = 0;
    if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0){
        foreach($_SESSION['cart'] as $key => $item){
            $pid = (int)$item['product_id'];
            $result = $link->query("SELECT `products`.*, `brands`.`name` AS `brand_name`
                FROM `products`
                LEFT JOIN `brands` ON `products`.`brand_id` = `brands`.`id`
                WHERE `products`.`id` = $pid");
            if($result->num_rows > 0){
                $p = $result->fetch_assoc();
                $p['cart_key'] = $key;
                $p['quantity'] = $item['quantity'];
                $p['size'] = $item['size'];
                $p['subtotal'] = $p['price'] * $item['quantity'];
                $total += $p['subtotal'];
                $cart_products[] = $p;
            }
        }
    }

    $delivery = $total >= 5000 ? 0 : 350;

    // Промокод
    $promo_discount = 0;
    $promo_code_applied = '';
    if(isset($_SESSION['promo'])){
        $promo_discount = (int)$_SESSION['promo']['discount'];
        $promo_code_applied = $_SESSION['promo']['code'];
    }

    $subtotal = $total + $delivery;
    $discount_amount = round($total * $promo_discount / 100);
    $grand_total = $subtotal - $discount_amount;

    include "components/header.php";
?>

<div class="container">
    <div class="breadcrumbs">
        <a href="index.php">Главная</a>
        <span>/</span>
        <span>Корзина</span>
    </div>

    <div class="page-header">
        <h1>Корзина</h1>
        <p><?= count($cart_products) ?> <?= count($cart_products) == 1 ? 'товар' : 'товаров' ?> в корзине</p>
    </div>

    <?php if(count($cart_products) == 0){ ?>
        <div class="empty-state">
            <h3>Ваша корзина пуста</h3>
            <p>Добавьте товары из каталога, чтобы оформить заказ</p>
            <a href="catalog.php" class="btn btn-lg">Перейти в каталог</a>
        </div>
    <?php }else{ ?>
        <div class="cart-layout">
            <div class="cart-items">
                <?php foreach($cart_products as $cp){ ?>
                    <div class="cart-item" data-key="<?= $cp['cart_key'] ?>" data-price="<?= $cp['price'] ?>">
                        <a href="product.php?id=<?= $cp['id'] ?>" class="cart-item-image">
                            <?php if($cp['image'] && file_exists("images/products/" . $cp['image'])){ ?>
                                <img src="images/products/<?= htmlspecialchars($cp['image']) ?>" alt="<?= htmlspecialchars($cp['name']) ?>">
                            <?php }else{ ?>
                                <?= mb_strtoupper(mb_substr($cp['name'], 0, 1)) ?>
                            <?php } ?>
                        </a>
                        <div class="cart-item-info">
                            <div class="product-brand"><?= htmlspecialchars($cp['brand_name']) ?></div>
                            <h4><a href="product.php?id=<?= $cp['id'] ?>"><?= htmlspecialchars($cp['name']) ?></a></h4>
                            <div class="cart-item-meta">Размер: <strong><?= htmlspecialchars($cp['size']) ?></strong></div>
                            <div class="cart-item-meta">Цена за пару: <?= number_format($cp['price'], 0, '.', ' ') ?> ₽</div>
                        </div>
                        <div class="cart-item-qty">
                            <button type="button" class="cart-qty-minus">−</button>
                            <input type="number" class="cart-qty-input" value="<?= $cp['quantity'] ?>" min="1" max="99">
                            <button type="button" class="cart-qty-plus">+</button>
                        </div>
                        <div class="cart-item-actions">
                            <div class="cart-item-price"><?= number_format($cp['subtotal'], 0, '.', ' ') ?> ₽</div>
                            <a href="cart.php?remove=<?= $cp['cart_key'] ?>" class="cart-item-remove">Удалить</a>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <div class="cart-summary">
                <h3>Итого</h3>

                <!-- ПРОМОКОД -->
                <div class="filter-title" style="margin-bottom: 8px;">Промокод</div>

                <div class="js-promo-input-block" style="<?= $promo_discount > 0 ? 'display:none;' : '' ?>">
                    <div class="promo-input-group">
                        <input type="text" id="promoInput" placeholder="Введите код">
                        <button type="button" id="applyPromo">Применить</button>
                    </div>
                </div>

                <div class="js-promo-applied-block promo-applied" style="<?= $promo_discount > 0 ? '' : 'display:none;' ?>">
                    <span class="js-promo-applied-text"><?= htmlspecialchars($promo_code_applied) ?> — скидка <?= $promo_discount ?>%</span>
                    <button class="remove-promo" type="button">×</button>
                </div>

                <input type="hidden" id="promoDiscount" value="<?= $promo_discount ?>">
                <input type="hidden" id="promoCodeApplied" value="<?= htmlspecialchars($promo_code_applied) ?>">

                <hr style="border:none; border-top: 1px solid var(--color-border); margin: 16px 0;">

                <div class="summary-row">
                    <span>Товары (<span class="js-cart-total-qty"><?= array_sum(array_column($cart_products, 'quantity')) ?></span> шт.)</span>
                    <span class="js-cart-subtotal"><?= number_format($total, 0, '.', ' ') ?> ₽</span>
                </div>
                <div class="summary-row">
                    <span>Доставка</span>
                    <span class="js-cart-delivery"><?= $delivery == 0 ? 'Бесплатно' : number_format($delivery, 0, '.', ' ') . ' ₽' ?></span>
                </div>

                <div class="alert alert-info js-free-shipping-info" style="margin-top: 16px; font-size: 13px; <?= $total >= 5000 ? 'display:none;' : '' ?>">
                    До бесплатной доставки осталось <span class="js-free-shipping-amount"><?= number_format(5000 - $total, 0, '.', ' ') ?> ₽</span>
                </div>

                <!-- СКИДКА (процент обновляется через .js-cart-discount-percent) -->
                <div class="summary-row discount-row js-cart-discount-row" style="<?= $promo_discount > 0 ? '' : 'display:none;' ?>">
                    <span>Скидка по промокоду (<span class="js-cart-discount-percent"><?= $promo_discount ?></span>%)</span>
                    <span class="js-cart-discount">− <?= number_format($discount_amount, 0, '.', ' ') ?> ₽</span>
                </div>

                <!-- ПОДЫТОГ ЗАЧЁРКНУТЫЙ (если есть скидка) -->
                <div class="summary-row subtotal-with-discount js-cart-subtotal-strikethrough" style="<?= $promo_discount > 0 ? '' : 'display:none;' ?>">
                    <span>Без скидки</span>
                    <span class="js-cart-subtotal-strikethrough-value"><?= number_format($subtotal, 0, '.', ' ') ?> ₽</span>
                </div>

                <!-- ИТОГ -->
                <div class="summary-row total">
                    <span>К оплате</span>
                    <span class="js-cart-grand-total"><?= number_format($grand_total, 0, '.', ' ') ?> ₽</span>
                </div>

                <?php if(isset($_SESSION['user'])){ ?>
                    <a href="checkout.php" class="btn btn-accent btn-block btn-lg">Оформить заказ</a>
                <?php }else{ ?>
                    <a href="login.php" class="btn btn-accent btn-block btn-lg">Войти и оформить</a>
                <?php } ?>

                <a href="cart.php?clear=1" style="display:block; text-align:center; color: var(--color-danger); font-size: 13px; margin-top: 16px;">Очистить корзину</a>
            </div>
        </div>
    <?php } ?>
</div>

<?php include "components/footer.php"; ?>
