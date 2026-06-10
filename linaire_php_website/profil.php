<?php
session_start();
?>

<link rel="stylesheet" href="style.css">

<style>

body{
    background:#f8f5f1;
}

.nav{
    background:white;
    padding:20px 50px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 15px rgba(0,0,0,.05);
}

.logo{
    font-family:Georgia, serif;
    font-size:30px;
    letter-spacing:8px;
    color:#6b513a;
}

.page.row{
    max-width:1200px;
    margin:60px auto;
    padding:50px;
    background:white;
    border-radius:25px;
    display:flex;
    align-items:center;
    gap:60px;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
}

.profile-logo{
    width:380px;
    max-width:100%;
    border-radius:20px;
    transition:.4s;
}

.profile-logo:hover{
    transform:scale(1.03);
}

h1{
    font-size:48px;
    color:#6b513a;
    margin-bottom:25px;
    font-family:Georgia, serif;
    letter-spacing:2px;
}

p{
    font-size:17px;
    line-height:1.9;
    color:#555;
    margin-bottom:18px;
}

b{
    color:#6b513a;
}

a{
    text-decoration:none;
    color:#6b513a;
    transition:.3s;
}

a:hover{
    color:#a67c52;
}

.info-box{
    background:#faf7f3;
    padding:20px;
    border-radius:15px;
    margin-top:20px;
    border-left:5px solid #6b513a;
}

@media(max-width:768px){

    .page.row{
        flex-direction:column;
        text-align:center;
        padding:25px;
        margin:20px;
    }

    .profile-logo{
        width:250px;
    }

    h1{
        font-size:36px;
    }

}
</style>

<?php
$page = basename($_SERVER['PHP_SELF']);
?>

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

            | <a href="logout.php">Logout</a>

        <?php }else{ ?>

            | <a href="login.php">Login</a>

        <?php } ?>

    </div>

</div>

<div class="page row">

    <img
    class="profile-logo"
    src="assets/logo-area.png?v=10"
    alt="Logo Linaire">

    <div>

        <h1>About LINAIRE</h1>

        <p>
            LINAIRE Official adalah brand fashion wanita yang menghadirkan
            koleksi cardigan premium dengan desain modern, elegan, dan timeless.
            Setiap produk dibuat menggunakan material berkualitas untuk
            memberikan kenyamanan maksimal sekaligus menunjang penampilan
            sehari-hari.
        </p>

        <p>
            Kami percaya bahwa fashion bukan hanya tentang pakaian, tetapi juga
            cara mengekspresikan diri. Oleh karena itu, setiap koleksi LINAIRE
            dirancang agar mudah dipadukan dengan berbagai gaya dan kesempatan.
        </p>

        <div class="info-box">

            <p>
                <b>📷 Instagram :</b>
                <a href="https://www.instagram.com/linaireofficial" target="_blank">
                    @linaireofficial
                </a>
            </p>

            <p>
                <b>📱 WhatsApp :</b>
                <a href="https://wa.me/628567658054" target="_blank">
                    +62 856-7658-054
                </a>
            </p>

            <p>
                <b>📍 Alamat :</b>
                Jakarta, Indonesia
            </p>

        </div>

    </div>

</div>