<?php
include "../config/session.php";
include "../config/koneksi.php";

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM biodata WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

if(!$data){
    die("Data tidak ditemukan.");
}

if(isset($_POST['update'])){

    $nama    = htmlspecialchars($_POST['nama']);
    $email   = htmlspecialchars($_POST['email']);
    $no_hp   = htmlspecialchars($_POST['no_hp']);
    $alamat  = htmlspecialchars($_POST['alamat']);

    $foto = $data['foto'];

    if(!empty($_FILES['foto']['name'])){

        if($foto != "" && file_exists("../assets/uploads/".$foto)){
            unlink("../assets/uploads/".$foto);
        }

        $namaFile = time()."_".basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'],"../assets/uploads/".$namaFile);

        $foto = $namaFile;
    }

    $update = $conn->prepare("UPDATE biodata
        SET nama=?,email=?,no_hp=?,alamat=?,foto=?
        WHERE id=?");

    $update->bind_param(
        "sssssi",
        $nama,
        $email,
        $no_hp,
        $alamat,
        $foto,
        $id
    );

if($update->execute()){

    header("Location: view_data.php?update=success");
    exit();
    }else{

        echo "
        <script>

        Swal.fire({
            icon:'error',
            title:'Gagal',
            text:'Data gagal diperbarui'
        });

        </script>";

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

<h4 class="mb-0">

<i class="bi bi-pencil-square"></i>

Edit Biodata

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
value="<?= htmlspecialchars($data['nama']) ?>"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="<?= htmlspecialchars($data['email']) ?>">

</div>

<div class="mb-3">

<label>No HP</label>

<input
type="text"
name="no_hp"
class="form-control"
value="<?= htmlspecialchars($data['no_hp']) ?>">

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea
name="alamat"
class="form-control"
rows="3"><?= htmlspecialchars($data['alamat']) ?></textarea>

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

<?php if($data['foto']!=""){ ?>

<img
src="../assets/uploads/<?= $data['foto']; ?>"
id="preview"
width="170"
class="rounded shadow">

<?php }else{ ?>

<img
src="../assets/img/avatar.png"
id="preview"
width="170"
class="rounded shadow">

<?php } ?>

</div>

<button
type="submit"
name="update"
class="btn btn-warning">

<i class="bi bi-save"></i>

Update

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

document.getElementById("foto").onchange=function(e){

const[file]=this.files;

if(file){

document.getElementById("preview").src=URL.createObjectURL(file);

}

}

</script>

<?php include "../layouts/footer.php"; ?>