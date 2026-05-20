<?php
    include "components/core.php";

    $code = isset($_POST['code']) ? trim($_POST['code']) : '';
    $code_safe = $link->real_escape_string($code);

    $promo = $link->query("SELECT * FROM `promo_codes`
        WHERE `code` = '$code_safe' AND `is_active` = 1");

    if($promo->num_rows > 0){
        $p = $promo->fetch_assoc();
        $_SESSION['promo'] = [
            'code' => $p['code'],
            'discount' => (int)$p['discount_percent']
        ];
        echo json_encode([
            'status' => 'ok',
            'code' => $p['code'],
            'discount' => (int)$p['discount_percent']
        ]);
    }else{
        echo json_encode(['status' => 'not_found']);
    }
?>
