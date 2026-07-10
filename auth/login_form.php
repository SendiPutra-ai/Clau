<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login Sistem</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{

height:100vh;

background:linear-gradient(135deg,#1e3a8a,#2563eb);

display:flex;

justify-content:center;

align-items:center;

font-family:Poppins,sans-serif;

}

.card{

border:none;

border-radius:20px;

box-shadow:0 20px 40px rgba(0,0,0,.25);

}

.btn-primary{

border-radius:10px;

}

</style>

</head>

<body>

<div class="card p-4" style="width:400px;">

<div class="text-center mb-3">

<i class="bi bi-person-circle" style="font-size:70px;color:#2563eb;"></i>

<h3>LOGIN</h3>

<p class="text-muted">Praktikum Pemrograman Berbasis Internet</p>

</div>

<form action="login.php" method="POST">

<div class="mb-3">

<label>Username</label>

<input
type="text"
name="username"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<button
class="btn btn-primary w-100">

<i class="bi bi-box-arrow-in-right"></i>

Login

</button>

</form>

</div>

</body>

</html>