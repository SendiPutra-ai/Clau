<?php
include "../config/session.php";
include "../config/koneksi.php";

$produk=mysqli_query($conn,"SELECT * FROM produk ORDER BY nama_produk");

$cart=mysqli_query($conn,"SELECT * FROM cart ORDER BY id");

$total=mysqli_query($conn,"SELECT SUM(subtotal) total FROM cart");
$total=mysqli_fetch_assoc($total);
?>

<?php include "../layouts/header.php"; ?>
<?php include "../layouts/sidebar.php"; ?>

<div class="main">

<?php include "../layouts/navbar.php"; ?>

<div class="container-fluid">

<div class="row">

<div class="col-md-4">

<div class="card">

<div class="card-header bg-success text-white">

Tambah Produk

</div>

<div class="card-body">

<form action="proses_penjualan.php" method="POST">

<div class="mb-3">

<label>Produk</label>

<select name="produk_id" id="produk" class="form-control" required>

<option value="">Pilih Produk</option>

<?php while($p=mysqli_fetch_assoc($produk)){ ?>

<option value="<?= $p['id']?>">

<?= $p['nama_produk'];?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Harga</label>

<input type="number" id="harga" class="form-control" readonly>

</div>

<div class="mb-3">

<label>Stok</label>

<input type="number" id="stok" class="form-control" readonly>

</div>

<div class="mb-3">

<label>Qty</label>

<input type="number" name="qty" class="form-control" required>

</div>

<button class="btn btn-success w-100">

Tambah ke Keranjang

</button>

</form>

</div>

</div>

</div>

<div class="col-md-8">

<div class="card">

<div class="card-header bg-primary text-white">

Keranjang Belanja

</div>

<div class="card-body">

<table class="table table-bordered">

<thead>

<tr>

<th>No</th>

<th>Produk</th>

<th>Harga</th>

<th>Qty</th>

<th>Subtotal</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($c=mysqli_fetch_assoc($cart)){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $c['nama_produk']?></td>

<td>Rp <?= number_format($c['harga'])?></td>

<td><?= $c['qty']?></td>

<td>Rp <?= number_format($c['subtotal'])?></td>

<td>

<a
href="hapus_transaksi.php?id=<?= $c['id']?>"
class="btn btn-danger btn-sm">

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<hr>

<h3>

Total :

Rp <?= number_format($total['total'])?>

</h3>

<a
href="proses_pembayaran.php"
class="btn btn-success">

Pembayaran

</a>

</div>

</div>

</div>

</div>

</div>

</div>

<script>

document.getElementById("produk").addEventListener("change",function(){

fetch("get_nama_harga_barang.php?id="+this.value)

.then(res=>res.json())

.then(data=>{

document.getElementById("harga").value=data.harga;

document.getElementById("stok").value=data.stok;

});

});

</script>

<?php include "../layouts/footer.php"; ?>