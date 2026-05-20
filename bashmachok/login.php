<?php
    include "components/core.php";

    if($_POST){
        $users = $link->query("SELECT * FROM `users`
            WHERE `login` = '{$_POST['login']}'
                AND `password` = '{$_POST['password']}'");
        if($users->num_rows != 0){
            $user = $users->fetch_assoc();
            $_SESSION['user'] = [
                'id' => $user['id'],
                'role' => $user['role_id'],
                'fullname' => $user['fullname']
            ];
            if($user['role_id'] == 2){
                header("Location: admin.php");
            }else{
                header("Location: index.php");
            }
            exit;
        }else{
            $error = "Неверный логин или пароль";
        }
    }

    include "components/header.php";
?>

<div class="container">
    <div class="form-card">
        <h1>Вход в аккаунт</h1>
        <p class="form-card-subtitle">Войдите, чтобы оформлять заказы</p>

        <?php if(isset($error)){ ?>
            <div class="form-error"><?= $error ?></div>
        <?php } ?>

        <form action="" method="post">
            <div class="form-group">
                <label for="login" class="form-label">Логин</label>
                <input type="text" name="login" id="login" class="form-control" placeholder="Введите логин" required>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Пароль</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Введите пароль" required>
            </div>

            <button type="submit" class="btn btn-block btn-lg">Войти</button>
        </form>

        <div class="form-footer">
            Нет аккаунта? <a href="register.php">Зарегистрироваться</a>
        </div>
    </div>
</div>

<?php include "components/footer.php"; ?>
