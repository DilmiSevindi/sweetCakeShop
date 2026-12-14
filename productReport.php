<?php

session_start();
include "connection.php";

if (isset($_SESSION["u"])) {
    $userData = $_SESSION["u"];
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Product Report</title>

        <link rel="icon" href="resources/images/cupcakefavco.png" />
        <link rel="stylesheet" href="bootstrap.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
        <link rel="stylesheet" href="style.css" />
    </head>

    <body style="background-color:#F0EBE3;">
        <!-- navbar -->
        <?php include "adminNav.php"; ?>
        <!-- navbar -->

        <div class="container d-flex justify-content-center">
            <div class="col-12" style="background-color:#F0EBE3; ">
                <div class="row mt-4 " id="printArea">
                    <div class="col-lg-5 col-12 mt-5 col-12">
                        <h2 class="">Product Report</h2>

                    </div>

                    <div class="col-lg-6 col-12">
                        <div class="text-end">
                            <img src="resources/images/Borcelle-Photoroom.png-Photoroom.png" height="120px" width="120px" alt="">
                        </div>
                    </div>


                    <div class="col-12 mt-4">
                        <!-- <button class="btn btn-danger">Customers</button> -->
                        <h5 class="text-center bg-danger  text-light pt-2 pb-2">Product Details</h5>
                    </div>

                    <div class="col-12 mt-3" id="customer">
                        <table class="table text-center table-danger">
                            <thead>
                                <tr class="table-danger">
                                    <th>Product id</th>
                                    <th>Title</th>
                                    <th>Price</th>
                                    <th>Weight</th>
                                    <th>Category</th>
                                    <th>Image</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php

                                $rs = Database::search("SELECT * FROM `product` INNER JOIN `category` ON `product`.`category_cat_id` = `category`.`cat_id`");
                                $num = $rs->num_rows;

                                for ($i = 0; $i < $num; $i++) {
                                    $d = $rs->fetch_assoc();
                                ?>

                                    <tr class="table-danger">
                                        <td><?php echo ($d["product_id"]) ?></td>
                                        <td><?php echo ($d["title"]) ?></td>
                                        <td>Rs.<?php echo ($d["price"]) ?></td>
                                        <td><?php echo ($d["weight"]) ?>kg</td>
                                        <td><?php echo ($d["cat_name"]) ?></td>
                                        <td><img src="<?php echo ($d["path"]) ?>" height="100px" width="100px" alt="" srcset=""></td>

                                    </tr>


                                <?php
                                }
                                ?>


                            </tbody>
                        </table>

                    </div>




                </div>

                <div class="d-flex d-grid justify-content-between">
                    <a class="btn btn-warning col-lg-1 btn-lg" href="report.php">back</a>
                    <button class="btn btn-warning col-lg-1 btn-lg" onclick="printDiv();">Print</button>

                </div>

            </div>

        </div>
    <script src="script.js"></script>                            
    </body>

    </html>
<?php
} else {
    include "notAvalidUser.php";
}
?>