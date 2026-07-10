<?php

include "../config/koneksi.php";

$id=$_POST['produk_id'];

$qty=$_POST['qty'];

$p=mysqli_query($conn,"SELECT * FROM produk WHERE id='$id'");

$p=mysqli_fetch_assoc($p);

$subtotal=$qty*$p['harga'];

$stmt=$conn->prepare("INSERT INTO cart(produk_id,nama_produk,harga,qty,subtotal)
VALUES(?,?,?,?,?)");

$stmt->bind_param(

"isdii",

$id,

$p['nama_produk'],

$p['harga'],

$qty,

$subtotal

);

$stmt->execute();

header("Location:index.php");