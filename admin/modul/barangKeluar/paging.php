<?php
include '../koneksi.php';

/* ================= MULTI LANGUAGE ================= */
/*
   paging.php DI-INCLUDE oleh title.php
   jadi bahasa diambil dari session
*/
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

/* ================= PAGINATION ================= */
$batas = 6;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;

$previous = $halaman - 1;
$next = $halaman + 1;

/* ================= HITUNG TOTAL DATA ================= */
$data = mysqli_query($koneksi, "SELECT * FROM tb_barang_out");
$jumlah_data = mysqli_num_rows($data);
$total_halaman = ceil($jumlah_data / $batas);

/* ================= QUERY DATA SESUAI HALAMAN ================= */
$data_barang_out = mysqli_query(
    $koneksi,
    "SELECT * FROM tb_barang_out LIMIT $halaman_awal, $batas"
);

/* ================= NOMOR URUT ================= */
$no = $halaman_awal + 1;

/* ================= TAMPILKAN DATA ================= */
while ($row = mysqli_fetch_array($data_barang_out)) {
?>
<tr>
    <!-- NOMOR -->
    <td><?= $no++; ?></td>

    <td><?= $row['tanggal_out']; ?></td>
    <td><?= $row['dept']; ?></td>
    <td><?= $row['pengambil_out']; ?></td>
    <td><?= $row['posisi_out']; ?></td>
    <td><?= $row['no_barang_out']; ?></td>
    <td><?= $row['nama_barang_out']; ?></td>
    <td><?= $row['spesifikasi_out']; ?></td>
    <td><?= $row['satuan_out']; ?></td>
    <td><?= $row['jenis_material']; ?></td>
    <td><?= $row['jumlah_out']; ?></td>
    <td><?= $row['harga_satuan']; ?></td>
    <td><?= $row['total_harga']; ?></td>
    <td><?= $row['no_project']; ?></td>
    <td><?= $row['project']; ?></td>
    <td><?= $row['catatan1_out']; ?></td>
    <td><?= $row['catatan2_out']; ?></td>

    <!-- AKSI -->
    <td>
        <a href="index.php?m=barangKeluar&s=hapus&nomor_out=<?= $row['nomor_out']; ?>"
           onclick="return confirm('<?= _p('confirm') ?>')"
           class="btn btn-danger btn-sm">
            <i class="fa fa-trash"></i> <?= _p('hapus') ?>
        </a>
    </td>
</tr>
<?php } ?>
