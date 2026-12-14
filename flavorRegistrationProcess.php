<?php

require "connection.php";

$flavor = $_POST["fl"];

if(empty($flavor)){
    echo("Enter your flavor name");
}elseif(strlen($flavor)>45){
    echo("sub category must have less than 45 characters");
}else{
    $rs = Database::search("SELECT * FROM `flavor` 
    WHERE `flavor_name`='".$flavor."'");

    $num = $rs->fetch_assoc();
    if($num >0){
        echo("your flavor name is already exists");
    }else{
        Database::iud("INSERT INTO `flavor`(`flavor_name`) 
        VALUES('".$flavor."')");
        echo("success");

    }
   
}
?>