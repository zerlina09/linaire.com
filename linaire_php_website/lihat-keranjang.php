<?php
session_start();

$data = [

    'Wrap Cardigan' => [
        'gambar' => 'Wrap cardigan.jpg',
        'harga' => 170000
    ],

    'Chunky Knit Cardigan' => [
        'gambar' => 'Chunky Knit Cardigan.jpg',
        'harga' => 150000
    ],

    'Flyaway Cardigan' => [
        'gambar' => 'Flyaway Cardigan.jpg',
        'harga' => 150000
    ],

    'Classic Cardigan' => [
        'gambar' => 'Classic Cardigan.jpg',
        'harga' => 150000
    ],

    'Cropped Cardigan' => [
        'gambar' => 'Cropped Cardigan.jpg',
        'harga' => 150000
    ],

    'Vest Cardigan' => [
        'gambar' => 'Vest Cardigan.jpg',
        'harga' => 150000
    ],

    'Zipped Cardigan' => [
        'gambar' => 'Zipped Cardigan.jpg',
        'harga' => 150000
    ],

    'Long Cardigan' => [
        'gambar' => 'Long Cardigan.jpg',
        'harga' => 150000
    ]
];

/* Tambah jumlah */
if (isset($_GET['tambah'])) {

    $produk = $_GET['tambah'];

    if (isset($_SESSION['keranjang'][$produk])) {
        $_SESSION['keranjang'][$produk]++;
    }

    header("Location: lihat-keranjang.php");
    exit;
}

/* Kurangi jumlah */
if (isset($_GET['kurang'])) {

    $produk = $_GET['kurang'];

    if (isset($_SESSION['keranjang'][$produk])) {

        $_SESSION['keranjang'][$produk]--;

        if ($_SESSION['keranjang'][$produk] <= 0) {
            unset($_SESSION['keranjang'][$produk]);
        }
    }

    header("Location: lihat-keranjang.php");
    exit;
}

/* Hapus produk */
if (isset($_GET['hapus'])) {

    unset($_SESSION['keranjang'][$_GET['hapus']]);

    header("Location: lihat-keranjang.php");
    exit;
}

$keranjang = $_SESSION['keranjang'] ?? [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Keranjang Belanja</title>

<link rel="stylesheet" href="style.css">

<style>

body{
    background:#faf9f7;
    font-family:'Poppins',sans-serif;
}

.container{
    width:90%;
    max-width:1200px;
    margin:40px auto;
}

.item{
    background:white;
    border:none;
    border-radius:18px;
    padding:20px;
    display:flex;
    gap:25px;
    align-items:center;
    margin-bottom:20px;
    box-shadow:0 8px 25px rgba(0,0,0,.05);
}

.item img{
    width:180px;
    height:220px;
    object-fit:cover;
    border-radius:12px;
}

.info{
    flex:1;
}

.info h3{
    font-size:24px;
    margin-bottom:10px;
}

.qty-box{
    display:flex;
    align-items:center;
    gap:15px;
    margin:15px 0;
}

.qty-btn{
    width:40px;
    height:40px;
    border:none;
    background:#f1ece6;
    border-radius:50%;
    cursor:pointer;
    font-size:18px;
}

.qty-btn:hover{
    background:#e7ddd1;
}

.btn-danger{
    background:#dc3545;
    color:white;
}

.btn-primary{
    background:black;
    color:white;
}

.btn-secondary{
    background:#6b513a;
    color:white;
}

.total{
    background:white;
    padding:30px;
    border-radius:18px;
    margin-top:30px;
    text-align:right;
    box-shadow:0 8px 25px rgba(0,0,0,.05);
}

.empty{
    text-align:center;
    margin-top:80px;
}

a{
    text-decoration:none;
}
.notif{
    position:fixed;
    top:20px;
    right:20px;
    background:#28a745;
    color:white;
    padding:15px 25px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,.2);
    z-index:9999;
    font-weight:bold;
    animation:fadeOut 4s forwards;
}

@keyframes fadeOut{
    0%,80%{
        opacity:1;
    }
    100%{
        opacity:0;
        visibility:hidden;
    }
}

</style>

</head>
<body>
<?php if(isset($_SESSION['notif'])){ ?>

<div class="notif">
    <?= $_SESSION['notif']; ?>
</div>

<?php unset($_SESSION['notif']); ?>

<?php } ?>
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

            <span>Halo, <?= htmlspecialchars($_SESSION['nama_user']); ?></span>

            <a href="logout.php">Logout</a>

        <?php }else{ ?>

            <a href="login.php">Login</a>

        <?php } ?>
    </div>

</div>

<div class="container">

    <h2>🛒 Keranjang Belanja</h2>

    <?php if (empty($keranjang)) { ?>

        <div class="empty">
            <h3>Keranjang masih kosong</h3>

            <button class="btn btn-secondary"
            onclick="location.href='produk.php'">
                Belanja Sekarang
            </button>
        </div>

    <?php } else { ?>

        <?php
        $grandTotal = 0;

        foreach ($keranjang as $produk => $qty) {

            if (!isset($data[$produk])) {
                continue;
            }

            $harga = $data[$produk]['harga'];
            $gambar = $data[$produk]['gambar'];

            $subtotal = $harga * $qty;
            $grandTotal += $subtotal;
        ?>

        <div class="item">

            <img src="assets/<?php echo $gambar; ?>" alt="<?php echo $produk; ?>">

            <div class="info">

                <h3><?php echo $produk; ?></h3>

                <p>
                    Harga :
                    Rp<?php echo number_format($harga,0,',','.'); ?>
                </p>

                <div class="qty-box">

                    <a href="?kurang=<?php echo urlencode($produk); ?>">
                        <button class="qty-btn">-</button>
                    </a>

                    <strong><?php echo $qty; ?></strong>

                    <a href="?tambah=<?php echo urlencode($produk); ?>">
                        <button class="qty-btn">+</button>
                    </a>

                </div>

                <p>
                    Subtotal :
                    <b>
                        Rp<?php echo number_format($subtotal,0,',','.'); ?>
                    </b>
                </p>

            </div>

            <div>

                <a href="?hapus=<?php echo urlencode($produk); ?>"
                onclick="return confirm('Hapus produk ini dari keranjang?')">

                    <button class="btn btn-danger">
                        Hapus
                    </button>

                </a>

            </div>

        </div>

        <?php } ?>

        <div class="total">

    <h2>
        Total :
        Rp<?php echo number_format($grandTotal,0,',','.'); ?>
    </h2>

    <div style="
        display:flex;
        justify-content:flex-end;
        gap:15px;
        margin-top:20px;
    ">

        <button
        class="btn btn-secondary"
        onclick="location.href='produk.php'">

            ← Lanjut Belanja

        </button>

        <button
        class="btn btn-primary"
        onclick="location.href='transaksi.php'">

            Checkout →

        </button>

    </div>

</div>

    <?php } ?>

</div>

</body>
</html>