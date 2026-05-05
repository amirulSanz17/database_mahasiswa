<?php
session_start();
if (! isset($_SESSION['login']) OR $_SESSION['login'] != true){
        header('location: modules/auth/login.php');
        exit;
    }
header("Location: modules/mahasiswa/index.php");
exit;
?>
