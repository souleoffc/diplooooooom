<?php
    include "components/core.php";

    if(!isset($_SESSION['user'])){
        header("Location: login.php");
        exit;
    }elseif($_SESSION['user']['role'] != 2){
        header("Location: index.php");
        exit;
    }

    $id = (int)$_GET['id'];

   
    $msg_query = $link->query("SELECT * FROM `messages` WHERE `id` = $id");
    if($msg_query->num_rows == 0){
        header("Location: admin_messages.php");
        exit;
    }
    $msg = $msg_query->fetch_assoc();

   
    if($_POST && isset($_POST['send_reply'])){
        $reply = $link->real_escape_string($_POST['reply']);
        if(strlen(trim($_POST['reply'])) > 0){
            $link->query("UPDATE `messages`
                SET `admin_reply` = '$reply',
                    `replied_at` = NOW(),
                    `is_read` = 1
                WHERE `id` = $id");
            $success = "Ответ сохранён";
          
            $msg_query = $link->query("SELECT * FROM `messages` WHERE `id` = $id");
            $msg = $msg_query->fetch_assoc();
        }else{
            $error = "Введите текст ответа";
        }
    }

    include "components/header.php";
?>

<div class="container">
    <div class="breadcrumbs">
        <a href="admin.php">Админ-панель</a>
        <span>/</span>
        <a href="admin_messages.php">Сообщения</a>
        <span>/</span>
        <span>Ответ</span>
    </div>

    <div class="page-header">
        <h1>Диалог с покупателем</h1>
        <p>Тема: <?= htmlspecialchars($msg['subject']) ?></p>
    </div>

    <?php if(isset($success)){ ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php } ?>
    <?php if(isset($error)){ ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php } ?>

    <div style="display: grid; grid-template-columns: 1fr 320px; gap: 24px; align-items: flex-start;">
       
        <div class="message-thread">
           
            <div class="message-bubble from-user">
                <div class="message-bubble-header">
                    <span class="message-bubble-author"><?= htmlspecialchars($msg['name']) ?> <span style="color: var(--color-text-light); font-weight: 400;">— покупатель</span></span>
                    <span class="message-bubble-time"><?= date('d.m.Y в H:i', strtotime($msg['created_at'])) ?></span>
                </div>
                <div class="message-bubble-body">
                    <?= nl2br(htmlspecialchars($msg['message'])) ?>
                </div>
            </div>

          
            <?php if(!empty($msg['admin_reply'])){ ?>
                <div class="message-bubble from-admin">
                    <div class="message-bubble-header">
                        <span class="message-bubble-author">Магазин «Башмачок» <span style="color: var(--color-text-light); font-weight: 400;">— ответ администратора</span></span>
                        <span class="message-bubble-time"><?= date('d.m.Y в H:i', strtotime($msg['replied_at'])) ?></span>
                    </div>
                    <div class="message-bubble-body">
                        <?= nl2br(htmlspecialchars($msg['admin_reply'])) ?>
                    </div>
                </div>
            <?php } ?>

          
            <div class="message-bubble" style="background: var(--color-card);">
                <form action="" method="post">
                    <div class="form-group">
                        <label class="form-label"><?= !empty($msg['admin_reply']) ? 'Изменить ответ' : 'Ваш ответ' ?></label>
                        <textarea name="reply" class="form-control" placeholder="Здравствуйте, <?= htmlspecialchars($msg['name']) ?>! Спасибо за обращение..." required style="min-height: 180px;"><?= !empty($msg['admin_reply']) ? htmlspecialchars($msg['admin_reply']) : '' ?></textarea>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <button type="submit" name="send_reply" value="1" class="btn">Отправить ответ</button>
                        <a href="admin_messages.php" class="btn btn-outline-dark">Назад</a>
                    </div>
                </form>
            </div>
        </div>

      
        <div class="form-card" style="max-width: 100%; padding: 24px;">
            <h3 style="margin-bottom: 18px;">Контакты</h3>

            <div style="padding: 12px 0; border-bottom: 1px solid var(--color-border);">
                <div style="font-size: 12px; text-transform: uppercase; color: var(--color-text-light); margin-bottom: 4px;">Имя</div>
                <div style="font-weight: 600;"><?= htmlspecialchars($msg['name']) ?></div>
            </div>

            <div style="padding: 12px 0; border-bottom: 1px solid var(--color-border);">
                <div style="font-size: 12px; text-transform: uppercase; color: var(--color-text-light); margin-bottom: 4px;">Email</div>
                <div style="font-weight: 600; word-break: break-all;"><?= htmlspecialchars($msg['email']) ?></div>
            </div>

            <?php if($msg['phone']){ ?>
                <div style="padding: 12px 0; border-bottom: 1px solid var(--color-border);">
                    <div style="font-size: 12px; text-transform: uppercase; color: var(--color-text-light); margin-bottom: 4px;">Телефон</div>
                    <div style="font-weight: 600;"><?= htmlspecialchars($msg['phone']) ?></div>
                </div>
            <?php } ?>

            <div style="padding: 12px 0;">
                <div style="font-size: 12px; text-transform: uppercase; color: var(--color-text-light); margin-bottom: 4px;">Тема</div>
                <div style="font-weight: 600;"><?= htmlspecialchars($msg['subject']) ?></div>
            </div>
        </div>
    </div>
</div>

<?php include "components/footer.php"; ?>
