<?php
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  die("Akses ditolak!");
}

// ambil data POST
$posisi = mysqli_real_escape_string($koneksi, $_POST['posisi_库位'] ?? '');
$nomor  = mysqli_real_escape_string($koneksi, $_POST['nomor_brg'] ?? '');
$nama   = mysqli_real_escape_string($koneksi, $_POST['nama_brg'] ?? '');
$spek   = mysqli_real_escape_string($koneksi, $_POST['spesifikasi_规格型号'] ?? '');
$satuan = mysqli_real_escape_string($koneksi, $_POST['satuan_单位'] ?? '');
$jumlah = mysqli_real_escape_string($koneksi, $_POST['jumlah_stok_库存量'] ?? '');
$klas   = mysqli_real_escape_string($koneksi, $_POST['klasifikasi_归属'] ?? '');
$cat1   = mysqli_real_escape_string($koneksi, $_POST['Catatan_备注1'] ?? '');
$cat2   = mysqli_real_escape_string($koneksi, $_POST['Catatan_备注2'] ?? '');

if ($posisi === '') {
  die("Error: posisi_库位 kosong.");
}

$sql = "UPDATE tb_barang SET
          nomor_brg='$nomor',
          nama_brg='$nama',
          spesifikasi_规格型号='$spek',
          satuan_单位='$satuan',
          jumlah_stok_库存量='$jumlah',
          klasifikasi_归属='$klas',
          Catatan_备注1='$cat1',
          Catatan_备注2='$cat2'
        WHERE posisi_库位='$posisi'";

if (mysqli_query($koneksi, $sql)) {
  // PENTING: jangan pakai /index.php (root), cukup index.php (router admin)
  header("Location: index.php?m=barang&s=awal&msg=updated");
  exit;
} else {
  die("Update Error: " . mysqli_error($koneksi));
}
