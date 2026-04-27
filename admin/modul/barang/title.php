<?php
// SESSION WAJIB
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../koneksi.php';

/* ================= MULTI LANGUAGE ================= */
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'id';

$LANG = [
    'id' => [
        'beranda' => 'Beranda',
        'data_admin' => 'Data Admin',
        'data_petugas' => 'Data Petugas',
        'data_barang' => 'Data Barang',
        'barang_masuk' => 'Barang Masuk',
        'barang_keluar' => 'Barang Keluar',
        'logout' => 'Logout',
        'administrator' => 'Administrator',

        'judul' => 'Data Barang',
        'tambah_data' => 'Tambah Data',
        'tambah_barang' => 'Tambah Data Barang',
        'cari_barang' => 'Cari Barang',
        'cari' => 'Cari',
        'aksi' => 'Aksi',
        'close' => 'Tutup',
        'previous' => 'Sebelumnya',
        'next' => 'Berikutnya',
        'save' => 'Simpan'
    ],
    'cn' => [
        'beranda' => '首页',
        'data_admin' => '管理员数据',
        'data_petugas' => '员工数据',
        'data_barang' => '物品数据',
        'barang_masuk' => '入库物品',
        'barang_keluar' => '出库物品',
        'logout' => '退出',
        'administrator' => '管理员',

        'judul' => '物品数据',
        'tambah_data' => '新增数据',
        'tambah_barang' => '新增物品',
        'cari_barang' => '搜索物品',
        'cari' => '搜索',
        'aksi' => '操作',
        'tutup' => '关闭',
        'previous' => '上一页',
        'next' => '下一页',
        'simpan' => '保存'
    ]
];

function __($key) {
    global $LANG, $lang;
    return $LANG[$lang][$key] ?? $key;
}
/* ================================================= */

/* ---------- PROTEKSI: WAJIB LOGIN ---------- */
if (!isset($_SESSION['idinv']) || (int)$_SESSION['idinv'] <= 0) {
    header("Location: login.php");
    exit;
}

/* ---------- DATA ADMIN LOGIN (PAKAI NOMOR) ---------- */
$id = (int)$_SESSION['idinv'];
$sql = "SELECT * FROM tb_admin WHERE nomor = $id LIMIT 1";
$query = mysqli_query($koneksi, $sql);
$r = ($query) ? mysqli_fetch_assoc($query) : null;

// Anti warning: fallback jika data tidak ketemu
if (!$r) {
    $r = [
        'nama' => 'Administrator',
        'foto' => 'default.png'
    ];
}
?>

<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= __('judul') ?></title>

<link rel="icon" type="image/png" href="../images/logo_huabao.png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    background: #f5f7fa;
    font-family: "Inter", "Segoe UI", Roboto, Arial, sans-serif;
    font-size: 15px;
    color: #2c3e50;
    line-height: 1.5;
    -webkit-font-smoothing: antialiased;
}

.sidebar {
    min-height: 100vh;
    background: #ffffff;
    border-right: 1px solid #e5e7eb;
    padding: 20px 14px;
    font-weight: 400;
}

.sidebar .nav-link {
    color: #2c3e50;
    padding: 10px 14px;
    border-radius: 8px;
    font-size: 15px;
    transition: all 0.2s;
}

.sidebar .nav-link:hover {
    background: #f0f4ff;
    color: #0d6efd;
}

.sidebar .nav-link.active {
    background: #e8f0ff;
    color: #0d6efd;
    font-weight: 600;
}
.admin-photo {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e5e7eb;
}

.page-title {
    font-size: 28px;
    font-weight: 600;
    color: #1a1a1a;
}

.table-responsive {
    border-radius: 6px;
    overflow-x: auto;
    box-shadow: 0 0 4px rgba(0, 0, 0, 0.08);
    background: #fff;
}

table.table {
    border-collapse: separate;
    border-spacing: 0;
    font-size: 14px;
    width: 100%;
}

table th,
table td {
    vertical-align: middle !important;
    padding: 10px 12px;
    text-align: center;
    white-space: nowrap;
}

table th {
    background: #0d6efd !important;
    color: #ffffff !important;
    border-bottom: 2px solid #dee2e6;
}

table td {
    border-bottom: 1px solid #e5e7eb;
    background: #fff;
}

tbody tr:hover {
    background: #eef4ff !important;
}

.btn {
    font-size: 14px;
    font-weight: 500;
    border-radius: 6px;
}

.modal-title {
    font-weight: 600;
    font-size: 18px;
}

label {
    font-weight: 500;
    margin-bottom: 4px;
    color: #374151;
}

input.form-control {
    font-size: 14px;
    padding: 9px 12px;
}

footer {
    margin-top: 40px;
    font-size: 14px;
    color: #6c757d;
}
</style>
</head>

<body>

<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<nav class="col-lg-2 sidebar d-none d-lg-block">
    <div class="text-center mb-4">
        <img src="../images/logo_huabao.png" style="width:140px;">
    </div>

    <ul class="nav nav-pills flex-column">
        <li><a class="nav-link" href="?m=awal"><i class="fa fa-house me-2"></i> <?= __('beranda') ?></a></li>
        <li><a class="nav-link" href="?m=admin&s=awal"><i class="fa fa-user me-2"></i> <?= __('data_admin') ?></a></li>
        <li><a class="nav-link" href="?m=petugas&s=awal"><i class="fa fa-users me-2"></i> <?= __('data_petugas') ?></a></li>
        <li><a class="nav-link active" href="?m=barang&s=awal"><i class="fa fa-archive me-2"></i> <?= __('data_barang') ?></a></li>
        <li><a class="nav-link" href="?m=barangMasuk&s=awal"><i class="fa fa-cart-plus me-2"></i> <?= __('barang_masuk') ?></a></li>
        <li><a class="nav-link" href="?m=barangKeluar&s=awal"><i class="fa fa-cart-arrow-down me-2"></i> <?= __('barang_keluar') ?></a></li>

        <li class="mt-3">
            <a class="nav-link text-danger" href="logout.php"
               onclick="return confirm('<?= $lang === 'id' ? 'Yakin ingin logout?' : '是否确定退出？' ?>')">
                <i class="fa fa-sign-out-alt me-2"></i> <?= __('logout') ?>
            </a>
        </li>
    </ul>
