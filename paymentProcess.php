<?php

include "connection.php";
session_start();
$user = $_SESSION["a"];

$productList = array();
$qtyList = array();

if (isset($_POST["cart"]) && $_POST["cart"] == "true") {
    //from cart
    $rs = Database::search("SELECT * FROM `cart` WHERE `user_id` = '" . $user["id"] . "'");
    $num = $rs->num_rows;

    // echo($num);

    for ($i = 0; $i < $num; $i++) {
        $d = $rs->fetch_assoc();

        $productList[] = $d["product_product_id"];
        $qtyList[] = $d["cart_qty"];
    }
} else {
    //buy Now
    $productList[] = $_POST["pId"];
    $qtyList[] = $_POST["qty"];
}

$merchantId = "1222350";
$merchantSecret = "MTg0ODcxNTk0NDI1NzE2MjQ5MjUzMzM2MDQ5MzU0MTIyODI0NjgwOA==";
$items = "";
$netTotal = 0;
$currency = "LKR";
$oderId = uniqid();

for ($i = 0; $i < sizeof($productList); $i++) {
    $rs2 = Database::search("SELECT * FROM `product` WHERE `product`.`product_id` = '" . $productList[$i] . "'");

    $d2 = $rs2->fetch_assoc();

    $items .= $d2["title"];

    if ($i != sizeof($productList) - 1) {
        $items .= ", ";
    }

    $netTotal += (intval($d2["price"]) * intval($qtyList[$i]));
}

//Delivary fee
$netTotal += 500;

$hash = strtoupper(
    md5(
        $merchantId . 
        $oderId . 
        number_format($netTotal, 2, '.', '') . 
        $currency .  
        strtoupper(md5($merchantSecret)) 
    ) 
);

$payment = array();
$payment["sandbox"] = true;
$payment["merchant_id"] = $merchantId;
$payment["first_name"] = $user["fname"];
$payment["last_name"] = $user["lname"];
$payment["email"] = $user["email"];
$payment["phone"] = $user["mobile"];
$payment["address"] = $user["no"] . "," . $user["line01"];
$payment["city"] = $user["line02"];
$payment["country"] = "Sri Lanka";
$payment["order_id"] = $oderId;
$payment["items"] = $items;
$payment["currency"] = $currency;
$payment["amount"] = number_format($netTotal, 2, '.', '');
$payment["hash"] = $hash;
$payment["return_url"] = "";
$payment["cancel_url"] = "";
$payment["notify_url"] = "";

echo json_encode($payment);

