<?php

session_start();
include "connection.php";

$productId = $_GET["pid"];

$rs = Database::search("SELECT * FROM `product` WHERE `product_id`='".$productId."'");
$num = $rs->num_rows;

if ($num == 1) {
    $productData = $rs->fetch_assoc();
    $_SESSION["p"] = $productData;
    echo("success");
}else{
    echo("Something went wrong");
}

?>