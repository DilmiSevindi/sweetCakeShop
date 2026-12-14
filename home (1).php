<?php

session_start();
include "connection.php";

if (isset($_SESSION["a"])) {

    $userData = $_SESSION["a"];
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Borcelle</title>

        <link rel="icon" href="resources/images/cupcakefavco.png" />
        <link rel="stylesheet" href="bootstrap.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
        <link rel="stylesheet" href="style.css" />
    </head>

    <body onload="loadProduct(0);">
        <?php
        include "cnavbar.php";
        ?>

        <div class="container">
            <div class="row mt-5">
                <div class="offset-lg-2 col-lg-7 col-12  mt-5">
                    <div class="row">
                        <div class="col-lg-10 col-8">
                            <input type="text " class="form-control" id="cakeName" placeholder="Product Search" onkeyup="searchProduct(0);" />
                        </div>

                        <button class="col-lg-2 col-3 btn btn-danger" onclick="ShowAdvanceSearch();">Advanced</button>
                    </div>

                </div>

                <div class="col-12 mt-4 mb-lg-4 mb-2">
                    <div id="carouselExampleCaptions" class="carousel slide" style="height: 450px;">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
                        </div>
                        <div class="carousel-inner">
                            <div class="carousel-item active" style="height: 450px;">
                                <img src="resources/images/c7.jpg" class="d-block w-100" alt="...">

                            </div>
                            <div class="carousel-item" style="height: 450px;">
                                <img src="resources/images/c8.jpg" class="d-block w-100" alt="...">

                            </div>
                            <div class="carousel-item" style="height: 450px;">
                                <img src="resources/images/b3.jpeg" class="d-block w-100" alt="...">

                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>

                </div>

                <div class="col-12">
                    <h5 class="text-center bg-danger  text-light pt-2 pb-2">Our Products</h5>

                </div>
                <!-- load Product -->
                <div class="row" id="productLoad">
                    

                </div>
                <!-- load Product -->


                

            </div>

        </div>

        </div>
        <?php

        include "footer.php";

        ?>
        <script src="bootstrap.bundle.js"></script>
        <script src="script.js"></script>
    </body>

    </html>
<?php

} else {
    include "signIn.php";
}

?>