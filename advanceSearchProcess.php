<?php

include "connection.php";

$pageno = 0;
$page = $_POST["p"];

$category = $_POST["c"];
$flavor = $_POST["f"];
$shape = $_POST["s"];
$max = $_POST["max"];
$min = $_POST["min"];

$status = 0; //No condition

if (0 != $page) {
    $pageno = $page;
} else {
    $pageno = 1;
}

$q = "SELECT * FROM `product` INNER JOIN `category` ON `product`.`category_cat_id` = `category`.`cat_id` 
INNER JOIN `flavor` ON `product`.`flavor_flavor_id` = `flavor`.`flavor_id` INNER JOIN `shape` 
ON `product`.`shape_shape_id` = `shape`.`shape_id`";

//search by category

if ($status == 0 && $category != 0) {
    //1st time search by category (WHERE)
    $q .= " WHERE `category`.`cat_id` = '" . $category . "'";
    $status = 1;
} elseif ($status != 0 && $category != 0) {
    //2st time search by category (WHERE)
    $q .= " AND `category`.`cat_id` = '" . $category . "'";
}

//search by flavor

if ($status == 0 && $flavor != 0) {
    //1st search by flavor
    $q .= " WHERE `flavor`.`flavor_id` = '" . $flavor . "'";
    $status = 1;
} elseif ($status != 0 && $flavor != 0) {
    //2nd search by flavor
    $q .= " AND `flavor`.`flavor_id` = '" . $flavor . "'";
}

//search by shape

if ($status == 0 && $shape != 0) {
    //1st search by flavor
    $q .= " WHERE `shape`.`shape_id` = '" . $shape . "'";
    $status = 1;
} elseif ($status != 0 && $shape != 0) {
    //2nd search by flavor
    $q .= " AND `shape`.`shape_id` = '" . $shape . "'";
}


//search by Max price

if (empty($min) && !empty($max)) {
    if ($status == 0) {
        $q .= " WHERE `product`.`price` <= '" . $max . "' ORDER BY `product`.`price` ASC";
        $status = 1;
    } elseif ($status != 0) {
        $q .= " AND `product`.`price` <= '" . $max . "' ORDER BY `product`.`price` ASC";
    }
}

//search by Min price

if (!empty($min) && empty($max)) {
    if ($status == 0) {
        $q .= " WHERE `product`.`price` >= '" . $min . "' ORDER BY `product`.`price` ASC";
        $status = 1;
    } elseif ($status != 0) {
        $q .= " AND `product`.`price` >= '" . $min . "' ORDER BY `product`.`price` ASC";
    }
}



//search by price change

if (!empty($min) && !empty($max)) {
    if ($status == 0) {
        $q .= " WHERE `product`.`price` BETWEEN '" . $min . "' AND '" . $max . "' ORDER BY `product`.`price` ASC";
        $status = 1;
    } elseif ($status != 0) {
        $q .= " AND `product`.`price` BETWEEN '" . $min . "' AND '" . $max . "' ORDER BY `product`.`price` ASC";
    }
}

$rs = Database::search($q);
$num = $rs->num_rows;
// echo($num);

$results_per_page = 6;
$num_of_pages = ceil($num / $results_per_page);
// echo($num_of_pages);

$page_results = ($pageno - 1) * $results_per_page;

$q2 = $q . " LIMIT $results_per_page OFFSET $page_results";
$rs2 = Database::search($q2);
$num2 = $rs2->num_rows;
// echo($num2);

if ($num2 == 0) {
    //search no result
?>
    <div class="d-flex flex-column align-items-center mt-5">
        <h5>Search no result</h5>
        <p>Cannot find any matches for search item</p>
    </div>

    <?php

} else {
    //load search
    for ($i = 0; $i < $num2; $i++) {
        $d =  $rs2->fetch_assoc();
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
                                            ?> onclick="advanceSearch(<?php echo ($pageno - 1) ?>);" <?php

                                                                                                }
                                                                                                    ?>aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
                <?php

                for ($x = 1; $x <= $num_of_pages; $x++) {
                    if ($x == $pageno) {
                ?>
                        <li class="page-item"><a class="page-link" onclick="advanceSearch(<?php echo ($x); ?>);"><?php echo ($x); ?></a></li>
                    <?php
                    } else {
                    ?>
                        <li class="page-item"><a class="page-link" onclick="advanceSearch(<?php echo ($x); ?>);"><?php echo ($x); ?></a></li>
                <?php

                    }
                }

                ?>

                <li class="page-item">
                    <a class="page-link" <?php

                                            if ($pageno >= $num_of_pages) {
                                                echo ("#");
                                            } else {
                                            ?> onclick="advanceSearch(<?php echo ($pageno + 1) ?>);" <?php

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