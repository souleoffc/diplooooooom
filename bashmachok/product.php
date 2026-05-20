<?php
    include "components/core.php";

    $id = (int)$_GET['id'];

    // Добавление в корзину
    if($_POST && isset($_POST['add_to_cart'])){
        if(!isset($_SESSION['cart'])){
            $_SESSION['cart'] = [];
        }

        $cart_key = $id . '_' . $_POST['size'];

        if(isset($_SESSION['cart'][$cart_key])){
            $_SESSION['cart'][$cart_key]['quantity'] += 1;
        }else{
            $_SESSION['cart'][$cart_key] = [
                'product_id' => $id,
                'size' => $_POST['size'],
                'quantity' => 1
            ];
        }

        header("Location: cart.php");
        exit;
    }

    $products = $link->query("SELECT `products`.*, `brands`.`name` AS `brand_name`, `categories`.`name` AS `category_name`
        FROM `products`
        LEFT JOIN `brands` ON `products`.`brand_id` = `brands`.`id`
        LEFT JOIN `categories` ON `products`.`category_id` = `categories`.`id`
        WHERE `products`.`id` = $id");

    if($products->num_rows == 0){
        header("Location: catalog.php");
        exit;
    }

    $product = $products->fetch_assoc();
    $sizes_arr = explode(',', $product['sizes']);

    // Проверка избранного
    $is_fav = false;
    if(isset($_SESSION['user'])){
        $uid = (int)$_SESSION['user']['id'];
        $check = $link->query("SELECT * FROM `favorites` WHERE `user_id` = $uid AND `product_id` = {$product['id']}");
        $is_fav = $check->num_rows > 0;
    }

    // Похожие товары
    $similar = $link->query("SELECT `products`.*, `brands`.`name` AS `brand_name`
        FROM `products`
        LEFT JOIN `brands` ON `products`.`brand_id` = `brands`.`id`
        WHERE `products`.`category_id` = {$product['category_id']}
            AND `products`.`id` != {$product['id']}
        LIMIT 4");

    include "components/header.php";
?>

<div class="container">
    <div class="breadcrumbs">
        <a href="index.php">Главная</a>
        <span>/</span>
        <a href="catalog.php">Каталог</a>
        <span>/</span>
        <a href="catalog.php?category=<?= $product['category_id'] ?>"><?= htmlspecialchars($product['category_name']) ?></a>
        <span>/</span>
        <span><?= htmlspecialchars($product['name']) ?></span>
    </div>

    <div class="product-detail">
        <div class="product-detail-image">
            <?php if($product['image'] && file_exists("images/products/" . $product['image'])){ ?>
                <img src="images/products/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
            <?php }else{ ?>
                <div class="product-image-placeholder" style="font-size: 120px;"><?= mb_strtoupper(mb_substr($product['name'], 0, 1)) ?></div>
            <?php } ?>
            <button class="favorite-btn <?= $is_fav ? 'active' : '' ?>" data-id="<?= $product['id'] ?>" title="В избранное" style="top: 20px; right: 20px; width: 48px; height: 48px;">
                <svg viewBox="0 0 24 24" fill="<?= $is_fav ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 24px; height: 24px;">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </button>
        </div>

        <div class="product-detail-info">
            <div class="product-brand"><?= htmlspecialchars($product['brand_name']) ?></div>
            <h1><?= htmlspecialchars($product['name']) ?></h1>

            <div class="product-detail-price">
                <span class="product-price"><?= number_format($product['price'], 0, '.', ' ') ?> ₽</span>
                <?php if($product['old_price']){ ?>
                    <span class="product-price-old"><?= number_format($product['old_price'], 0, '.', ' ') ?> ₽</span>
                    <span class="product-badge sale">-<?= round((1 - $product['price'] / $product['old_price']) * 100) ?>%</span>
                <?php } ?>
            </div>

            <form action="" method="post">
                <div class="product-detail-section">
                    <h4>Выберите размер</h4>
                    <div class="size-options">
                        <?php foreach($sizes_arr as $size){ ?>
                            <label class="size-option">
                                <?= trim($size) ?>
                                <input type="radio" name="size" value="<?= trim($size) ?>" required style="display:none;">
                            </label>
                        <?php } ?>
                    </div>
                </div>

                <div class="product-detail-section">
                    <h4>Описание</h4>
                    <p class="product-description"><?= htmlspecialchars($product['description']) ?></p>
                </div>

                <?php if($product['stock'] > 0){ ?>
                    <div class="product-detail-actions">
                        <?php if(isset($_SESSION['user'])){ ?>
                            <button type="submit" name="add_to_cart" value="1" class="btn btn-lg">Добавить в корзину</button>
                        <?php }else{ ?>
                            <a href="login.php" class="btn btn-lg">Войти для покупки</a>
                        <?php } ?>
                        <a href="catalog.php?category=<?= $product['category_id'] ?>" class="btn btn-outline-dark btn-lg">Назад в каталог</a>
                    </div>
                <?php }else{ ?>
                    <div class="alert alert-error">Товара нет в наличии</div>
                <?php } ?>

                <div class="product-meta">
                    <div class="product-meta-row">
                        <div class="product-meta-label">Бренд:</div>
                        <div class="product-meta-value"><?= htmlspecialchars($product['brand_name']) ?></div>
                    </div>
                    <div class="product-meta-row">
                        <div class="product-meta-label">Категория:</div>
                        <div class="product-meta-value"><?= htmlspecialchars($product['category_name']) ?></div>
                    </div>
                    <div class="product-meta-row">
                        <div class="product-meta-label">В наличии:</div>
                        <div class="product-meta-value"><?= $product['stock'] ?> пар</div>
                    </div>
                    <div class="product-meta-row">
                        <div class="product-meta-label">Артикул:</div>
                        <div class="product-meta-value">BSH-<?= str_pad($product['id'], 5, '0', STR_PAD_LEFT) ?></div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php if($similar->num_rows > 0){ ?>
    <section style="margin-top: 80px;">
        <div class="section-title">
            <h2>Похожие товары</h2>
        </div>
        <div class="products-grid">
            <?php while($sim = $similar->fetch_assoc()){
                $sim_is_fav = false;
                if(isset($_SESSION['user'])){
                    $uid2 = (int)$_SESSION['user']['id'];
                    $check2 = $link->query("SELECT * FROM `favorites` WHERE `user_id` = $uid2 AND `product_id` = {$sim['id']}");
                    $sim_is_fav = $check2->num_rows > 0;
                }
            ?>
                <div class="product-card">
                    <a href="product.php?id=<?= $sim['id'] ?>" class="product-image">
                        <?php if($sim['image'] && file_exists("images/products/" . $sim['image'])){ ?>
                            <img src="images/products/<?= htmlspecialchars($sim['image']) ?>" alt="<?= htmlspecialchars($sim['name']) ?>">
                        <?php }else{ ?>
                            <div class="product-image-placeholder"><?= mb_strtoupper(mb_substr($sim['name'], 0, 1)) ?></div>
                        <?php } ?>
                    </a>
                    <button class="favorite-btn <?= $sim_is_fav ? 'active' : '' ?>" data-id="<?= $sim['id'] ?>" title="В избранное">
                        <svg viewBox="0 0 24 24" fill="<?= $sim_is_fav ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                    </button>
                    <div class="product-info">
                        <div class="product-brand"><?= htmlspecialchars($sim['brand_name']) ?></div>
                        <a href="product.php?id=<?= $sim['id'] ?>" class="product-name"><?= htmlspecialchars($sim['name']) ?></a>
                        <div class="product-price-block">
                            <span class="product-price"><?= number_format($sim['price'], 0, '.', ' ') ?> ₽</span>
                            <?php if($sim['old_price']){ ?>
                                <span class="product-price-old"><?= number_format($sim['old_price'], 0, '.', ' ') ?> ₽</span>
                            <?php } ?>
                        </div>
                        <div class="product-card-actions">
                            <a href="product.php?id=<?= $sim['id'] ?>" class="btn btn-sm btn-block">Подробнее</a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>
    <?php } ?>
</div>

<?php include "components/footer.php"; ?>
