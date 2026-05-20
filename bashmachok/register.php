<?php
    include "components/core.php";

    if($_POST){
        $users = $link->query("SELECT * FROM `users`
            WHERE `login` = '{$_POST['login']}'");
        if($users->num_rows == 0){
            $link->query("INSERT INTO `users`(`fullname`, `email`, `login`, `password`, `phone`)
                VALUES (
                    '{$_POST['fullname']}',
                    '{$_POST['email']}',
                    '{$_POST['login']}',
                    '{$_POST['password']}',
                    '{$_POST['phone']}'
                )");
            $success = "Регистрация прошла успешно! Теперь вы можете войти в систему.";
        }else{
            $error = "Пользователь с таким логином уже существует!";
        }
    }

    include "components/header.php";
?>

<div class="container">
    <div class="form-card">
        <h1>Регистрация</h1>
        <p class="form-card-subtitle">Создайте аккаунт, чтобы делать покупки</p>

        <?php if(isset($error)){ ?>
            <div class="form-error"><?= $error ?></div>
        <?php } ?>

        <?php if(isset($success)){ ?>
            <div class="form-success"><?= $success ?> <a href="login.php" style="color: inherit; text-decoration: underline;">Войти</a></div>
        <?php } ?>

        <form action="" method="post">
            <div class="form-group">
                <label for="fullname" class="form-label">ФИО</label>
                <input type="text" name="fullname" id="fullname" class="form-control" pattern="[А-Яа-яЁё\s]+" placeholder="Иванов Иван Иванович" required>
            </div>

            <div class="form-group">
                <label for="login" class="form-label">Логин</label>
                <input type="text" name="login" id="login" class="form-control" placeholder="Введите логин" required>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Пароль</label>
                <input type="password" name="password" id="password" class="form-control" minlength="6" placeholder="Минимум 6 символов" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="example@mail.ru" required>
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Телефон</label>
                    <input type="text" name="phone" id="phone" class="form-control" placeholder="+7(___)-___-____" required>
                </div>
            </div>

            <button type="submit" class="btn btn-block btn-lg">Зарегистрироваться</button>
        </form>

        <div class="form-footer">
            Уже есть аккаунт? <a href="login.php">Войти</a>
        </div>
    </div>
</div>

<?php include "components/footer.php"; ?>
