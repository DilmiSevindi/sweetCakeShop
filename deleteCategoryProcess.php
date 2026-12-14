<?php

include "connection.php";

$categoryId = $_GET["cid"];

Database::iud("DELETE FROM `category` WHERE `cat_id`='".$categoryId."'");

echo("success");

?>