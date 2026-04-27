<?php
include "sesi_admin.php";

if (isset($_GET['id'])) {
    include "../koneksi.php";
    $id = $_GET['id'];

    // Ambil data admin berdasarkan ID
    $sql = "SELECT * FROM tb_admin WHERE nomor='$id'";
    $result = mysqli_query($koneksi, $sql);
    $r = mysqli_fetch_array($result);

    // Jika ada FOTO, hapus file fotonya
    if (!empty($r['foto']) && file_exists("../images/admin/" . $r['foto'])) {
        unlink("../images/admin/" . $r['foto']);
    }

    // Hapus data dari database
    $sqlDelete = "DELETE FROM tb_admin WHERE nomor='$id'";
    $hapus = mysqli_query($koneksi, $sqlDelete);

    if ($hapus) {
        // Kembali ke halaman daftar admin
        header("Location: ?m=admin&s=awal");
        exit();
    } else {
        echo "Data admin gagal dihapus!<br>";
        echo mysqli_error($koneksi);
    }
} else {
    echo "ID admin tidak ditemukan!";
}
?>
