<?php
session_start();
$login = isset($_SESSION['user']);
$produk = $_GET['produk'] ?? 'Wrap Cardigan';

$data = [

    'Wrap Cardigan' => [
        'gambar' => 'Wrap Cardigan.jpg',
        'harga' => 'Rp170.000',
        'stok' => '10'
    ],

    'Chunky Knit Cardigan' => [
        'gambar' => 'Chunky Knit Cardigan.jpg',
        'harga' => 'Rp150.000',
        'stok' => '20'
    ],

    'Flyaway Cardigan' => [
        'gambar' => 'Flyaway Cardigan.jpg',
        'harga' => 'Rp150.000',
        'stok' => '15'
    ],

    'Classic Cardigan' => [
        'gambar' => 'Classic Cardigan.jpg',
        'harga' => 'Rp150.000',
        'stok' => '10'
    ],

    'Cropped Cardigan' => [
        'gambar' => 'Cropped Cardigan.jpg',
        'harga' => 'Rp150.000',
        'stok' => '18'
    ],

    'Vest Cardigan' => [
        'gambar' => 'Vest Cardigan.jpg',
        'harga' => 'Rp150.000',
        'stok' => '12'
    ],

    'Zipped Cardigan' => [
        'gambar' => 'Zipped Cardigan.jpg',
        'harga' => 'Rp150.000',
        'stok' => '14'
    ],

    'Long Cardigan' => [
        'gambar' => 'Long Cardigan.jpg',
        'harga' => 'Rp150.000',
        'stok' => '16'
    ]
];

if (!isset($data[$produk])) {
    die("Produk tidak ditemukan!");
}

$item = $data[$produk];

$jumlahKeranjang = 0;

if (isset($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $qty) {
        $jumlahKeranjang += $qty;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo $produk; ?></title>

<link rel="stylesheet" href="style.css">

<style>

.detail-container{
    max-width:1400px;
    margin:auto;
    padding:50px;
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:60px;
    align-items:start;
}

.detail-img{
    width:100%;
    height:700px;
    object-fit:cover;
    border-radius:10px;
}

.product-title{
    font-size:42px;
    font-weight:500;
    margin-bottom:10px;
}

.product-price{
    font-size:30px;
    font-weight:bold;
    color:#6b513a;
    margin-bottom:20px;
}

.badge{
    display:inline-block;
    padding:8px 16px;
    background:#f7f3ed;
    border-radius:30px;
    margin-bottom:20px;
}

.product-desc{
    line-height:1.8;
    color:#555;
    margin-bottom:25px;
}

.info{
    margin-bottom:20px;
}

.info b{
    display:block;
    margin-bottom:5px;
}

.action-btn{
    width:100%;
    margin-bottom:12px;
}

.stock{
    color:#198754;
    font-weight:bold;
}

@media(max-width:768px){

    .detail-container{
        grid-template-columns:1fr;
        padding:20px;
    }

    .detail-img{
        height:450px;
    }

    .product-title{
        font-size:32px;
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

            | Halo, <?= htmlspecialchars($_SESSION['nama_user']); ?>

            | <a href="logout.php">Logout</a>

        <?php }else{ ?>

            | <a href="login.php">Login</a>

        <?php } ?>

    </div>


</div>

<div class="detail-container">

    <img
    class="detail-img"
    src="assets/<?php echo $item['gambar']; ?>"
    alt="<?php echo $produk; ?>">

    <div>

        <div class="badge">
            Premium Collection
        </div>

        <h1 class="product-title">
            <?php echo $produk; ?>
        </h1>

        <div class="product-price">
            <?php echo $item['harga']; ?>
        </div>

        <p class="product-desc">
            Cardigan premium dengan bahan lembut dan nyaman digunakan
            sepanjang hari. Cocok dipadukan dengan berbagai outfit untuk
            tampilan yang elegan, modern dan timeless.
        </p>

        <div class="info">
            <b>Stok Tersedia</b>
            <span class="stock">
                <?php echo $item['stok']; ?> pcs
            </span>
        </div>

        <div class="info">
            <b>Warna</b>
            Cream • Mocca • Navy • Black • Grey • Beige
        </div>

        <div class="info">
            <b>Ukuran</b>
            S • M • L • XL
        </div>

        <?php if($login){ ?>

    <button
    class="btn action-btn"
    onclick="location.href='keranjang.php?produk=<?php echo urlencode($produk); ?>'">

        🛒 Tambah ke Keranjang

    </button>

    <button
    class="btn action-btn"
    onclick="location.href='transaksi.php?produk=<?php echo urlencode($produk); ?>'">

        Beli Sekarang

    </button>





<?php } else { ?>

<button
class="btn action-btn"
onclick="location.href='login.php'">
🔑 Login Untuk Menambah Keranjang
</button>

<?php } ?>

<button
class="btn action-btn"
onclick="location.href='produk.php'">

    ← Kembali Belanja

</button>
    </div>

</div>

</body>
</html>