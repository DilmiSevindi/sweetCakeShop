<?php

session_start();
$user = $_SESSION["a"];
include "connection.php";

if (isset($user)) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="style.css" />
        <link rel="stylesheet" href="bootstrap.css" />
        <title>Online Store - Order History</title>
    </head>

    <body style="background-color: #FED9ED; ">

        <!-- nav bar -->
        <?php include "cnavbar.php"; ?>
        <!-- nav bar -->


        <div class="container mt-5">
            <div class="row">

                <?php
                $rs = Database::search("SELECT * FROM `order_history` WHERE `user_id` = '" . $user["id"] . "'");
                $num = $rs->num_rows;

                if ($num > 0) {
                    //not empty
                ?>
                    <div class="mt-4 mb-3">
                        <h3>Order History</h3>
                    </div>

                    <?php
                    for ($i = 0; $i < $num; $i++) {
                        $d = $rs->fetch_assoc();

                    ?>
                        <!-- order history card -->
                        <div class="p-3 border border-3 rounded-3 bg-body-tertiary mb-4">
                            <div>
                                <h5>Order ID <span class="text-danger">#<?php echo $d["order_id"] ?></span> </h5>
                                <p><?php echo $d["order_date"] ?></p>
                            </div>
                            <div class="ps-5 pe-5">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th scope="col">product Name</th>
                                            <th scope="col">Qty</th>
                                            <th scope="col">Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                     <?php
                                        $rs2 = Database::search("SELECT * FROM `order_item` INNER JOIN `product` 
                                        ON `order_item`.`product_product_id` = `product`.`product_id` WHERE `order_Item`.`order_history_ohid` 
                                        = '".$d["ohid"]."'");

                                        $num2 = $rs2->num_rows;

                                        for ($x = 0; $x < $num2; $x++) { 
                                            $d2 = $rs2->fetch_assoc();
                                            ?>
                                            <tr>
                                                <td><?php echo $d2["title"] ?></td>
                                                <td><?php echo $d2["oi_qty"] ?></td>
                                                <td><?php echo ($d2["price"] * $d2["oi_qty"]) ?></td>
                                            </tr>
                                            <?php
                                        }

                                     ?>

                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex flex-column align-items-end pe-5">
                                <h6>Delivery Fee: <span class="text-muted">500</span></h6>
                                <h4>Net Total: <span class="text-danger"><?php echo $d["amount"] ?></span> </h4>
                            </div>
                        </div>
                        <!-- order history card -->
                    <?php

                    }
                    ?>


                <?php
                } else {
                    //empty
                ?>
                    <div class="col-12 text-center mt-5">
                        <h2>Your have not placed any order!</h2>
                        <a href="index.php" class="btn btn-primary">Start Shopping</a>
                    </div>
                <?php
                }

                ?>

            </div>
        </div>


        <!-- footer -->
        <!-- <div class="fixed-bottom col-12">
            <p class="text-center">&copy; 2024 onlinestore.lk || All Right Reserved</p>
        </div> -->
        <!-- footer -->

        <script src="script.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    </body>

    </html>
<?php
} else {
    header("location: signIn.php");
}


?>