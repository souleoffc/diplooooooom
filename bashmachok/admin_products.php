<?php
    include "components/core.php";

    if(!isset($_SESSION['user'])){
        header("Location: login.php");
        exit;
    }elseif($_SESSION['user']['role'] != 2){
        header("Location: index.php");
        exit;
    }

    // Удаление товара
    if(isset($_GET['delete'])){
        $del_id = (int)$_GET['delete'];
        // Удаляем файл картинки если есть
        $del_q = $link->query("SELECT `image` FROM `products` WHERE `id` = $del_id");
        if($del_q->num_rows > 0){
            $del_row = $del_q->fetch_assoc();
            if($del_row['image'] && file_exists("images/products/" . $del_row['image'])){
                unlink("images/products/" . $del_row['image']);
            }
        }
        $link->query("DELETE FROM `products` WHERE `id` = $del_id");
        header("Location: admin_products.php");
        exit;
    }

    // Добавление нового товара
    if($_POST && isset($_POST['add_product'])){
        // Загрузка картинки
        $image_name = '';
        if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if(in_array($ext, $allowed)){
                $image_name = 'product_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
                if(!is_dir("images/products")){
                    mkdir("images/products", 0777, true);
                }
                move_uploaded_file($_FILES['image']['tmp_name'], "images/products/" . $image_name);
            }
        }

        $link->query("INSERT INTO `products` (`category_id`, `brand_id`, `name`, `description`, `price`, `old_price`, `sizes`, `stock`, `image`, `is_featured`, `is_sale`)
            VALUES (
                '{$_POST['category_id']}',
                '{$_POST['brand_id']}',
                '{$_POST['name']}',
                '{$_POST['description']}',
                '{$_POST['price']}',
                " . ($_POST['old_price'] != '' ? "'{$_POST['old_price']}'" : "NULL") . ",
                '{$_POST['sizes']}',
                '{$_POST['stock']}',
                '$image_name',
                '" . (isset($_POST['is_featured']) ? 1 : 0) . "',
                '" . (isset($_POST['is_sale']) ? 1 : 0) . "'
            )");
        header("Location: admin_products.php");
        exit;
    }

    // Обновление товара
    if($_POST && isset($_POST['update_product'])){
        $pid = (int)$_POST['product_id'];

        // Получаем текущую картинку
        $old_q = $link->query("SELECT `image` FROM `products` WHERE `id` = $pid");
        $old_row = $old_q->fetch_assoc();
        $current_image = $old_row['image'];

        // Если загружена новая картинка
        $image_name = $current_image;
        if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if(in_array($ext, $allowed)){
                $image_name = 'product_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
                if(!is_dir("images/products")){
                    mkdir("images/products", 0777, true);
                }
                move_uploaded_file($_FILES['image']['tmp_name'], "images/products/" . $image_name);

                // Удаляем старую картинку
                if($current_image && file_exists("images/products/" . $current_image)){
                    unlink("images/products/" . $current_image);
                }
            }
        }

        // Если нажата кнопка удаления картинки
        if(isset($_POST['remove_image']) && $_POST['remove_image'] == '1'){
            if($current_image && file_exists("images/products/" . $current_image)){
                unlink("images/products/" . $current_image);
            }
            $image_name = '';
        }

        $link->query("UPDATE `products` SET
            `category_id` = '{$_POST['category_id']}',
            `brand_id` = '{$_POST['brand_id']}',
            `name` = '{$_POST['name']}',
            `description` = '{$_POST['description']}',
            `price` = '{$_POST['price']}',
            `old_price` = " . ($_POST['old_price'] != '' ? "'{$_POST['old_price']}'" : "NULL") . ",
            `sizes` = '{$_POST['sizes']}',
            `stock` = '{$_POST['stock']}',
            `image` = '$image_name',
            `is_featured` = '" . (isset($_POST['is_featured']) ? 1 : 0) . "',
            `is_sale` = '" . (isset($_POST['is_sale']) ? 1 : 0) . "'
            WHERE `id` = $pid");
        header("Location: admin_products.php");
        exit;
    }

    $categories = $link->query("SELECT * FROM `categories` ORDER BY `name`");
    $brands = $link->query("SELECT * FROM `brands` ORDER BY `name`");

    // Получаем товар для редактирования
    $edit_product = null;
    if(isset($_GET['edit'])){
        $edit_id = (int)$_GET['edit'];
        $edit_q = $link->query("SELECT * FROM `products` WHERE `id` = $edit_id");
        if($edit_q->num_rows > 0){
            $edit_product = $edit_q->fetch_assoc();
        }
    }

    $products = $link->query("SELECT `products`.*, `brands`.`name` AS `brand_name`, `categories`.`name` AS `category_name`
        FROM `products`
        LEFT JOIN `brands` ON `products`.`brand_id` = `brands`.`id`
        LEFT JOIN `categories` ON `products`.`category_id` = `categories`.`id`
        ORDER BY `products`.`id` DESC");

    include "components/header.php";
?>

<div class="container">
    <div class="page-header">
        <h1>Управление товарами</h1>
        <p>Добавление, редактирование и удаление товаров. Загружайте картинки в форматах JPG, PNG, WebP.</p>
    </div>

    <div class="admin-tabs">
        <a href="admin.php" class="admin-tab">Заказы</a>
        <a href="admin_products.php" class="admin-tab active">Товары</a>
        <a href="admin_users.php" class="admin-tab">Пользователи</a>
        <a href="admin_messages.php" class="admin-tab">Сообщения</a>
    </div>

    <!-- ФОРМА ДОБАВЛЕНИЯ / РЕДАКТИРОВАНИЯ -->
    <div class="profile-content" style="margin-bottom: 24px;">
        <h3><?= $edit_product ? 'Редактирование товара' : 'Добавить новый товар' ?></h3>
        <form action="" method="post" enctype="multipart/form-data">
            <?php if($edit_product){ ?>
                <input type="hidden" name="product_id" value="<?= $edit_product['id'] ?>">
            <?php } ?>

            <!-- ЗАГРУЗКА КАРТИНКИ -->
            <div class="form-group">
                <label class="form-label">Изображение товара</label>

                <?php if($edit_product && $edit_product['image'] && file_exists("images/products/" . $edit_product['image'])){ ?>
                    <div style="display: flex; gap: 16px; align-items: center; margin-bottom: 12px; padding: 12px; background: var(--color-bg); border-radius: var(--radius-sm);">
                        <img src="images/products/<?= htmlspecialchars($edit_product['image']) ?>" alt="" style="width: 120px; height: 120px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--color-border);">
                        <div>
                            <div style="margin-bottom: 8px; color: var(--color-text-light); font-size: 13px;">Текущее изображение</div>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <input type="checkbox" name="remove_image" value="1">
                                <span style="font-size: 14px; color: var(--color-danger);">Удалить картинку</span>
                            </label>
                        </div>
                    </div>
                <?php } ?>

                <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                <div style="font-size: 12px; color: var(--color-text-light); margin-top: 6px;">
                    <?= $edit_product && $edit_product['image'] ? 'Загрузите новый файл, чтобы заменить картинку.' : 'JPG, PNG, GIF, WebP. Рекомендуемое разрешение: 800×800 пикселей.' ?>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Название</label>
                    <input type="text" name="name" class="form-control" value="<?= $edit_product ? htmlspecialchars($edit_product['name']) : '' ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Бренд</label>
                    <select name="brand_id" class="form-control" required>
                        <?php while($br = $brands->fetch_assoc()){ ?>
                            <option value="<?= $br['id'] ?>" <?= $edit_product && $edit_product['brand_id'] == $br['id'] ? 'selected' : '' ?>><?= htmlspecialchars($br['name']) ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Категория</label>
                    <select name="category_id" class="form-control" required>
                        <?php while($cat = $categories->fetch_assoc()){ ?>
                            <option value="<?= $cat['id'] ?>" <?= $edit_product && $edit_product['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">На складе</label>
                    <input type="number" name="stock" class="form-control" value="<?= $edit_product ? $edit_product['stock'] : '10' ?>" min="0" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Цена, ₽</label>
                    <input type="number" name="price" class="form-control" step="0.01" value="<?= $edit_product ? $edit_product['price'] : '' ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Старая цена, ₽ (для скидки)</label>
                    <input type="number" name="old_price" class="form-control" step="0.01" value="<?= $edit_product ? $edit_product['old_price'] : '' ?>">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Размеры (через запятую)</label>
                <input type="text" name="sizes" class="form-control" value="<?= $edit_product ? htmlspecialchars($edit_product['sizes']) : '36,37,38,39,40,41,42,43,44' ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Описание</label>
                <textarea name="description" class="form-control" required><?= $edit_product ? htmlspecialchars($edit_product['description']) : '' ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="filter-option" style="margin: 0;">
                        <input type="checkbox" name="is_featured" value="1" <?= $edit_product && $edit_product['is_featured'] ? 'checked' : '' ?>>
                        <span>Рекомендуемый (Хит)</span>
                    </label>
                </div>
                <div class="form-group">
                    <label class="filter-option" style="margin: 0;">
                        <input type="checkbox" name="is_sale" value="1" <?= $edit_product && $edit_product['is_sale'] ? 'checked' : '' ?>>
                        <span>Со скидкой</span>
                    </label>
                </div>
            </div>

            <?php if($edit_product){ ?>
                <button type="submit" name="update_product" value="1" class="btn">Сохранить</button>
                <a href="admin_products.php" class="btn btn-outline-dark">Отмена</a>
            <?php }else{ ?>
                <button type="submit" name="add_product" value="1" class="btn btn-accent">Добавить товар</button>
            <?php } ?>
        </form>
    </div>

    <!-- ТАБЛИЦА ТОВАРОВ -->
    <h3 style="margin-bottom: 16px;">Все товары (<?= $products->num_rows ?>)</h3>
    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Фото</th>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Категория</th>
                    <th>Бренд</th>
                    <th>Цена</th>
                    <th>Склад</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php while($p = $products->fetch_assoc()){ ?>
                    <tr>
                        <td>
                            <?php if($p['image'] && file_exists("images/products/" . $p['image'])){ ?>
                                <img src="images/products/<?= htmlspecialchars($p['image']) ?>" alt="" style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px; border: 1px solid var(--color-border);">
                            <?php }else{ ?>
                                <div style="width: 60px; height: 60px; background: var(--color-bg); border-radius: 6px; display: flex; align-items: center; justify-content: center; color: var(--color-text-muted); font-weight: 700; border: 1px solid var(--color-border);">
                                    <?= mb_strtoupper(mb_substr($p['name'], 0, 1)) ?>
                                </div>
                            <?php } ?>
                        </td>
                        <td><?= $p['id'] ?></td>
                        <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                        <td><?= htmlspecialchars($p['category_name']) ?></td>
                        <td><?= htmlspecialchars($p['brand_name']) ?></td>
                        <td>
                            <?= number_format($p['price'], 0, '.', ' ') ?> ₽
                            <?php if($p['old_price']){ ?>
                                <br><small style="text-decoration: line-through; color: var(--color-text-muted);"><?= number_format($p['old_price'], 0, '.', ' ') ?> ₽</small>
                            <?php } ?>
                        </td>
                        <td><?= $p['stock'] ?></td>
                        <td>
                            <?php if($p['is_featured']){ ?>
                                <span class="product-badge new">Хит</span>
                            <?php } ?>
                            <?php if($p['is_sale']){ ?>
                                <span class="product-badge sale">Скидка</span>
                            <?php } ?>
                        </td>
                        <td>
                            <div class="admin-table-actions">
                                <a href="product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-dark">Открыть</a>
                                <a href="admin_products.php?edit=<?= $p['id'] ?>" class="btn btn-sm">Изменить</a>
                                <a href="admin_products.php?delete=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Удалить товар?');">Удалить</a>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "components/footer.php"; ?>
