-- =====================================================
-- База данных магазина обуви "Башмачок"
-- Кодировка: utf8mb4_unicode_ci
-- =====================================================

CREATE DATABASE IF NOT EXISTS `bashmachok` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `bashmachok`;

-- -----------------------------------------------------
-- Таблица ролей
-- -----------------------------------------------------
CREATE TABLE `roles` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `role` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` (`id`, `role`) VALUES
(1, 'Пользователь'),
(2, 'Администратор');

-- -----------------------------------------------------
-- Таблица пользователей
-- -----------------------------------------------------
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `fullname` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `login` VARCHAR(255) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(50) NOT NULL,
  `address` VARCHAR(500) DEFAULT NULL,
  `avatar` VARCHAR(255) DEFAULT 'default.png',
  `role_id` INT NOT NULL DEFAULT 1,
  FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Администратор: логин admin, пароль admin123
-- Тестовый пользователь: логин ivan, пароль ivan1234
INSERT INTO `users` (`fullname`, `email`, `login`, `password`, `phone`, `address`, `role_id`) VALUES
('Администратор Магазина', 'admin@bashmachok.ru', 'admin', 'admin123', '+7(913)-123-45-67', 'г. Омск, ул. 10 лет Октября, д. 127', 2),
('Иван Петров Сергеевич', 'ivan@mail.ru', 'ivan', 'ivan1234', '+7(913)-234-56-78', 'г. Омск, ул. Ленина, д. 10, кв. 25', 1);

-- -----------------------------------------------------
-- Таблица брендов
-- -----------------------------------------------------
CREATE TABLE `brands` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `brands` (`name`) VALUES
('Nike'),
('Adidas'),
('Puma'),
('New Balance'),
('Converse'),
('Vans'),
('Bashmachok');

-- -----------------------------------------------------
-- Таблица категорий
-- -----------------------------------------------------
CREATE TABLE `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `image` VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories` (`name`, `description`) VALUES
('Кроссовки', 'Спортивная и повседневная обувь для активного образа жизни'),
('Туфли', 'Классическая элегантная обувь для делового стиля'),
('Ботинки', 'Утеплённая обувь для холодного сезона'),
('Сандалии', 'Лёгкая летняя обувь'),
('Кеды', 'Молодёжная повседневная обувь');

-- -----------------------------------------------------
-- Таблица товаров
-- -----------------------------------------------------
CREATE TABLE `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT NOT NULL,
  `brand_id` INT DEFAULT NULL,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `price` DECIMAL(10,2) NOT NULL,
  `old_price` DECIMAL(10,2) DEFAULT NULL,
  `sizes` VARCHAR(255) DEFAULT '36,37,38,39,40,41,42,43,44',
  `stock` INT NOT NULL DEFAULT 10,
  `image` VARCHAR(255) DEFAULT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_sale` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (`brand_id`) REFERENCES `brands`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `products` (`category_id`, `brand_id`, `name`, `description`, `price`, `old_price`, `sizes`, `stock`, `is_featured`, `is_sale`) VALUES
(1, 1, 'Кроссовки Nike Air Max 270', 'Удобные спортивные кроссовки с амортизирующей подошвой Air Max. Идеальны для бега и повседневной носки. Дышащий верх из текстиля.', 8990.00, 11990.00, '38,39,40,41,42,43,44', 25, 1, 1),
(1, 2, 'Кроссовки Adidas Ultraboost 22', 'Премиальные беговые кроссовки с революционной технологией Boost. Невероятный комфорт и отдача энергии.', 12490.00, NULL, '39,40,41,42,43', 15, 1, 0),
(1, 3, 'Кроссовки Puma RS-X Reinvent', 'Стильные кроссовки в ретро-стиле с яркими цветовыми акцентами. Массивная подошва RS.', 6790.00, 8490.00, '38,39,40,41,42,43,44', 20, 1, 1),
(1, 4, 'Кроссовки New Balance 574', 'Культовая модель кроссовок с непревзойдённым комфортом. Замшевые вставки, амортизация ENCAP.', 7990.00, NULL, '38,39,40,41,42,43,44', 18, 1, 0),
(2, 7, 'Туфли классические "Элегант"', 'Классические мужские туфли из натуральной кожи. Подойдут для деловых встреч и торжественных случаев. Кожаная подошва.', 7490.00, NULL, '39,40,41,42,43,44', 18, 0, 0),
(2, 7, 'Туфли женские "Венеция"', 'Изящные женские туфли на каблуке 7 см. Натуральная кожа, удобная колодка. Стильный лаконичный дизайн.', 5990.00, 7490.00, '35,36,37,38,39,40', 22, 1, 1),
(2, 7, 'Туфли-оксфорды "Лондон"', 'Мужские туфли-оксфорды из премиальной кожи. Классическая модель для офиса и торжеств.', 8990.00, NULL, '39,40,41,42,43,44,45', 12, 0, 0),
(3, 7, 'Ботинки зимние "Тайга"', 'Тёплые зимние ботинки с натуральным мехом. Выдерживают мороз до -30°C. Противоскользящая подошва.', 9890.00, 12490.00, '40,41,42,43,44,45', 12, 1, 1),
(3, 7, 'Ботинки демисезонные "Город"', 'Стильные демисезонные ботинки из водоотталкивающей кожи. Универсальная модель.', 6990.00, NULL, '39,40,41,42,43,44', 16, 0, 0),
(3, 7, 'Ботинки женские "Челси"', 'Женские ботинки челси из мягкой кожи. Удобная колодка, стильный дизайн.', 5790.00, NULL, '36,37,38,39,40', 14, 1, 0),
(4, 7, 'Сандалии летние "Пляж"', 'Лёгкие летние сандалии с регулируемыми ремешками. Удобны на каждый день. EVA-подошва.', 2490.00, NULL, '36,37,38,39,40,41,42,43', 30, 0, 0),
(4, 7, 'Босоножки "Лето"', 'Женские босоножки на платформе. Идеальны для прогулок. Мягкая стелька.', 3290.00, 4290.00, '35,36,37,38,39,40', 25, 0, 1),
(5, 5, 'Кеды Converse Chuck Taylor', 'Легендарные классические кеды Converse All Star. Универсальная модель на все случаи жизни.', 5490.00, NULL, '36,37,38,39,40,41,42,43,44', 28, 1, 0),
(5, 6, 'Кеды Vans Old Skool', 'Знаменитые кеды Vans с фирменной полосой. Стиль и комфорт в каждой паре.', 5990.00, 6990.00, '37,38,39,40,41,42,43', 20, 1, 1),
(5, 5, 'Кеды Converse Hi-Top', 'Высокие классические кеды Converse. Канвас, резиновый мыс, культовая подошва.', 5990.00, NULL, '37,38,39,40,41,42,43,44', 18, 0, 0),
(1, 1, 'Кроссовки Nike Revolution 6', 'Беговые кроссовки начального уровня. Лёгкие, дышащие, с амортизирующей подошвой.', 4990.00, ,bashmachok/images/products/RTLABR079601_17868849_1_v1.webp, '39,40,41,42,43,44', 35, 0, 0);

-- -----------------------------------------------------
-- Таблица статусов заказов
-- -----------------------------------------------------
CREATE TABLE `statuses` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `status` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `statuses` (`id`, `status`) VALUES
(1, 'Новый'),
(2, 'Подтверждён'),
(3, 'Отправлен'),
(4, 'Доставлен'),
(5, 'Отменён');

-- -----------------------------------------------------
-- Таблица заказов (с методом доставки, оплаты, промокодом)
-- -----------------------------------------------------
CREATE TABLE `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `status_id` INT NOT NULL DEFAULT 1,
  `total_price` DECIMAL(10,2) NOT NULL,
  `delivery_method` VARCHAR(50) NOT NULL DEFAULT 'delivery',
  `payment_method` VARCHAR(50) NOT NULL DEFAULT 'card',
  `payment_card` VARCHAR(255) DEFAULT NULL,
  `payment_holder` VARCHAR(255) DEFAULT NULL,
  `delivery_address` VARCHAR(500) NOT NULL,
  `phone` VARCHAR(50) NOT NULL,
  `comment` TEXT DEFAULT NULL,
  `promo_code` VARCHAR(50) DEFAULT NULL,
  `discount_amount` DECIMAL(10,2) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (`status_id`) REFERENCES `statuses`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Таблица позиций заказов
