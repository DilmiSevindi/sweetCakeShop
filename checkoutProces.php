<?php

include "connection.php";
session_start();
$user = $_SESSION["a"];

if (isset($_POST["payment"])) {

    $payment = json_decode($_POST["payment"], true);

    $date = new DateTime();
    $date->setTimezone(new DateTimeZone("Asia/Colombo"));
    $time = $date->format("Y-m-d H-i-s");

    Database::iud("INSERT INTO `order_history` (`order_id`,`order_date`,`amount`,`user_id`)
    VALUES ('" . $payment["order_id"] . "','" . $time . "','" . $payment["amount"] . "','" . $user["id"] . "')");

    $orderHistoryId = Database::$connection->insert_id;

    $rs = Database::search("SELECT * FROM `cart` WHERE `user_id` = '" . $user["id"] . "'");
    $num = $rs->num_rows;

    for ($i = 0; $i < $num; $i++) {
        $d = $rs->fetch_assoc();

        Database::iud("INSERT INTO `order_item` (`oi_qty`,`order_history_ohid`,`product_product_id`)
        VALUES ('" . $d["cart_qty"] . "','" . $orderHistoryId . "','" . $d["product_product_id"] . "')");

        $rs2 = Database::search("SELECT * FROM `product` WHERE `product_id` = '" . $d["product_product_id"] . "'");
        $d2 = $rs2->fetch_assoc();

        

    }

    Database::iud("DELETE FROM `cart` WHERE `user_id` = '".$user["id"]."'");
    // echo ("Success");

   $order = array();
   $order["resp"] = "Success";
   $order["order_id"] = $orderHistoryId;

   echo json_encode ($order);

}


?>