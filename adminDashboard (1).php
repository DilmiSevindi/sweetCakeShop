<?php

session_start();
include "connection.php";

if (isset($_SESSION["u"])) {
    //load page
    $userData = $_SESSION["u"];
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Dashboard</title>

        <link rel="icon" href="resources/images/cupcakefavco.png" />
        <link rel="stylesheet" href="bootstrap.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
        <link rel="stylesheet" href="style.css" />

    </head>

    <body onload="loadChart();">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-12 pb-5 " style="background-color: #FED9ED; " id="navbarSupportedContent">
                    <div class="row g-3 ">
                        <div class="adminLogo col-12" style="height: 130px;">

                        </div>
                        <div class="row mt-2">
                            <div class="col-5 text-center pe-0">
                                <img src="resources/images/user image.png" style="height: 80px; border-radius: 50px;" alt="">
                            </div>
                            <div class="col-5 col-lg-6">
                                <div class="row">
                                    <div class="col-12">
                                        <p class="mb-0 mt-3"><?php echo $userData["fname"] . " " . $userData["lname"] ?></p>
                                        <p class="fw-bold">Super Admin</p>
                                    </div>
                                </div>

                            </div>
                            <div class="d-lg-none  col-1 mt-3">
                                <button class="btn btn-danger" onclick="changeView();"><i class="bi bi-list"></i></button>
                            </div>
                        </div>
                        <div class=" d-lg-block " id="navContent">
                            <div class="col-9  mt-4 ">
                                <a class="ms-4 fs-5" href="#" style="color:black;">Dashboard</a>
                            </div>

                            <div class="col-9  mt-4 ">
                                <a class="ms-4 fs-5" href="manageUser.php" style="color:black;">User Management</a>
                            </div>

                            <div class="col-12 mt-4">
                                <a class="ms-4 fs-5" href="productManagement.php" style="color:black;">Product Management</a>
                            </div>

                            <div class="col-12  mt-4">
                                <a class="ms-4 fs-5" href="stockManagement.php" style="color:black;">Stock Management</a>
                            </div>


                            <div class="col-12 mt-4">
                                <a class="ms-4 fs-5" href="report.php" style="color:black;">Reports</a>
                            </div>



                            <div class="col-12 d-lg-none d-block mt-4">
                                <p class="ms-4 fs-6" >Sign Out</p>
                            </div>
                        </div>


                    </div>
                </div>
                <div class="col-lg-9 col-12">

                    <div class="row d-lg-block d-none">
                        <nav class="navbar navbar-expand-lg " style="background-color: #FED9ED;">
                            <div class="container-fluid">
                                <div class="collapse navbar-collapse" id="navbarSupportedContent">

                                    <form class="d-flex col-6" role="search">
                                        <input class="form-control ms-4 me-2" type="search" placeholder="Search product" aria-label="Search">
                                        <button class="btn btn-outline-danger me-2" type="submit"><i class="bi bi-search"></i></button>
                                    </form>
                                    <ul class="offset-1 navbar-nav me-auto mb-2 mb-lg-0">

                                        <li class="nav-item dropdown mt-2">
                                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <?php echo $userData["fname"] . " " . $userData["lname"] ?>
                                            </a>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#">Sign Out</a></li>
                                                <li><a class="dropdown-item" href="#">Activity log</a></li>

                                            </ul>
                                        </li>
                                        <li class="nav-item">
                                            <div>

                                                <img src="resources/images/user image.png" class="ms-3 mt-1" style="height: 50px; border-radius: 50px;" alt="">

                                            </div>

                                        </li>
                                    </ul>

                                </div>
                            </div>
                        </nav>
                    </div>

                    <div class="row" style="background-color: #F5EEE6;">
                        <div class="col-12 mt-4">
                            <button class="btn btn text-light ms-4 " style="background-color: #D80032;"><i class="bi bi-house-fill"></i></button>
                            <span class="ms-2">Dashboard</span>
                        </div>




                        <div class="col-12  me-5">
                            <div class="row container">
                                <!-- Chart -->
                                <div class="d-flex justify-content-center">
                                    <div style="width: 500px;">
                                        <h2 class="text-center">Most Sold Product</h2>
                                        <canvas id="myChart"></canvas>
                                    </div>

                                </div>


                                <!-- Chart -->
                            </div>

                        </div>






                    </div>

                </div>
            </div>

        </div>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="bootstrap.bundle.js"></script>
        <script src="script.js"></script>
    </body>

    </html>

<?php
} else {
    include "notAvalidUser.php";
}

?>