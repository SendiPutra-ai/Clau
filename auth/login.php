<?php

session_start();

include "../config/koneksi.php";

$username = mysqli_real_escape_string($conn,$_POST['username']);
$password = $_POST['password'];

$query = mysqli_query($conn,"SELECT * FROM login WHERE username='$username'");

if(mysqli_num_rows($query)==1){

$data=mysqli_fetch_assoc($query);

if(password_verify($password,$data['password'])){

$_SESSION['login']=true;

$_SESSION['id']=$data['id'];

$_SESSION['nama']=$data['nama'];

$_SESSION['role']=$data['role'];

header("Location: ../dashboard/dashboard.php");

}else{

echo "<script>

alert('Password salah');

window.location='login_form.php';

</script>";

}

}else{

echo "<script>

alert('Username tidak ditemukan');

window.location='login_form.php';

</script>";

}

?>