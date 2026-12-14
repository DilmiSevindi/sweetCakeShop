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
        <title>Add Product</title>

        <link rel="icon" href="resources/images/cupcakefavco.png" />
        <link rel="stylesheet" href="bootstrap.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
        <link rel="stylesheet" href="style.css" />
    </head>

    <body style="background-color:#F0EBE3;">
        <!-- navbar -->
        <?php

        include "adminNav.php";

        ?>
        <!-- navbar -->

        <div class="container">
            <div class="row d-flex justify-content-center mt-5">
                <div class="col-10 ">
                    <div class="row ">
                        <div class="col-12">
                            <h5 class="text-center bg-danger text-light pt-2 pb-2">Add Product</h5>

                        </div>
                        <div class="col-lg-4 col-12 mt-3">
                            <label for="" class="">Category</label>
                            <select name="" id="category" class="form-select mt-2">
                                <option value="0">Select Category</option>
                                <?php

                                $rs1 = Database::search("SELECT * FROM `category`");
                                $num1 = $rs1->num_rows;

                                for ($i = 0; $i < $num1; $i++) {
                                    $d1 = $rs1->fetch_assoc();
                                ?>
                                    <option value="<?php echo ($d1["cat_id"]); ?>"><?php echo ($d1["cat_name"]); ?></option>
                                <?php
                                }

                                ?>

                            </select>
                        </div>

                        <div class="col-lg-4 col-12 mt-3">
                            <label for="" class="">Shape</label>
                            <select name="" id="shape" class="form-select mt-2">
                                <option value="0">Select Shape</option>
                                <?php

                                $rs2 = Database::search("SELECT * FROM `shape`");
                                $num2 = $rs2->num_rows;

                                for ($a = 0; $a < $num2; $a++) {
                                    $d2 = $rs2->fetch_assoc();
                                ?>
                                    <option value="<?php echo ($d2["shape_id"]); ?>"><?php echo ($d2["shape_name"]); ?></option>
                                <?php
                                }

                                ?>
                            </select>
                        </div>

                        <div class="col-lg-4 col-12 mt-3">
                            <label for="" class="">Flavor</label>
                            <select name="" id="flavor" class="form-select mt-2">
                                <option value="">Select Flavor</option>
                                <?php

                                $rs3 = Database::search("SELECT * FROM `flavor`");
                                $num3 = $rs3->num_rows;

                                for ($b = 0; $b < $num3; $b++) {
                                    $d3 = $rs3->fetch_assoc();
                                ?>
                                    <option value="<?php echo ($d3["flavor_id"]); ?>"><?php echo ($d3["flavor_name"]); ?></option>
                                <?php
                                }

                                ?>
                            </select>
                        </div>

                        <div class="col-12 mt-3">
                            <label for="">Add Cake Title</label>
                            <input type="text" class="form-control mt-2" id="title" />

                        </div>

                        <div class="col-lg-6 col-12 mt-3">
                            <label for="">Weight</label>
                            <div class="input-group mt-2">
                                <input type="text" class="form-control" id="weight" placeholder="" aria-label="Recipient's username" aria-describedby="basic-addon2">
                                <span class="input-group-text" id="basic-addon2">Kg</span>
                            </div>

                        </div>

                        <div class="col-lg-6 col-12 mt-3">
                            <label for="">Cost Per Item</label>
                            <div class="input-group mt-2">
                                <span class="input-group-text">Rs.</span>
                                <input type="text" id="price" class="form-control" aria-label="Amount (to the nearest dollar)">
                                <span class="input-group-text">.00</span>
                            </div>

                        </div>

                        <div class="col-lg-6 col-12 mt-3">
                            <label for="">Delivery Cost Within Colombo</label>
                            <div class="input-group mt-2">
                                <span class="input-group-text">Rs.</span>
                                <input type="text" id="toColombo" class="form-control" aria-label="Amount (to the nearest dollar)">
                                <span class="input-group-text">.00</span>
                            </div>

                        </div>

                        <div class="col-lg-6 col-12 mt-3">
                            <label for="">Delivery Cost out of Colombo</label>
                            <div class="input-group mt-2">
                                <span class="input-group-text">Rs.</span>
                                <input type="text" id="outOfColombo" class="form-control" aria-label="Amount (to the nearest dollar)">
                                <span class="input-group-text">.00</span>
                            </div>

                        </div>

                        <div class="col-lg-6 col-12 mt-3">
                            <label for="">Description</label>
                            <div class="form-floating mt-2">
                                <textarea class="form-control mb-2" placeholder="Leave a comment here" id="comment"  style="height: 270px"></textarea>
                                <label for="floatingTextarea2">Comments</label>
                            </div>

                        </div>

                        <div class="col-lg-6 col-12 mt-4">
                            <label for="" class="form-lable">Add Image</label>
                            <div class="mt-3 text-center">
                                <img src="resources/images/image icon.jpg" style="width: 250px; height:190px;" id="i0" />
                            </div>
                            <div class="d-grid mt-3">
                                <input type="file" class="d-none" id="profileImg" />
                                <label for="profileImg" class="btn btn-warning " type="file">Upload</label>
                            </div>

                        </div>

                        <div class="col-12 text-center mt-3 d-grid mb-4">
                            <button class="btn btn-danger" onclick="addProduct();">Add Product</button>
                        </div>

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