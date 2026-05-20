<?php
    include "components/core.php";

    if(!isset($_SESSION['user'])){
        header("Location: login.php");
        exit;
    }elseif($_SESSION['user']['role'] != 2){
        header("Location: index.php");
        exit;
    }


    if(isset($_POST['status_id']) && isset($_POST['order_id'])){
        $new_status = (int)$_POST['status_id'];
        $order_id = (int)$_POST['order_id'];
        $link->query("UPDATE `orders` SET `status_id` = '$new_status' WHERE `id` = '$order_id'");
        header("Location: admin.php");
        exit;
    }

    $stats_orders = $link->query("SELECT COUNT(*) AS `cnt` FROM `orders`")->fetch_assoc()['cnt'];
    $stats_new = $link->query("SELECT COUNT(*) AS `cnt` FROM `orders` WHERE `status_id` = 1")->fetch_assoc()['cnt'];
    $stats_users = $link->query("SELECT COUNT(*) AS `cnt` FROM `users` WHERE `role_id` = 1")->fetch_assoc()['cnt'];
    $stats_products = $link->query("SELECT COUNT(*) AS `cnt` FROM `products`")->fetch_assoc()['cnt'];
    $stats_revenue = $link->query("SELECT SUM(`total_price`) AS `total` FROM `orders` WHERE `status_id` != 5")->fetch_assoc()['total'];
    if(!$stats_revenue) $stats_revenue = 0;
    $stats_messages = $link->query("SELECT COUNT(*) AS `cnt` FROM `messages` WHERE `is_read` = 0")->fetch_assoc()['cnt'];

    $filter = " ";
    if(isset($_GET['status']) && $_GET['status'] != ''){
        $st = (int)$_GET['status'];
        $filter = " WHERE `orders`.`status_id` = $st ";
    }

    $orders = $link->query("SELECT `orders`.*, `users`.`fullname`, `users`.`email`, `users`.`phone` AS `user_phone`, `statuses`.`status` AS `status_name`
        FROM `orders`
        LEFT JOIN `users` ON `orders`.`user_id` = `users`.`id`
        LEFT JOIN `statuses` ON `orders`.`status_id` = `statuses`.`id`
        $filter
        ORDER BY `orders`.`created_at` DESC");

    include "components/header.php";
?>

<div class="container">
    <div class="page-header">
        <h1>Панель администратора</h1>
        <p>Управление магазином: заказы, товары, пользователи</p>
    </div>


    <div class="admin-tabs">
        <a href="admin.php" class="admin-tab active">Заказы</a>
        <a href="admin_products.php" class="admin-tab">Товары</a>
        <a href="admin_users.php" class="admin-tab">Пользователи</a>
        <a href="admin_messages.php" class="admin-tab">Сообщения <?= $stats_messages > 0 ? '('.$stats_messages.')' : '' ?></a>
    </div>

    <div class="admin-stats">
        <div class="admin-stat">
            <div class="admin-stat-label">Всего заказов</div>
            <div class="admin-stat-value"><?= $stats_orders ?></div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Новых заказов</div>
            <div class="admin-stat-value" style="color: var(--color-info);"><?= $stats_new ?></div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Покупателей</div>
            <div class="admin-stat-value"><?= $stats_users ?></div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Товаров</div>
            <div class="admin-stat-value"><?= $stats_products ?></div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Выручка</div>
            <div class="admin-stat-value" style="color: var(--color-success);"><?= number_format($stats_revenue, 0, '.', ' ') ?> ₽</div>
        </div>
    </div>


    <div class="admin-filters">
        <a href="admin.php" class="admin-filter-chip <?= !isset($_GET['status']) ? 'active' : '' ?>">Все</a>
        <a href="admin.php?status=1" class="admin-filter-chip <?= isset($_GET['status']) && $_GET['status'] == '1' ? 'active' : '' ?>">Новые</a>
        <a href="admin.php?status=2" class="admin-filter-chip <?= isset($_GET['status']) && $_GET['status'] == '2' ? 'active' : '' ?>">Подтверждённые</a>
        <a href="admin.php?status=3" class="admin-filter-chip <?= isset($_GET['status']) && $_GET['status'] == '3' ? 'active' : '' ?>">Отправленные</a>
        <a href="admin.php?status=4" class="admin-filter-chip <?= isset($_GET['status']) && $_GET['status'] == '4' ? 'active' : '' ?>">Доставленные</a>
        <a href="admin.php?status=5" class="admin-filter-chip <?= isset($_GET['status']) && $_GET['status'] == '5' ? 'active' : '' ?>">Отменённые</a>
    </div>

    <?php if($orders->num_rows == 0){ ?>
        <div class="empty-state">
            <h3>Заказов не найдено</h3>
            <p>По выбранному фильтру заказов нет</p>
        </div>
    <?php }else{ ?>
        <?php while($order = $orders->fetch_assoc()){
            $items = $link->query("SELECT `order_items`.*, `products`.`name`, `brands`.`name` AS `brand_name`
                FROM `order_items`
                LEFT JOIN `products` ON `order_items`.`product_id` = `products`.`id`
                LEFT JOIN `brands` ON `products`.`brand_id` = `brands`.`id`
                WHERE `order_items`.`order_id` = {$order['id']}");
        ?>
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <div class="order-number">Заказ № BSH-<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></div>
                        <div class="order-date"><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?> · <?= htmlspecialchars($order['fullname']) ?></div>
                    </div>
                    <span class="order-status status-<?= $order['status_id'] ?>"><?= htmlspecialchars($order['status_name']) ?></span>
                </div>
                <div class="order-body">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 16px;">
                        <div>
                            <div style="font-size: 12px; text-transform: uppercase; color: var(--color-text-light); margin-bottom: 4px;">Покупатель</div>
                            <div style="font-weight: 600;"><?= htmlspecialchars($order['fullname']) ?></div>
                            <div style="font-size: 13px; color: var(--color-text-light);"><?= htmlspecialchars($order['email']) ?></div>
                            <div style="font-size: 13px; color: var(--color-text-light);"><?= htmlspecialchars($order['phone']) ?></div>
                        </div>
                        <div>
                            <div style="font-size: 12px; text-transform: uppercase; color: var(--color-text-light); margin-bottom: 4px;">Доставка</div>
                            <div style="font-weight: 600; font-size: 14px;"><?= htmlspecialchars($order['delivery_address']) ?></div>
                            <div style="font-size: 13px; color: var(--color-text-light);">Оплата: <?= htmlspecialchars($order['payment_card']) ?></div>
                        </div>
                    </div>

                    <div style="background: var(--color-bg); padding: 16px; border-radius: var(--radius-sm); margin-bottom: 16px;">
                        <?php while($item = $items->fetch_assoc()){ ?>
                            <div class="order-item-row">
                                <span><?= htmlspecialchars($item['brand_name']) ?> — <?= htmlspecialchars($item['name']) ?> (р. <?= htmlspecialchars($item['size']) ?>) × <?= $item['quantity'] ?></span>
                                <span><?= number_format($item['price'] * $item['quantity'], 0, '.', ' ') ?> ₽</span>
                            </div>
                        <?php } ?>
                    </div>

                    <?php if($order['comment']){ ?>
                        <div style="background: var(--color-accent-light); padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: 16px; font-size: 14px;">
                            <strong>Комментарий:</strong> <?= htmlspecialchars($order['comment']) ?>
                        </div>
                    <?php } ?>

                    <div class="order-total" style="margin-bottom: 16px;">
                        <span>Итого</span>
                        <span><?= number_format($order['total_price'], 0, '.', ' ') ?> ₽</span>
                    </div>

                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        <?php if($order['status_id'] == 1){ ?>
                            <form action="" method="post" style="display: inline;">
                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                <input type="hidden" name="status_id" value="2">
                                <button type="submit" class="btn btn-sm btn-success">Подтвердить</button>
                            </form>
                            <form action="" method="post" style="display: inline;">
                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                <input type="hidden" name="status_id" value="5">
                                <button type="submit" class="btn btn-sm btn-danger">Отменить</button>
                            </form>
                        <?php }elseif($order['status_id'] == 2){ ?>
                            <form action="" method="post" style="display: inline;">
                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                <input type="hidden" name="status_id" value="3">
                                <button type="submit" class="btn btn-sm btn-accent">Отправить</button>
                            </form>
                        <?php }elseif($order['status_id'] == 3){ ?>
                            <form action="" method="post" style="display: inline;">
                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                <input type="hidden" name="status_id" value="4">
                                <button type="submit" class="btn btn-sm btn-success">Доставлен</button>
                            </form>
                        <?php } ?>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php } ?>
</div>

<?php include "components/footer.php"; ?>
