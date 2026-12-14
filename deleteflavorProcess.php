<?php

include "connection.php";

$flavor_id = $_GET["fd"];

Database::iud("DELETE FROM `flavor` WHERE `flavor_id`='".$flavor_id."'");

echo("success");

?>