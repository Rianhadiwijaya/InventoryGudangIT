<?php
include '../koneksi.php';

/* ================= MULTI LANGUAGE ================= */
/*
   paging.php DI-INCLUDE oleh title.php
   jadi kita AMBIL bahasa dari session
*/
$lang = $_SESSION['lang'] ?? 'id';

$LANG_PAGING = [
    'id' => [
        'hapus'   => 'hapus',
        'ubah'    => 'ubah',
        'confirm' => 'Yakin ingin menghapus data ini?'
    ],
    'cn' => [
        'hapus'   => '删除',
        'ubah'    => '编辑',
        'confirm' => '确定删除数据？'
    ]
];

function _p($key) {
    global $LANG_PAGING, $lang;
    return $LANG_PAGING[$lang][$key] ?? $key;
}
/* ================================================= */


/* ================= PAGINATION ================= */
$batas = 3;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman = ($halaman < 1) ? 1 : $halaman;

$halaman_awal = ($halaman > 1) ? (($halaman * $batas) - $batas) : 0;

$previous = $halaman - 1;
$next = $halaman + 1;
/* ============================================== */


/* ================= HITUNG TOTAL DATA ================= */
$data = mysqli_query($koneksi, "SELECT nomor FROM tb_admin");
$jumlah_data = ($data) ? mysqli_num_rows($data) : 0;

$total_halaman = ($batas > 0) ? ceil($jumlah_data / $batas) : 1;
/* ===================================================== */


/* ================= AMBIL DATA (URUT NOMOR ASC) ================= */
$query_admin = mysqli_query(
    $koneksi,
    "SELECT * FROM tb_admin
     ORDER BY nomor ASC
     LIMIT $halaman_awal, $batas"
);
/* =============================================================== */


/* ================= TAMPILKAN DATA ================= */
if ($query_admin && mysqli_num_rows($query_admin) > 0) {
    while ($row = mysqli_fetch_assoc($query_admin)) {
        $nomor   = $row['nomor'] ?? '';
        $idAdmin = $row['id_admin'] ?? '';
        $nama    = $row['nama'] ?? '';
        $telepon = $row['telepon'] ?? '';
        $foto    = $row['foto'] ?? '';

        // fallback foto
        $fotoPath = !empty($foto) ? "../images/admin/" . $foto : "../images/admin/default.png";
        ?>
        <tr>
            <!-- No -->
            <td><?= htmlspecialchars($nomor) ?></td>

            <!-- Id Admin -->
            <td><?= htmlspecialchars(strtoupper($idAdmin)) ?></td>

            <!-- Nama -->
            <td><?= htmlspecialchars(strtoupper($nama)) ?></td>

            <!-- Telepon -->
            <td><?= htmlspecialchars($telepon) ?></td>

            <!-- Foto -->
            <td>
                <img src="<?= htmlspecialchars($fotoPath) ?>"
                     height="110"
                     class="rounded"
                     onerror="this.onerror=null;this.src='../images/admin/default.png';">
            </td>

            <!-- Aksi -->
            <td>
                <a href="?m=admin&s=hapus&id=<?= urlencode($nomor) ?>"
                   onclick="return confirm('<?= _p('confirm') ?>')"
                   class="btn btn-danger btn-sm">
                    <i class="fa fa-trash"></i> <?= _p('hapus') ?>
                </a>

                <a href="?m=admin&s=ubah&id=<?= urlencode($nomor) ?>"
                   class="btn btn-primary btn-sm mt-1">
                    <i class="fa fa-edit"></i> <?= _p('ubah') ?>
                </a>
            </td>
        </tr>
        <?php
    }
} else {
    // kalau tidak ada data
    ?>
    <tr>
        <td colspan="6" class="text-center text-muted">Data kosong</td>
    </tr>
    <?php
}
?>
