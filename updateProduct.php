<?php

session_start();
include "connection.php";

if (isset($_SESSION["u"])) {

    $userData = $_SESSION["u"];

    if (isset($_SESSION["p"])) {

        $productData = $_SESSION["p"];

        //load Update

?>

        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Update Product</title>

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
                                <h5 class="text-center bg-danger text-light pt-2 pb-2">Update Product</h5>

                            </div>
                            <div class="col-lg-4 col-12 mt-3">
                                <label for="" class="">Category</label>
                                <select name="" id="" class="form-select mt-2" disabled>
                                    <?php

                                    $category_rs = Database::search("SELECT * FROM `category` WHERE `cat_id`='" . $productData['category_cat_id'] . "'");

                                    $categoryData = $category_rs->fetch_assoc();

                                    ?>
                                    <option value=""><?php echo ($categoryData["cat_name"]); ?></option>

                                </select>
                            </div>

                            <div class="col-lg-4 col-12 mt-3">
                                <label for="" class="">Flavor</label>
                                <select name="" id="" class="form-select mt-2" disabled>
                                    <?php

                                    $flavor_rs = Database::search("SELECT * FROM `flavor` WHERE `flavor_id`='" . $productData['flavor_flavor_id'] . "'");

                                    $flavorData = $flavor_rs->fetch_assoc();

                                    ?>
                                    <option value=""><?php echo ($flavorData["flavor_name"]); ?></option>

                                </select>
                            </div>

                            <div class="col-lg-4 col-12 mt-3">
                                <label for="" class="">Shape</label>
                                <select name="" id="" class="form-select mt-2" disabled>
                                    <?php

                                    $shape_rs = Database::search("SELECT * FROM `shape` WHERE `shape_id`='" . $productData['shape_shape_id'] . "'");

                                    $shape_data = $shape_rs->fetch_assoc();

                                    ?>
                                    <option value=""><?php echo ($shape_data["shape_name"]); ?></option>

                                </select>
                            </div>

                            <div class="col-12 mt-3">
                                <label for="">Add Cake Title</label>
                                <input type="text" class="form-control mt-2" id="title" value="<?php echo ($productData["title"]); ?>" />

                            </div>

                            <div class="col-lg-6 col-12 mt-3">
                                <label for="">Weight</label>
                                <div class="input-group mt-2">
                                    <input type="text" class="form-control" value="<?php echo ($productData["weight"]); ?>" disabled placeholder="" aria-label="Recipient's username" aria-describedby="basic-addon2">
                                    <span class="input-group-text" id="basic-addon2">Kg</span>
                                </div>

                            </div>

                            <div class="col-lg-6 col-12 mt-3">
                                <label for="">Cost Per Item</label>
                                <div class="input-group mt-2">
                                    <span class="input-group-text">Rs.</span>
                                    <input type="text" class="form-control" id="price" value="<?php echo ($productData["price"]); ?>" aria-label="Amount (to the nearest dollar)">
                                    <span class="input-group-text">.00</span>
                                </div>

                            </div>

                            <div class="col-lg-6 col-12 mt-3">
                                <label for="">Delivery Cost Within Colombo</label>
                                <div class="input-group mt-2">
                                    <span class="input-group-text">Rs.</span>
                                    <input type="text" class="form-control" id="DCC" value="<?php echo ($productData["dilivery_fee_colombo"]); ?>" aria-label="Amount (to the nearest dollar)">
                                    <span class="input-group-text">.00</span>
                                </div>

                            </div>

                            <div class="col-lg-6 col-12 mt-3">
                                <label for="">Delivery Cost out of Colombo</label>
                                <div class="input-group mt-2">
                                    <span class="input-group-text">Rs.</span>
                                    <input type="text" class="form-control" id="DOC" value="<?php echo ($productData["delivery_fee_other"]); ?>" aria-label="Amount (to the nearest dollar)">
                                    <span class="input-group-text">.00</span>
                                </div>

                            </div>

                            <div class="col-lg-6 col-12 mt-3">
                                <label for="">Description</label>
                                <div class=" text-center mt-2">
                                    <textarea cols="30" rows="15" class="form-control" id="des"><?php echo $productData["description"] ?></textarea>

                                </div>

                            </div>

                            <div class="col-lg-6 col-12 mt-4">
                                <label for="" class="form-lable">Add Image</label>
                                <div class="mt-3 text-center">
                                    <img src="<?php echo ($productData["path"]); ?>" style="width: 250px; height:190px;" id="i0" />
                                </div>
                                <div class="d-grid mt-3">
                                    <input type="file" class="d-none" id="profileImg" disabled />
                                    <label for="profileImg" class="btn btn-warning " type="file">Upload</label>
                                </div>

                            </div>

                            <div class="col-12 text-center mt-3 d-grid mb-4">
                                <button class="btn btn-danger" onclick="updateProduct();">Update Product</button>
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
        echo ("Something went wrong");
    }
} else {
    include "notAvalidUser.php";
}

?>