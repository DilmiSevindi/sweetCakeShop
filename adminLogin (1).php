<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cake Admin</title>

    <link rel="icon" href="resources/images/cupcakefavco.png" />
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="style.css" />
</head>

<body style="background-color: #FF407D;" class="adminSignInBox">
    <div class="container-fluid">
        <div class="row ">
            <div class="offset-lg-4 col-lg-4 offset-lg-1  col-12 mt-5 asignInBox">
                <div class="row">
                    <div class="col-12 ">
                        <div class="adminLogo"></div>
                    </div>

                    <div class="col-12 text-center">
                        <h3 class="f3">Admin Login</h3>
                    </div>


                </div>

                <div class="row g-4 mt-1 mb-5">
                    <div class="col-12  d-none" id="msgDiv3">
                        <div class="alert alert-danger " id="msg3"></div>
                    </div>
                    <div class="col-12">
                        <label for="" class="form-lable">User Name</label>
                        <input type="text" class="form-control " placeholder="jhonSmith2002" id="username"/>
                    </div>

                    <div class="col-12">
                        <label for="" class="form-lable">Password</label>
                        <input type="password" class="form-control " placeholder="**********" id="password" />
                    </div>

                    <div class="col-12 d-grid">
                        <button class="btn btn-primary" style="background-color: #D80032; border-color: #D80032;" onclick="adminSignIn();">Login</button>
                    </div>

                </div>

            </div>

            <div class="col-12 d-none d-lg-block fixed-bottom mt-3">
                <p class="text-center">&copy; 2024 Borcelle.lk || All Rights Reserved</p>
            </div>


        </div>

    </div>

    <script src="script.js"></script>
</body>

</html>