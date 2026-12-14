<?php

include "connection.php";

$shape = $_GET["s"];

Database::iud("DELETE FROM `shape` WHERE `shape_id`='".$shape."'");

echo("success");


?>