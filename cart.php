<?php
include "connection.php";
session_start();
$user = $_SESSION["a"];
$netTotal = 0;

$rs = Database::search("SELECT * FROM `cart` INNER JOIN `product` 
ON `cart`.`product_product_id` = `product`.`product_id` WHERE `cart`.`user_id`='" . $user["id"] . "'");

$num = $rs->num_rows;

if ($num > 0) {
    //load Product

?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Shopping Cart</title>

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
                <div class="col-12 mt-5">
                    <h5 class="text-center bg-danger text-light pt-2 pb-2">Shopping Cart</h5>
                </div>

                <div class="col-12 mt-3">
                    <table class="table text-center table-danger">
                        <tbody>
                            <?php

                            for ($i = 0; $i < $num; $i++) {
                                $d = $rs->fetch_assoc();

                                $total = $d["price"] * $d["cart_qty"];
                                $netTotal += $total;

                            ?>

                                <tr class="table-danger">
                                    <td class=""><img src="<?php echo($d["path"]);?>" class="rounded-4 pt-1" height="150px"></td>
                                    <td class="pt-5">
                                        <h5><?php echo($d["title"]);?></h5>
                                        <h6 class="text-danger fw-bold">Price (Per item ) : Rs.<?php echo($d["price"]);?> </h6>
                                    </td>
                                    <td class="pt-5"><?php echo($d["weight"]);?> Kg</td>
                                    <td class="pt-5">
                                        
                                        <h5 class="text-danger fw-bold">Rs : <?php echo($total);?></h5>
                                        <h6>Total</h6>
                                        
                                    </td>
                                    <td class="pt-5 text-center w-25">
                                        <div class="d-flex align-items-center  gap-2">
                                            <button class="btn btn-light btn-sm" onclick="decrementCartQty('<?php echo $d['cart_id'] ?>');">-</button>
                                            <input type="number" class="form-control form-control-sm text-center" id="qty<?php echo $d['cart_id']?>" style="max-width: 100px;" value="<?php echo $d["cart_qty"] ?>" disabled/>
                                            <button class="btn btn-light btn-sm" onclick="incrementCartQty('<?php echo $d['cart_id'] ?>');">+</button>
                                        </div>
                                    </td>

                                    <td class="fs-4 pt-5"><i class="bi bi-x-circle-fill" onclick="removeCart('<?php echo $d['cart_id'] ?>');"></i></td>

                                </tr>

                            <?php

                            }


                            ?>



                        </tbody>

                    </table>

                </div>

                <div class="d-flex flex-column align-items-end mt-3">
                    <h6 class="fw-bold">Number of items :<span class="text-primary fw-bold"><?php echo($num);?></span></h6>
                    <h5 class="fw-bold">Delivery Fee : <span class="text-muted fw-bold">Rs.500</span></h5>
                    <h3 class="fw-bold">Net Total : <span class="text-danger fw-bold">Rs.<?php echo($netTotal+500);?></span></h3>
                    <button class="btn btn-warning col-3 mt-3 mb-4" onclick="checkOut();">CHECKOUT</button>
                </div>

            </div>

        </div>

        <script type="text/javascript" src="https://www.payhere.lk/lib/payhere.js"></script>
        <script src="script.js"></script>
    </body>

    </html>

<?php

} else {
    include "emptyCart.php";
}

?>