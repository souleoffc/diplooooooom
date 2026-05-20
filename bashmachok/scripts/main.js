$(document).ready(function(){

    // ========== МАСКИ ВВОДА ==========
    try {
        if(typeof $.fn.mask === 'function'){
            if($("#phone").length){ $("#phone").mask("+7(999)-999-9999"); }
            if($("#card_number").length){ $("#card_number").mask("9999 9999 9999 9999"); }
            if($("#card_expiry").length){ $("#card_expiry").mask("99/99"); }
            if($("#ewallet_phone").length){ $("#ewallet_phone").mask("+7(999)-999-9999"); }
        }
    } catch(e){}

    // ========== ВЫБОР РАЗМЕРА ==========
    $(document).on("click", ".size-option", function(e){
        $(".size-option").removeClass("selected");
        $(this).addClass("selected");
        $(".size-option").find("input[type=radio]").prop("checked", false);
        $(this).find("input[type=radio]").prop("checked", true);
    });

    // ========== СЛАЙДЕР ==========
    var $slider = $("#slider");
    if($slider.length){
        var currentSlide = 0;
        var $sliderTrack = $("#sliderTrack");
        var $slides = $slider.find(".slide");
        var slideCount = $slides.length;
        var $sliderDots = $(".slider-dot");
        var autoSlideInterval = null;

        function goToSlide(n){
            if(slideCount === 0) return;
            currentSlide = ((n % slideCount) + slideCount) % slideCount;
            $sliderTrack.css("transform", "translateX(-" + (currentSlide * 100) + "%)");
            $sliderDots.removeClass("active");
            $sliderDots.eq(currentSlide).addClass("active");
        }

        function nextSlide(){ goToSlide(currentSlide + 1); }
        function prevSlide(){ goToSlide(currentSlide - 1); }

        function startAuto(){
            stopAuto();
            autoSlideInterval = setInterval(nextSlide, 6000);
        }

        function stopAuto(){
            if(autoSlideInterval){ clearInterval(autoSlideInterval); autoSlideInterval = null; }
        }

        $("#sliderNext").on("click", function(e){ e.preventDefault(); nextSlide(); startAuto(); });
        $("#sliderPrev").on("click", function(e){ e.preventDefault(); prevSlide(); startAuto(); });
        $(".slider-dot").on("click", function(e){
            e.preventDefault();
            var idx = parseInt($(this).attr("data-slide"), 10);
            goToSlide(idx);
            startAuto();
        });

        if(slideCount > 1){ startAuto(); }
    }

    // ========== ПОИСКОВАЯ ПАНЕЛЬ ==========
    $("#searchToggle").on("click", function(e){
        e.preventDefault();
        $("#searchPanel").toggleClass("open");
        if($("#searchPanel").hasClass("open")){
            setTimeout(function(){ $("#searchPanel .search-input").focus(); }, 200);
        }
    });

    // ========== ПЕРЕСЧЁТ КОРЗИНЫ ==========
    function recalcCart(){
        var total = 0;
        var totalQty = 0;

        $(".cart-item").each(function(){
            var $row = $(this);
            var price = parseFloat($row.attr("data-price")) || 0;
            var qty = parseInt($row.find(".cart-qty-input").val(), 10) || 1;
            if(qty < 1){ qty = 1; $row.find(".cart-qty-input").val(1); }
            var sub = price * qty;
            $row.find(".cart-item-price").text(sub.toLocaleString("ru-RU") + " ₽");
            total += sub;
            totalQty += qty;
        });

        var deliveryMethod = $("input[name='delivery_method']:checked").val() || "delivery";
        var delivery = 0;
        if(deliveryMethod === "delivery"){
            delivery = total >= 5000 ? 0 : 350;
        }

        var discountPercent = parseFloat($("#promoDiscount").val()) || 0;
        var discount = Math.round(total * discountPercent / 100);

        var subtotal = total + delivery;
        var grandTotal = subtotal - discount;

        $(".js-cart-total-qty").text(totalQty);
        $(".js-cart-subtotal").text(total.toLocaleString("ru-RU") + " ₽");
        $(".js-cart-delivery").text(delivery === 0 ? "Бесплатно" : delivery.toLocaleString("ru-RU") + " ₽");

        if(discount > 0){
            $(".js-cart-discount-row").show();
            $(".js-cart-discount-percent").text(discountPercent); // ОБНОВЛЯЕМ ПРОЦЕНТ
            $(".js-cart-discount").text("− " + discount.toLocaleString("ru-RU") + " ₽");
            $(".js-cart-subtotal-strikethrough").show();
            $(".js-cart-subtotal-strikethrough-value").text(subtotal.toLocaleString("ru-RU") + " ₽");
        }else{
            $(".js-cart-discount-row").hide();
            $(".js-cart-subtotal-strikethrough").hide();
        }

        $(".js-cart-grand-total").text(grandTotal.toLocaleString("ru-RU") + " ₽");

        if(total >= 5000 || deliveryMethod === "pickup"){
            $(".js-free-shipping-info").hide();
        }else{
            $(".js-free-shipping-info").show();
            $(".js-free-shipping-amount").text((5000 - total).toLocaleString("ru-RU") + " ₽");
        }

        var cartData = {};
        $(".cart-item").each(function(){
            var key = $(this).attr("data-key");
            var qty = parseInt($(this).find(".cart-qty-input").val(), 10) || 1;
            cartData[key] = qty;
        });

        $.ajax({ url: "cart_update.php", method: "POST", data: { cart: cartData } });
    }

    // Кнопки +/-
    $(document).on("click", ".cart-qty-plus", function(){
        var $input = $(this).siblings(".cart-qty-input");
        var val = parseInt($input.val(), 10) || 1;
        $input.val(val + 1);
        recalcCart();
    });

    $(document).on("click", ".cart-qty-minus", function(){
        var $input = $(this).siblings(".cart-qty-input");
        var val = parseInt($input.val(), 10) || 1;
        if(val > 1){ $input.val(val - 1); recalcCart(); }
    });

    $(document).on("input change", ".cart-qty-input", function(){
        var val = parseInt($(this).val(), 10);
        if(isNaN(val) || val < 1){ $(this).val(1); }
        recalcCart();
    });

    // ========== ИЗБРАННОЕ ==========
    $(document).on("click", ".favorite-btn", function(e){
        e.preventDefault();
        e.stopPropagation();
        var $btn = $(this);
        var productId = $btn.attr("data-id");

        $.ajax({
            url: "favorite_toggle.php",
            method: "POST",
            data: { product_id: productId },
            dataType: "json",
            success: function(res){
                if(res.status === "added"){
                    $btn.addClass("active");
                    $btn.find("svg").attr("fill", "currentColor");
                }else if(res.status === "removed"){
                    $btn.removeClass("active");
                    $btn.find("svg").attr("fill", "none");
                }else if(res.status === "auth_required"){
                    window.location.href = "login.php";
                    return;
                }
                if(typeof res.fav_count !== "undefined"){
                    var $badge = $(".header-icon-btn[title='Избранное'] .header-icon-badge");
                    if(res.fav_count > 0){
                        if($badge.length){ $badge.text(res.fav_count); }
                        else{ $(".header-icon-btn[title='Избранное']").append('<span class="header-icon-badge">'+res.fav_count+'</span>'); }
                    }else{
                        $badge.remove();
                    }
                }
            },
            error: function(){ alert("Ошибка при сохранении. Проверьте, что вы вошли в аккаунт."); }
        });
    });

    // ========== ПРОМОКОД ==========
    $(document).on("click", "#applyPromo", function(e){
        e.preventDefault();
        var code = $("#promoInput").val().trim().toUpperCase();
        if(code === "") return;

        $.ajax({
            url: "promo_apply.php",
            method: "POST",
            data: { code: code },
            dataType: "json",
            success: function(res){
                if(res.status === "ok"){
                    $("#promoDiscount").val(res.discount);
                    $("#promoCodeApplied").val(res.code);
                    $(".js-promo-input-block").hide();
                    $(".js-promo-applied-block").show()
                        .find(".js-promo-applied-text").text(res.code + " — скидка " + res.discount + "%");
                    recalcCart();
                }else{
                    alert("Промокод не найден или недействителен");
                }
            },
            error: function(){ alert("Ошибка проверки промокода"); }
        });
    });

    $(document).on("click", ".remove-promo", function(e){
        e.preventDefault();
        $("#promoDiscount").val("0");
        $("#promoCodeApplied").val("");
        $("#promoInput").val("");
        $(".js-promo-applied-block").hide();
        $(".js-promo-input-block").show();
        recalcCart();
    });

    // ========== ВЫБОР КАРТОЧЕК ОПЛАТЫ/ДОСТАВКИ ==========
    $(document).on("click", ".option-card", function(e){
        var $card = $(this);
        var $radio = $card.find("input[type=radio]");
        if(!$radio.length) return;
        var name = $radio.attr("name");

        $(".option-card").each(function(){
            var $thisRadio = $(this).find("input[type=radio]");
            if($thisRadio.attr("name") === name){
                $(this).removeClass("selected");
            }
        });

        $card.addClass("selected");
        $radio.prop("checked", true).trigger("change");
    });

    // ========== ПОЛЯ ОПЛАТЫ — ПОКАЗ В ЗАВИСИМОСТИ ОТ СПОСОБА ==========
    $(document).on("change", "input[name='payment_method']", function(){
        var val = $(this).val();

        // Сбрасываем всё
        $("#cardFields").hide();
        $("#ewalletFields").hide();
        $("#installmentFields").hide();

        if(val === "card"){
            $("#cardFields").show();
        }else if(val === "ewallet"){
            $("#ewalletFields").show();
        }else if(val === "installment"){
            $("#installmentFields").show();
            $("#cardFields").show(); // для рассрочки нужна карта
            updateInstallmentMonthly();
        }
    });

    // ========== РАССРОЧКА: ВЫБОР СРОКА ==========
    $(document).on("click", ".installment-month-btn", function(){
        $(".installment-month-btn").removeClass("selected");
        $(this).addClass("selected");
        $(this).find("input[type=radio]").prop("checked", true);
        updateInstallmentMonthly();
    });

    function updateInstallmentMonthly(){
        var total = parseFloat($("#grandTotalValue").val()) || 0;
        var months = parseInt($("input[name='installment_months']:checked").val(), 10) || 4;
        var monthly = Math.round(total / months);
        $("#installmentMonthly").text(monthly.toLocaleString("ru-RU"));
        $("#installmentTotal").text(total.toLocaleString("ru-RU"));
    }

    // ========== ЭЛ. КОШЕЛЁК: ВЫБОР ТИПА ==========
    $(document).on("click", ".ewallet-type-btn", function(){
        $(".ewallet-type-btn").removeClass("selected");
        $(this).addClass("selected");
        $(this).find("input[type=radio]").prop("checked", true);
    });

    // ========== АДРЕС/САМОВЫВОЗ ==========
    $(document).on("change", "input[name='delivery_method']", function(){
        if($(this).val() === "pickup"){
            $("#addressField").hide();
            $("#addressField input").prop("required", false);
            $("#pickupAddress").show();
        }else{
            $("#addressField").show();
            $("#addressField input").prop("required", true);
            $("#pickupAddress").hide();
        }
        if($(".cart-item").length){ recalcCart(); }
    });

    // ========== КОПИРОВАНИЕ ПРОМОКОДА ==========
    $(document).on("click", ".promo-code-tag", function(){
        var $tag = $(this);
        var code = $tag.attr("data-code");
        if(navigator.clipboard){ navigator.clipboard.writeText(code); }
        var $first = $tag.find("span").first();
        var oldText = $first.text();
        $first.text("Скопировано!");
        setTimeout(function(){ $first.text(oldText); }, 1500);
    });

});
