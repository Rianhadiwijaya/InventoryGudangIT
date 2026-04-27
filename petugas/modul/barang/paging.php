<?php 
include '../koneksi.php';

/* ================= MULTI LANGUAGE ================= */
/*
   paging.php BARANG di-include oleh title.php
   jadi ambil bahasa dari SESSION
*/
$lang = $_SESSION['lang'] ?? 'id';

$LANG_PAGING = [
    'id' => [
        'hapus' => 'Hapus',
        'ubah' => 'Ubah',
        'confirm' => 'Yakin ingin menghapus data ini?'
    ],
    'cn' => [
        'hapus' => '删除',
        'ubah' => '编辑',
        'confirm' => '确定删除数据？'
    ]
];

function _p($key) {
    global $LANG_PAGING, $lang;
    return $LANG_PAGING[$lang][$key] ?? $key;
}
/* ================================================= */


/* --------- PAGINATION ------------- */
$batas = 6;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;

$previous = $halaman - 1;
$next = $halaman + 1;

/* --------- SEARCH / NORMAL --------- */
if (isset($_POST['go'])) {

    $cari = mysqli_real_escape_string($koneksi, $_POST['cari']);

    $query = "SELECT * FROM tb_barang 
              WHERE posisi_库位 LIKE '%$cari%' 
                 OR nama_brg LIKE '%$cari%' 
                 OR nomor_brg LIKE '%$cari%'";

    $data_barang = mysqli_query($koneksi, $query);

    $jumlah_data = mysqli_num_rows($data_barang);
    $total_halaman = 1; // hasil cari tanpa paging

} else {

    $data = mysqli_query($koneksi, "SELECT * FROM tb_barang");
    $jumlah_data = mysqli_num_rows($data);
    $total_halaman = ceil($jumlah_data / $batas);

    $query = "SELECT * FROM tb_barang LIMIT $halaman_awal, $batas";
    $data_barang = mysqli_query($koneksi, $query);
}
?>

<!-- TABEL DATA -->
<?php while ($row = mysqli_fetch_assoc($data_barang)): ?>
<tr>
    <td><?= $row['posisi_库位']; ?></td>
    <td><?= $row['nomor_brg']; ?></td>
    <td><?= $row['nama_brg']; ?></td>
    <td><?= $row['spesifikasi_规格型号']; ?></td>
    <td><?= $row['satuan_单位']; ?></td>
    <td><?= $row['jumlah_stok_库存量']; ?></td>
    <td><?= $row['klasifikasi_归属']; ?></td>
    <td><?= $row['Catatan_备注1']; ?></td>
    <td><?= $row['Catatan_备注2']; ?></td>

    <td>
        <a href="index.php?m=barang&s=hapus&posisi_库位=<?= $row['posisi_库位']; ?>"
           onclick="return confirm('<?= _p('confirm') ?>')"
           class="btn btn-danger btn-sm">
            <i class="fa fa-trash"></i><?= _p('hapus') ?>
        </a>

        <a href="index.php?m=barang&s=ubah&posisi_库位=<?= $row['posisi_库位']; ?>"
           class="btn btn-primary btn-sm">
            <i class="fa fa-edit"></i><?= _p('ubah') ?>
        </a>
    </td>
</tr>
<?php endwhile; ?>
