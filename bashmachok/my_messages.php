<?php
    include "components/core.php";

    if(!isset($_SESSION['user'])){
        header("Location: login.php");
        exit;
    }

    $user_id = (int)$_SESSION['user']['id'];

    $user_query = $link->query("SELECT * FROM `users` WHERE `id` = $user_id");
    $current_user = $user_query->fetch_assoc();
    $user_email = $link->real_escape_string($current_user['email']);

    $messages = $link->query("SELECT * FROM `messages`
        WHERE `email` = '$user_email'
        ORDER BY `created_at` DESC");

    include "components/header.php";
?>

<div class="container">
    <div class="breadcrumbs">
        <a href="index.php">Главная</a>
        <span>/</span>
        <span>Мои обращения</span>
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
                <a href="orders.php">Мои заказы</a>
                <a href="favorites.php">Избранное</a>
                <a href="my_messages.php" class="active">Мои обращения</a>
                <?php if($_SESSION['user']['role'] == 2){ ?>
                    <a href="admin.php">Админ-панель</a>
                <?php } ?>
                <a href="logout.php">Выйти</a>
            </div>
        </aside>

   
        <div>
            <h1 style="margin-bottom: 8px;">Мои обращения</h1>
            <p style="color: var(--color-text-light); margin-bottom: 24px;">Все ваши сообщения через форму обратной связи и ответы магазина</p>

            <?php if($messages->num_rows == 0){ ?>
                <div class="empty-state">
                    <h3>У вас пока нет обращений</h3>
                    <p>Если у вас есть вопросы — напишите нам через форму обратной связи, и мы ответим в ближайшее время</p>
                    <a href="contacts.php" class="btn btn-lg">Написать в магазин</a>
                </div>
            <?php }else{ ?>
                <?php while($msg = $messages->fetch_assoc()){
                    $has_reply = !empty($msg['admin_reply']);
                ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <div class="order-number">
                                    <?= htmlspecialchars($msg['subject']) ?>
                                    <?php if($has_reply){ ?>
                                        <span class="product-badge" style="margin-left: 8px; background: var(--color-success);">Есть ответ</span>
                                    <?php }else{ ?>
                                        <span class="product-badge" style="margin-left: 8px; background: var(--color-warning);">Ожидает ответа</span>
                                    <?php } ?>
                                </div>
                                <div class="order-date">Отправлено <?= date('d.m.Y в H:i', strtotime($msg['created_at'])) ?></div>
                            </div>
                        </div>
                        <div class="order-body" style="padding: 0;">
                         
                            <div class="message-bubble from-user">
                                <div class="message-bubble-header">
                                    <span class="message-bubble-author">Вы</span>
                                    <span class="message-bubble-time"><?= date('d.m.Y в H:i', strtotime($msg['created_at'])) ?></span>
                                </div>
                                <div class="message-bubble-body">
                                    <?= nl2br(htmlspecialchars($msg['message'])) ?>
                                </div>
                            </div>

                        
                            <?php if($has_reply){ ?>
                                <div class="message-bubble from-admin">
                                    <div class="message-bubble-header">
                                        <span class="message-bubble-author">Магазин «Башмачок»</span>
                                        <span class="message-bubble-time"><?= date('d.m.Y в H:i', strtotime($msg['replied_at'])) ?></span>
                                    </div>
                                    <div class="message-bubble-body">
                                        <?= nl2br(htmlspecialchars($msg['admin_reply'])) ?>
                                    </div>
                                </div>
                            <?php }else{ ?>
                                <div class="message-bubble" style="background: var(--color-bg); text-align: center; color: var(--color-text-light); font-size: 14px;">
                                    Ответ магазина появится здесь. Обычно мы отвечаем в течение рабочего дня.
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>

                <div style="margin-top: 24px; text-align: center;">
                    <a href="contacts.php" class="btn">Написать новое обращение</a>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<?php include "components/footer.php"; ?>
