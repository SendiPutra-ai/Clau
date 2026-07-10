<?php

include "../config/session.php";
include "../config/koneksi.php";

$id=(int)$_GET['id'];

$stmt=$conn->prepare("SELECT gambar FROM produk WHERE id=?");

$stmt->bind_param("i",$id);

$stmt->execute();

$data=$stmt->get_result()->fetch_assoc();

if($data){

    if($data['gambar']!=""){

        $file="../assets/uploads/".$data['gambar'];

        if(file_exists($file)){

            unlink($file);

        }

    }

}

$hapus=$conn->prepare("DELETE FROM produk WHERE id=?");

$hapus->bind_param("i",$id);

$hapus->execute();

header("Location: produk_local.php");

exit();