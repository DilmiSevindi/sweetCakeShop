<?php

require "connection.php";

$email = $_POST["e"];
$new_pw = $_POST["np"];
$retype_pw = $_POST["rnp"];
$v_code = $_POST["vc"];

if(empty($email)){
    echo("Please enter your email address");
}elseif(empty($new_pw)){
    echo("Please enter your new password");
}elseif(strlen($new_pw)<5 || strlen($new_pw)>20){
    echo("Invalid new password");
}elseif(empty($retype_pw)){
    echo("Please retype your new password");
}elseif ($new_pw!=$retype_pw) {
    echo("password does not match");
}elseif (empty($v_code)) {
    echo("Please enter your verification code");
}else{
    $rs = Database::search("SELECT * FROM `user` WHERE `email`='".$email."' AND `verificationCode`= '".$v_code."'");

    $n = $rs->num_rows;


    if($n == 1){
        Database::iud("UPDATE `user` SET `password` = '".$new_pw."' WHERE `verificationCode`= '".$v_code."' ");
        
        echo("success");
    }else{
        echo("Invalid Password");
    }


}

?>