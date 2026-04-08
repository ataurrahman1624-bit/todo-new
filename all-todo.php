<?php
include 'layouts/header.php';
include_once "./controller/env.php";
$query = "SELECT * FROM `user` ";
$result = mysqli_query($db, $query);
$todos = mysqli_fetch_all($result);
print_r($result);


?>

    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-3">
                <div class="card">
                    <div class="cardHeader">title</div>
                    <div class="cardBody">title</div>
                    <div class="cardFooter">title</div>
                </div>
            </div>
        </div>
    </div>
    
<?php
include 'layouts/footer.php';
?>
