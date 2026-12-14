<?php

include "connection.php";
$productId = $_GET["s"];


if (isset($productId)) {
    $q = "SELECT *FROM `product`
    INNER JOIN `category` ON `product`.`category_cat_id` = `category`.`cat_id`
    INNER JOIN `flavor` ON `product`.`flavor_flavor_id` = `flavor`.`flavor_id`
    INNER JOIN `shape` ON `product`.`shape_shape_id` = `shape`.`shape_id`
    WHERE `product`.`product_id` ='" . $productId . "'";

    $rs = Database::search($q);
    $d = $rs->fetch_assoc();

?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Single Product View</title>

        <link rel="icon" href="resources/images/cupcakefavco.png" />
        <link rel="stylesheet" href="bootstrap.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
        <link rel="stylesheet" href="style.css" />

    </head>

    <body style="background-color:#F0EBE3;">
        <?php

        include "cnavbar.php";

        ?>

        <div class="container">
            <div class="row">
                <div class="col-12 mt-5">
                    <h5 class="mt-5 text-center bg-danger text-light pt-2 pb-2">Single Product View</h5>
                </div>


                <div class="offset-lg-1 col-lg-5 col-12 mt-4">
                    <div>
                        <img src="<?php echo($d["path"]);?>" class="rounded-3 shadow-lg" width="320px" alt="">
                    </div>



                </div>

                <div class="col-lg-5 col-12 mt-4 ">

                    <h3 class="text-center fw-bold">Dark Chocolate Forest Cake</h3>

                    <div class="mt-4">
                        <h5 class="mt-3">Category Name : <?php echo($d["cat_name"]);?></h5>
                        <h6 class="mt-3">Shape : <?php echo($d["shape_name"]);?></h6>
                        <h6 class="mt-3">Weight : <?php echo($d["weight"]);?></h6>
                        <h6 class="mt-3">Flavor : <?php echo($d["flavor_name"]);?></h6>
                        <p class="mt-3">Description : <?php echo($d["description"]);?></p>
                    </div>

                    <div class="row">
                        <div class="col-2">
                            <input type="text" placeholder="Qty" class="form-control" id="qty" />
                        </div>

                        <div class="col-6 mt-2">
                            <h6 class="">Add Quantity :</h5>
                        </div>

                        <h5 class="mt-3">Price : <?php echo($d["price"]);?></h5>

                        <div class="d-flex justify-content-center mt-3">
                            <button class="btn btn-warning col-6 " onclick="addtoCart(<?php echo($d['product_id'])?>);">Add to cart</button>
                            <button class="btn btn-danger col-6 ms-2" onclick="buyNow('<?php echo $d['product_id']?>');">Buy Now</button>
                        </div>

                    </div>




                </div>




            </div>

        </div>
        <script type="text/javascript" src="https://www.payhere.lk/lib/payhere.js"></script>
        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
        <script src="script.js"></script>
    </body>

    </html>
<?php
} else {
    echo ("something went wrong");
}
