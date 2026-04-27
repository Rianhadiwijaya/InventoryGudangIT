<?php 
include '../koneksi.php';

if (isset($_GET['nomor_out'])) {
    $id = $_GET['nomor_out'];

    // Query delete berdasarkan primary key
    $sql = "DELETE FROM tb_barang_out WHERE nomor_out = '$id'";
    $query = mysqli_query($koneksi, $sql);

    if ($query) {
        header("location: ?m=barangKeluar&s=awal");
        exit();
    } else {
        echo "Gagal dihapus: " . mysqli_error($koneksi);
    }
} else {
    echo "ID tidak ditemukan!";
}
?>
