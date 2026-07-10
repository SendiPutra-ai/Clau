<?php

include "../config/koneksi.php";

$id=(int)$_GET['id'];

$data=mysqli_query($conn,"SELECT * FROM produk WHERE id='$id'");

echo json_encode(mysqli_fetch_assoc($data));