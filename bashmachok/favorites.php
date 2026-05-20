<?php
    include "components/core.php";

    if(!isset($_SESSION['user'])){
        header("Location: login.php");
        exit;
    }

    $user_id = (int)$_SESSION['user']['id'];

    $favorites = $link->query("SELECT `products`.*, `brands`.`name` AS `brand_name`, `categories`.`name` AS `category_name`
        FROM `favorites`
        LEFT JOIN `products` ON `favorites`.`product_id` = `products`.`id`
        LEFT JOIN `brands` ON `products`.`brand_id` = `brands`.`id`
        LEFT JOIN `categories` ON `products`.`category_id` = `categories`.`id`
        WHERE `favorites`.`user_id` = $user_id
        ORDER BY `favorites`.`created_at` DESC");

    include "components/header.php";
?>

<div class="container">
    <div class="breadcrumbs">
        <a href="index.php">Главная</a>
        <span>/</span>
        <span>Избранное</span>
    </div>

    <div class="page-header">
        <h1>Избранные товары</h1>
        <p>В вашем списке избранного <?= $favorites->num_rows ?> <?= $favorites->num_rows == 1 ? 'товар' : 'товаров' ?></p>
    </div>

    <?php if($favorites->num_rows == 0){ ?>
        <div class="empty-state">
            <h3>В избранном пока ничего нет</h3>
            <p>Добавляйте товары в избранное, нажимая на сердечко — так вы не потеряете понравившиеся пары</p>
            <a href="catalog.php" class="btn btn-lg">Перейти в каталог</a>
        </div>
    <?php }else{ ?>
        <div class="products-grid">
            <?php
                $delay = 0;
                while($product = $favorites->fetch_assoc()){
            ?>
                <div class="product-card" style="animation-delay: <?= $delay * 0.06 ?>s;">
                    <a href="product.php?id=<?= $product['id'] ?>" class="product-image">
                        <div class="product-badges">
                            <?php if($product['is_sale']){ ?>
                                <span class="product-badge sale">Скидка</span>
                            <?php } ?>
                            <?php if($product['is_featured']){ ?>
                                <span class="product-badge new">Хит</span>
                            <?php } ?>
                        </div>
                        <?php if($product['image'] && file_exists("images/products/" . $product['image'])){ ?>
                            <img src="images/products/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                        <?php }else{ ?>
                            <div class="product-image-placeholder"><?= mb_strtoupper(mb_substr($product['name'], 0, 1)) ?></div>
                        <?php } ?>
                    </a>
                    <button class="favorite-btn active" data-id="<?= $product['id'] ?>" title="Убрать из избранного">
                        <svg viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                    </button>
                    <div class="product-info">
                        <div class="product-brand"><?= htmlspecialchars($product['brand_name']) ?></div>
                        <a href="product.php?id=<?= $product['id'] ?>" class="product-name"><?= htmlspecialchars($product['name']) ?></a>
                        <div class="product-price-block">
                            <span class="product-price"><?= number_format($product['price'], 0, '.', ' ') ?> ₽</span>
                            <?php if($product['old_price']){ ?>
                                <span class="product-price-old"><?= number_format($product['old_price'], 0, '.', ' ') ?> ₽</span>
                            <?php } ?>
                        </div>
                        <div class="product-card-actions">
                            <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-block">Подробнее</a>
                        </div>
                    </div>
                </div>
            <?php
                    $delay++;
                }
            ?>
        </div>
    <?php } ?>
</div>

<?php include "components/footer.php"; ?>
