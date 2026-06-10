
<?php
session_start();

if(!isset($_SESSION['user'])){

    echo "
    <script>
    alert('Silakan login terlebih dahulu');
    window.location='login.php';
    </script>
    ";

    exit;
}
include 'koneksi.php';

$hargaProduk = [

    'Wrap cardigan' => 170000,
    'Chunky Knit Cardigan' => 150000,
    'Flyaway Cardigan' => 150000,
    'Classic Cardigan' => 150000,
    'Cropped Cardigan' => 150000,
    'Vest Cardigan' => 150000,
    'Zipped Cardigan' => 150000,
    'Long Cardigan' => 150000

];

$produkLangsung = $_GET['produk'] ?? '';

if($produkLangsung != ''){

    // dari tombol Beli Sekarang
    $keranjang = [
        $produkLangsung => 1
    ];

}else{

    // dari Checkout Keranjang
    $keranjang = $_SESSION['keranjang'] ?? [];

}

if(empty($keranjang)){
    echo "
    <script>
    alert('Keranjang masih kosong!');
    window.location='lihat-keranjang.php';
    </script>
    ";
    exit;
}

if(isset($_POST['simpan'])){

    $nama   = mysqli_real_escape_string($conn,$_POST['nama']);
    $no_hp  = mysqli_real_escape_string($conn,$_POST['no_hp']);
    $alamat = mysqli_real_escape_string($conn,$_POST['alamat']);
    $metode  = mysqli_real_escape_string($conn,$_POST['metode']);
    $catatan = mysqli_real_escape_string($conn,$_POST['catatan']);

    if(
        empty($nama) ||
        empty($no_hp) ||
        empty($alamat)
    ){
        echo "
        <script>
        alert('Data masih belum lengkap!');
        </script>
        ";
    }else{

        foreach($keranjang as $produk => $qty){

            mysqli_query($conn,"
            INSERT INTO transaksi
            (
                nama,
                no_hp,
                alamat,
                produk,
                status
            )
            VALUES
            (
                '$nama',
                '$no_hp',
                '$alamat',
                '$produk',
                'Menunggu'
            )
            ");
        }

        if($produkLangsung == ''){
    unset($_SESSION['keranjang']);
}

        echo "
        <script>
        alert('Pesanan berhasil dibuat');
        window.location='lihat-keranjang.php';
        </script>
        ";
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Checkout LINAIRE</title>

<link rel="stylesheet" href="style.css">

<style>

body{
    background:#f8f5f1;
}

.checkout{
    width:90%;
    max-width:1000px;
    margin:30px auto;
}

.card{
    background:white;
    padding:25px;
    margin-bottom:20px;
    border-radius:15px;
    box-shadow:0 3px 15px rgba(0,0,0,.08);
}

.item{
    display:flex;
    justify-content:space-between;
    padding:15px 0;
    border-bottom:1px solid #eee;
}

.btn{
    width:100%;
    background:#6b513a;
    color:white;
    border:none;
    padding:15px;
    border-radius:10px;
    cursor:pointer;
}

.btn:hover{
    opacity:.9;
}

input, textarea{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ddd;
    border-radius:8px;
}

</style>

</head>
<body>

<div class="checkout">

<form method="POST">

<div class="card">

    <h2>📍 Alamat Pengiriman</h2>

    <input type="text"
    name="nama"
    placeholder="Nama Pembeli"
    required>

    <input type="text"
    name="no_hp"
    placeholder="No WhatsApp"
    required>

    <textarea
    name="alamat"
    placeholder="Alamat Lengkap"
    required></textarea>

</div>

<div class="card">

    <h2>🛍 Produk Yang Dibeli</h2>

    <?php
    $total = 0;

    foreach($keranjang as $produk => $qty){

        $harga = $hargaProduk[$produk] ?? 0;
        $subtotal = $harga * $qty;
        $total += $subtotal;
    ?>

    <div class="item">

        <div>
            <strong><?= $produk ?></strong><br>
            Qty : <?= $qty ?>
        </div>

        <div>
            Rp<?= number_format($subtotal,0,',','.') ?>
        </div>

    </div>

    <?php } ?>

</div>

<div class="card">

    <h2>💳 Metode Pembayaran</h2>

    <select name="metode" required style="
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ddd;
    border-radius:8px;
    ">

        <option value="">Pilih Metode Pembayaran</option>
        <option value="Transfer Bank">Transfer Bank</option>
        <option value="COD">COD</option>

    </select>

    <textarea
    name="catatan"
    placeholder="Catatan untuk penjual (opsional)"></textarea>

</div>

<div class="card">

    <h2>
        Total :
        Rp<?= number_format($total,0,',','.') ?>
    </h2>

    <button
    type="submit"
    name="simpan"
    class="btn">
        Checkout Sekarang
    </button>

</div>

</form>

</div>

</body>
</html>

