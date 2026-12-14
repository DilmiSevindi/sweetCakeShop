<?php

include "connection.php";

$shape = $_POST["s"];

if(empty($shape)){
    echo("Enter your shape name");
}elseif(strlen($shape)>45){
    echo("shape name must have less than 45 characters");
}else{
    
    $rs = Database::search("SELECT *  FROM `shape` WHERE `shape_name`='".$shape."'");
    $num = $rs->num_rows;
    // echo($num);
    if ($num > 0) {
        echo("Your shape name is already exsist.");
    }else{
        Database::iud("INSERT INTO `shape`(`shape_name`) VALUES('".$shape."')");
        echo("success");
    }
    
}


?>