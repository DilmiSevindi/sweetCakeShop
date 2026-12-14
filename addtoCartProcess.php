<?php

include "connection.php";
session_start();

$user = $_SESSION["a"];
$productId = $_POST["p"];
$qty = $_POST["q"];

// echo ($productId);

$rs = Database::search("SELECT * FROM `product` WHERE `product_id` = '" . $productId . "'");
$num = $rs->num_rows;

if ($num > 0) {

    $rs2 = Database::search("SELECT * FROM `cart` WHERE `user_id` = '" . $user["id"] . "' AND `product_product_id` = '" . $productId . "'");
    $num2 = $rs2->num_rows;

    if ($num2 > 0) {
        //Update
        $d2 = $rs2->fetch_assoc();
        $newQty = $qty + $d2["cart_qty"];

        //update query
        Database::iud("UPDATE `cart` SET `cart_qty` = '" . $newQty . "' WHERE `cart_id` ='" . $d2["cart_id"] . "'");
        echo ("Cart item Updated successfully");
    } else {
        //Insert
        Database::iud("INSERT INTO `cart` (`cart_qty`,`user_id`,`product_product_id`) VALUES ('" . $qty . "','" . $user["id"] . "','" . $productId . "')");
        echo ("Cart Item added successfully");
    }
} else {
    echo ("Stock is not found");
}
