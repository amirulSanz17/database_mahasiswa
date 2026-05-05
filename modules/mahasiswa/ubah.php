

<?php
    session_start();

    if (! isset($_SESSION['login']) OR $_SESSION['login'] != true){
        header('location: login.php');
        exit;
    }
    include '../../config/koneksi.php';

    $id = $_GET['id'];

    if (empty($id)){
        header("Location: index.php");
    } else {
    $sql = "SELECT * FROM mahasiswa WHERE id='$id' LIMIT 1";
    mysqli_query($conn, $sql);
    $result = mysqli_query($conn, $sql);
    
    if( ! mysqli_num_rows($result)){
        header("Location: index.php");
    }else {
        $row = mysqli_fetch_assoc($result);}
    }

?>

<!-- Form Ubah Data Mahasiswa -->
<link rel="stylesheet" href="/data_mahasiswa/assets/css/mahasiswa-ubah.css">

<h3>Ubah Data Mahasiswa</h3>

<form action="edit.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?=$row['id']; ?>">
    <input type="hidden" name="foto_lama" value="<?=$row['foto']; ?>">
    Foto saat ini:<br>
    <img src="../../assets/img/<?=$row['foto']; ?>" width="100"><br><br>
    nim : <input type="text" name="nim" value="<?=$row['nim']; ?>"><br><br>
    nama : <input type="text" name="nama" value="<?=$row['nama']; ?>"><br><br>
    prodi : <input type="text" name="prodi" value="<?=$row['prodi']; ?>"><br><br>
    foto : <input type="file" name="foto" accept="image/*"><br><br>
    <input type="submit" value="kirim">
</form>