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
        <title>Manage Users</title>

        <link rel="icon" href="resources/images/cupcakefavco.png" />
        <link rel="stylesheet" href="bootstrap.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
        <link rel="stylesheet" href="style.css" />

    </head>

    <body style="background-color: #F0EBE3;">
        <div class="container-fluid">

            <?php
            include "adminNav.php";
            ?>
        </div>
        <div class="container d-flex justify-content-center">
            <div class="col-12" style="background-color:#F0EBE3; ">
                <div class="row mt-4 ">
                    <div class="col-lg-5 col-12">
                        <h2 class="">Manage Your Users</h2>
                    </div>
                    <form class="d-flex col-lg-6 col-12 ms-lg-5 " role="search">
                        <input class="form-control ms-lg-4 me-2" type="search" placeholder="Search Users" aria-label="Search" id="search" onkeyup="cuSearch(0);">
                        <button class="btn btn-outline-danger " ><i class="bi bi-search"></i></button>
                    </form>

                    <div class="col-12 mt-4">
                        <!-- <button class="btn btn-danger">Customers</button> -->
                        <h5 class="text-center bg-danger  text-light pt-2 pb-2">Customers</h5>
                    </div>

                    <div class="col-12 mt-3" id="customer">
                        <table class="table text-center table-danger">
                            <thead>
                                <tr class="table-danger">
                                    <th>User id</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>email</th>
                                    <th>User Name</th>
                                    <th>Mobile</th>
                                    <th>Joined Date</th>
                                    <th>Status</th>

                                </tr>
                            </thead>
                            <tbody>


                                <?php
                                $rs = Database::search("SELECT * FROM `user` WHERE `user_type_id`='2'");
                                $num = $rs->num_rows;

                                for ($i = 0; $i < $num; $i++) {
                                    $d = $rs->fetch_assoc();

                                ?>
                                    <tr>
                                        <td><?php echo ($d["id"]); ?></td>
                                        <td><?php echo ($d["fname"]); ?></td>
                                        <td><?php echo ($d["lname"]); ?></td>
                                        <td><?php echo ($d["email"]); ?></td>
                                        <td><?php echo ($d["username"]); ?></td>
                                        <td><?php echo ($d["mobile"]); ?></td>
                                        <td><?php echo ($d["joined_date"]); ?></td>
                                        <td>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" role="switch" id="<?php echo ($d["id"]); ?>" onchange="UserStaus(<?php echo ($d['id']); ?>);" <?php
                                                                                                                                                                                                if ($d["status"] == 1) {
                                                                                                                                                                                                ?> checked <?php
                                                                                                                                                                                                    } ?>>

                                            </div>
                                        </td>

                                    </tr>

                                <?php
                                }

                                ?>


                            </tbody>
                        </table>

                    </div>



                    <div class="col-12 mt-4">
                        <!-- <button class="btn btn-danger">Customers</button> -->
                        <h5 class="text-center bg-danger text-light pt-2 pb-2">Admins</h5>
                    </div>

                    <div class="col-12 mt-3">
                        <table class="table text-center table-danger">
                            <thead>
                                <tr class="table-danger">
                                    <th>User id</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>email</th>
                                    <th>User Name</th>
                                    <th>Mobile</th>
                                    <th>Joined Date</th>


                                </tr>
                            </thead>
                            <tbody>

                                <?php
                                $rs = Database::search("SELECT * FROM `user` WHERE `user_type_id`='1'");
                                $num = $rs->num_rows;
                                for ($i = 0; $i < $num; $i++) {
                                    $d = $rs->fetch_assoc();

                                ?>
                                    <tr>
                                        <td><?php echo ($d["id"]); ?></td>
                                        <td><?php echo ($d["fname"]); ?></td>
                                        <td><?php echo ($d["lname"]); ?></td>
                                        <td><?php echo ($d["email"]); ?></td>
                                        <td><?php echo ($d["username"]); ?></td>
                                        <td><?php echo ($d["mobile"]); ?></td>
                                        <td><?php echo ($d["joined_date"]); ?></td>


                                    </tr>

                                <?php
                                }
                                ?>


                            </tbody>
                        </table>

                    </div>


                </div>

            </div>

        </div>



        <script src="script.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    </body>

    </html>

<?php
}else{
    include "notAvalidUser.php";
}




?>