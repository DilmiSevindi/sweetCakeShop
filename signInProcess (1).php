<?php

session_start();
include "connection.php";

$email = $_POST["e"];
$password = $_POST["pw"];
$rememberMe = $_POST["rm"];

if(empty($email)){
    echo("Enter your email");
}elseif(strlen($email)>100){
    echo("email must have less than 30 characters");
}elseif(empty($password)){
    echo("Enter your password");
}elseif(strlen($password)<5 || strlen($password)>20){
    echo("Invalid Password");
}else{
    $rs = Database::search("SELECT * FROM `user` WHERE `email`='".$email."' AND `password`='".$password."' AND `status`='1'");
    $num = $rs->num_rows;

    if($num == 1){
        echo("success");
        $d = $rs->fetch_assoc();
        $_SESSION["a"] = $d;

        if($rememberMe == "on"){
            setcookie("email",$email,time()+(60*60*24*365));
            setcookie("password",$password,time()+(60*60*24*365));
        }else{
            setcookie("username","",-1);
            setcookie("password","",-1);
        }
 

    }else{
        echo("Invalid Username or Password");
    }
}


?>