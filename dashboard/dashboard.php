<?php
include "../config/session.php";
include "../config/koneksi.php";

$totalBiodata = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM biodata"));
$totalPenjualan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM penjualan"));

include "../layouts/header.php";
?>

<?php include "../layouts/sidebar.php"; ?>

<div class="main">

    <?php include "../layouts/navbar.php"; ?>

    <div class="container-fluid">

        <div class="row">

            <div class="col-md-6 mb-4">

                <div class="card">

                    <div class="card-body">

                        <h5>Total Biodata</h5>

                        <h1 class="fw-bold text-primary">

                            <?= $totalBiodata ?>

                        </h1>

                    </div>

                </div>

            </div>

            <div class="col-md-6 mb-4">

                <div class="card">

                    <div class="card-body">

                        <h5>Total Penjualan</h5>

                        <h1 class="fw-bold text-success">

                            <?= $totalPenjualan ?>

                        </h1>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include "../layouts/footer.php"; ?>