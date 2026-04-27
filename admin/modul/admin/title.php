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
        'daftar_admin' => 'Daftar Admin',
        'tambah_data' => 'Tambah Data',
        'id_admin' => 'Id Admin',
        'nama' => 'Nama',
        'telepon' => 'Telepon',
        'foto' => 'Foto',
        'aksi' => 'Aksi',
        'tambah_admin' => 'Tambah Data Admin',
        'username' => 'Username',
        'password' => 'Password',
        'batal' => 'Batal',
        'previous' => 'sebelumnya',
        'next' => 'berikutnya',
        'nomor_seri' => 'No',
        'simpan' => 'Simpan',
        'menu' => 'Menu',
        'confirm_logout' => 'Yakin ingin logout?'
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
        'daftar_admin' => '管理员列表',
        'tambah_data' => '新增数据',
        'id_admin' => '管理员编号',
        'nama' => '姓名',
        'telepon' => '电话',
        'foto' => '照片',
        'aksi' => '操作',
        'tambah_admin' => '新增管理员',
        'username' => '用户名',
        'password' => '密码',
        'batal' => '取消',
        'previous' => '上一页',
        'next' => '下一页',
        'nomor_seri' => '序号',
        'simpan' => '保存',
        'menu' => '菜单',
        'confirm_logout' => '是否确定退出？'
    ]
];

function __($key) {
    global $LANG, $lang;
    return $LANG[$lang][$key] ?? $key;
}
/* ================================================= */

/* ---------- PROTEKSI HALAMAN (WAJIB LOGIN) ---------- */
if (!isset($_SESSION['idinv']) || (int)$_SESSION['idinv'] <= 0) {
    header("Location: login.php");
    exit;
}

/* ---------- DATA ADMIN LOGIN (PAKAI NOMOR) ---------- */
$id = (int)$_SESSION['idinv'];

$sql = "SELECT * FROM tb_admin WHERE nomor = $id LIMIT 1";
$query = mysqli_query($koneksi, $sql);
$r = ($query) ? mysqli_fetch_assoc($query) : null;

// Jika data admin tidak ketemu, pakai default biar tidak warning
if (!$r) {
    $r = [
        'nama' => 'Administrator',
        'foto' => 'default.png'
    ];
}

// pastikan variabel judul ada (biar <title> tidak error)
$judul = $judul ?? 'Modul Admin';
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($judul) ?></title>

<link rel="icon" type="image/png" href="../images/logo_huabao.png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
/* ==============================
   GLOBAL
============================== */
body {
    background: #f5f7fa;
    font-family: "Inter", "Segoe UI", Roboto, Arial, sans-serif;
    color: #2c3e50;
    font-size: 15px;
}

/* ==============================
   SIDEBAR
============================== */
.sidebar {
    min-height: 100vh;
    background: #ffffff;
    border-right: 1px solid #e5e7eb;
    padding: 24px 16px;
    font-weight: 400;
}

.sidebar img {
    margin-bottom: 20px;
}

.sidebar .nav-link {
    color: #2c3e50;
    padding: 10px 14px;
    border-radius: 8px;
    transition: 0.2s;
}

.sidebar .nav-link:hover {
    background: #f0f4ff;
    color: #0d6efd;
}

.sidebar .nav-link.active {
    background: #e8f0ff;
    color: #0d6efd !important;
    font-weight: 600;
}

/* ==============================
   HEADER
============================== */
.topbar {
    background: #ffffff;
    padding: 16px 20px;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 4px 12px rgba(0,0,0,0.04);
}

.topbar h4 {
    font-weight: 600;
}

.admin-photo {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e5e7eb;
}

/* ==============================
   TABLE MODEL
============================== */
.table-responsive {
    background: white;
    border-radius: 10px;
    overflow-x: auto;
    padding: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
}

table.table {
    border-collapse: separate;
    border-spacing: 0;
    font-size: 14px;
}

table th,
table td {
    vertical-align: middle !important;
    text-align: center;
    padding: 10px 12px !important;
}

table th {
    background: #0d6efd !important;
    color: #fff !important;
    border-bottom: 2px solid #dee2e6;
}

table td {
    background: #ffffff;
    border-bottom: 1px solid #e5e7eb;
}

tbody tr:hover {
    background: #eef4ff !important;
}

/* ==============================
   BUTTONS & FORMS
============================== */
.btn {
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
}

.modal-content {
    border-radius: 12px;
}

.modal-title {
    font-weight: 600;
}

label {
    font-weight: 500;
    margin-bottom: 4px;
}

input.form-control {
    font-size: 14px;
    padding: 9px 12px;
}

/* ==============================
   RESPONSIVE
============================== */
@media(max-width: 991px) {
    .sidebar {
        display: none !important;
    }
    .mobile-nav-btn {
        display: inline-block !important;
    }
}

@media(max-width: 576px) {
    .topbar h4 {
        font-size: 18px;
    }
    .admin-photo {
        width: 40px;
        height: 40px;
    }
}
</style>
</head>
<body>

<!-- BUTTON MOBILE -->
<button class="btn btn-primary d-lg-none m-3" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
    <i class="fa fa-bars"></i> <?= __('menu') ?>
</button>

