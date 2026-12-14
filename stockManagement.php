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
        <!-- navbar -->
        <?php include "adminNav.php"; ?>
        <!-- navbar -->

        <div class="container">
            <div class="row">
                <div class="col-12 text-center mt-3">
                    <h1>Stock Management</h1>
                </div>

                <div class="col-5 mt-3 mb-3">
                    <a class="btn btn-danger" href="AddProduct.php">Add Product</a>
                </div>

                <div class="col-6 mb-3">
                    <form class="d-flex mt-3" role="search">
                        <input class="form-control ms-lg-4 me-2" type="search" placeholder="Search Products" aria-label="Search" id="prs" onkeyup="adminStockSearch(0);">
                        <button class="btn btn-outline-danger " ><i class="bi bi-search"></i></button>
                    </form>
                </div>

                <div class="row mt-4 " id="adminProductSearch" >
                    <?php

                    $rs = Database::search("SELECT * FROM `product`");
                    $num = $rs->num_rows;

                    for ($i = 0; $i < $num; $i++) {
                        $d = $rs->fetch_assoc();

                    ?>
                        <div class="col-6">
                            <div class="card mb-3" style="max-width: 540px;">
                                <div class="row g-0">
                                    <div class="col-md-4">
                                        <img src="<?php echo($d["path"]);?>" class="img-fluid rounded-start" alt="...">
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-body">
                                            <h5 class="fw-bold text-danger"><?php echo($d["title"]);?></h5>
                                            <p class="card-text"><?php echo($d["description"]);?></p>
                                            <h5 class="text-danger fw-bold">Rs : <?php echo($d["price"]);?></h5>

                                            <div class="row d-flex mt-3">
                                                <div class="col-6 d-grid">
                                                    <a class="btn btn-warning text-light" onclick="upDateProductIdPass(<?php echo($d['product_id'])?>);">Update</a>
                                                </div>
                                                <div class="col-6 d-grid">
                                                    <button class="btn btn-danger" onclick="">Delete</button>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                    <?php

                    }

                    ?>






                </div>



            </div>

        </div>


        <script src="bootstrap.bundle.js"></script>
        <script src="script.js"></script>
    </body>

    </html>
<?php
} else {
    include "notAvalidUser.php";
}

?>