-- -----------------------------------------------------
CREATE TABLE `order_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `quantity` INT NOT NULL DEFAULT 1,
  `price` DECIMAL(10,2) NOT NULL,
  `size` VARCHAR(10) DEFAULT NULL,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Таблица сообщений с формы обратной связи
-- -----------------------------------------------------
CREATE TABLE `messages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(50) DEFAULT NULL,
  `subject` VARCHAR(255) DEFAULT NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Таблица слайдов на главной странице
-- -----------------------------------------------------
CREATE TABLE `slides` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `subtitle` VARCHAR(500) DEFAULT NULL,
  `button_text` VARCHAR(100) DEFAULT 'Подробнее',
  `button_link` VARCHAR(255) DEFAULT 'catalog.php',
  `bg_gradient` VARCHAR(255) DEFAULT 'linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%)',
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `slides` (`title`, `subtitle`, `button_text`, `button_link`, `bg_gradient`, `sort_order`) VALUES
('Новая коллекция Осень 2026', 'Стильная и удобная обувь для современного города. Скидки до 30% на новинки.', 'В каталог', 'catalog.php', 'linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%)', 1),
('Кроссовки премиум-класса', 'Лучшие модели от Nike, Adidas, Puma и New Balance. Бесплатная доставка от 5000 рублей.', 'Посмотреть', 'catalog.php?category=1', 'linear-gradient(135deg, #2c3e50 0%, #34495e 100%)', 2),
('Распродажа зимней обуви', 'Тёплые ботинки со скидкой до 50%. Успейте купить по выгодной цене.', 'Скидки', 'catalog.php?sale=1', 'linear-gradient(135deg, #8B4513 0%, #c9985a 100%)', 3);

-- -----------------------------------------------------
-- Таблица избранного
-- -----------------------------------------------------
CREATE TABLE `favorites` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Таблица промокодов
-- -----------------------------------------------------
CREATE TABLE `promo_codes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(50) NOT NULL,
  `discount_percent` INT NOT NULL DEFAULT 0,
  `description` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `promo_codes` (`code`, `discount_percent`, `description`) VALUES
('WELCOME10', 10, 'Скидка 10% на первый заказ'),
('BASHMACHOK15', 15, 'Скидка 15% по фирменному промокоду'),
('SUMMER20', 20, 'Летняя скидка 20%');
