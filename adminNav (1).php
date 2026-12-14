<div class="row ">
    <nav class="navbar navbar-expand-lg " style="background-color: #FED9ED;">
        <div class="container-fluid">
            <a class="navbar-brand h1 mb-0" href="adminDashboard.php">
                <img class="me-3" src="resources/images/Borcelle-Photoroom.png-Photoroom.png" height="50" />
            </a>
            <button class="navbar-toggler " type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="d-flex justify-content-center">
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-5">
                        <li class="nav-item me-2">
                            <div>

                                <img src="resources/images/user image.png" class="ms-3 mt-1" style="height: 50px; border-radius: 50px;" alt="">

                            </div>

                        </li>

                        <li class="nav-item dropdown mt-2 me-5">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <?php echo $userData["fname"] . " " . $userData["lname"] ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="adminDashboard.php">Dashboard</a></li>
                                <li><a class="dropdown-item" href="#">Admin Profile</a></li>
                                <li><a class="dropdown-item" href="#">Sign Out</a></li>

                            </ul>
                        </li>

                        <li class="nav-item me-5 mt-2">
                            <a class="nav-link active" aria-current="page" href="manageUser.php">User Management</a>
                        </li>
                        <li class="nav-item me-5 mt-2">
                            <a class="nav-link active" aria-current="page" href="productManagement.php">Product Management</a>
                        </li>
                        <li class="nav-item me-5 mt-2">
                            <a class="nav-link active" aria-current="page" href="stockManagement.php">Stock Management</a>
                        </li>

                        
                        <li class="nav-item me-5 mt-2">
                            <a class="nav-link active" aria-current="page" href="report.php">Reports</a>
                        </li>



                    </ul>

                </div>
            </div>

        </div>
    </nav>
</div>