<?php
include "../config/session.php";
include "../config/koneksi.php";

$query = mysqli_query($conn, "SELECT * FROM biodata ORDER BY id DESC");

include "../layouts/header.php";
include "../layouts/sidebar.php";
?>

<div class="main">

    <?php include "../layouts/navbar.php"; ?>

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h3 class="fw-bold">Data Biodata</h3>
                <small class="text-muted">
                    Kelola seluruh data biodata
                </small>
            </div>

            <a href="tambah_biodata.php" class="btn btn-primary">

                <i class="bi bi-plus-circle"></i>

                Tambah Data

            </a>

        </div>

        <div class="card">

            <div class="card-body">

                <table
                    class="table table-bordered table-striped"
                    id="table">

                    <thead class="table-primary">

                        <tr>

                            <th width="60">No</th>

                            <th width="90">Foto</th>

                            <th>Nama</th>

                            <th>Email</th>

                            <th>No HP</th>

                            <th>Alamat</th>

                            <th width="170">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php

                        $no=1;

                        while($row=mysqli_fetch_assoc($query)){

                        ?>

                        <tr>

                            <td><?= $no++ ?></td>

                            <td>

                                <?php
                                if($row['foto']==""){
                                ?>

                                <img
                                    src="../assets/img/avatar.png"
                                    width="60"
                                    class="rounded">

                                <?php
                                }else{
                                ?>

                                <img
                                    src="../assets/uploads/<?= $row['foto']?>"
                                    width="60"
                                    class="rounded">

                                <?php
                                }
                                ?>

                            </td>

                            <td><?= $row['nama']?></td>

                            <td><?= $row['email']?></td>

                            <td><?= $row['no_hp']?></td>

                            <td><?= $row['alamat']?></td>

                            <td>

                                <a
                                    href="edit_data.php?id=<?= $row['id']?>"
                                    class="btn btn-warning btn-sm">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                <a
                                    href="delete_data.php?id=<?= $row['id']?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">

                                    <i class="bi bi-trash"></i>

                                </a>

                            </td>

                        </tr>

                        <?php

                        }

                        ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script>

$(document).ready(function(){

$('#table').DataTable();

});

</script>

<?php include "../layouts/footer.php"; ?>