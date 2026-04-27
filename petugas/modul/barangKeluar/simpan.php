<?php
if (isset($_POST['simpan'])) {

    include('../koneksi.php');

    $nomor_out       = $_POST['nomor_out'];
    $tanggal_out     = $_POST['tanggal_out'];
    $dept            = $_POST['dept'];
    $pengambil_out   = $_POST['pengambil_out'];
    $posisi_out      = $_POST['posisi_out'];
    $no_barang       = $_POST['no_barang_out'];
    $nama_barang     = $_POST['nama_barang_out'];
    $spesifikasi     = $_POST['spesifikasi_out'];
    $satuan          = $_POST['satuan_out'];
    $jenis_material  = $_POST['jenis_material'];
    $jumlah_out      = (int) $_POST['jumlah_out'];
    $harga_satuan    = $_POST['harga_satuan'];
    $total_harga     = $_POST['total_harga'];
    $no_project      = $_POST['no_project'];
    $project         = $_POST['project'];
    $catatan1        = $_POST['catatan1_out'];
    $catatan2        = $_POST['catatan2_out'];

    // 🔹 Ambil stok terakhir dari tb_barang_in
    $cek_stok = mysqli_query($koneksi,
        "SELECT jumlah_masuk FROM tb_barang_in WHERE no_barang = '$no_barang'"
    );

    if (mysqli_num_rows($cek_stok) == 0) {
        echo "<script>alert('Barang tidak ditemukan!');history.back();</script>";
        exit;
    }

    $data_stok    = mysqli_fetch_assoc($cek_stok);
    $stok_sekarang = (int) $data_stok['jumlah_masuk'];

    // 🔹 Cek stok cukup
    if ($stok_sekarang < $jumlah_out) {
        echo "<script>alert('Stok tidak mencukupi!');history.back();</script>";
        exit;
    }

    // 🔹 Hitung stok baru
    $stok_baru = $stok_sekarang - $jumlah_out;

    // 🔹 Update stok di barang masuk
    mysqli_query($koneksi,
        "UPDATE tb_barang_in 
         SET jumlah_masuk = '$stok_baru'
         WHERE no_barang = '$no_barang'"
    );

    // 🔹 Simpan histori barang keluar
    $sql_simpan = "
        INSERT INTO tb_barang_out 
        (nomor_out, tanggal_out, dept, pengambil_out, posisi_out, no_barang_out,
         nama_barang_out, spesifikasi_out, satuan_out, jenis_material, jumlah_out,
         harga_satuan, total_harga, no_project, project, catatan1_out, catatan2_out)
        VALUES
        ('$nomor_out', '$tanggal_out', '$dept', '$pengambil_out', '$posisi_out',
         '$no_barang', '$nama_barang', '$spesifikasi', '$satuan', '$jenis_material',
         '$jumlah_out', '$harga_satuan', '$total_harga', '$no_project', '$project',
         '$catatan1', '$catatan2')
    ";

    mysqli_query($koneksi, $sql_simpan);

    echo "<script>
        alert('Barang keluar berhasil disimpan');
        window.location='?m=barangKeluar&s=awal';
    </script>";
}
?>
