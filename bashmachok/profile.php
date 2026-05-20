<?php
    include "components/core.php";

    if(!isset($_SESSION['user'])){
        header("Location: login.php");
        exit;
    }

    $user_id = (int)$_SESSION['user']['id'];

    if($_POST && isset($_POST['update_profile'])){
        $avatar_name = '';
        if(isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0){
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
            if(in_array($ext, $allowed) && $_FILES['avatar']['size'] < 5000000){
                $avatar_name = 'user_' . $user_id . '_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['avatar']['tmp_name'], 'images/avatars/' . $avatar_name);
            }
        }

        $update_avatar = '';
        if($avatar_name != ''){
            $update_avatar = ", `avatar` = '$avatar_name' ";
        }

        $link->query("UPDATE `users` SET
            `fullname` = '{$_POST['fullname']}',
            `email` = '{$_POST['email']}',
            `phone` = '{$_POST['phone']}',
            `address` = '{$_POST['address']}'
            $update_avatar
            WHERE `id` = $user_id");

        $_SESSION['user']['fullname'] = $_POST['fullname'];

        $success = "Данные профиля успешно обновлены";
    }

    if($_POST && isset($_POST['change_password'])){
        $check = $link->query("SELECT * FROM `users` WHERE `id` = $user_id AND `password` = '{$_POST['old_password']}'");
        if($check->num_rows == 0){
            $password_error = "Текущий пароль введён неверно";
        }elseif(strlen($_POST['new_password']) < 6){
            $password_error = "Новый пароль должен быть не менее 6 символов";
        }elseif($_POST['new_password'] != $_POST['confirm_password']){
            $password_error = "Пароли не совпадают";
        }else{
            $link->query("UPDATE `users` SET `password` = '{$_POST['new_password']}' WHERE `id` = $user_id");
            $password_success = "Пароль успешно изменён";
        }
    }

    $user_query = $link->query("SELECT * FROM `users` WHERE `id` = $user_id");
    $current_user = $user_query->fetch_assoc();


    $orders_count_q = $link->query("SELECT COUNT(*) AS `cnt` FROM `orders` WHERE `user_id` = $user_id");
    $orders_count = $orders_count_q->fetch_assoc()['cnt'];

    $orders_total_q = $link->query("SELECT SUM(`total_price`) AS `total` FROM `orders` WHERE `user_id` = $user_id");
    $orders_total = $orders_total_q->fetch_assoc()['total'];
    if(!$orders_total) $orders_total = 0;

    include "components/header.php";
?>

<div class="container">
    <div class="breadcrumbs">
        <a href="index.php">Главная</a>
        <span>/</span>
        <span>Профиль</span>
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

            <div style="display: flex; justify-content: space-around; margin-top: 16px; padding: 16px 0; border-top: 1px solid var(--color-border); border-bottom: 1px solid var(--color-border);">
                <div style="text-align: center;">
                    <div style="font-size: 22px; font-weight: 800; color: var(--color-accent);"><?= $orders_count ?></div>
                    <div style="font-size: 11px; color: var(--color-text-light); text-transform: uppercase;">Заказов</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 22px; font-weight: 800; color: var(--color-accent);"><?= number_format($orders_total, 0, '.', ' ') ?></div>
                    <div style="font-size: 11px; color: var(--color-text-light); text-transform: uppercase;">Потрачено ₽</div>
                </div>
            </div>

            <div class="profile-nav">
                <a href="profile.php" class="active">Личные данные</a>
                <a href="orders.php">Мои заказы</a>
                <a href="favorites.php">Избранное</a>
                <a href="my_messages.php">Мои обращения</a>
                <?php if($_SESSION['user']['role'] == 2){ ?>
                    <a href="admin.php">Админ-панель</a>
                <?php } ?>
                <a href="logout.php">Выйти</a>
            </div>
        </aside>

    
        <div>
            <h1 style="margin-bottom: 24px;">Личные данные</h1>

            <?php if(isset($success)){ ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php } ?>

        
            <div class="profile-content" style="margin-bottom: 24px;">
                <h3>Основная информация</h3>
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="form-label">Аватар</label>
                        <input type="file" name="avatar" class="form-control" accept="image/*">
                        <small style="color: var(--color-text-light); font-size: 12px;">JPG, PNG, GIF. Максимум 5 МБ.</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label">ФИО</label>
                        <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($current_user['fullname']) ?>" pattern="[А-Яа-яЁё\s]+" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($current_user['email']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Телефон</label>
                            <input type="text" name="phone" id="phone" class="form-control" value="<?= htmlspecialchars($current_user['phone']) ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Адрес доставки</label>
                        <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($current_user['address']) ?>" placeholder="г. Москва, ул. Ленина, д. 1, кв. 1">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Логин</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($current_user['login']) ?>" disabled>
                        <small style="color: var(--color-text-light); font-size: 12px;">Логин нельзя изменить</small>
                    </div>

                    <button type="submit" name="update_profile" value="1" class="btn">Сохранить изменения</button>
                </form>
            </div>

            <div class="profile-content">
                <h3>Изменить пароль</h3>

                <?php if(isset($password_error)){ ?>
                    <div class="form-error"><?= $password_error ?></div>
                <?php } ?>
                <?php if(isset($password_success)){ ?>
                    <div class="form-success"><?= $password_success ?></div>
                <?php } ?>

                <form action="" method="post">
                    <div class="form-group">
                        <label class="form-label">Текущий пароль</label>
                        <input type="password" name="old_password" class="form-control" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Новый пароль</label>
                            <input type="password" name="new_password" class="form-control" minlength="6" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Повторите пароль</label>
                            <input type="password" name="confirm_password" class="form-control" minlength="6" required>
                        </div>
                    </div>

                    <button type="submit" name="change_password" value="1" class="btn">Изменить пароль</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "components/footer.php"; ?>
