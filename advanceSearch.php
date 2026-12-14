<?php

session_start();
$_SESSION["a"];
include "connection.php";

if (isset($_SESSION["a"])) {
    $userData = $_SESSION["a"];
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Advance Search</title>

        <link rel="icon" href="resources/images/cupcakefavco.png" />
        <link rel="stylesheet" href="bootstrap.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
        <link rel="stylesheet" href="style.css" />

    </head>

    <body style="background-color:#F0EBE3;">
        <?php

        include "cnavbar.php";

        ?>

        <div class="container mt-5">
            <div class="row">
                <div class="col-12 mt-5 mt-5">
                    <h5 class="text-center bg-danger text-light pt-2 pb-2">Advance Search</h5>
                </div>

                <div class="border border-light mt-4 p-5 col-lg-10 col-12 rounded-4 offset-1">
                    <div class="row ">
                        <div class="row col-lg-6 col-12 ms-auto">
                            <label class="col-3 form-label">Category :</label>
                            <select class="form-select col-9" id="cat">
                                <option value="0">Select Category</option>
                                <?php

                                $rs = Database ::search("SELECT * FROM `category`");
                                $num = $rs->num_rows;
                                
                                for ($i=0; $i <$num ; $i++) { 
                                    $d = $rs->fetch_assoc();
                                    ?>
                                    <option value="<?php echo($d["cat_id"]);?>"><?php echo($d["cat_name"]);?></option>
                                    <?php
                                }

                                ?>
                                
                            </select>
                        </div>

                        <div class="row col-lg-6 col-12 ms-auto">
                            <label class="col-3 form-label">Flavor :</label>
                            <select class="form-select col-9" id="fl">
                                <option value="0">Select Flavor</option>
                                <?php

                                $rs1 = Database ::search("SELECT * FROM `flavor`");
                                $num1 = $rs1->num_rows;
                                
                                for ($x=0; $x <$num1 ; $x++) { 
                                    $d1 = $rs1->fetch_assoc();
                                    ?>
                                    <option value="<?php echo($d1["flavor_id"]);?>"><?php echo($d1["flavor_name"]);?></option>
                                    <?php
                                }

                                ?>
                            </select>
                        </div>



                    </div>

                    <div class="row mt-4">
                        <div class="row col-12 ms-auto">
                            <label class="col-3 form-label">Shape :</label>
                            <select class="form-select col-9" id="sh">
                                <option value="0">Select Shape</option>
                                <?php

                                $rs2 = Database ::search("SELECT * FROM `shape`");
                                $num2 = $rs2->num_rows;
                                
                                for ($y=0; $y <$num2 ; $y++) { 
                                    $d2 = $rs2->fetch_assoc();
                                    ?>
                                    <option value="<?php echo($d2["shape_id"]);?>"><?php echo($d2["shape_name"]);?></option>
                                    <?php
                                }

                                ?>
                            </select>
                        </div>

                        

                    </div>

                    <div class="row mt-5">
                        <div class="row col-lg-6 col-12 ms-auto">

                            <input type="number" class="form-control" placeholder="Max Price" id="map" />
                        </div>

                        <div class="row col-lg-6 col-12 ms-auto">

                            <input type="number" class="form-control" placeholder="Min Price" id="mip"/>
                        </div>

                        <div class="text-center ms-2  mt-3">
                            <button class="btn btn-danger col-12" onclick="advanceSearch(0);">Search</button>
                        </div>


                    </div>



                </div>

                <div class="row" id="advancedSearchResult">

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