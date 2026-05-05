<?php

include '../../config/koneksi.php';

    $id = $_POST['id'];
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];
    $foto_lama = $_POST['foto_lama'];

    $foto = $foto_lama;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== 4) {
        $file = $_FILES['foto'];
        $nama_file = time() . '_' . basename($file['name']);
        $tujuan = '../../assets/img/' . $nama_file;

        if (move_uploaded_file($file['tmp_name'], $tujuan)) {
            if (!empty($foto_lama) && file_exists('../../assets/img/' . $foto_lama)) {
                unlink('../../assets/img/' . $foto_lama);
            }
            $foto = $nama_file;
        } else {
            die("Upload foto gagal");
        }
    }

    $sql = "UPDATE mahasiswa SET nim='$nim', nama='$nama', prodi='$prodi', foto='$foto' WHERE id='$id'";
    $result = mysqli_query($conn, $sql);

    if(! $result){
        die("Gagal Mengubah data: ");
    } else {
        header("Location: index.php");
    }
?>