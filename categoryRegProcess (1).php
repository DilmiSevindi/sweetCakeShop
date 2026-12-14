<?php

include "connection.php";

$category = $_POST["c"];

if(empty($category)){
    echo("Enter your category name");
}elseif(strlen($category)>60){
    echo("category must have less than 60 characters");
}else{
    
    $rs = Database::search("SELECT *  FROM `category` WHERE `cat_name`='".$category."'");
    $num = $rs->num_rows;
    // echo($num);
    if ($num > 0) {
        echo("Your category name is already exsist.");
    }else{
        Database::iud("INSERT INTO `category`(`cat_name`) VALUES('".$category."')");
        echo("success");
    }
    
}

?>