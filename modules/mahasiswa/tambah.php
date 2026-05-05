<?php
    session_start();
    if (! isset($_SESSION['login']) OR $_SESSION['login'] != true){
        header('location: login.php');
        exit;
    }
?>

<!-- Form Tambah Data Mahasiswa -->
<link rel="stylesheet" href="/data_mahasiswa/assets/css/mahasiswa-tambah.css">

<h3>Tambah Data Mahasiswa</h3>

<form action="simpan.php" method="post" enctype="multipart/form-data">
    nim : <input type="text" name="nim" maxlength="13" maxlength="13" required><br><br>
    nama : <input type="text" name="nama" maxlength="100" required><br><br>
    prodi : <input type="text" name="prodi" maxlength="50" required><br><br>
    foto : <input type="file" name="foto" accept="image/*" required><br><br>
    <input type="submit" value="kirim">
</form>