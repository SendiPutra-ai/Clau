<?php

include "../config/session.php";
include "../layouts/header.php";
include "../layouts/sidebar.php";

$json=file_get_contents("https://dummyjson.com/products");

$data=json_decode($json,true);

?>

<div class="main">

<?php include "../layouts/navbar.php"; ?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h3 class="fw-bold">

Produk REST API

</h3>

<small class="text-muted">

Data berasal dari DummyJSON API

</small>

</div>

</div>

<div class="row">

<?php

foreach($data['products'] as $produk){

?>

<div class="col-lg-4 mb-4">

<div class="card h-100 shadow">

<img

src="<?= $produk['thumbnail']; ?>"

class="card-img-top"

style="height:220px;object-fit:cover;">

<div class="card-body">

<h5>

<?= $produk['title']; ?>

</h5>

<p>

<?= substr($produk['description'],0,90); ?>...

</p>

<h4 class="text-primary">

$

<?= $produk['price']; ?>

</h4>

<span class="badge bg-success">

Stock :

<?= $produk['stock']; ?>

</span>

<span class="badge bg-warning text-dark">

⭐

<?= $produk['rating']; ?>

</span>

</div>

</div>

</div>

<?php

}

?>

</div>

</div>

</div>

<?php include "../layouts/footer.php"; ?>