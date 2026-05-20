<?php
    include "components/core.php";

    if(isset($_POST['cart']) && is_array($_POST['cart'])){
        foreach($_POST['cart'] as $key => $qty){
            $qty = (int)$qty;
            if($qty < 1) $qty = 1;
            if(isset($_SESSION['cart'][$key])){
                $_SESSION['cart'][$key]['quantity'] = $qty;
            }
        }
    }

    echo json_encode(['status' => 'ok']);
?>
