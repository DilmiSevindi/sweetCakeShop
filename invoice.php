<?php

session_start();
include "connection.php";
$user = $_SESSION["a"];
$orderHistoryId = $_GET["orderId"];

$rs = Database::search("SELECT * FROM `order_history` WHERE `ohid` = '" . $orderHistoryId . "'");
$num = $rs->num_rows;

if ($num > 0) {

    $d = $rs->fetch_assoc();
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Borcelle Invoice</title>

        <link rel="icon" href="resources/images/cupcakefavco.png" />
        <link rel="stylesheet" href="bootstrap.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
        <link rel="stylesheet" href="style.css" />
    </head>

    <body style="background-color:#F0EBE3;">
        <!-- navbar -->
        <?php include "cnavbar.php"; ?>
        <!-- navbar -->

        <div class="container d-flex justify-content-center">
            <div class="col-12" style="background-color:#F0EBE3; ">
                <div class="row mt-4 " id="printArea">

                    <div class="col-12 mt-5" id="customer">
                        <div class="row">
                            <div class="col-6">
                                <h3>Order Id <?php echo $d["order_id"] ?></h3>
                                <h5><?php echo $d["order_date"] ?></h5>
                            </div>
                            <div class="col-6 text-end">
                                <h1>I N V O I C E</h1>
                                <h4>Borcelle Cake</h4>
                                <h5>N0.50, First Lane,</h5>
                                <h5>Colombo Road, Galle</h5>
                            </div>

                        </div>

                        <div>
                            <h4><?php echo $user["fname"] ?> <?php echo $user["lname"] ?></h4>
                            <h5><?php echo $user["mobile"] ?></h5>
                            <h5>No.<?php echo $user["no"] ?>,</h5>
                            <h5><?php echo $user["line01"] ?>,</h5>
                            <h5><?php echo $user["line02"] ?>.</h5>
                        </div>

                        <div class="ps-5 pe-5 mt-5">
                            <table class="table table-hover border border-1 border-black">
                                <thead>
                                    <tr>
                                        <th scope="col">Cake Name</th>
                                        <th scope="col">Category</th>
                                        <th scope="col">Flavor</th>
                                        <th scope="col">Shape</th>
                                        <th scope="col">Weight</th>
                                        <th scope="col">Qty</th>
                                        <th scope="col">Price</th>

                                    </tr>
                                </thead>

                                <tbody>
                                    <?php

                                    $q = Database::search("SELECT * FROM `order_item` INNER JOIN `product` ON `order_item`.`product_product_id` = `product`.`product_id`
                                    INNER JOIN `flavor` ON `product`.`flavor_flavor_id` = `flavor`.`flavor_id`
                                    INNER JOIN `shape` ON `product`.`shape_shape_id` = `shape`.`shape_id`
                                    INNER JOIN `category` ON `product`.`category_cat_id` = `category`.`cat_id`
                                    WHERE `order_item`.`order_history_ohid` = '" . $orderHistoryId . "'");

                                    $num2 = $q->num_rows;

                                    for ($i = 0; $i < $num2; $i++) {
                                        $d2 = $q->fetch_assoc();

                                    ?>

                                        <tr>
                                            <td><?php echo ($d2["title"]); ?></td>
                                            <td><?php echo ($d2["cat_name"]) ?></td>
                                            <td><?php echo ($d2["flavor_name"]) ?></td>
                                            <td><?php echo ($d2["shape_name"]) ?></td>
                                            <td><?php echo ($d2["weight"]) ?></td>
                                            <td><?php echo ($d2["oi_qty"]) ?></td>
                                            <td><?php echo ($d2["price"]) ?></td>
                                        </tr>


                                    <?php

                                    }

                                    ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                    <div class="text-end mt-5 pe-5">
                        <h6>Number of Items : <span class="text-muted"><?php echo $num2 ?></span> </h6>
                        <h5>Delivery Fee : <span class="text-muted">500</span> </h5>
                        <h3>Net Total : <span class="text-muted"><?php echo $d["amount"] ?></span> </h3>
                    </div>




                </div>

                <div class="d-flex d-grid justify-content-between mt-4">
                    <a class="btn btn-warning col-lg-1 btn-lg" href="home.php">back</a>
                    <button class="btn btn-warning col-lg-1 btn-lg" onclick="printDiv();">Print</button>

                </div>

            </div>

        </div>
        <script src="script.js"></script>
    </body>

    </html>

<?php

} else {
    header("location: index.php");
}

?>