<?php

session_start();
include "connection.php";

$username = $_POST["us"];
$password = $_POST["pw"];

if(empty($username)){
    echo("Enter your username");
}elseif(strlen($username)>30){
    echo("Username must have less than 30 characters");
}elseif(empty($password)){
    echo("enter your password");
}elseif(strlen($password)<5 || strlen($password)>20){
    echo("password must have between 5-20 characters");
}else{
    $rs = Database::search("SELECT * FROM `user` WHERE `username`='".$username."' AND `password`='".$password."'");
    $num = $rs->num_rows;
    
    if($num == 1){
        $d=$rs->fetch_assoc();

        if($d["user_type_id"]==1){
            echo("success");
            $_SESSION["u"] = $d;
        }else{
            echo("You don't have admin account");
        }

    }else{
        echo("Invalid Username and Password");
    }
}

?>