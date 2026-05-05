<?php
    session_start();

    if (! isset($_SESSION['login']) OR $_SESSION['login'] != true){
        header('location: ../auth/login.php');
        exit;
    }

    // Koneksi ke database
    include '../../config/koneksi.php';

    // Header dan navbar
    include '../../includes/header.php'; 

    // Dashboard Tabel Mahasiswa
    include 'tabel.php';

    // Footer
    include '../../includes/footer.php';

?>
