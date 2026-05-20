<?php
    include "components/core.php";

    if(!isset($_SESSION['user'])){
        header("Location: login.php");
        exit;
    }

    $user_id = (int)$_SESSION['user']['id'];

    $user_query = $link->query("SELECT * FROM `users` WHERE `id` = $user_id");
    $current_user = $user_query->fetch_assoc();

  
    $orders = $link->query("SELECT `orders`.*, `statuses`.`status` AS `status_name`
        FROM `orders`
        LEFT JOIN `statuses` ON `orders`.`status_id` = `statuses`.`id`
        WHERE `orders`.`user_id` = $user_id
        ORDER BY `orders`.`created_at` DESC");

   
    $payment_labels = [
        'card' => 'Банковская карта',
        'cash' => 'Наличные при получении',
        'ewallet' => 'Электронный кошелёк',
        'installment' => 'Рассрочка'
    ];

    $delivery_labels = [
        'delivery' => 'Курьерская доставка',
        'pickup' => 'Самовывоз'
    ];

    include "components/header.php";
?>

<div class="container">
    <div class="breadcrumbs">
        <a href="index.php">Главная</a>
        <span>/</span>
        <span>Мои заказы</span>
    </div>

    <div class="profile-layout">
        <aside class="profile-sidebar">
            <div class="profile-avatar">
                <?php if($current_user['avatar'] && $current_user['avatar'] != 'default.png' && file_exists("images/avatars/" . $current_user['avatar'])){ ?>
                    <img src="images/avatars/<?= htmlspecialchars($current_user['avatar']) ?>" alt="Аватар">
                <?php }else{ ?>
                    <?= mb_strtoupper(mb_substr($current_user['fullname'], 0, 1)) ?>
                <?php } ?>
            </div>
            <div class="profile-name"><?= htmlspecialchars($current_user['fullname']) ?></div>
            <div class="profile-role"><?= $current_user['role_id'] == 2 ? 'Администратор' : 'Покупатель' ?></div>

            <div class="profile-nav">
                <a href="profile.php">Личные данные</a>
                <a href="orders.php" class="active">Мои заказы</a>
                <a href="favorites.php">Избранное</a>
                <a href="my_messages.php">Мои обращения</a>
                <?php if($_SESSION['user']['role'] == 2){ ?>
                    <a href="admin.php">Админ-панель</a>
                <?php } ?>
                <a href="logout.php">Выйти</a>
            </div>
        </aside>


        <div>
            <h1 style="margin-bottom: 24px;">Мои заказы</h1>

            <?php if(isset($_GET['success'])){ ?>
                <div class="alert alert-success">Заказ успешно оформлен! Ожидайте подтверждения.</div>
            <?php } ?>

            <?php if($orders->num_rows == 0){ ?>
                <div class="empty-state">
                    <h3>У вас пока нет заказов</h3>
                    <p>Сделайте первый заказ — выбирайте обувь из нашего каталога</p>
                    <a href="catalog.php" class="btn btn-lg">В каталог</a>
                </div>
            <?php }else{ ?>
                <?php while($order = $orders->fetch_assoc()){
                    $items = $link->query("SELECT `order_items`.*, `products`.`name`, `products`.`brand_id`, `brands`.`name` AS `brand_name`
                        FROM `order_items`
                        LEFT JOIN `products` ON `order_items`.`product_id` = `products`.`id`
                        LEFT JOIN `brands` ON `products`.`brand_id` = `brands`.`id`
                        WHERE `order_items`.`order_id` = {$order['id']}");
                ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <div class="order-number">Заказ № BSH-<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></div>
                                <div class="order-date">от <?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></div>
                            </div>
                            <span class="order-status status-<?= $order['status_id'] ?>"><?= htmlspecialchars($order['status_name']) ?></span>
                        </div>
                        <div class="order-body">
                            <?php while($item = $items->fetch_assoc()){ ?>
                                <div class="order-item-row">
                                    <span><?= htmlspecialchars($item['brand_name']) ?> — <?= htmlspecialchars($item['name']) ?> (р. <?= htmlspecialchars($item['size']) ?>) × <?= $item['quantity'] ?></span>
                                    <span><?= number_format($item['price'] * $item['quantity'], 0, '.', ' ') ?> ₽</span>
                                </div>
                            <?php } ?>

                            <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--color-border); font-size: 13px; color: var(--color-text-light);">
                                <div><strong>Способ получения:</strong> <?= isset($delivery_labels[$order['delivery_method']]) ? $delivery_labels[$order['delivery_method']] : $order['delivery_method'] ?></div>
                                <div><strong>Адрес:</strong> <?= htmlspecialchars($order['delivery_address']) ?></div>
                                <div><strong>Телефон:</strong> <?= htmlspecialchars($order['phone']) ?></div>
                                <div><strong>Способ оплаты:</strong> <?= isset($payment_labels[$order['payment_method']]) ? $payment_labels[$order['payment_method']] : $order['payment_method'] ?>
                                    <?php if($order['payment_method'] == 'card' && $order['payment_card']){ ?>
                                        (<?= htmlspecialchars($order['payment_card']) ?>)
                                    <?php } ?>
                                </div>
                                <?php if($order['promo_code']){ ?>
                                    <div><strong>Промокод:</strong> <?= htmlspecialchars($order['promo_code']) ?> (скидка <?= number_format($order['discount_amount'], 0, '.', ' ') ?> ₽)</div>
                                <?php } ?>
                                <?php if($order['comment']){ ?>
                                    <div><strong>Комментарий:</strong> <?= htmlspecialchars($order['comment']) ?></div>
                                <?php } ?>
                            </div>

                            <div class="order-total">
                                <span>Итого</span>
                                <span><?= number_format($order['total_price'], 0, '.', ' ') ?> ₽</span>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
    </div>
</div>

<?php include "components/footer.php"; ?>
