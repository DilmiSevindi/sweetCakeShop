<?php

include "connection.php";

$fname = $_POST["fn"];
$lname = $_POST["ln"];
$email = $_POST["e"];
$username = $_POST["un"];
$password = $_POST["pw"];
$mobile = $_POST["m"];
$gender = $_POST["g"];

if (empty($fname)) {
    echo ("Enter Your First Name");
} elseif (strlen($fname) > 45) {
    echo ("First Name must have less than 45 characters");
} elseif (empty($lname)) {
    echo ("Enter Your last Name");
} elseif (strlen($lname) > 45) {
    echo ("last Name must have less than 45 characters");
} elseif (empty($email)) {
    echo ("Enter your email");
} elseif (strlen($email) > 100) {
    echo ("Email must have less than 100 characters");
} elseif (!FILTER_VAR($email, FILTER_VALIDATE_EMAIL)) {
    echo ("Invalid email address");
} elseif (empty($username)) {
    echo ("Enter your username");
} elseif (strlen($username) > 30) {
    echo ("Username must have less than 30 characters");
} else if (empty($password)) {
    echo ("Enter your password");
} elseif (strlen($password) < 5 || strlen($password) > 20) {
    echo ("Password must be between 5-20 characters");
} elseif (empty($mobile)) {
    echo ("Enter your mobile numbert");
} elseif (strlen($mobile) != 10) {
    echo ("mobile must contain 10 characters");
} elseif (!preg_match("/07[1,2,4,5,6,7,8][0-9]/", $mobile)) {
    echo ("Invalid mobile number");
} elseif (empty($gender)) {
    echo ("Select your gender");
} else {

    $rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $email . "' OR `mobile`='" . $mobile . "'");

    $num = $rs->num_rows;

    if ($num > 0) {
        echo ("Your email address or mobile number already exsist");
    } else {
        $d = new DateTime();
        $tz = new DateTimeZone("Asia/Colombo");
        $date = $d->format("Y-m-d H:i:s");

        Database::iud("INSERT INTO `user` (`fname`,`lname`,`email`,`username`,`password`,`mobile`,`joined_date`,
        `gender_id`,`user_type_id`) VALUES('" . $fname . "','" . $lname . "','" . $email . "','" . $username . "','" . $password . "',
        '" . $mobile . "','" . $date . "','" . $gender . "','2')");

        echo("Success");
    }
}
