<?php

include "connection.php";

$pageno = 0;
$page = $_POST["p"];
$cakeName = $_POST["cname"];

if (0 != $page) {
    $pageno = $page;
} else {
    $pageno = 1;
}

$q = "SELECT * FROM `product` WHERE `product`.`title` LIKE  '%$cakeName%'";

$rs = Database::search($q);
$num = $rs->num_rows;
// echo($num);

$result_per_page = 6;
$num_of_pages = ceil($num / $result_per_page);
// echo($num_of_pages);

$page_results = ($pageno - 1) * $result_per_page;

$q2 = $q . " LIMIT $result_per_page OFFSET $page_results";
$rs2 = Database::search($q2);
$num2 = $rs2->num_rows;
// echo($num2);

if ($num2 == 0) {
    //Not found
?>
    <div class="d-flex flex-column align-items-center mt-5">
        <h5>Search no result</h5>
        <p>Cannot find any matches for search item</p>
    </div>
    <?php
} else {
    //load result
    for ($i = 0; $i < $num2; $i++) {
        $d = $rs2->fetch_assoc();
    ?>

        <!-- load Product -->
        <div class="col-lg-4 col-md-6 col-12 mt-2">
            <div class="card" style="width:300px;">
                <a href="singleProductView.php"><img src="<?php echo ($d["path"]); ?>" height="300px" class="card-img-top" alt="..."></a>
                <div class="card-body">
                    <h5 class="card-title fw-bolder"><?php echo ($d["title"]); ?></h5>
                    <h5 class="text-danger fw-bold">Rs : <?php echo ($d["price"]); ?></h5>
                    <h6 class="card-text mb-0"><?php echo ($d["description"]); ?></h6>

                    <div class="d-flex justify-content-between mt-2">
                        <button class="btn btn-danger">Add to cart</button>
                        <button class="btn btn-warning ms-2">Buy Now</button>
                    </div>
                </div>
            </div>

        </div>

        <!-- load Product -->

    <?php
    }

    ?>
    <!-- pagination -->

    <div class="d-flex justify-content-center mt-3">
        <nav aria-label="Page navigation example">
            <ul class="pagination">
                <li class="page-item">
                    <a class="page-link" <?php

                                            if ($pageno == 1) {
                                                echo ("#");
                                            } else {
                                            ?> onclick="loadProduct(<?php echo ($pageno - 1) ?>);" <?php

                                                                                                }
                                                                                                    ?>aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
                <?php

                for ($x = 1; $x <= $num_of_pages; $x++) {
                    if ($x == $pageno) {
                ?>
                        <li class="page-item"><a class="page-link" onclick="loadProduct(<?php echo ($x); ?>);"><?php echo ($x); ?></a></li>
                    <?php
                    } else {
                    ?>
                        <li class="page-item"><a class="page-link" onclick="loadProduct(<?php echo ($x); ?>);"><?php echo ($x); ?></a></li>
                <?php

                    }
                }

                ?>

                <li class="page-item">
                    <a class="page-link" <?php

                                            if ($pageno >= $num_of_pages) {
                                                echo ("#");
                                            } else {
                                            ?> onclick="loadProduct(<?php echo ($pageno + 1) ?>);" <?php

                                                                                                }
                                                                                                    ?> aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>

    </div>

    <!-- pagination -->


<?php

}

?>