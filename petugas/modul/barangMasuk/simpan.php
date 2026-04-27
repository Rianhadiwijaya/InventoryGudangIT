<?php
include "sesi_petugas.php";

if (isset($_POST['simpan'])) {
    include('../koneksi.php');

    $nomor          = $_POST['nomor'];
    $tanggal        = $_POST['tanggal'];
    $asal_material  = $_POST['asal_material'];
    $nomor_nota     = $_POST['nomor_nota'];
    $departemen     = $_POST['departemen_pengambilan'];
    $pengambil      = $_POST['pengambil'];
    $posisi         = $_POST['posisi'];
    $no_barang      = $_POST['no_barang'];
    $nama_barang    = $_POST['nama_barang'];
    $spesifikasi    = $_POST['spesifikasi'];
    $satuan         = $_POST['satuan'];
    $jumlah_masuk   = (int) $_POST['jumlah_masuk'];
    $catatan1       = $_POST['catatan1'];
    $catatan2       = $_POST['catatan2'];
    $catatan3       = $_POST['catatan3'];

    // 🔹 Cek apakah barang sudah ada
    $cek = mysqli_query($koneksi,
        "SELECT jumlah_masuk FROM tb_barang_in WHERE no_barang='$no_barang'"
    );

    if (mysqli_num_rows($cek) > 0) {
        // Barang sudah ada → tambah stok
        $data = mysqli_fetch_assoc($cek);
        $stok_baru = $data['jumlah_masuk'] + $jumlah_masuk;

        mysqli_query($koneksi,
            "UPDATE tb_barang_in 
             SET jumlah_masuk='$stok_baru'
             WHERE no_barang='$no_barang'"
        );
    } else {
        // Barang baru → insert
        mysqli_query($koneksi,
            "INSERT INTO tb_barang_in 
            (nomor,tanggal, asal_material, nomor_nota, departemen_pengambilan,
             pengambil, posisi, no_barang, nama_barang, spesifikasi,
             satuan, jumlah_masuk, catatan1, catatan2, catatan3)
            VALUES
            ('$nomor','$tanggal','$asal_material','$nomor_nota','$departemen',
             '$pengambil','$posisi','$no_barang','$nama_barang','$spesifikasi',
             '$satuan','$jumlah_masuk','$catatan1','$catatan2','$catatan3')"
        );
    }

    header("location:?m=barangMasuk&s=awal");
}
?>
