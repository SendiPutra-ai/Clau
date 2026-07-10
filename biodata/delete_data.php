<?php

include "../config/session.php";
include "../config/koneksi.php";

if(!isset($_GET['id'])){

    header("Location:view_data.php");
    exit();

}

$id=(int)$_GET['id'];

$stmt=$conn->prepare("SELECT foto FROM biodata WHERE id=?");

$stmt->bind_param("i",$id);

$stmt->execute();

$result=$stmt->get_result();

$data=$result->fetch_assoc();

if($data){

    if($data['foto']!=""){

        $file="../assets/uploads/".$data['foto'];

        if(file_exists($file)){

            unlink($file);

        }

    }

}

$hapus=$conn->prepare("DELETE FROM biodata WHERE id=?");

$hapus->bind_param("i",$id);

$hapus->execute();

header("Location:view_data.php?hapus=success");

exit();

?>