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
        <title>Stock Management</title>

        <link rel="icon" href="resources/images/cupcakefavco.png" />
        <link rel="stylesheet" href="bootstrap.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
        <link rel="stylesheet" href="style.css" />
    </head>

    <body style="background-color:#F0EBE3;">
        <?php

        include "adminNav.php";

        ?>

        <div class="container">
            <div class="row d-flex justify-content-center">
                <div class="col-12 mt-5">
                    <h1 class="text-center bg-danger text-light pt-2 pb-2">Generate Your Reports</h1>
                </div>


                <div class="col-lg-6 col-12 text-center mt-5">
                    <a class="btn btn-warning btn-lg" href="userReport.php">User Report</a>
                </div>

                <div class="col-lg-6 col-12 text-center mt-5">
                    <a class="btn btn-warning btn-lg" href="productReport.php">Product Report</a>
                </div>



            </div>

        </div>

    </body>

    </html>

<?php
} else {
    include "notAvalidUser.php";
}
?>