</nav>

<!-- CONTENT -->
<main class="col-lg-10 p-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title"><?= __('judul') ?></h1>

        <div class="d-flex align-items-center">

            <!-- DROPDOWN BAHASA -->
            <div class="dropdown me-3">
                <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fa-solid fa-globe me-2"></i>
                    <?= $lang === 'id' ? 'Bahasa Indonesia' : '中文' ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="?lang=id">🇮🇩 Bahasa Indonesia</a></li>
                    <li><a class="dropdown-item" href="?lang=cn">🇨🇳 中文</a></li>
                </ul>
            </div>

            <div class="text-end me-3">
                <strong><?= htmlspecialchars($r['nama']) ?></strong><br>
                <small class="text-muted"><?= __('administrator') ?></small>
            </div>

            <img src="../images/admin/<?= htmlspecialchars($r['foto']) ?>"
                 class="admin-photo"
                 width="45"
                 onerror="this.onerror=null;this.src='../images/admin/default.png';">
        </div>
    </div>

    <!-- TOMBOL TAMBAH -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="fa fa-plus me-1"></i> <?= __('tambah_data') ?>
    </button>

    <!-- MODAL TAMBAH BARANG -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title"><?= __('tambah_barang') ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="?m=barang&s=simpan" method="POST" enctype="multipart/form-data">
                    <div class="modal-body row g-3">

                        <!-- FIELD BAHASA CAMPUR (TETAP DIPERTAHANKAN) -->
                        <div class="col-12">
                            <label>Posisi 库位</label>
                            <input type="text" name="posisi_库位" class="form-control">
                        </div>

                        <div class="col-12">
                            <label>Nomor Barang 物料代码</label>
                            <input type="text" name="nomor_brg" class="form-control">
                        </div>

                        <div class="col-12">
                            <label>Nama Barang 物料名称</label>
                            <input type="text" name="nama_brg" class="form-control">
                        </div>

                        <div class="col-12">
                            <label>Spesifikasi 规格型号</label>
                            <input type="text" name="spesifikasi_规格型号" class="form-control">
                        </div>

                        <div class="col-12">
                            <label>Satuan 单位</label>
                            <input type="text" name="satuan_单位" class="form-control">
                        </div>

                        <div class="col-12">
                            <label>Jumlah Stok 库存量</label>
                            <input type="number" name="jumlah_stok_库存量" class="form-control">
                        </div>

                        <div class="col-12">
                            <label>Klasifikasi 归属</label>
                            <input type="text" name="klasifikasi_归属" class="form-control">
                        </div>

                        <div class="col-12">
                            <label>Catatan 备注1</label>
                            <input type="text" name="Catatan_备注1" class="form-control">
                        </div>

                        <div class="col-12">
                            <label>Catatan 备注2</label>
                            <input type="text" name="Catatan_备注2" class="form-control">
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <?= __('tutup') ?>
                        </button>
                        <button class="btn btn-primary" type="submit" name="simpan">
                            <?= __('simpan') ?>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- FORM CARI -->
    <form method="POST" class="text-center mb-3">
        <label><?= __('cari_barang') ?></label>
        <input type="text" name="cari">
        <button type="submit" name="go" class="btn btn-success btn-sm"><?= __('cari') ?></button>
    </form>

    <!-- TABEL -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Posisi 库位</th>
                    <th>Nomor Barang 物料代码</th>
                    <th>Nama Barang 物料名称</th>
                    <th>Spesifikasi 规格型号</th>
                    <th>Satuan 单位</th>
                    <th>Jumlah Stok 库存量</th>
                    <th>Klasifikasi 归属</th>
                    <th>Catatan 备注1</th>
                    <th>Catatan 备注2</th>
                    <th><?= __('aksi') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php include 'paging.php'; ?>
            </tbody>
        </table>

        <!-- PAGINATION -->
        <ul class="pagination justify-content-center mt-3">

            <li class="page-item <?= $halaman <= 1 ? 'disabled' : '' ?>">
                <a class="page-link"
                   href="?m=barang&s=awal&halaman=<?= $previous ?>&lang=<?= $lang ?>">
                    <?= __('previous') ?>
                </a>
            </li>

            <?php for ($x = 1; $x <= $total_halaman; $x++) { ?>
                <li class="page-item <?= $halaman == $x ? 'active' : '' ?>">
                    <a class="page-link"
                       href="?m=barang&s=awal&halaman=<?= $x ?>&lang=<?= $lang ?>">
                        <?= $x ?>
                    </a>
                </li>
            <?php } ?>

            <li class="page-item <?= $halaman >= $total_halaman ? 'disabled' : '' ?>">
                <a class="page-link"
                   href="?m=barang&s=awal&halaman=<?= $next ?>&lang=<?= $lang ?>">
                    <?= __('next') ?>
                </a>
            </li>
        </ul>

</main>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
