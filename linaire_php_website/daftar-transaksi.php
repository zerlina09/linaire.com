<?php
session_start();

if(!isset($_SESSION['pelanggan'])){
    header("Location: login.php");
    exit;
}
?>

<?php
include 'koneksi.php';
?>

<link rel="stylesheet" href="style.css">

<div class="page">

<h1>Daftar Transaksi</h1>

<table>

<tr>
    <th>No</th>
    <th>Tanggal</th>
    <th>Nama Pembeli</th>
    <th>Produk</th>
    <th>Status</th>
</tr>

<?php

$no = 1;

$data = mysqli_query($conn,
"SELECT * FROM transaksi ORDER BY id DESC");

while($d = mysqli_fetch_assoc($data)){

?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['tanggal']; ?></td>
    <td><?= $d['nama']; ?></td>
    <td><?= $d['produk']; ?></td>
    <td><?= $d['status']; ?></td>
</tr>

<?php } ?>

</table>

</div>