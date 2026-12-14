<?php

include "connection.php";
$cartId = $_POST["c"];
$newQty = $_POST["q"];
//echo($newQty);

$rs = Database::search("SELECT * FROM `cart` INNER JOIN `product` 
ON `cart`.`product_product_id` = `product`.`product_id` 
WHERE `cart`.`cart_id` = '" . $cartId . "'");

$num = $rs->num_rows;

if ($num > 0) {
    //Cart item found
    $d = $rs->fetch_assoc();
    
    //Update query
    Database::iud("UPDATE `cart` SET `cart_qty` = '".$newQty."' WHERE `cart_id` = '".$cartId."'");
    echo("Success");


} else {
    echo ("Cart Item Not Found");
}
?>