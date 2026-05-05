<?php

include '../../config/koneksi.php';

    $id = $_GET['id'];
    $nim = $_GET['nim'];
    $nama = $_GET['nama'];
    $prodi = $_GET['prodi'];

    $sql = "DELETE FROM mahasiswa WHERE id='$id'";
    $result = mysqli_query($conn, $sql);

    if(! $result){
        die("Gagal Menghapus Data");
    } else {
        header("Location: index.php");
    }


?>