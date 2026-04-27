<?php 

// ================= SESSION =================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../koneksi.php';

// ================= CEK LOGIN PETUGAS =================
if (!isset($_SESSION["idinv2"])) {
    header("Location: login_petugas.php");
    exit();
}

// ================= MULTI LANGUAGE =================
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'id';

$LANG = [
    'id' => [
        'dashboard' => 'Dashboard Petugas',
        'welcome' => 'Selamat Datang',
        'petugas' => 'Petugas',
        'beranda' => 'Beranda',
        'data_barang' => 'Data Barang',
        'barang_masuk' => 'Barang Masuk',
        'barang_keluar' => 'Barang Keluar',
        'logout' => 'Logout',
        'jumlah_barang' => 'Jumlah Barang',
        'jumlah_masuk' => 'Jumlah Barang Masuk',
        'jumlah_keluar' => 'Jumlah Barang Keluar',
        'barang_telah_keluar' => 'Barang Telah Keluar',
        'view' => 'View Details',
        'footer' => 'Website Inventory Gudang IT'
    ],
    'cn' => [
        'dashboard' => '员工仪表盘',
        'welcome' => '欢迎',
        'petugas' => '员工',
        'beranda' => '首页',
        'data_barang' => '物品数据',
        'barang_masuk' => '入库物品',
        'barang_keluar' => '出库物品',
        'logout' => '退出',
        'jumlah_barang' => '物品数量',
        'jumlah_masuk' => '入库数量',
        'jumlah_keluar' => '出库数量',
        'barang_telah_keluar' => '物品已离开',
        'view' => '查看详情',
        'footer' => 'IT仓库库存网站'
    ]
];

function __($key) {
    global $LANG, $lang;
    return $LANG[$lang][$key] ?? $key;
}

// ================= DATA PETUGAS =================
$id = $_SESSION['idinv2'];
$sql = "SELECT * FROM tb_petugas WHERE id_petugas = '$id'";
$query = mysqli_query($koneksi, $sql);
$r = mysqli_fetch_array($query);

$judul = __('dashboard');
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($judul) ?></title>

<link rel="icon" href="../images/logo_huabao.png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    background: #f5f7fa;
    font-family: "Inter", "Segoe UI", Roboto, Arial, sans-serif;
    color: #2c3e50;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}
.sidebar {
    min-height: 100vh;
    background: #ffffff;
    border-right: 1px solid #e5e7eb;
    padding: 20px 14px;
}
.sidebar .nav-link {
    color: #2c3e50;
    padding: 10px 14px;
    border-radius: 8px;
    transition: 0.2s;
}
.sidebar .nav-link:hover {
    background: #eef4ff;
    color: #0d6efd;
}
.sidebar .nav-link.active {
    background: #e8f0ff;
    color: #0d6efd;
    font-weight: 600;
}
.page-title {
    font-size: 28px;
    font-weight: 600;
}
.card-stat {
    border-radius: 14px;
    padding: 18px;
    background: #fff;
    box-shadow: 0 4px 14px rgba(0,0,0,0.06);
    transition: .2s;
}
.card-stat:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}
.card-stat .icon {
    font-size: 36px;
}
.app-wrapper {
        flex: 1;
        display: flex;
}
footer {
    background: #ffffff;
    border-top: 1px solid #e5e7eb;
    padding: 15px 0;
    font-size: 14px;
}
</style>
</head>
<body>
<!-- NAVBAR MOBILE -->
<nav class="navbar navbar-light bg-white d-lg-none shadow-sm p-2">
    <div class="container-fluid">
        <button class="btn btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#mobileMenu">
            <i class="fa fa-bars"></i>
        </button>
        <span class="fw-bold"><?= htmlspecialchars($r['nama']); ?></span>
    </div>
</nav>

<div class="collapse d-lg-none" id="mobileMenu">
    <div class="bg-white p-3 border-bottom">
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="?m=awal.php"><?= __('beranda') ?></a></li>
            <li class="nav-item"><a class="nav-link" href="?m=barang&s=awal"><?= __('data_barang') ?></a></li>
            <li class="nav-item"><a class="nav-link" href="?m=barangMasuk&s=awal"><?= __('barang_masuk') ?></a></li>
            <li class="nav-item"><a class="nav-link" href="?m=barangKeluar&s=awal"><?= __('barang_keluar') ?></a></li>
            <li class="nav-item mt-2"><a class="nav-link text-danger" href="logout.php"><?= __('logout') ?></a></li>
        </ul>
    </div>
</div>

