<?php
include "../config/session.php";
include "../config/koneksi.php";

if(isset($_POST['simpan'])){

    $nama_produk = htmlspecialchars($_POST['nama_produk']);
    $kategori    = htmlspecialchars($_POST['kategori']);
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];

    $gambar = "";

    if(!empty($_FILES['gambar']['name'])){

        $gambar = time()."_".basename($_FILES['gambar']['name']);

        move_uploaded_file(
            $_FILES['gambar']['tmp_name'],
            "../assets/uploads/".$gambar
        );

    }

    $stmt = $conn->prepare("INSERT INTO produk(nama_produk,kategori,harga,stok,gambar) VALUES(?,?,?,?,?)");

    $stmt->bind_param(
        "ssdis",
        $nama_produk,
        $kategori,
        $harga,
        $stok,
        $gambar
    );

    if($stmt->execute()){

        header("Location: produk_local.php");
        exit();

    }

}

include "../layouts/header.php";
include "../layouts/sidebar.php";
?>

<div class="main">

<?php include "../layouts/navbar.php"; ?>

<div class="container-fluid">

<div class="card">

<div class="card-header bg-primary text-white">

<h4 class="mb-0">

<i class="bi bi-box-seam"></i>

Tambah Produk

</h4>

</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Nama Produk</label>

<input
type="text"
name="nama_produk"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Kategori</label>

<input
type="text"
name="kategori"
class="form-control"
required>

</div>

<div class="row">

<div class="col-md-6">

<div class="mb-3">

<label>Harga</label>

<input
type="number"
name="harga"
class="form-control"
required>

</div>

</div>

<div class="col-md-6">

<div class="mb-3">

<label>Stok</label>

<input
type="number"
name="stok"
class="form-control"
required>

</div>

</div>

</div>

<div class="mb-3">

<label>Gambar Produk</label>

<input
type="file"
name="gambar"
id="gambar"
class="form-control">

</div>

<div class="text-center mb-3">

<img
src="../assets/img/avatar.png"
id="preview"
width="180"
class="rounded shadow">

</div>

<button
type="submit"
name="simpan"
class="btn btn-success">

<i class="bi bi-save"></i>

Simpan

</button>

<a
href="produk_local.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</div>

<script>

document.getElementById("gambar").onchange=function(){

const[file]=this.files;

if(file){

document.getElementById("preview").src=URL.createObjectURL(file);

}

}

</script>

<?php include "../layouts/footer.php"; ?>