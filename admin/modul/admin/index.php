<?php
include_once "sesi_admin.php";

$m = $_GET['m'] ?? 'awal';
$s = $_GET['s'] ?? 'awal';

switch ($m) {

  // =======================
  // MODUL ADMIN
  // =======================
  case 'admin':
    switch ($s) {
      case 'awal':
      default:
        include "modul/admin/title.php";
        break;
      case 'simpan':
        include "modul/admin/simpan.php";
        break;
      case 'hapus':
        include "modul/admin/hapus.php";
        break;
      case 'ubah':
        include "modul/admin/ubah.php";
        break;
      case 'update':
        include "modul/admin/update.php";
        break;
    }
    break;

  // =======================
  // MODUL BARANG
  // =======================
  case 'barang':
    switch ($s) {
      case 'awal':
      default:
        include "modul/barang/awal.php";
        break;
      case 'simpan':
        include "modul/barang/simpan.php";
        break;
      case 'hapus':
        include "modul/barang/hapus.php";
        break;
      case 'ubah':
        include "modul/barang/ubah.php";
        break;
      case 'update':
        include "modul/barang/update.php";
        break;
    }
    break;

  // =======================
  // DEFAULT / BERANDA
  // =======================
  case 'awal':
  default:
    // silakan arahkan ke beranda yang kamu pakai
    // kalau beranda kamu ada di modul lain, ubah di sini
    include "modul/admin/title.php";
    break;
}
