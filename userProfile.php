<?php

session_start();
include "connection.php";

if (isset($_SESSION["a"])) {
    $user = $_SESSION["a"];

    $rs = Database::search("SELECT * FROM `user` WHERE `user`.`id` ='" . $user["id"] . "'");
    $d = $rs->fetch_assoc();

?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>User Profile</title>

        <link rel="icon" href="resources/images/cupcakefavco.png" />
        <link rel="stylesheet" href="bootstrap.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
        <link rel="stylesheet" href="style.css" />
    </head>

    <body style="background-color:#F0EBE3;">
        <!-- navbar -->
        <?php

        include "cnavbar.php";

        ?>
        <!-- navbar -->
        <div class="container">
            <div class="row">
                <div class="col-12 mt-3">
                    <h5 class="text-center bg-danger text-light pt-2 pb-2">User Profile</h5>

                </div>
                <div class="row">
                    <div class="col-lg-4 col-12 text-center mt-3 ">

                        <img src="<?php
                                    if (!empty($d["path"])) {
                                        echo ($d["path"]);
                                    } else {

                                        echo ("resources//images//image icon.jpg");
                                    }

                                    ?>"  height="150px" id="i">



                        <div class="mt-3">
                            <label for="" class="form-lable">Profile Image</label>
                            <input type="file" class="form-control " id="imgUploader" />
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-danger col-12" onclick="uploadImg();"> Upload</button>
                        </div>
                    </div>

                    <div class=" col-lg-8 col-12 mt-3">
                        <div class="row">
                            <div class="col-lg-6 col-12 mt-4">
                                <label for="" class="form-lable">First Name</label>
                                <input type="text" class="form-control mt-2" id="fn" value="<?php echo ($d["fname"]); ?>" />
                            </div>

                            <div class="col-lg-6 col-12 mt-4">
                                <label for="" class="form-lable">Last Name</label>
                                <input type="text" class="form-control mt-2" id="ln" value="<?php echo ($d["lname"]); ?>" />
                            </div>

                            <div class="col-12 mt-3">
                                <label for="" class="form-lable">Email</label>
                                <input type="text" class="form-control mt-2" id="e" value="<?php echo ($d["email"]); ?>" />
                            </div>

                            <div class="col-lg-6 col-12 mt-3">
                                <label for="" class="form-lable">User Name</label>
                                <input type="text" class="form-control mt-2" id="us" value="<?php echo ($d["username"]); ?>" />
                            </div>

                            <div class="col-lg-6 col-12 mt-3">
                                <label for="" class="form-lable">Password</label>
                                <input type="password" class="form-control mt-2" id="pw" value="<?php echo ($d["password"]); ?>" disabled />
                            </div>

                            <div class="col-lg-12 col-12 mt-3">
                                <label for="" class="form-lable">Joined Date</label>
                                <input type="text" class="form-control mt-2" id="date" value="<?php echo ($d["joined_date"]); ?>" disabled />
                            </div>

                            <div class="col-12 mt-3">
                                <label for="" class="form-lable">Mobile</label>
                                <input type="text" class="form-control mt-2" id="m" value="<?php echo ($d["mobile"]); ?>" />
                            </div>


                            <div class="col-lg-4 col-12 mt-3">
                                <label for="" class="form-lable">No</label>
                                <input type="text" class="form-control mt-2" id="no" value="<?php echo ($d["no"]); ?>" />
                            </div>

                            <div class="col-lg-8 col-12 mt-3">
                                <label for="" class="form-lable">Address Line 01</label>
                                <input type="text" class="form-control mt-2" id="l01" value="<?php echo ($d["line01"]); ?>" />
                            </div>

                            <div class="col-12 mt-3 ">
                                <label for="" class="form-lable">Address Line 02</label>
                                <input type="text" class="form-control mt-2" id="l02" value="<?php echo ($d["line02"]); ?>" />
                            </div>

                            <div class="d-grid mt-3 mb-3">
                                <button class="btn btn-danger" onclick="profileUpdate();">Update Profile</button>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
        <script src="script.js"></script>
    </body>

    </html>
<?php

} else {
    include "signIn.php";
}


?>