<!-- SIDEBAR MOBILE -->
<div class="offcanvas offcanvas-start" id="mobileSidebar">
    <div class="offcanvas-header">
        <h5><?= __('menu') ?></h5>
        <button class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
        <div class="text-center mb-3">
            <img src="../images/logo_huabao.png" style="width:120px;">
        </div>

        <a class="nav-link" href="?m=awal"><?= __('beranda') ?></a>
        <a class="nav-link active" href="?m=admin&s=awal"><?= __('data_admin') ?></a>
        <a class="nav-link" href="?m=petugas&s=awal"><?= __('data_petugas') ?></a>
        <a class="nav-link" href="?m=barang&s=awal"><?= __('data_barang') ?></a>
        <a class="nav-link" href="?m=barangMasuk&s=awal"><?= __('barang_masuk') ?></a>
        <a class="nav-link" href="?m=barangKeluar&s=awal"><?= __('barang_keluar') ?></a>

        <a class="nav-link text-danger mt-3"
           href="logout.php"
           onclick="return confirm('<?= __('confirm_logout') ?>')">
            <?= __('logout') ?>
        </a>
    </div>
</div>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR DESKTOP -->
        <nav class="col-lg-2 sidebar d-none d-lg-block">
            <div class="text-center">
                <img src="../images/logo_huabao.png" style="width:140px;">
            </div>

            <ul class="nav flex-column mt-3">
                <li>
                    <a class="nav-link" href="?m=awal">
                        <i class="fa-solid fa-house me-2"></i>
                        <?= __('beranda') ?>
                    </a>
                </li>

                <li>
                    <a class="nav-link active" href="?m=admin&s=awal">
                        <i class="fa-solid fa-user me-2"></i>
                        <?= __('data_admin') ?>
                    </a>
                </li>

                <li>
                    <a class="nav-link" href="?m=petugas&s=awal">
                        <i class="fa-solid fa-users me-2"></i>
                        <?= __('data_petugas') ?>
                    </a>
                </li>

                <li>
                    <a class="nav-link" href="?m=barang&s=awal">
                        <i class="fa-solid fa-archive me-2"></i>
                        <?= __('data_barang') ?>
                    </a>
                </li>

                <li>
                    <a class="nav-link" href="?m=barangMasuk&s=awal">
                        <i class="fa-solid fa-cart-plus me-2"></i>
                        <?= __('barang_masuk') ?>
                    </a>
                </li>

                <li>
                    <a class="nav-link" href="?m=barangKeluar&s=awal">
                        <i class="fa-solid fa-cart-arrow-down me-2"></i>
                        <?= __('barang_keluar') ?>
                    </a>
                </li>

                <li class="mt-3">
                    <a class="nav-link text-danger" href="logout.php"
                       onclick="return confirm('<?= __('confirm_logout') ?>')">
                        <i class="fa fa-sign-out-alt me-2"></i> <?= __('logout') ?>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- MAIN CONTENT -->
        <main class="col-lg-10 p-4">

            <div class="topbar mb-4 d-flex justify-content-between align-items-center">
                <h4><?= __('data_admin') ?></h4>

                <div class="d-flex align-items-center">

                    <!-- DROPDOWN BAHASA -->
                    <div class="dropdown me-3">
                        <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-globe me-2"></i> <?= $lang === 'id' ? 'Bahasa Indonesia' : '中文' ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="?lang=id">🇮🇩 Bahasa Indonesia</a></li>
                            <li><a class="dropdown-item" href="?lang=cn">🇨🇳 中文</a></li>
                        </ul>
                    </div>

                    <div class="me-3 text-end">
                        <strong><?= htmlspecialchars($r['nama']) ?></strong><br>
                        <small class="text-muted"><?= __('administrator') ?></small>
                    </div>

                    <img src="../images/admin/<?= htmlspecialchars($r['foto']) ?>" class="admin-photo"
                         onerror="this.onerror=null;this.src='../images/admin/default.png';">
                </div>
            </div>

            <div class="d-flex justify-content-between mb-3">
                <h5><?= __('daftar_admin') ?></h5>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="fa fa-plus me-1"></i> <?= __('tambah_data') ?>
                </button>
            </div>

            <!-- TABEL -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th><?= __('nomor_seri') ?></th>
                            <th><?= __('id_admin') ?></th>
                            <th><?= __('nama') ?></th>
                            <th><?= __('telepon') ?></th>
                            <th><?= __('foto') ?></th>
                            <th><?= __('aksi') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php include 'paging.php'; ?>
                    </tbody>
                </table>
            </div>

            <!-- PAGINATION -->
            <ul class="pagination justify-content-center mt-3">
                <li class="page-item <?= $halaman <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link"
                       href="?m=admin&s=awal&halaman=<?= $previous ?>&lang=<?= $lang ?>">
                        <?= __('previous') ?>
                    </a>
                </li>

                <?php for ($x = 1; $x <= $total_halaman; $x++) { ?>
                    <li class="page-item <?= $halaman == $x ? 'active' : '' ?>">
                        <a class="page-link"
                           href="?m=admin&s=awal&halaman=<?= $x ?>&lang=<?= $lang ?>">
                            <?= $x ?>
                        </a>
                    </li>
                <?php } ?>

                <li class="page-item <?= $halaman >= $total_halaman ? 'disabled' : '' ?>">
                    <a class="page-link"
                       href="?m=admin&s=awal&halaman=<?= $next ?>&lang=<?= $lang ?>">
                        <?= __('next') ?>
                    </a>
                </li>
            </ul>

        </main>
    </div>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="?m=admin&s=simpan" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title"><?= __('tambah_admin') ?></h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body row g-3">
                    <div class="col-12">
                        <label><?= __('username') ?></label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label><?= __('id_admin') ?></label>
                        <input type="text" name="id_admin" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label><?= __('password') ?></label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label><?= __('nama') ?></label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label><?= __('telepon') ?></label>
                        <input type="text" name="telepon" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label><?= __('foto') ?></label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal"><?= __('batal') ?></button>
                    <button class="btn btn-primary" name="simpan"><?= __('simpan') ?></button>
                </div>
            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
