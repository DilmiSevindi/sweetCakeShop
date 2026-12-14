<?php

session_start();
include "connection.php";
$productData = $_SESSION["p"];

$title = $_POST["t"];
$price = $_POST["p"];
$toColombo = $_POST["toc"];
$outOfColombo = $_POST["ouc"];
$description = $_POST["d"];

if (empty($title)) {
    echo ("Enter your product title");
} elseif (strlen($title) > 50) {
    echo ("Product title must have less than 50 characters");
} elseif (empty($price)) {
    echo ("Enter your product price");
} elseif (empty($toColombo)) {
    echo ("Enter Delivery Price within Colombo");
} elseif (empty($outOfColombo)) {
    echo ("Enter Delivery Price out of Colombo");
} elseif (empty($description)) {
    echo ("Enter Description");
} elseif (strlen($description) > 100) {
    echo ("Product description must have less than 100 characters");
} else {
    $rs = Database::search("SELECT * FROM `product` WHERE `product_id`='" . $productData['product_id'] . "'");
    $num = $rs->num_rows;

    if ($num == 1) {

        Database::iud("UPDATE `product` SET `title`='" . $title . "', `price`='" . $price . "',
        `dilivery_fee_colombo`='" . $toColombo . "',`delivery_fee_other`='" . $outOfColombo . "', `description`='" . $description . "' 
        WHERE `product_id`='" . $productData['product_id'] . "'");

        echo ("success");
    } else {
        echo ("Something went wrong");
    }
}
