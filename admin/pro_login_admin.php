<?php
include '../koneksi.php';

session_start();

$user = $_POST['user'] ?? '';
$pass = $_POST['pass'] ?? '';

$user = mysqli_real_escape_string($koneksi, $user);
$pass_md5 = md5($pass);

$sql = "SELECT * FROM tb_admin 
        WHERE username = '$user' 
          AND password = '$pass_md5'
        LIMIT 1";

$login = mysqli_query($koneksi, $sql);

if ($login && mysqli_num_rows($login) > 0) {
    $b = mysqli_fetch_assoc($login);

    // ✅ PAKAI NOMOR sebagai ID utama
    $_SESSION['idinv']      = (int)$b['nomor'];
    $_SESSION['userinv']    = $b['username'];
    $_SESSION['passinv']    = $b['password'];
    $_SESSION['namainv']    = $b['nama'];
    $_SESSION['teleponinv'] = $b['telepon'];
    $_SESSION['fotoinv']    = $b['foto'];

    header("Location: index.php?m=awal");
    exit;
} else {
    echo '<script>alert("Username/Password ada yang salah, atau akun anda belum Aktif");</script>';
    header("Location: login.php");
    exit;
}
?>
