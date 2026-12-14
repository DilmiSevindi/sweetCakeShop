<?php

include "connection.php";

$pageNo = 0;
$page = $_POST["p"];
$customer = $_POST["cs"];

if ($page != 0) {
    $pageNo = $page;
} else {
    $pageNo = 1;
}

$q1 = "SELECT * FROM `user` WHERE `user`.`fname` LIKE '%$customer%' OR  `user`.`lname` LIKE '%$customer%'";

$rs = Database::search($q1);
$num = $rs->num_rows;
// echo($num);

$result_per_page = 5;
$num_of_pages = ceil($num / $result_per_page);
// echo($num_of_pages);

$page_results = ($pageNo - 1) * $result_per_page;

$q2 = $q1 . " LIMIT $result_per_page OFFSET $page_results";
$rs2 = Database::search($q2);
$num1 = $rs2->num_rows;
// echo($num1);

if($num1 ==0){
    //No result
    ?>
    <div class="d-flex flex-column align-items-center mt-3">
        <h5>Search no result</h5>
        <p>Cannot find any matches for search item</p>
    </div>
    <?php
}else{
    // load results
    ?>
    <table class="table text-center table-danger">
        <thead>
            <tr class="table-danger">
                <th>User id</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>email</th>
                <th>User Name</th>
                <th>Mobile</th>
                <th>Joined Date</th>
                <th>Status</th>

            </tr>
        </thead>
        <?php
        for ($i = 0; $i < $num1; $i++) {

            $d = $rs2->fetch_assoc();

        ?>

            <tr>
                <td><?php echo ($d["id"]); ?></td>
                <td><?php echo ($d["fname"]); ?></td>
                <td><?php echo ($d["lname"]); ?></td>
                <td><?php echo ($d["email"]); ?></td>
                <td><?php echo ($d["username"]); ?></td>
                <td><?php echo ($d["mobile"]); ?></td>
                <td><?php echo ($d["joined_date"]); ?></td>
                <td>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="<?php echo ($d["id"]); ?>" onchange="UserStaus(<?php echo ($d['id']); ?>);" <?php
                                                                                                                                                                        if ($d["status"] == 1) {
                                                                                                                                                                        ?> checked <?php
                                                                                                                                                                                } ?>>

                    </div>
                </td>

            </tr>
        <?php
        }
        ?>

    </table>

    <?php
}
?>


    <!-- pagination -->
    <div class="d-flex justify-content-center mt-3">
        <nav aria-label="Page navigation example">
            <ul class="pagination">
                <li class="page-item">
                    <a class="page-link" <?php

                                            if ($pageNo == 1) {
                                                echo ("#");
                                            } else {
                                            ?> onclick="cuSearch(<?php echo ($pageNo - 1) ?>);" <?php

                                                                                        }
                                                                                            ?>aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
                <?php

                for ($x = 1; $x <= $num_of_pages; $x++) {
                    if ($x == $pageNo) {
                ?>
                        <li class="page-item"><a class="page-link" onclick="cuSearch(<?php echo ($x); ?>);"><?php echo ($x); ?></a></li>
                    <?php
                    } else {
                    ?>
                        <li class="page-item"><a class="page-link" onclick="cuSearch(<?php echo ($x); ?>);"><?php echo ($x); ?></a></li>
                <?php

                    }
                }

                ?>

                <li class="page-item">
                    <a class="page-link" <?php

                                            if ($pageNo >= $num_of_pages) {
                                                echo ("#");
                                            } else {
                                            ?> onclick="cuSearch(<?php echo ($pageNo + 1) ?>);" <?php

                                                                                        }
                                                                                            ?> aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>

    </div>

<?php


?>