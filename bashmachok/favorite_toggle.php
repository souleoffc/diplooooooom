<?php
    include "components/core.php";

    if(!isset($_SESSION['user'])){
        echo json_encode(['status' => 'auth_required']);
        exit;
    }

    $user_id = (int)$_SESSION['user']['id'];
    $product_id = (int)$_POST['product_id'];

    $check = $link->query("SELECT * FROM `favorites`
        WHERE `user_id` = $user_id AND `product_id` = $product_id");

    if($check->num_rows > 0){
        $link->query("DELETE FROM `favorites`
            WHERE `user_id` = $user_id AND `product_id` = $product_id");
        $status = "removed";
    }else{
        $link->query("INSERT INTO `favorites` (`user_id`, `product_id`)
            VALUES ('$user_id', '$product_id')");
        $status = "added";
    }

    $count_q = $link->query("SELECT COUNT(*) AS `cnt` FROM `favorites` WHERE `user_id` = $user_id");
    $count = $count_q->fetch_assoc()['cnt'];

    echo json_encode([
        'status' => $status,
        'fav_count' => (int)$count
    ]);
?>
