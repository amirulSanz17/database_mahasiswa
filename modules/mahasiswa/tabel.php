<link rel="stylesheet" href="/data_mahasiswa/assets/css/mahasiswa-index.css">

<h2>Data Mahasiswa</h2>

<a href="tambah.php" class="button-link">Tambah Data</a>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Foto</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Prodi</th>
        <th>Aksi</th>
    </tr>
<?php
    $no=1;
    $sql = "SELECT * FROM mahasiswa";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)){
?>
    <tr>
        <td><?=$no++; ?></td>
        <td><img src="../../assets/img/<?=$row['foto'] ? $row['foto'] : 'no_image.png' ?>" height="50px"></td>
        <td><?=$row['nim']; ?></td>
        <td><?=$row['nama']; ?></td>
        <td><?=$row['prodi']; ?></td>
        <td>
            <a href="ubah.php?id=<?=$row['id']; ?>">Ubah</a> | 
            <a href="hapus.php?id=<?=$row['id']; ?>" onclick="return confirm('yakin hapus?')">Hapus</a>
        </td>
    </tr>
<?php
    }
?>
</table>