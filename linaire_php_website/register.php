<?php
include 'koneksi.php';

if(isset($_POST['daftar'])){

    $nama     = mysqli_real_escape_string($conn,$_POST['nama']);
    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);

    $cek = mysqli_query($conn,"
    SELECT * FROM pelanggan
    WHERE username='$username'
    ");

    if(mysqli_num_rows($cek) > 0){

        echo "
        <script>
            alert('Username sudah digunakan!');
        </script>
        ";

    }else{

        mysqli_query($conn,"
        INSERT INTO pelanggan
        (nama,username,password)
        VALUES
        ('$nama','$username','$password')
        ");

        echo "
        <script>
            alert('Registrasi berhasil!');
            window.location='login.php';
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Daftar Akun - LINAIRE</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;

    background:
    linear-gradient(
        rgba(248,245,241,.88),
        rgba(248,245,241,.88)
    ),
    url('assets/Wrap Cardigan.jpg');

    background-size:cover;
    background-position:center;
}

.register-box{

    width:100%;
    max-width:430px;

    background:white;

    padding:45px;

    border-radius:25px;

    box-shadow:
    0 15px 40px rgba(0,0,0,.10);

}

.logo{

    text-align:center;

    font-size:34px;

    letter-spacing:8px;

    color:#6b513a;

    font-family:Georgia,serif;

    margin-bottom:8px;

}

.subtitle{

    text-align:center;

    color:#888;

    margin-bottom:35px;

    font-size:14px;

}

h1{

    text-align:center;

    color:#6b513a;

    margin-bottom:30px;

    font-size:28px;

    font-weight:600;

}

.input-group{

    margin-bottom:18px;

}

.input-group input{

    width:100%;

    padding:15px;

    border:1px solid #ddd;

    border-radius:12px;

    font-size:15px;

    transition:.3s;

}

.input-group input:focus{

    outline:none;

    border-color:#6b513a;

    box-shadow:
    0 0 0 3px rgba(107,81,58,.10);

}

.btn{

    width:100%;

    padding:15px;

    border:none;

    border-radius:12px;

    background:#6b513a;

    color:white;

    font-size:16px;

    font-weight:600;

    cursor:pointer;

    transition:.3s;

}

.btn:hover{

    background:#8a6b4e;

}

.login-link{

    text-align:center;

    margin-top:20px;

    color:#666;

}

.login-link a{

    text-decoration:none;

    color:#6b513a;

    font-weight:bold;

}

.login-link a:hover{

    text-decoration:underline;

}

.footer-text{

    text-align:center;

    margin-top:25px;

    color:#999;

    font-size:12px;

}

@media(max-width:768px){

    .register-box{

        margin:20px;

        padding:30px;

    }

    .logo{

        font-size:28px;

        letter-spacing:5px;

    }

}

</style>

</head>
<body>

<div class="register-box">

    <div class="logo">
        LINAIRE
    </div>

    <div class="subtitle">
        Premium Cardigan Collection
    </div>

    <h1>Daftar Akun</h1>

    <form method="POST">

        <div class="input-group">

            <input
            type="text"
            name="nama"
            placeholder="Nama Lengkap"
            required>

        </div>

        <div class="input-group">

            <input
            type="text"
            name="username"
            placeholder="Username"
            required>

        </div>

        <div class="input-group">

            <input
            type="password"
            name="password"
            placeholder="Password"
            required>

        </div>

        <button
        type="submit"
        name="daftar"
        class="btn">

            Daftar

        </button>

    </form>

    <div class="login-link">

        Sudah punya akun?

        <a href="login.php">
            Login Sekarang
        </a>

    </div>

    <div class="footer-text">

        © 2025 LINAIRE Official

    </div>

</div>

</body>
</html>