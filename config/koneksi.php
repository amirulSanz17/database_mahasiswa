<?php

$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'm_pbw_akademik';

$conn = new mysqli($host, $username, $password, $dbname);

if( ! $conn ){
    die("Koneksi Gagal: " . mysqli_connect_error());
}
//echo "koneksi berhasil";

?>