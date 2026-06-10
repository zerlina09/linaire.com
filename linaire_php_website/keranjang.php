<?php
session_start();

/* Cek login */
if(!isset($_SESSION['user'])){

    echo "
    <script>
    alert('Silakan login terlebih dahulu');
    window.location='login.php';
    </script>
    ";

    exit;
}

$produk = $_GET['produk'] ?? '';

if($produk != ''){

    if(!isset($_SESSION['keranjang'])){
        $_SESSION['keranjang'] = [];
    }

    if(isset($_SESSION['keranjang'][$produk])){

        $_SESSION['keranjang'][$produk]++;

    }else{

        $_SESSION['keranjang'][$produk] = 1;

    }

    // Notifikasi sukses
    $_SESSION['notif'] = "✅ $produk berhasil ditambahkan ke keranjang!";
}

/* Arahkan ke halaman keranjang */
header("Location: lihat-keranjang.php");
exit;
?>