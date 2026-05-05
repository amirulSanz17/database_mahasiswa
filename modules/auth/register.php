<?php

    session_start();

    include '../../config/koneksi.php';
    if($_SERVER['REQUEST_METHOD'] == "POST") {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $password_confirm = $_POST['password_confirm'];

    $sql = "SELECT password FROM pengguna WHERE username=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    if($row = mysqli_fetch_assoc($result)) {
        echo "Username sudah pernah digunakan";
    } else {
        if ($password == $password_confirm) {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO pengguna (username, password) VALUES (?,?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ss", $username, $password_hash);
            if (mysqli_stmt_execute($stmt)) {
                header('Location: login.php');
            } else {
                echo "Gagal mendaftarkan akun : ". mysqli_error($conn);
            }
        } else {
            echo "Password tidak sama dengan konfirmasi";
        }
    }
}
?>

<!-- Form Register -->
<link rel="stylesheet" href="../../assets/css/register.css">

<h3>Register</h3>

<form action="" method="post">
    username : <input type="text" name="username" required"required"><br><br>
    password : <input type="text" name="password"required"required"><br><br>
    Konfirmasi password : <input type="text" name="password_confirm" required"required"><br><br>
    <input type="submit" value="register">
</form>