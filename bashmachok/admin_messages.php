<?php
    include "components/core.php";

    if(!isset($_SESSION['user'])){
        header("Location: login.php");
        exit;
    }elseif($_SESSION['user']['role'] != 2){
        header("Location: index.php");
        exit;
    }

   
    if(isset($_GET['read'])){
        $r_id = (int)$_GET['read'];
        $link->query("UPDATE `messages` SET `is_read` = 1 WHERE `id` = $r_id");
        header("Location: admin_messages.php");
        exit;
    }

    
    if(isset($_GET['delete'])){
        $d_id = (int)$_GET['delete'];
        $link->query("DELETE FROM `messages` WHERE `id` = $d_id");
        header("Location: admin_messages.php");
        exit;
    }

    
    if(isset($_GET['read_all'])){
        $link->query("UPDATE `messages` SET `is_read` = 1");
        header("Location: admin_messages.php");
        exit;
    }

    $messages = $link->query("SELECT * FROM `messages` ORDER BY `is_read` ASC, `created_at` DESC");

    include "components/header.php";
?>

<div class="container">
    <div class="page-header">
        <h1>Сообщения с сайта</h1>
        <p>Обращения покупателей через форму обратной связи</p>
    </div>

    <div class="admin-tabs">
        <a href="admin.php" class="admin-tab">Заказы</a>
        <a href="admin_products.php" class="admin-tab">Товары</a>
        <a href="admin_users.php" class="admin-tab">Пользователи</a>
        <a href="admin_messages.php" class="admin-tab active">Сообщения</a>
    </div>

    <?php if($messages->num_rows > 0){ ?>
        <div style="margin-bottom: 20px;">
            <a href="admin_messages.php?read_all=1" class="btn btn-sm btn-outline-dark">Отметить все как прочитанные</a>
        </div>
    <?php } ?>

    <?php if($messages->num_rows == 0){ ?>
        <div class="empty-state">
            <h3>Сообщений нет</h3>
            <p>Пока никто не написал через форму обратной связи</p>
        </div>
    <?php }else{ ?>
        <?php while($msg = $messages->fetch_assoc()){
          
            $has_reply = !empty($msg['admin_reply']);
        ?>
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <div class="order-number">
                            <?= htmlspecialchars($msg['name']) ?>
                            <?php if($msg['is_read'] == 0){ ?>
                                <span class="product-badge new" style="margin-left: 8px;">Новое</span>
                            <?php } ?>
                            <?php if($has_reply){ ?>
                                <span class="product-badge" style="margin-left: 8px; background: var(--color-success);">Отвечено</span>
                            <?php } ?>
                        </div>
                        <div class="order-date"><?= date('d.m.Y H:i', strtotime($msg['created_at'])) ?></div>
                    </div>
                    <div style="font-size: 14px; color: var(--color-text-light); font-weight: 600;">
                        <?= htmlspecialchars($msg['subject']) ?>
                    </div>
                </div>
                <div class="order-body">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 16px;">
                        <div>
                            <div style="font-size: 12px; text-transform: uppercase; color: var(--color-text-light); margin-bottom: 4px;">Email</div>
                            <div style="color: var(--color-accent);"><?= htmlspecialchars($msg['email']) ?></div>
                        </div>
                        <?php if($msg['phone']){ ?>
                        <div>
                            <div style="font-size: 12px; text-transform: uppercase; color: var(--color-text-light); margin-bottom: 4px;">Телефон</div>
                            <div style="color: var(--color-accent);"><?= htmlspecialchars($msg['phone']) ?></div>
                        </div>
                        <?php } ?>
                    </div>

                    <div style="background: var(--color-bg); padding: 16px; border-radius: var(--radius-sm); margin-bottom: 16px; line-height: 1.6;">
                        <?= nl2br(htmlspecialchars($msg['message'])) ?>
                    </div>

                    <?php if($has_reply){ ?>
                        <div style="background: var(--color-accent-light); padding: 16px; border-radius: var(--radius-sm); margin-bottom: 16px; line-height: 1.6; border-left: 3px solid var(--color-accent);">
                            <div style="font-size: 12px; font-weight: 700; color: var(--color-accent); margin-bottom: 8px; text-transform: uppercase;">Ваш ответ от <?= date('d.m.Y H:i', strtotime($msg['replied_at'])) ?></div>
                            <?= nl2br(htmlspecialchars($msg['admin_reply'])) ?>
                        </div>
                    <?php } ?>

                    <div style="display: flex; gap: 8px;">
                        <?php if($msg['is_read'] == 0){ ?>
                            <a href="admin_messages.php?read=<?= $msg['id'] ?>" class="btn btn-sm btn-success">Прочитано</a>
                        <?php } ?>
                        <a href="admin_message_reply.php?id=<?= $msg['id'] ?>" class="btn btn-sm"><?= $has_reply ? 'Изменить ответ' : 'Ответить' ?></a>
                        <a href="admin_messages.php?delete=<?= $msg['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Удалить сообщение?');">Удалить</a>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php } ?>
</div>

<?php include "components/footer.php"; ?>
