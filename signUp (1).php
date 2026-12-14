<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>

    <link rel="icon" href="resources/images/cupcakefavco.png" />
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="style.css" />
</head>

<body style="background-color: #F6AEDE; " class="signUpBackground">
    <div class="container-fluid">
        <div class="row">
            <div class="offset-lg-2 col-lg-8 offset-lg-2  col-12 mt-5 pb-5 mb-5 border rounded-5 signUpBox" >
                <div class="row">
                    <div class="col-12 text-center ">
                        <img src="resources/images/Borcelle-Photoroom.png-Photoroom.png" class="smLogo" alt="">

                    </div>
                </div>
                <div class="row">
                    <div class="col-12 text-center">
                        <h4 class="fw-bold">Let's Create New Account</h4>
                    </div>

                </div>
                <div class=" m-auto col-lg-10 col-12">
                    <div class="row g-3 mt-3">
                        <div class="col-12 d-none" id="msgdiv" onclick="reLoad();">
                            <div class="alert alert-danger" role="alert" id="msg"></div>
                        </div>
                        <div class="col-6 ">
                            <label for="" class="form-lable fw-bold">First Name</label>
                            <input type="text" class="form-control " placeholder="Jhone" id="fname" />
                        </div>

                        <div class="col-6">
                            <label for="" class="form-lable fw-bold">Last Name</label>
                            <input type="text" class="form-control " placeholder="Smith" id="lname" />
                        </div>

                        <div class="col-12">
                            <label for="" class="form-lable fw-bold">Email</label>
                            <input type="text" class="form-control " placeholder="Jhonsmith2002@gmail.com" id="email" />
                        </div>

                        <div class="col-6">
                            <label for="" class="form-lable fw-bold">User Name</label>
                            <input type="text" class="form-control " placeholder="jhonSmith&12" id="username" />
                        </div>

                        <div class="col-6">
                            <label for="" class="form-lable fw-bold">Password</label>
                            <input type="password" class="form-control " placeholder="**********" id="password" />
                        </div>

                        <div class="col-6 ">
                            <label for="" class="form-lable fw-bold">Mobile</label>
                            <input type="text" class="form-control " placeholder="0752196325" id="mobile" />
                        </div>

                        <div class="col-6">
                            <label for="" class="form-lable fw-bold">Gender</label>
                            <select name="" class="form-control bg-transparent" id="gender">
                                <option value="0">Select Your Gender</option>
                                <?php

                                include "connection.php";

                                $rs = Database::search("SELECT * FROM `gender`");
                                $num = $rs->num_rows;

                                for ($i = 0; $i < $num; $i++) {
                                    $d = $rs->fetch_assoc();

                                ?>
                                    <option value="<?php echo $d["id"] ?>"><?php echo $d["name"] ?></option>
                                <?php
                                }

                                ?>
                            </select>
                        </div>


                        <button type="button" class="btn btn-danger mt-4 col-12" style="background-color: #D80032;" onclick="signUp();">Sign Up</button>

                        <div class="col-12 text-center">
                            <span>Already have an Account? <a href="signIn.php">Sign In</a> </span>
                        </div>
                    </div>

                </div>



            </div>

            <div class="col-12 d-none d-lg-block ">
                <p class="text-center">&copy; 2024 Borcelle.lk || All Rights Reserved</p>
            </div>


        </div>



    </div>
    <script src="script.js"></script>
</body>

</html>