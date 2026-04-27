<?php
include '../koneksi.php';

/* ================= MULTI LANGUAGE ================= */
$lang = $_SESSION['lang'] ?? 'id';

$LANG_PAGING = [
    'id' => [
        'hapus'   => 'Hapus',
        'confirm' => 'Yakin ingin menghapus data ini?'
    ],
    'cn' => [
        'hapus'   => '删除',
        'confirm' => '确定删除数据？'
    ]
];

function _p($key) {
    global $LANG_PAGING, $lang;
    return $LANG_PAGING[$lang][$key] ?? $key;
}
/* ================================================= */


/* ================= PAGINATION (ASLI - TIDAK DIUBAH) ================= */
$batas = 5;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;

$previous = $halaman - 1;
$next = $halaman + 1;
/* =================================================================== */


/* ================= SEARCH / NORMAL ================= */
if (isset($_POST['go'])) {

    // ================= MODE SEARCH =================
    $cari = mysqli_real_escape_string($koneksi, $_POST['cari']);

    $query = "
        SELECT * FROM tb_barang_in
        WHERE
            tanggal LIKE '%$cari%' OR
            asal_material LIKE '%$cari%' OR
            nomor_nota LIKE '%$cari%' OR
            departemen_pengambilan LIKE '%$cari%' OR
            pengambil LIKE '%$cari%' OR
            posisi LIKE '%$cari%' OR
            no_barang LIKE '%$cari%' OR
            nama_barang LIKE '%$cari%' OR
            spesifikasi LIKE '%$cari%' OR
            satuan LIKE '%$cari%'
    ";

    $tb_barang_in = mysqli_query($koneksi, $query);

    // SEARCH = 1 HALAMAN
    $jumlah_data = mysqli_num_rows($tb_barang_in);
    $total_halaman = 1;

    // NOMOR URUT
    $no = 1;

} else {

    // ================= MODE NORMAL (ASLI) =================
    $data = mysqli_query($koneksi, "SELECT * FROM tb_barang_in");
    $jumlah_data = mysqli_num_rows($data);
    $total_halaman = ceil($jumlah_data / $batas);

    $tb_barang_in = mysqli_query(
        $koneksi,
        "SELECT * FROM tb_barang_in LIMIT $halaman_awal, $batas"
    );

    // NOMOR URUT
    $no = $halaman_awal + 1;
}
/* =================================================================== */


/* ================= TAMPILKAN DATA ================= */
while ($row = mysqli_fetch_array($tb_barang_in)) {
?>
<tr>
    <td><?= $no++; ?></td>

    <td><?= $row['tanggal']; ?></td>
    <td><?= $row['asal_material']; ?></td>
    <td><?= $row['nomor_nota']; ?></td>
    <td><?= $row['departemen_pengambilan']; ?></td>
    <td><?= $row['pengambil']; ?></td>
    <td><?= $row['posisi']; ?></td>
    <td><?= $row['no_barang']; ?></td>
    <td><?= $row['nama_barang']; ?></td>
    <td><?= $row['spesifikasi']; ?></td>
    <td><?= $row['satuan']; ?></td>
    <td><?= $row['jumlah_masuk']; ?></td>
    <td><?= $row['catatan1']; ?></td>
    <td><?= $row['catatan2']; ?></td>
    <td><?= $row['catatan3']; ?></td>

    <td>
        <a href="index.php?m=barangMasuk&s=hapus&nomor=<?= $row['nomor']; ?>"
           onclick="return confirm('<?= _p('confirm') ?>')"
           class="btn btn-danger btn-sm">
            <i class="fa fa-trash"></i> <?= _p('hapus') ?>
        </a>
    </td>
</tr>
<?php } ?>
