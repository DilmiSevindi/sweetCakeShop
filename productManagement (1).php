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
        <title>Product Management</title>

        <link rel="icon" href="resources/images/cupcakefavco.png" />
        <link rel="stylesheet" href="bootstrap.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
        <link rel="stylesheet" href="style.css" />
    </head>

    <body style="background-color:#F0EBE3;">
        <!-- navbar -->
        <?php
        include "adminNav.php"

        ?>
        <!-- navbar -->

        <div class="container">
            <div class="row d-flex justify-content-center">
                <div class="col-12 text-center mt-3">
                    <h1>Manage Your Product</h1>
                </div>

                <div class="col-lg-4 col-12 mt-4">
                    <h5 class="text-center bg-danger text-light pt-2 pb-2">Category</h5>
                    <table class="table text-center table-danger">
                        <thead>
                            <tr>
                                <th>Category Name</th>
                                <th>Delete</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php

                            $rs2 = Database::search("SELECT * FROM `category`");
                            $num2 = $rs2->num_rows;

                            for ($b = 0; $b < $num2; $b++) {
                                $d2 = $rs2->fetch_assoc();
                            ?>
                                <tr>
                                    <td><?php echo ($d2["cat_name"]); ?></td>
                                    <td><i class="bi bi-x-circle-fill fs-6 text-danger" onclick="DeleteCategory(<?php echo ($d2['cat_id']); ?>);"></i></td>
                                </tr>

                            <?php
                            }

                            ?>
                        </tbody>
                    </table>

                    <div class="">
                        <div class="d-none" id="mainDiv2">
                            <div class="alert alert-info alert-dismissible fade show" id="msgdiv2" role="alert">
                                <span id="msg2" class="me-5">Holy guacamole!</span>
                                <button type="button" class="btn-close" onclick="reLoad();" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        </div>
                        <label for="" class="form-form-label mt-2">Category Name</label>
                        <input type="text" class="mt-2 form-control" id="category" />
                        <button type="button" class="btn btn-danger mt-2" onclick="categoryRegiseter();">Category Register</button>
                    </div>

                </div>

                <div class="col-lg-4 col-12 mt-4">
                    <h5 class="text-center bg-danger  text-light pt-2 pb-2">Shape</h5>
                    <table class="table text-center table-danger">
                        <thead>
                            <tr class="table-danger">
                                <th>Shape Name</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php

                            $rs1 = Database::search("SELECT * FROM `shape`");
                            $num1 = $rs1->num_rows;

                            for ($a = 0; $a < $num1; $a++) {
                                $d1 = $rs1->fetch_assoc();
                            ?>
                                <tr>
                                    <td><?php echo ($d1["shape_name"]); ?></td>
                                    <td><i class="bi bi-x-circle-fill fs-6 text-danger" onclick="Deleteshape(<?php echo ($d1['shape_id']); ?>);"></i></td>
                                </tr>

                            <?php
                            }

                            ?>

                        </tbody>
                    </table>

                    <div class="">
                        

                        <label for="" class="form-form-label mt-2">shape Name</label>
                        <input type="text" class="mt-2 form-control" id="shape" />
                        <button type="button" class="btn btn-danger mt-2" onclick="shapeRegister();">Shape Register</button>
                    </div>

                </div>



                <div class="col-lg-4 col-12 mt-4 mb-2">
                    <h5 class="text-center bg-danger text-light pt-2 pb-2">Flavor</h5>
                    <table class="table text-center table-danger">
                        <thead>
                            <tr>
                                <th>flavor name</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php

                            $rs3 = Database::search("SELECT * FROM `flavor`");
                            $num3 = $rs3->num_rows;

                            for ($g = 0; $g < $num3; $g++) {
                                $d3 = $rs3->fetch_assoc();
                            ?>
                                <tr>
                                    <td><?php echo ($d3["flavor_name"]); ?></td>
                                    <td><i class="bi bi-x-circle-fill fs-6 text-danger" onclick="Deleteflavor(<?php echo ($d3['flavor_id']); ?>);"></i></td>
                                </tr>

                            <?php
                            }

                            ?>
                        </tbody>
                    </table>

                    <div class="">
                        <div class="d-none" id="mainDiv3">
                            <div class="alert alert-info alert-dismissible fade show" id="msgdiv3" role="alert">
                                <span id="msg3" class="me-5">Holy guacamole!</span>
                                <button type="button" class="btn-close" onclick="reLoad();" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        </div>

                        <label for="" class="form-form-label mt-2">Flavor Name</label>
                        <input type="text" class="mt-2 form-control" id="fid" />
                        <button type="button" class="btn btn-danger mt-2" onclick="FlavorRegistration();">Flavor Register</button>
                    </div>

                </div>
            </div>

        </div>
        <script src="bootstrap.bundle.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="script.js"></script>
    </body>

    </html>

<?php


} else {
    include "notAvalidUser.php";
}

?>