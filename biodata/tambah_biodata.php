<?php
include "../config/session.php";
include "../config/koneksi.php";

if(isset($_POST['simpan'])){

    $nama    = htmlspecialchars($_POST['nama']);
    $email   = htmlspecialchars($_POST['email']);
    $no_hp   = htmlspecialchars($_POST['no_hp']);
    $alamat  = htmlspecialchars($_POST['alamat']);

    $foto="";

    if($_FILES['foto']['name']!=""){

        $namaFile = time()."_".$_FILES['foto']['name'];
        $tmp      = $_FILES['foto']['tmp_name'];

        move_uploaded_file($tmp,"../assets/uploads/".$namaFile);

        $foto = $namaFile;

    }

    $stmt = $conn->prepare("INSERT INTO biodata(nama,email,no_hp,alamat,foto) VALUES(?,?,?,?,?)");
    $stmt->bind_param("sssss",$nama,$email,$no_hp,$alamat,$foto);
    $stmt->execute();

    header("Location: view_data.php?insert=success");
    exit();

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

<i class="bi bi-person-plus-fill"></i>

Tambah Biodata

</h4>

</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Nama Lengkap</label>

<input
type="text"
name="nama"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control">

</div>

<div class="mb-3">

<label>No HP</label>

<input
type="text"
name="no_hp"
class="form-control">

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea
name="alamat"
class="form-control"
rows="3"></textarea>

</div>

<div class="mb-3">

<label>Foto</label>

<input
type="file"
name="foto"
class="form-control"
id="foto">

</div>

<div class="mb-3 text-center">

<img
src="../assets/img/avatar.png"
id="preview"
width="150"
class="rounded shadow">

</div>

<button
class="btn btn-success"
name="simpan">

<i class="bi bi-save"></i>

Simpan

</button>

<a
href="view_data.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</div>

<script>

foto.onchange=evt=>{

const[file]=foto.files;

if(file){

preview.src=URL.createObjectURL(file);

}

}

</script>

<?php include "../layouts/footer.php"; ?>