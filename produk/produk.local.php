<?php
include "../config/session.php";
include "../config/koneksi.php";

$data = mysqli_query($conn,"SELECT * FROM produk ORDER BY id DESC");

include "../layouts/header.php";
include "../layouts/sidebar.php";
?>

<div class="main">

<?php include "../layouts/navbar.php"; ?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h3 class="fw-bold">Produk Lokal</h3>

<small class="text-muted">
Data produk yang disimpan di database
</small>

</div>

<a href="produk_tambah.php" class="btn btn-primary">

<i class="bi bi-plus-circle"></i>

Tambah Produk

</a>

</div>

<div class="card">

<div class="card-body">

<table class="table table-bordered table-striped" id="table">

<thead class="table-primary">

<tr>

<th>No</th>

<th>Gambar</th>

<th>Nama Produk</th>

<th>Kategori</th>

<th>Harga</th>

<th>Stok</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php
$no=1;
while($row=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++ ?></td>

<td>

<?php if($row['gambar']==""){ ?>

<img src="../assets/img/avatar.png" width="60">

<?php }else{ ?>

<img src="../assets/uploads/<?= $row['gambar'] ?>" width="60">

<?php } ?>

</td>

<td><?= htmlspecialchars($row['nama_produk']) ?></td>

<td><?= htmlspecialchars($row['kategori']) ?></td>

<td>Rp <?= number_format($row['harga'],0,',','.') ?></td>

<td><?= $row['stok'] ?></td>

<td>

<a href="produk_edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">

<i class="bi bi-pencil"></i>

</a>

<a href="produk_delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
onclick="return confirm('Hapus produk ini?')">

<i class="bi bi-trash"></i>

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<script>

$(function(){

$('#table').DataTable();

});

</script>

<?php include "../layouts/footer.php"; ?>