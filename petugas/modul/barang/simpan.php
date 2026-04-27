<?php
if (isset($_POST['simpan'])) {

    include '../koneksi.php';

    $nomor_brg = mysqli_real_escape_string($koneksi, $_POST['nomor_brg']);
    $posisi    = mysqli_real_escape_string($koneksi, $_POST['posisi_库位']);
    $nama      = mysqli_real_escape_string($koneksi, $_POST['nama_brg']);
    $spek      = mysqli_real_escape_string($koneksi, $_POST['spesifikasi_规格型号']);
    $satuan    = mysqli_real_escape_string($koneksi, $_POST['satuan_单位']);
    $jumlah    = mysqli_real_escape_string($koneksi, $_POST['jumlah_stok_库存量']);
    $klas      = mysqli_real_escape_string($koneksi, $_POST['klasifikasi_归属']);
    $cat1      = mysqli_real_escape_string($koneksi, $_POST['Catatan_备注1']);
    $cat2      = mysqli_real_escape_string($koneksi, $_POST['Catatan_备注2']);

    // Cek nomor barang
    $cek = mysqli_query($koneksi, 
        "SELECT nomor_brg FROM tb_barang WHERE nomor_brg='$nomor_brg'"
    );

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Nomor barang sudah ada');history.back();</script>";
        exit;
    }

    $sql = "
        INSERT INTO tb_barang 
        (nomor_brg, posisi_库位, nama_brg, spesifikasi_规格型号, satuan_单位, jumlah_stok_库存量, klasifikasi_归属, Catatan_备注1, Catatan_备注2)
        VALUES
        ('$nomor_brg','$posisi','$nama','$spek','$satuan','$jumlah','$klas','$cat1','$cat2')
    ";

    if (mysqli_query($koneksi, $sql)) {
        echo "<script>
            alert('Data barang berhasil disimpan');
            window.location='index.php?m=barang&s=index';
        </script>";
    } else {
        die("Simpan gagal: " . mysqli_error($koneksi));
    }
}
