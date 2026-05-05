<?php

    include '../../config/koneksi.php';

    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];

    if ( empty($nim) OR empty($nama) OR empty($prodi) 
        OR mb_strlen($nim) > 13 OR mb_strlen($nama) > 100 OR mb_strlen($prodi) > 50 
        OR ! is_numeric($nim) 
        OR ! filter_var($nim, FILTER_VALIDATE_INT) ) {
        header('Location: index.php?error=Data tidak boleh kosong atau melebihi batas maksimum');
        exit();
    }

    $nama_file = $_FILES['foto']['name'];
    $ukuran_file = $_FILES['foto']['size'];
    $tmp_name = $_FILES['foto']['tmp_name'];
    $eror = $_FILES['foto']['error'];

    // Validasi 1 apakah file ada apa tidak
    if ($eror === 4){
        echo"<script>alert('Pilih foto terlebih dahulu'); window.location.href='tambah.php';</script>";
        exit();
    }

    //validasi 2 = cek ekstensi file
    $ekstensi_valid = ['jpg', 'jpeg', 'png'];
    $ekstensi_file = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
    if (! in_array($ekstensi_file, $ekstensi_valid)){
        die("Ekstensi file tidak valid");
    }

    // Validasi 3 = cek ukuran file
    if ($ukuran_file > 10000000){
        die("Ukuran file terlalu besar");
    }

    $nama_file_baru = 'foto_' . uniqid() . '.' . $ekstensi_file;
    $tujuan = '../../assets/img/' . $nama_file_baru;

    if (move_uploaded_file($tmp_name, $tujuan)) {
        $sql = "INSERT INTO mahasiswa (nama, nim, prodi, foto) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);

        // Bind parameter : s = string
        mysqli_stmt_bind_param($stmt, "ssss", $nama, $nim, $prodi, $nama_file_baru);

        if(! mysqli_stmt_execute($stmt)){
            echo("gagal menambah data. Eror: " . mysqli_stmt_error($stmt));
            die();
        }
        header("Location: index.php");
        mysqli_stmt_close($stmt);
    }
    mysqli_close($conn);
?>