<?php
session_start();

if(isset($_SESSION['user'])){
    header("Location: beranda.php");
} else {
    header("Location: login.php");
}
exit;
?>