<!-- ================= WRAPPER ================= -->
<div class="app-wrapper">

    <div class="container-fluid">
        <div class="row">

            <!-- SIDEBAR -->
            <nav class="col-lg-2 sidebar d-none d-lg-block">
                <div class="text-center">
                    <img src="../images/logo_huabao.png" style="width:140px;">
                </div>

                <ul class="nav flex-column mt-3">
                    <li>
                        <a class="nav-link active" href="?m=awal.php">
                            <i class="fa fa-house me-2"></i><?= __('beranda') ?>
                        </a>
                    </li>
                    <li>
                        <a class="nav-link" href="?m=barang&s=awal">
                            <i class="fa fa-archive me-2"></i><?= __('data_barang') ?>
                        </a>
                    </li>
                    <li>
                        <a class="nav-link" href="?m=barangMasuk&s=awal">
                            <i class="fa fa-cart-plus me-2"></i><?= __('barang_masuk') ?>
                        </a>
                    </li>
                    <li>
                        <a class="nav-link" href="?m=barangKeluar&s=awal">
                            <i class="fa fa-cart-arrow-down me-2"></i><?= __('barang_keluar') ?>
                        </a>
                    </li>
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
                    <h1 class="page-title">
                        <?= __('welcome') ?>, <?= htmlspecialchars($r['nama']); ?>
                    </h1>

                    <div class="d-flex align-items-center">

                        <!-- DROPDOWN BAHASA -->
                        <div class="dropdown me-3">
                            <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="fa fa-globe me-2"></i>
                                <?= $lang === 'id' ? 'Bahasa Indonesia' : '中文' ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="?lang=id">🇮🇩 Bahasa Indonesia</a></li>
                                <li><a class="dropdown-item" href="?lang=cn">🇨🇳 中文</a></li>
                            </ul>
                        </div>

                        <span class="badge bg-success">Petugas</span>
                    </div>
                </div>

                    <!-- STATISTIK -->
                    <div class="row g-3">

                    <!-- JUMLAH BARANG -->
                    <div class="col-md-4">
                        <div class="card-stat">
                            <div class="d-flex align-items-center">
                                <i class="fa fa-archive icon text-success me-3"></i>
                                <div>
                                    <?php
                                    $sql="SELECT count(nomor_brg) FROM tb_barang";
                                    $query=mysqli_query($koneksi,$sql);
                                    $d=mysqli_fetch_array($query);
                                    ?>
                                    <small class="text-muted"><?= __('jumlah_barang') ?></small>
                                    <div class="h4"><?= $d[0]; ?></div>
                                </div>
                            </div>
                            <a href="?m=barang&s=awal" class="small text-decoration-none">
                                <?= __('view') ?> →
                            </a>
                        </div>
                    </div>

                    <!-- BARANG MASUK -->
                    <div class="col-md-4">
                        <div class="card-stat">
                            <div class="d-flex align-items-center">
                                <i class="fa fa-cart-plus icon text-primary me-3"></i>
                                <div>
                                    <?php
                                    $sql="SELECT count(no_barang) FROM tb_barang_in";
                                    $query=mysqli_query($koneksi,$sql);
                                    $d=mysqli_fetch_array($query);
                                    ?>
                                    <small class="text-muted"><?= __('barang_masuk') ?></small>
                                    <div class="h4"><?= $d[0]; ?></div>
                                </div>
                            </div>
                            <a href="?m=barangMasuk&s=awal" class="small text-decoration-none">
                                <?= __('view') ?> →
                            </a>
                        </div>
                    </div>

                    <!-- BARANG KELUAR -->
                    <div class="col-md-4">
                        <div class="card-stat">
                            <div class="d-flex align-items-center">
                                <i class="fa fa-cart-arrow-down icon text-danger me-3"></i>
                                <div>
                                    <?php
                                    $sql="SELECT count(no_barang_out) FROM tb_barang_out";
                                    $query=mysqli_query($koneksi,$sql);
                                    $d=mysqli_fetch_array($query);
                                    ?>
                                    <small class="text-muted"><?= __('barang_keluar') ?></small>
                                    <div class="h4"><?= $d[0]; ?></div>
                                </div>
                            </div>
                            <a href="?m=barangKeluar&s=awal" class="small text-decoration-none">
                                <?= __('view') ?> →
                            </a>
                        </div>
                    </div>

                    <!-- BARANG TELAH KELUAR (ASLI TETAP ADA) -->
                    <div class="col-md-4">
                        <div class="card-stat">
                            <div class="d-flex align-items-center">
                                <i class="fa fa-check-square icon text-success me-3"></i>
                                <div>
                                    <small class="text-muted"><?= __('barang_telah_keluar') ?></small>
                                    <div class="h4"><?= $d[0]; ?></div>
                                </div>
                            </div>
                            <a href="?m=barangKeluar&s=awal" class="small text-decoration-none">
                                <?= __('view') ?> →
                            </a>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>
<footer class="text-center text-muted">
    &copy; <script>document.write(new Date().getFullYear());</script>
    <?= __('footer') ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
