<?php
    include "components/core.php";

    if(!isset($_SESSION['user'])){
        header("Location: login.php");
        exit;
    }elseif($_SESSION['user']['role'] != 2){
        header("Location: index.php");
        exit;
    }

    if(isset($_GET['delete'])){
        $del_id = (int)$_GET['delete'];
        if($del_id != $_SESSION['user']['id']){
            $link->query("DELETE FROM `users` WHERE `id` = $del_id");
        }
        header("Location: admin_users.php");
        exit;
    }

    if(isset($_GET['toggle_role'])){
        $u_id = (int)$_GET['toggle_role'];
        if($u_id != $_SESSION['user']['id']){
            $user_q = $link->query("SELECT `role_id` FROM `users` WHERE `id` = $u_id");
            if($user_q->num_rows > 0){
                $u = $user_q->fetch_assoc();
                $new_role = $u['role_id'] == 1 ? 2 : 1;
                $link->query("UPDATE `users` SET `role_id` = '$new_role' WHERE `id` = $u_id");
            }
        }
        header("Location: admin_users.php");
        exit;
    }

    $users = $link->query("SELECT `users`.*, `roles`.`role` AS `role_name`,
        (SELECT COUNT(*) FROM `orders` WHERE `orders`.`user_id` = `users`.`id`) AS `orders_count`,
        (SELECT SUM(`total_price`) FROM `orders` WHERE `orders`.`user_id` = `users`.`id` AND `orders`.`status_id` != 5) AS `orders_total`
        FROM `users`
        LEFT JOIN `roles` ON `users`.`role_id` = `roles`.`id`
        ORDER BY `users`.`id` DESC");

    include "components/header.php";
?>

<div class="container">
    <div class="page-header">
        <h1>Управление пользователями</h1>
        <p>Все зарегистрированные пользователи магазина</p>
    </div>

    <div class="admin-tabs">
        <a href="admin.php" class="admin-tab">Заказы</a>
        <a href="admin_products.php" class="admin-tab">Товары</a>
        <a href="admin_users.php" class="admin-tab active">Пользователи</a>
        <a href="admin_messages.php" class="admin-tab">Сообщения</a>
    </div>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ФИО</th>
                    <th>Логин</th>
                    <th>Email</th>
                    <th>Телефон</th>
                    <th>Заказов</th>
                    <th>Сумма</th>
                    <th>Роль</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php while($u = $users->fetch_assoc()){ ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><strong><?= htmlspecialchars($u['fullname']) ?></strong></td>
                        <td><?= htmlspecialchars($u['login']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= htmlspecialchars($u['phone']) ?></td>
                        <td><?= $u['orders_count'] ?></td>
                        <td><?= $u['orders_total'] ? number_format($u['orders_total'], 0, '.', ' ') . ' ₽' : '—' ?></td>
                        <td>
                            <?php if($u['role_id'] == 2){ ?>
                                <span class="product-badge new">Админ</span>
                            <?php }else{ ?>
                                <span style="color: var(--color-text-light); font-size: 13px;">Покупатель</span>
                            <?php } ?>
                        </td>
                        <td>
                            <?php if($u['id'] != $_SESSION['user']['id']){ ?>
                                <div class="admin-table-actions">
                                    <a href="admin_users.php?toggle_role=<?= $u['id'] ?>" class="btn btn-sm" onclick="return confirm('Изменить роль пользователя?');"><?= $u['role_id'] == 1 ? 'Назначить админом' : 'Снять права' ?></a>
                                    <a href="admin_users.php?delete=<?= $u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Удалить пользователя? Все его заказы тоже будут удалены.');">Удалить</a>
                                </div>
                            <?php }else{ ?>
                                <span style="color: var(--color-text-light); font-size: 13px;">Это вы</span>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "components/footer.php"; ?>
