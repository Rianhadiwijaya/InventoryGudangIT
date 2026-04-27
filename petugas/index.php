<?php
session_start();
include_once "sesi_petugas.php";
$modul=(isset($_GET['m']))?$_GET['m']:"awal";
$jawal="Petugas || INV Petugas";
switch($modul){
    case 'awal': default: $aktif="Beranda"; $judul="Beranda $jawal"; include "awal.php"; break;
    case 'barang': $aktif="Barang "; $judul="Modul Barang "; include "modul/barang/index.php"; break;
    case 'barangMasuk': $aktif="Barang Masuk"; $judul="Modul Barang Masuk "; include "modul/barangMasuk/index.php"; break;
    case 'barangKeluar': $aktif="Barang Keluar"; $judul="Modul Barang Keluar"; include "modul/barangKeluar/index.php"; break;
   
}

?>
