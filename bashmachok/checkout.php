<?php
    include "components/core.php";

    if(!isset($_SESSION['user'])){
        header("Location: login.php");
        exit;
    }

    if(!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0){
        header("Location: cart.php");
        exit;
    }

    $user_id = (int)$_SESSION['user']['id'];
    $user_query = $link->query("SELECT * FROM `users` WHERE `id` = $user_id");
    $current_user = $user_query->fetch_assoc();

    $total = 0;
    $cart_data = [];
    foreach($_SESSION['cart'] as $key => $item){
        $pid = (int)$item['product_id'];
        $result = $link->query("SELECT * FROM `products` WHERE `id` = $pid");
        if($result->num_rows > 0){
            $p = $result->fetch_assoc();
            $subtotal_item = $p['price'] * $item['quantity'];
            $total += $subtotal_item;
            $cart_data[] = [
                'id' => $p['id'],
                'name' => $p['name'],
                'price' => $p['price'],
                'quantity' => $item['quantity'],
                'size' => $item['size'],
                'subtotal' => $subtotal_item
            ];
        }
    }

    $promo_discount = 0;
    $promo_code_applied = '';
    if(isset($_SESSION['promo'])){
        $promo_discount = (int)$_SESSION['promo']['discount'];
        $promo_code_applied = $_SESSION['promo']['code'];
    }

    if($_POST && isset($_POST['place_order'])){
        $delivery_method = $_POST['delivery_method'];
        $payment_method = $_POST['payment_method'];

        $delivery_cost = 0;
        if($delivery_method == 'delivery'){
            $delivery_cost = $total >= 5000 ? 0 : 350;
        }

        $discount_amount = round($total * $promo_discount / 100);
        $grand_total = $total + $delivery_cost - $discount_amount;

        // Валидация
        $valid = true;
        if($payment_method == 'card' || $payment_method == 'installment'){
            $card = preg_replace('/\s+/', '', $_POST['card_number']);
            if(strlen($card) < 16){
                $error = "Введите корректный номер карты (16 цифр)";
                $valid = false;
            }elseif(empty($_POST['card_holder'])){
                $error = "Введите имя владельца карты";
                $valid = false;
            }
        }

        if($valid && $payment_method == 'ewallet'){
            if(empty($_POST['ewallet_phone'])){
                $error = "Введите номер телефона кошелька";
                $valid = false;
            }
        }

        if($valid && $delivery_method == 'delivery' && empty($_POST['delivery_address'])){
            $error = "Введите адрес доставки";
            $valid = false;
        }

        if($valid){
            if($delivery_method == 'pickup'){
                $delivery_address = "Самовывоз: г. Омск, ул. 10 лет Октября, д. 127";
            }else{
                $delivery_address = $link->real_escape_string($_POST['delivery_address']);
            }

            $card_masked = '';
            $card_holder = '';
            if($payment_method == 'card' || $payment_method == 'installment'){
                $card = preg_replace('/\s+/', '', $_POST['card_number']);
                $card_masked = '**** **** **** ' . substr($card, -4);
                $card_holder = $link->real_escape_string($_POST['card_holder']);

                // Для рассрочки добавляем срок
                if($payment_method == 'installment' && isset($_POST['installment_months'])){
                    $card_holder .= ' (рассрочка ' . (int)$_POST['installment_months'] . ' мес.)';
                }
            }

            if($payment_method == 'ewallet'){
                $ewallet_type = isset($_POST['ewallet_type']) ? $link->real_escape_string($_POST['ewallet_type']) : 'YooMoney';
                $ewallet_phone = $link->real_escape_string($_POST['ewallet_phone']);
                $card_masked = $ewallet_type . ' ' . $ewallet_phone;
                $card_holder = '';
            }

            $phone = $link->real_escape_string($_POST['phone']);
            $comment = isset($_POST['comment']) ? $link->real_escape_string($_POST['comment']) : '';
            $promo_safe = $link->real_escape_string($promo_code_applied);

            $link->query("INSERT INTO `orders` (`user_id`, `total_price`, `delivery_method`, `payment_method`, `payment_card`, `payment_holder`, `delivery_address`, `phone`, `comment`, `promo_code`, `discount_amount`)
                VALUES (
                    '$user_id',
                    '$grand_total',
                    '$delivery_method',
                    '$payment_method',
                    '$card_masked',
                    '$card_holder',
                    '$delivery_address',
                    '$phone',
                    '$comment',
                    '$promo_safe',
                    '$discount_amount'
                )");

            $order_id = $link->insert_id;

            foreach($cart_data as $item){
                $link->query("INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `price`, `size`)
                    VALUES (
                        '$order_id',
                        '{$item['id']}',
                        '{$item['quantity']}',
                        '{$item['price']}',
                        '{$item['size']}'
                    )");
            }

            unset($_SESSION['cart']);
            unset($_SESSION['promo']);

            header("Location: orders.php?success=1");
            exit;
        }
    }

    $delivery_cost_display = $total >= 5000 ? 0 : 350;
    $discount_amount = round($total * $promo_discount / 100);
    $subtotal_display = $total + $delivery_cost_display;
    $grand_total_display = $subtotal_display - $discount_amount;

    include "components/header.php";
?>

<div class="container">
    <div class="breadcrumbs">
        <a href="index.php">Главная</a>
        <span>/</span>
        <a href="cart.php">Корзина</a>
        <span>/</span>
        <span>Оформление</span>
    </div>

    <div class="page-header">
        <h1>Оформление заказа</h1>
        <p>Заполните данные для доставки и оплаты</p>
    </div>

    <?php if(isset($error)){ ?>
        <div class="form-error"><?= $error ?></div>
    <?php } ?>

    <form action="" method="post">
        <div class="cart-layout">
            <div>
                <!-- СПОСОБ ПОЛУЧЕНИЯ -->
                <div class="form-card wide" style="max-width: 100%; margin-bottom: 24px;">
                    <h3>Способ получения</h3>
                    <div class="delivery-payment-options">
                        <label class="option-card selected">
                            <input type="radio" name="delivery_method" value="delivery" checked>
                            <div>
                                <div class="option-card-title">Курьерская доставка</div>
                                <div class="option-card-desc">По Омску, на следующий день</div>
                                <div class="option-card-price">350 ₽ (от 5000 ₽ — бесплатно)</div>
                            </div>
                        </label>
                        <label class="option-card">
                            <input type="radio" name="delivery_method" value="pickup">
                            <div>
                                <div class="option-card-title">Самовывоз</div>
                                <div class="option-card-desc">г. Омск, ул. 10 лет Октября, 127</div>
                                <div class="option-card-price">Бесплатно</div>
                            </div>
                        </label>
                    </div>
                </div>

              
                <div class="form-card wide" style="max-width: 100%; margin-bottom: 24px;">
                    <h3>Контактные данные</h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">ФИО получателя</label>
                            <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($current_user['fullname']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Телефон</label>
                            <input type="text" name="phone" id="phone" class="form-control" value="<?= htmlspecialchars($current_user['phone']) ?>" required>
                        </div>
                    </div>

                    <div class="form-group" id="addressField">
                        <label class="form-label">Адрес доставки</label>
                        <input type="text" name="delivery_address" class="form-control" value="<?= htmlspecialchars($current_user['address']) ?>" placeholder="г. Омск, ул. Ленина, д. 1, кв. 1" required>
                    </div>

                    <div class="alert alert-info" id="pickupAddress" style="display:none;">
                        <strong>Адрес самовывоза:</strong> г. Омск, ул. 10 лет Октября, д. 127 (этаж 1)<br>
                        <span style="font-size: 13px;">Часы работы: Пн–Вс с 10:00 до 21:00. Заказ будет готов в течение 2 часов.</span>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Комментарий к заказу</label>
                        <textarea name="comment" class="form-control" placeholder="Удобное время доставки, дополнительные пожелания..."></textarea>
                    </div>
                </div>

              
                <div class="form-card wide" style="max-width: 100%; margin-bottom: 24px;">
                    <h3>Способ оплаты</h3>
                    <div class="payment-options">
                        <label class="option-card selected">
                            <input type="radio" name="payment_method" value="card" checked>
                            <div>
                                <div class="option-card-title">Банковской картой</div>
                                <div class="option-card-desc">Visa, MasterCard, МИР</div>
                            </div>
                        </label>
                        <label class="option-card">
                            <input type="radio" name="payment_method" value="cash">
                            <div>
                                <div class="option-card-title">Наличными при получении</div>
                                <div class="option-card-desc">При доставке или самовывозе</div>
                            </div>
                        </label>
                        <label class="option-card">
                            <input type="radio" name="payment_method" value="ewallet">
                            <div>
                                <div class="option-card-title">Электронный кошелёк</div>
                                <div class="option-card-desc">ЮMoney, QIWI, WebMoney</div>
                            </div>
                        </label>
                        <label class="option-card">
                            <input type="radio" name="payment_method" value="installment">
                            <div>
                                <div class="option-card-title">Рассрочка</div>
                                <div class="option-card-desc">От 4 до 12 месяцев, без переплат</div>
                            </div>
                        </label>
                    </div>

              
                    <div id="installmentFields" style="display:none; margin-top: 24px; padding: 24px; border: 1px solid var(--color-border); border-radius: var(--radius-md); background: var(--color-bg);">
                        <h4 style="font-size: 17px; margin-bottom: 6px;">Оплата в рассрочку</h4>
                        <p style="font-size: 13px; color: var(--color-text-light); margin-bottom: 18px;">Первый платёж через 45 дней после оформления заказа</p>

                        <div style="display: flex; gap: 10px; margin-bottom: 20px;">
                            <label class="installment-month-btn selected">
                                <input type="radio" name="installment_months" value="4" checked>
                                <span>4 мес.</span>
                            </label>
                            <label class="installment-month-btn">
                                <input type="radio" name="installment_months" value="6">
                                <span>6 мес.</span>
                            </label>
                            <label class="installment-month-btn">
                                <input type="radio" name="installment_months" value="8">
                                <span>8 мес.</span>
                            </label>
                            <label class="installment-month-btn">
                                <input type="radio" name="installment_months" value="12">
                                <span>12 мес.</span>
                            </label>
                        </div>

                        <div style="margin-bottom: 8px;">
                            <span style="font-size: 24px; font-weight: 800;" id="installmentMonthly"><?= number_format(round($grand_total_display / 4), 0, '.', ' ') ?></span>
                            <span style="font-size: 16px; font-weight: 600;"> ₽ в месяц</span>
                        </div>
                        <div style="font-size: 13px; color: var(--color-text-light); margin-bottom: 16px;">Сразу оплата только доставки</div>

                        <div style="display: flex; justify-content: space-between; padding-top: 16px; border-top: 1px solid var(--color-border); font-size: 13px;">
                            <div>
                                <div style="font-weight: 700; color: var(--color-primary); font-size: 15px;"><?= number_format($delivery_cost_display, 0, '.', ' ') ?> ₽</div>
                                <div style="color: var(--color-text-light);">Доставка</div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-weight: 700; color: var(--color-primary); font-size: 15px;">Всего по рассрочке: <span id="installmentTotal"><?= number_format($grand_total_display, 0, '.', ' ') ?></span> ₽</div>
                                <div style="color: var(--color-text-light);">Первый платёж — через 45 дней</div>
                            </div>
                        </div>
                    </div>

                   
                    <div id="cardFields" style="margin-top: 24px; padding-top: 24px; border-top: 1px solid var(--color-border);">
                        <h4 style="font-size: 15px; margin-bottom: 16px;">Данные банковской карты</h4>

                        <div class="form-group">
                            <label class="form-label">Номер карты</label>
                            <input type="text" name="card_number" id="card_number" class="form-control" placeholder="0000 0000 0000 0000" maxlength="19">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Срок действия</label>
                                <input type="text" name="card_expiry" id="card_expiry" class="form-control" placeholder="ММ/ГГ" maxlength="5">
                            </div>
                            <div class="form-group">
                                <label class="form-label">CVV / CVC</label>
                                <input type="text" name="card_cvv" class="form-control" placeholder="000" maxlength="3" pattern="[0-9]{3}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Имя владельца (как на карте)</label>
                            <input type="text" name="card_holder" class="form-control" placeholder="IVAN PETROV" pattern="[A-Za-z\s]+">
                        </div>
                    </div>

                
                    <div id="ewalletFields" style="display:none; margin-top: 24px; padding-top: 24px; border-top: 1px solid var(--color-border);">
                        <h4 style="font-size: 15px; margin-bottom: 16px;">Данные электронного кошелька</h4>

                        <div class="form-group">
                            <label class="form-label">Тип кошелька</label>
                            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px;">
                                <label class="ewallet-type-btn selected">
                                    <input type="radio" name="ewallet_type" value="YooMoney" checked>
                                    <span>ЮMoney</span>
                                </label>
                                <label class="ewallet-type-btn">
                                    <input type="radio" name="ewallet_type" value="QIWI">
                                    <span>QIWI</span>
                                </label>
                                <label class="ewallet-type-btn">
                                    <input type="radio" name="ewallet_type" value="WebMoney">
                                    <span>WebMoney</span>
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Номер телефона, привязанный к кошельку</label>
                            <input type="text" name="ewallet_phone" id="ewallet_phone" class="form-control" placeholder="+7(___)-___-____">
                        </div>
                    </div>
                </div>
            </div>

           
            <div class="cart-summary">
                <h3>Ваш заказ</h3>

                <?php foreach($cart_data as $item){ ?>
                    <div class="summary-row" style="margin-bottom: 14px;">
                        <span><?= htmlspecialchars(mb_substr($item['name'], 0, 24)) ?>... (<?= $item['size'] ?>) × <?= $item['quantity'] ?></span>
                        <span><?= number_format($item['subtotal'], 0, '.', ' ') ?> ₽</span>
                    </div>
                <?php } ?>

                <div style="border-top: 1px solid var(--color-border); padding-top: 16px; margin-top: 16px;">
                    <div class="summary-row">
                        <span>Товары</span>
                        <span><?= number_format($total, 0, '.', ' ') ?> ₽</span>
                    </div>
                    <div class="summary-row">
                        <span>Доставка</span>
                        <span><?= $delivery_cost_display == 0 ? 'Бесплатно' : number_format($delivery_cost_display, 0, '.', ' ') . ' ₽' ?></span>
                    </div>

                    <?php if($promo_discount > 0){ ?>
                        <div class="summary-row discount-row">
                            <span>Скидка «<?= htmlspecialchars($promo_code_applied) ?>» (<?= $promo_discount ?>%)</span>
                            <span>− <?= number_format($discount_amount, 0, '.', ' ') ?> ₽</span>
                        </div>
                        <div class="summary-row subtotal-with-discount">
                            <span>Без скидки</span>
                            <span><?= number_format($subtotal_display, 0, '.', ' ') ?> ₽</span>
                        </div>
                    <?php } ?>

                    <div class="summary-row total">
                        <span>К оплате</span>
                        <span><?= number_format($grand_total_display, 0, '.', ' ') ?> ₽</span>
                    </div>
                </div>

                <input type="hidden" id="grandTotalValue" value="<?= $grand_total_display ?>">
                <button type="submit" name="place_order" value="1" class="btn btn-accent btn-block btn-lg">Оформить заказ</button>
                <a href="cart.php" class="btn btn-outline-dark btn-block" style="margin-top: 8px;">Назад в корзину</a>
            </div>
        </div>
    </form>
</div>

<?php include "components/footer.php"; ?>
