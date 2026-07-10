<?php
include "../config/session.php";
include "../config/koneksi.php";

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM produk WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

$data = $stmt->get_result()->fetch_assoc();

if(!$data){
    die("Produk tidak ditemukan");
}

if(isset($_POST['update'])){

    $nama_produk = htmlspecialchars($_POST['nama_produk']);
    $kategori    = htmlspecialchars($_POST['kategori']);
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];

    $gambar = $data['gambar'];

    if(!empty($_FILES['gambar']['name'])){

        if($gambar != "" && file_exists("../assets/uploads/".$gambar)){
            unlink("../assets/uploads/".$gambar);
        }

        $gambar = time()."_".basename($_FILES['gambar']['name']);

        move_uploaded_file(
            $_FILES['gambar']['tmp_name'],
            "../assets/uploads/".$gambar
        );

    }

    $update = $conn->prepare("UPDATE produk
        SET nama_produk=?,kategori=?,harga=?,stok=?,gambar=?
        WHERE id=?");

    $update->bind_param(
        "ssdisi",
        $nama_produk,
        $kategori,
        $harga,
        $stok,
        $gambar,
        $id
    );

    if($update->execute()){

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

<div class="card-header bg-warning">

<h4>Edit Produk</h4>

</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Nama Produk</label>

<input
type="text"
name="nama_produk"
class="form-control"
value="<?= htmlspecialchars($data['nama_produk']) ?>"
required>

</div>

<div class="mb-3">

<label>Kategori</label>

<input
type="text"
name="kategori"
class="form-control"
value="<?= htmlspecialchars($data['kategori']) ?>"
required>

</div>

<div class="row">

<div class="col-md-6">

<label>Harga</label>

<input
type="number"
name="harga"
class="form-control"
value="<?= $data['harga'] ?>"
required>

</div>

<div class="col-md-6">

<label>Stok</label>

<input
type="number"
name="stok"
class="form-control"
value="<?= $data['stok'] ?>"
required>

</div>

</div>

<br>

<div class="mb-3">

<label>Gambar</label>

<input
type="file"
name="gambar"
id="gambar"
class="form-control">

</div>

<div class="text-center">

<?php if($data['gambar']!=""){ ?>

<img
src="../assets/uploads/<?= $data['gambar'] ?>"
width="180"
id="preview"
class="rounded shadow">

<?php }else{ ?>

<img
src="../assets/img/avatar.png"
width="180"
id="preview"
class="rounded shadow">

<?php } ?>

</div>

<br>

<button
type="submit"
name="update"
class="btn btn-warning">

Update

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

gambar.onchange=function(){

const[file]=this.files;

if(file){

preview.src=URL.createObjectURL(file);

}

}

</script>

<?php include "../layouts/footer.php"; ?>