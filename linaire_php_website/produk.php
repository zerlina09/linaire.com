<?php
$page = basename($_SERVER['PHP_SELF']);
?>


<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Produk - LINAIRE</title>

<link rel="stylesheet" href="style.css">

<style>

.page-title{
    text-align:center;
    margin-bottom:50px;
}

.page-title h1{
    font-family:Georgia, serif;
    font-size:52px;
    font-weight:400;
    margin-bottom:10px;
}

.page-title p{
    color:#777;
}

.grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:35px;
}

.card{
    background:white;
    border:none;
    overflow:hidden;
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.produk-img{
    width:100%;
    height:450px !important;
    object-fit:cover !important;
    background:none !important;
    padding:0 !important;
}

.card-content{
    padding:18px;
    text-align:center;
}

.card-content h3{
    margin-bottom:8px;
    font-size:18px;
    font-weight:500;
}

.harga{
    color:#6b513a;
    font-weight:bold;
    margin-bottom:8px;
}

.stok{
    color:#777;
    font-size:13px;
    margin-bottom:15px;
}

.btn{
    width:100%;
}

.nav{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    font-family:Georgia, serif;
    letter-spacing:8px;
    font-size:28px;
}

@media(max-width:768px){

    .grid{
        grid-template-columns:repeat(2,1fr);
        gap:20px;
    }

    .produk-img{
        height:260px !important;
    }

    .page-title h1{
        font-size:36px;
    }

}

</style>

</head>
<body>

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

        |  <a href="logout.php"
onclick="return confirm('Apakah Anda yakin ingin logout?')">
    Logout
</a>

    <?php } ?>
        
    </div>

</div>

<div class="page">

    <div class="page-title">

        <h1>New Collection</h1>

        <p>
            Discover premium cardigan collections
        </p>

    </div>

    <div class="grid">

        <?php

        $p = [

            ['Wrap Cardigan.jpg', 'Wrap Cardigan', 'Rp170.000', '20'],
            ['Chunky Knit Cardigan.jpg', 'Chunky Knit Cardigan', 'Rp150.000', '15'],
            ['Flyaway Cardigan.jpg', 'Flyaway Cardigan', 'Rp150.000', '10'],
            ['Classic Cardigan.jpg', 'Classic Cardigan', 'Rp150.000', '18'],
            ['Cropped Cardigan.jpg', 'Cropped Cardigan', 'Rp150.000', '12'],
            ['Vest Cardigan.jpg', 'Vest Cardigan', 'Rp150.000', '14'],
            ['Zipped Cardigan.jpg', 'Zipped Cardigan', 'Rp150.000', '16'],
            ['Long Cardigan.jpg', 'Long Cardigan', 'Rp150.000', '11']

        ];

        foreach($p as $x){

        ?>

        <div class="card">

            <img
            class="produk-img"
            src="assets/<?php echo $x[0]; ?>"
            alt="<?php echo $x[1]; ?>">

            <div class="card-content">

                <h3><?php echo $x[1]; ?></h3>

                <div class="harga">
                    <?php echo $x[2]; ?>
                </div>

                <div class="stok">
                    Stock Available : <?php echo $x[3]; ?>
                </div>

                <button
                class="btn"
                onclick="window.location.href='detail.php?produk=<?php echo urlencode($x[1]); ?>'">

                    View Product

                </button>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

</body>
</html>