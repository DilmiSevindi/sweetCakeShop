<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borcelle</title>

    <link rel="icon" href="resources/images/cupcakefavco.png" />
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="style.css" />

</head>

<body class="backgroundImg">
    <div class="container-fluid">
        <div class="row mt-5">
            <div class="offset-lg-2 col-lg-8 offset-lg-2 col-12 mt-3 border  rounded-5 signInBox">
                <div class="row">
                    <div class="col-12  pt-4 ">

                        <div class="row mb-4 ">
                            <?php

                            $email = "";
                            $password = "";

                            if (isset($_COOKIE["email"])) {
                                $email = $_COOKIE["email"];
                            }

                            if (isset($_COOKIE["password"])) {
                                $password = $_COOKIE["password"];
                            }


                            ?>
                            <div class="d-lg-none d-block text-center ">
                                <img src="images/Borcelle-Photoroom.png-Photoroom.png" class="smLogo" alt="">
                            </div>
                            <div class="col-lg-5 d-lg-block d-none logo ">

                            </div>
                            <div class="col-lg-6 ">
                                <div class="text-center">
                                    <h2 style="font-family: Pacifico-Regular; color:#D80032" class="d-lg-block d-none">Welcome</h2>
                                    <p>We glad to see you back with us</p>

                                </div>


                                <div class="row g-3 mt-2 ms-2 me-2 ">
                                    <div class="col-12 d-none" id="msgDiv1">
                                        <div class="alert alert-danger" id="msg1"></div>
                                    </div>
                                    <div class="col-12 ">
                                        <label for="form-lable">Email</label>
                                        <input type="text" class="form-control mt-2 bg-transparent" placeholder="jhonSmith@gmail.com" id="email" value="<?php echo ($email); ?>" />
                                    </div>

                                    <div class="col-12">
                                        <label for="form-lable">Password</label>
                                        <input type="password" class="form-control mt-2 bg-transparent" placeholder="********" id="password" value="<?php echo ($password); ?>" />
                                    </div>

                                    <div class=" col-6 mt-3">
                                        <input class="form-check-input" type="checkbox" id="rememberMe" />
                                        <label for="" class="form-label">Remember Me</label>
                                    </div>

                                    <div class="col-6 mt-3 text-end">
                                        <a href="#" onclick="forgotPassword();">Forgotten Password?</a>
                                    </div>

                                    <button class="btn btn-primary mt-3" type="button" style="background-color: #D80032; border-color: #D80032;" onclick="signIn();">Sign In</button>

                                    <span class="text-center">Don't have account? <a href="signUp.php">Register</a></span>

                                </div>

                            </div>

                            <div class="col-12 d-none d-lg-block fixed-bottom mt-3">
                                <p class="text-center">&copy; 2024 Borcelle.lk || All Rights Reserved</p>
                            </div>

                        </div>




                    </div>




                </div>

            </div>

        </div>

        <div class="row">
            <!-- modal -->
            <div class="modal" tabindex="-1" id="forgotPasswordModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Forgot Password</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">

                                <div class="col-6">
                                    <label class="form-label">New Password</label>
                                    <div class="input-group mb-3">
                                        <input type="password" class="form-control" id="np">
                                        <button class="btn btn-outline-secondary" type="button" onclick="showPassword1();" id="npb">Show</button>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <label class="form-label">Re-type Password</label>
                                    <div class="input-group mb-3">
                                        <input type="password" class="form-control" id="rnp">
                                        <button class="btn btn-outline-secondary" type="button" onclick="showPassword2();" id="rnpb">Show</button>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Verification Code</label>
                                    <input type="text" class="form-control" id="vcode" />
                                </div>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" onclick="resetPassword();">Reset</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- modal -->


        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>