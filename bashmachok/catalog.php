<?php
    include "components/core.php";

    // Получаем избранное текущего пользователя
    $user_favorites = [];
    if(isset($_SESSION['user'])){
        $uid = (int)$_SESSION['user']['id'];
        $fav_q = $link->query("SELECT `product_id` FROM `favorites` WHERE `user_id` = $uid");
        while($f = $fav_q->fetch_assoc()){
            $user_favorites[] = (int)$f['product_id'];
        }
    }

    // Получаем категории и бренды для фильтров
    $all_categories = $link->query("SELECT * FROM `categories` ORDER BY `name`");
    $all_brands = $link->query("SELECT * FROM `brands` ORDER BY `name`");

    // Формируем условия WHERE
    $where = " WHERE 1=1 ";

    if(isset($_GET['category']) && $_GET['category'] != ''){
        $cat_id = (int)$_GET['category'];
        $where .= " AND `products`.`category_id` = $cat_id ";
    }

    if(isset($_GET['brand']) && $_GET['brand'] != ''){
        $brand_id = (int)$_GET['brand'];
        $where .= " AND `products`.`brand_id` = $brand_id ";
    }

    if(isset($_GET['sale']) && $_GET['sale'] == '1'){
        $where .= " AND `products`.`is_sale` = 1 ";
    }

    if(isset($_GET['search']) && $_GET['search'] != ''){
        $search = $link->real_escape_string($_GET['search']);
        $where .= " AND (`products`.`name` LIKE '%$search%' OR `products`.`description` LIKE '%$search%' OR `brands`.`name` LIKE '%$search%') ";
    }

    if(isset($_GET['price_min']) && $_GET['price_min'] != ''){
        $price_min = (int)$_GET['price_min'];
        $where .= " AND `products`.`price` >= $price_min ";
    }

    if(isset($_GET['price_max']) && $_GET['price_max'] != ''){
        $price_max = (int)$_GET['price_max'];
        $where .= " AND `products`.`price` <= $price_max ";
    }

    // Сортировка
    $order = " ORDER BY `products`.`id` DESC ";
    if(isset($_GET['sort'])){
        if($_GET['sort'] == 'price_asc') $order = " ORDER BY `products`.`price` ASC ";
        if($_GET['sort'] == 'price_desc') $order = " ORDER BY `products`.`price` DESC ";
        if($_GET['sort'] == 'name') $order = " ORDER BY `products`.`name` ASC ";
        if($_GET['sort'] == 'new') $order = " ORDER BY `products`.`id` DESC ";
    }

    $products = $link->query("SELECT `products`.*, `brands`.`name` AS `brand_name`, `categories`.`name` AS `category_name`
        FROM `products`
        LEFT JOIN `brands` ON `products`.`brand_id` = `brands`.`id`
        LEFT JOIN `categories` ON `products`.`category_id` = `categories`.`id`
        $where
        $order");

    $current_category_name = "Все товары";
    if(isset($_GET['category']) && $_GET['category'] != ''){
        $cat_query = $link->query("SELECT `name` FROM `categories` WHERE `id` = " . (int)$_GET['category']);
        if($cat_query->num_rows > 0){
            $cat_data = $cat_query->fetch_assoc();
            $current_category_name = $cat_data['name'];
        }
    }
    if(isset($_GET['sale']) && $_GET['sale'] == '1'){
        $current_category_name = "Распродажа";
    }
    if(isset($_GET['search']) && $_GET['search'] != ''){
        $current_category_name = "Поиск: " . htmlspecialchars($_GET['search']);
    }

    include "components/header.php";
?>

<div class="container">
    <div class="breadcrumbs">
        <a href="index.php">Главная</a>
        <span>/</span>
        <span><?= $current_category_name ?></span>
    </div>

    <div class="page-header">
        <h1><?= $current_category_name ?></h1>
        <p>Найдите идеальную пару из нашего каталога</p>
    </div>

    <div class="catalog-layout">
        <!-- ФИЛЬТРЫ -->
        <aside class="filters-sidebar">
            <form action="catalog.php" method="get" id="filtersForm">
                <div class="filter-group">
                    <div class="filter-title">Поиск</div>
                    <input type="text" name="search" class="form-control" placeholder="Название модели..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                </div>

                <div class="filter-group">
                    <div class="filter-title">Категория</div>
                    <label class="filter-option">
                        <input type="radio" name="category" value="" <?= !isset($_GET['category']) || $_GET['category'] == '' ? 'checked' : '' ?>>
                        <span>Все категории</span>
                    </label>
                    <?php while($cat = $all_categories->fetch_assoc()){ ?>
                        <label class="filter-option">
                            <input type="radio" name="category" value="<?= $cat['id'] ?>" <?= isset($_GET['category']) && $_GET['category'] == $cat['id'] ? 'checked' : '' ?>>
                            <span><?= htmlspecialchars($cat['name']) ?></span>
                        </label>
                    <?php } ?>
                </div>

                <div class="filter-group">
                    <div class="filter-title">Бренд</div>
                    <label class="filter-option">
                        <input type="radio" name="brand" value="" <?= !isset($_GET['brand']) || $_GET['brand'] == '' ? 'checked' : '' ?>>
                        <span>Все бренды</span>
                    </label>
                    <?php while($br = $all_brands->fetch_assoc()){ ?>
                        <label class="filter-option">
                            <input type="radio" name="brand" value="<?= $br['id'] ?>" <?= isset($_GET['brand']) && $_GET['brand'] == $br['id'] ? 'checked' : '' ?>>
                            <span><?= htmlspecialchars($br['name']) ?></span>
                        </label>
                    <?php } ?>
                </div>

                <div class="filter-group">
                    <div class="filter-title">Цена, ₽</div>
                    <div class="price-range">
                        <input type="number" name="price_min" placeholder="от" value="<?= isset($_GET['price_min']) ? htmlspecialchars($_GET['price_min']) : '' ?>">
                        <input type="number" name="price_max" placeholder="до" value="<?= isset($_GET['price_max']) ? htmlspecialchars($_GET['price_max']) : '' ?>">
                    </div>
                </div>

                <div class="filter-group">
                    <label class="filter-option">
                        <input type="checkbox" name="sale" value="1" <?= isset($_GET['sale']) && $_GET['sale'] == '1' ? 'checked' : '' ?>>
                        <span>Только со скидкой</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-block">Применить</button>
                <a href="catalog.php" class="btn btn-outline-dark btn-block" style="margin-top: 8px;">Сбросить</a>
            </form>
        </aside>

        <!-- ТОВАРЫ -->
        <div>
            <div class="catalog-toolbar">
                <div class="catalog-count">
                    Найдено товаров: <strong><?= $products->num_rows ?></strong>
                </div>
                <form action="" method="get" id="sortForm" style="display: flex; gap: 8px; align-items: center;">
                    <?php
                        foreach($_GET as $key => $value){
                            if($key != 'sort'){
                                echo '<input type="hidden" name="'.htmlspecialchars($key).'" value="'.htmlspecialchars($value).'">';
                            }
                        }
                    ?>
                    <label style="font-size: 14px; color: var(--color-text-light);">Сортировать:</label>
                    <select name="sort" class="sort-select" onchange="document.getElementById('sortForm').submit();">
                        <option value="new" <?= isset($_GET['sort']) && $_GET['sort'] == 'new' ? 'selected' : '' ?>>Сначала новые</option>
                        <option value="price_asc" <?= isset($_GET['sort']) && $_GET['sort'] == 'price_asc' ? 'selected' : '' ?>>Цена: по возрастанию</option>
                        <option value="price_desc" <?= isset($_GET['sort']) && $_GET['sort'] == 'price_desc' ? 'selected' : '' ?>>Цена: по убыванию</option>
                        <option value="name" <?= isset($_GET['sort']) && $_GET['sort'] == 'name' ? 'selected' : '' ?>>По названию</option>
                    </select>
                </form>
            </div>

            <?php if($products->num_rows == 0){ ?>
                <div class="empty-state">
                    <h3>Товары не найдены</h3>
                    <p>Попробуйте изменить параметры фильтра или сбросить их</p>
                    <a href="catalog.php" class="btn">Сбросить фильтры</a>
                </div>
            <?php }else{ ?>
                <div class="products-grid">
                    <?php
                        $delay = 0;
                        while($product = $products->fetch_assoc()){
                            $is_fav = in_array($product['id'], $user_favorites);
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
                            <button class="favorite-btn <?= $is_fav ? 'active' : '' ?>" data-id="<?= $product['id'] ?>" title="В избранное">
                                <svg viewBox="0 0 24 24" fill="<?= $is_fav ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
    </div>
</div>

<?php include "components/footer.php"; ?>
