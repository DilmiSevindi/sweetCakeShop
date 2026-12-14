<?php

include "connection.php";

$category = $_POST["c"];
$shape = $_POST["s"];
$flavor = $_POST["f"];
$title = $_POST["t"];
$weight = $_POST["w"];
$price = $_POST["p"];
$toColombo = $_POST["toc"];
$outOfColombo = $_POST["ouc"];
$description = $_POST["d"];

if($category == 0){
    echo("Enter Your Category");
}elseif($shape ==0){
    echo("Enter your Shape");
}elseif($flavor == 0){
    echo("Enter Flavor");
}elseif(empty($title)){
    echo("Enter your product title");
}elseif(strlen($title)>50){
    echo("Product title must have less than 50 characters");
}elseif(empty($weight)){
    echo("Enter your product weight");
}elseif(empty($price)){
    echo("Enter your product price");
}elseif(empty($toColombo)){
    echo("Enter Delivery Price within Colombo");
}elseif(empty($outOfColombo)){
    echo("Enter Delivery Price out of Colombo");
}elseif(empty($description)){
    echo("Enter Description");
}elseif(strlen($description)>100){
    echo("Product description must have less than 100 characters");
}elseif(empty($_FILES["img"])){
    echo("Enter your Image");
}else{
    
    $rs = Database::search("SELECT * FROM `product` WHERE `title`='".$title."'");
    $num = $rs->num_rows;
    // echo($num);

    if($num>0){
        echo("This Product already exsist");
    }else{
        $path = "resources/proimg//".uniqid().".png";
        move_uploaded_file($_FILES["img"]["tmp_name"],$path);

        $d = new DateTime();
        $tz = new DateTimeZone("Asia/Colombo");
        $d->setTimezone($tz);
        $date = $d->format("Y-m-d H:i:s");

        Database::iud("INSERT INTO `product`(`title`,`price`,`weight`,`path`,`dilivery_fee_colombo`,`delivery_fee_other`,
        `date_time`,`description`,`category_cat_id`,`flavor_flavor_id`,`shape_shape_id`) VALUES('".$title."','".$price."',
        '".$weight."','".$path."','".$toColombo."','".$outOfColombo."','".$date."','".$description."','".$category."',
        '".$flavor."','".$shape."')");

        echo("success");
    }


}



?>