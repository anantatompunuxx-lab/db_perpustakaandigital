<?php
include "koneksi.php";

$jmlKategori=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM kategori"));
$jmlBuku=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM buku"));
$jmlAnggota=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM anggota"));
$jmlPinjam=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM peminjaman"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Perpustakaan Digital</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>

body{
background:#f5f7fb;
}

.card-custom{
border:none;
border-radius:20px;
box-shadow:0 4px 15px rgba(0,0,0,.08);
transition:.3s;
}

.card-custom:hover{
transform:translateY(-5px);
}

.navbar{
box-shadow:0 2px 10px rgba(0,0,0,.1);
}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
<div class="container">

<a class="navbar-brand" href="#">
<i class="fas fa-book"></i>
Perpustakaan Digital
</a>

</div>
</nav>

<div class="container mt-4">

<div class="row g-4">

<div class="col-md-3">
<div class="card card-custom text-center p-4">
<h1 class="text-primary">
<i class="fas fa-layer-group"></i>
</h1>
<h3><?= $jmlKategori ?></h3>
<p>Kategori</p>
</div>
</div>

<div class="col-md-3">
<div class="card card-custom text-center p-4">
<h1 class="text-success">
<i class="fas fa-book"></i>
</h1>
<h3><?= $jmlBuku ?></h3>
<p>Buku</p>
</div>
</div>

<div class="col-md-3">
<div class="card card-custom text-center p-4">
<h1 class="text-warning">
<i class="fas fa-users"></i>
</h1>
<h3><?= $jmlAnggota ?></h3>
<p>Anggota</p>
</div>
</div>

<div class="col-md-3">
<div class="card card-custom text-center p-4">
<h1 class="text-danger">
<i class="fas fa-handshake"></i>
</h1>
<h3><?= $jmlPinjam ?></h3>
<p>Peminjaman</p>
</div>
</div>

</div>

<hr class="my-5">

<div class="row">

<div class="col-md-3">
<a href="kategori/index.php" class="btn btn-primary w-100">
<i class="fas fa-folder"></i>
 Data Kategori
</a>
</div>

<div class="col-md-3">
<a href="buku/index.php" class="btn btn-success w-100">
<i class="fas fa-book"></i>
 Data Buku
</a>
</div>

<div class="col-md-3">
<a href="anggota/index.php" class="btn btn-warning w-100">
<i class="fas fa-users"></i>
 Data Anggota
</a>
</div>

<div class="col-md-3">
<a href="peminjaman/index.php" class="btn btn-danger w-100">
<i class="fas fa-handshake"></i>
 Data Peminjaman
</a>
</div>

</div>

</div>

</body>
</html>