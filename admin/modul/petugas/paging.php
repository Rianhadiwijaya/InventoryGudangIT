<?php
include '../koneksi.php';

/* ================= MULTI LANGUAGE ================= */
$lang = $_SESSION['lang'] ?? 'id';

$LANG_PETUGAS = [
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
    global $LANG_PETUGAS, $lang;
    return $LANG_PETUGAS[$lang][$key] ?? $key;
}
/* ================================================= */


/* ================= PAGINATION ================= */
$batas = 5;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;

$previous = $halaman - 1;
$next = $halaman + 1;

$data = mysqli_query($koneksi, "SELECT * FROM tb_petugas");
$jumlah_data = mysqli_num_rows($data);
$total_halaman = ceil($jumlah_data / $batas);

$data_petugas = mysqli_query(
    $koneksi,
    "SELECT * FROM tb_petugas 
     ORDER BY id_petugas ASC
     LIMIT $halaman_awal, $batas"
);

/* NOMOR URUT GLOBAL (LANJUT ANTAR HALAMAN) */
$no = $halaman_awal + 1;
/* ============================================== */


/* ================= TAMPILKAN DATA ================= */
while ($row = mysqli_fetch_array($data_petugas)) {
?>
<tr>
    <!-- INI YANG DIGANTI: NOMOR URUT, BUKAN ID DATABASE -->
    <td><?= $no++; ?></td>

    <td><?= htmlspecialchars($row['nama']); ?></td>
    <td><?= htmlspecialchars($row['telepon']); ?></td>

    <td>
        <a href="index.php?m=petugas&s=hapus&id_petugas=<?= $row['id_petugas']; ?>"
           onclick="return confirm('<?= _p('confirm') ?>')"
           class="btn btn-danger btn-sm">
            <i class="fa fa-trash"></i> <?= _p('hapus') ?>
        </a>

        <a href="index.php?m=petugas&s=ubah&id_petugas=<?= $row['id_petugas']; ?>"
           class="btn btn-primary btn-sm">
            <i class="fa fa-edit"></i> <?= _p('ubah') ?>
        </a>
    </td>
</tr>
<?php } ?>
