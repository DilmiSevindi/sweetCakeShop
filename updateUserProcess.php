<?php

include "connection.php";
session_start();
$user = $_SESSION["a"];

$fname = $_POST["f"];
$lname = $_POST["l"];
$email = $_POST["e"];
$username = $_POST["u"];
$mobile = $_POST["m"];
$no = $_POST["n"];
$line1 = $_POST["l1"];
$line2 = $_POST["l2"];

//echo($fname);

if (empty($fname)) {
    echo ("Please enter your First Name!");
} else if (strlen($fname) > 20) {
    echo ("First Name must have LESS THAN 20 characters!");
} else if (empty($lname)) {
    echo ("Please enter your Last Name!");
} else if (strlen($lname) > 20) {
    echo ("Last Name must have LESS THAN 20 characters!");
} else if (empty($email)) {
    echo ("Please enter your Email address!");
} else if (strlen($email) > 100) {
    echo ("Email must have LESS THAN 100 characters!");
} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo ("Invalid Email address!");
} else if (empty($username)) {
    echo ("Please enter your User Name!");
} else if (strlen($username) > 30) {
    echo ("User Name must have LESS THAN 20 characters!");
}else if (empty($mobile)) {
    echo ("Please enter your Mobile Number!");
} else if (strlen($mobile) != 10) {
    echo ("Mobile Number must contain 10 characters");
} else if (!preg_match("/07[0,1,2,4,5,6,7,8][0-9]/", $mobile)) {
    echo ("Invalid Mobile Number!");
} else if (empty($no)) {
    echo ("Please enter your Address No");
} else if (strlen($no) > 10) {
    echo ("Address No must have LESS THAN 10 characters!");
} else if (empty($line1)) {
    echo ("Please enter your Address Line 1!");
} else if (strlen($line1) > 50) {
    echo ("Address Line 1 must have LESS THAN 50 characters!");
} else if (empty($line2)) {
    echo ("Please enter your Address Line 2!");
} else if (strlen($line2) > 50) {
    echo ("Address Line 2 must have LESS THAN 50 characters!");
} else {

    // Update Query
    Database::iud("UPDATE `user` SET `fname` = '" . $fname . "',`lname` = '" . $lname . "',`email` = '" . $email . "',`username` ='".$username."',
    `mobile` = '" . $mobile . "',`no` = '" . $no . "',`line01` = '" . $line1 . "',`line02` = '" . $line2 . "' 
    WHERE `id` = '" . $user["id"] . "'");

    $rs = Database::search("SELECT * FROM `user` WHERE `id` = '".$user["id"]."'");
    $d = $rs->fetch_assoc();
    $_SESSION["a"] = $d;

    echo ("Update Successfully");
  
}

?>