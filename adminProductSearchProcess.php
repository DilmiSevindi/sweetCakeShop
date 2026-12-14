<?php

include "connection.php";

$pageNo = 0;
$page = $_POST["p"];
$productName = $_POST["aps"];

if ($page != 0) {
    $pageNo = $page;
} else {
    $pageNo = 1;
}

$q1 = "SELECT * FROM `product` WHERE `title` LIKE '%$productName%'";

$rs = Database::search($q1);
$num = $rs->num_rows;
// echo($num);

$result_per_page = 2;
$num_of_pages = ceil($num / $result_per_page);
// echo($num_of_pages);

$page_results = ($pageNo - 1) * $result_per_page;

$q2 = $q1 . " LIMIT $result_per_page OFFSET $page_results";
$rs2 = Database::search($q2);
$num1 = $rs2->num_rows;
// echo($num1);

if ($num1 == 0) {
    //No result found
?>
    <div class="text-center mt-5">
        <h1>No Result Found</h1>
    </div>
<?php
} else {
    //load page
?>

    <?php
    for ($i = 0; $i < $num1; $i++) {

        $d = $rs2->fetch_assoc();

    ?>

        <div class="col-6">
            <div class="card mb-3" style="max-width: 540px;">
                <div class="row g-0">
                    <div class="col-md-4">
                        <img src="<?php echo ($d["path"]); ?>" class="img-fluid rounded-start" alt="...">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="fw-bold text-danger"><?php echo ($d["title"]); ?></h5>
                            <p class="card-text"><?php echo ($d["description"]); ?></p>
                            <h5 class="text-danger fw-bold">Rs : <?php echo ($d["price"]); ?></h5>

                            <div class="row d-flex mt-3">
                                <div class="col-6 d-grid">
                                    <a class="btn btn-warning text-light" onclick="upDateProductIdPass(<?php echo($d['product_id'])?>);">Update</a>
                                </div>
                                <div class="col-6 d-grid">
                                    <button class="btn btn-danger">Delete</button>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    <?php
    }
    ?>


    <?php
    ?>
    <!-- pagination -->
    <div class="d-flex justify-content-center mt-5">
        <nav aria-label="Page navigation example">
            <ul class="pagination">
                <li class="page-item"><a class="page-link" <?php
                                                            if ($pageNo <= 1) {
                                                                echo ("#");
                                                            } else {
                                                            ?> onclick="adminStockSearch(<?php echo ($pageNo - 1) ?>);" <?php
                                                                                                                }


                                                                                                                    ?>>&laquo;</a></li>



                <?php

                for ($y = 1; $y <= $num_of_pages; $y++) {
                    if ($y == $pageNo) {
                ?>
                        <li class="page-item active"><a class="page-link" onclick="adminStockSearch(<?php echo ($y); ?>);"><?php echo ($y); ?></a></li>
                    <?php
                    } else {
                    ?>
                        <li class="page-item"><a class="page-link" onclick="adminStockSearch(<?php echo ($y); ?>);"><?php echo ($y); ?></a></li>
                <?php
                    }
                }

                ?>





                <li class="page-item"><a class="page-link" <?php
                                                            if ($pageNo >= $num_of_pages) {
                                                                echo ("#");
                                                            } else {
                                                            ?> onclick="adminStockSearch(<?php echo ($pageNo + 1) ?>);" <?php
                                                                                                                }


                                                                                                                    ?>>&raquo;</a></li>
            </ul>
        </nav>

    </div>
    <!-- pagination -->

<?php
}

?>