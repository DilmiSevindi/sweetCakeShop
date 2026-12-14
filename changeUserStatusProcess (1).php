<?php

include "connection.php";

$user_id = $_GET["uid"];

$user_rs = Database::search("SELECT * FROM `user` WHERE `id`='".$user_id."'");
$num = $user_rs->num_rows;

if($num == 1){
    //change user status
    $ud = $user_rs->fetch_assoc();
    $status = $ud["status"];

    if($status == 1){
        Database::iud("UPDATE `user` SET `status`='0' WHERE `id`='".$user_id."'");
        echo("deactivate");
    }

    if ($status == 0) {
        Database::iud("UPDATE `user` SET `status`='1' WHERE `id`='".$user_id."'");
        echo("activate");
    }

}else{
    echo("Somthing went wrong.Please try again later");
}

?>