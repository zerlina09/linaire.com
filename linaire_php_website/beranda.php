<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LINAIRE Official</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->

<div class="nav">

    <div>
        <a href="index.php">Home</a>
        <a href="produk.php">Shop</a>
        <a href="profil.php">About</a>
    </div>

    <div class="logo">
        LINAIRE
    </div>

   <div>

    <a href="lihat-keranjang.php">🛒 Keranjang</a>

    <?php if(isset($_SESSION['user'])){ ?>

        | Halo, <?= $_SESSION['nama_user']; ?>

        | <a href="logout.php"
onclick="return confirm('Apakah Anda yakin ingin logout?')">
    Logout
</a>

    <?php }else{ ?>

        | <a href="login.php">Login</a>

    <?php } ?>

</div>

</div>

<!-- HERO -->

<section class="hero">

    <div class="hero-text">

        <h1>NEW ARRIVAL</h1>

        <h2>
            Premium Cardigan Collection
        </h2>

        <p>
            Temukan koleksi cardigan premium dengan desain modern,
            nyaman dipakai sehari-hari dan cocok untuk berbagai gaya.
        </p>

        <a class="btn" href="produk.php">
            BELANJA SEKARANG
        </a>

    </div>

    <img
        src="assets/hero-cardigan.jpeg"
        alt="Hero Cardigan"
    >

</section>

<!-- FITUR -->

<div class="features">
    <b>🚚 Free Shipping</b>
    <b>✨ New Arrival</b>
    <b>🏅 Premium Quality</b>
</div>

<!-- NEW ARRIVAL -->

<div class="page">

    <h2 style="text-align:center;margin-bottom:30px;">
        NEW ARRIVAL
    </h2>

    <div class="grid">

        <div class="card">
            <img src="assets/Wrap Cardigan.jpg" class="produk-img">
            <div>
                <h3>Wrap Cardigan</h3>
                <p>Rp170.000</p>

                <a class="btn"
                href="detail.php?produk=Wrap%20Cardigan">
                    Lihat Produk
                </a>
            </div>
        </div>

        <div class="card">
            <img src="assets/Chunky Knit Cardigan.jpg" class="produk-img">
            <div>
                <h3>Chunky Knit Cardigan</h3>
                <p>Rp150.000</p>

                <a class="btn"
                href="detail.php?produk=Chunky%20Knit%20Cardigan">
                    Lihat Produk
                </a>
            </div>
        </div>

        <div class="card">
            <img src="assets/Cropped Cardigan.jpg" class="produk-img">
            <div>
                <h3>Cropped Cardigan</h3>
                <p>Rp150.000</p>

                <a class="btn"
                href="detail.php?produk=Cropped%20Cardigan">
                    Lihat Produk
                </a>
            </div>
        </div>

        <div class="card">
            <img src="assets/Vest Cardigan.jpg" class="produk-img">
            <div>
                <h3>Vest Cardigan</h3>
                <p>Rp150.000</p>

                <a class="btn"
                href="detail.php?produk=Vest%20Cardigan">
                    Lihat Produk
                </a>
            </div>
        </div>

    </div>

</div>

<!-- BANNER -->

<div style="padding:50px 58px;">

    <div style="
        background:#eee4d6;
        padding:80px;
        text-align:center;
        border-radius:10px;
    ">

        <h2 style="
            font-family:Georgia, serif;
            font-size:42px;
            margin-bottom:20px;
        ">
            Comfort Meets Elegance
        </h2>

        <p style="margin-bottom:25px;">
            Koleksi cardigan premium untuk wanita modern.
        </p>

        <a class="btn" href="produk.php">
            Shop Collection
        </a>

    </div>

</div>

<!-- BEST SELLER -->

<div class="page">

    <h2 style="text-align:center;margin-bottom:30px;">
        BEST SELLER
    </h2>

    <div class="grid">

        <div class="card">
            <img src="assets/Classic Cardigan.jpg" class="produk-img">
            <div>
                <h3>Classic Cardigan</h3>
                <p>Rp150.000</p>
            </div>
        </div>

        <div class="card">
            <img src="assets/Flyaway Cardigan.jpg" class="produk-img">
            <div>
                <h3>Flyaway Cardigan</h3>
                <p>Rp150.000</p>
            </div>
        </div>

        <div class="card">
            <img src="assets/Long Cardigan.jpg" class="produk-img">
            <div>
                <h3>Long Cardigan</h3>
                <p>Rp150.000</p>
            </div>
        </div>

        <div class="card">
            <img src="assets/Zipped Cardigan.jpg" class="produk-img">
            <div>
                <h3>Zipped Cardigan</h3>
                <p>Rp150.000</p>
            </div>
        </div>

    </div>

</div>

<!-- FOOTER -->

<div style="
    background:#2f261d;
    color:white;
    text-align:center;
    padding:40px;
    margin-top:50px;
">

    <h2 style="margin-bottom:10px;">
        LINAIRE
    </h2>

    <p>
        Premium Cardigan Collection
    </p>

</div>

</body>
</html> 