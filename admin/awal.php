<?php
// --- WAJIB ADA (Aktifkan session) ---
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../koneksi.php';

/* ================= MULTI LANGUAGE (TAMBAHAN SAJA) ================= */
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'id';

$LANG = [
    'id' => [
        'dashboard' => 'Dashboard Admin',
        'welcome' => 'Selamat Datang',
        'administrator' => 'Administrator',
        'beranda' => 'Beranda',
        'data_admin' => 'Data Admin',
        'data_petugas' => 'Data Petugas',
        'data_barang' => 'Data Barang',
        'barang_masuk' => 'Barang Masuk',
        'barang_keluar' => 'Barang Keluar',
        'logout' => 'Logout',
        'jumlah_admin' => 'Jumlah Admin',
        'jumlah_petugas' => 'Jumlah Petugas',
        'jumlah_barang' => 'Jumlah Barang',
        'view' => 'View Details',
        'footer' => 'Website Inventory Gudang IT'
    ],
    'cn' => [
        'dashboard' => '管理员仪表盘',
        'welcome' => '欢迎',
        'administrator' => '管理员',
        'beranda' => '首页',
        'data_admin' => '管理员数据',
        'data_petugas' => '员工数据',
        'data_barang' => '物品数据',
        'barang_masuk' => '入库物品',
        'barang_keluar' => '出库物品',
        'logout' => '退出',
        'jumlah_admin' => '管理员数量',
        'jumlah_petugas' => '员工数量',
        'jumlah_barang' => '物品数量',
        'view' => '查看详情',
        'footer' => 'IT仓库库存网站'
    ]
];

function __($key) {
    global $LANG, $lang;
    return $LANG[$lang][$key] ?? $key;
}
/* ================================================================ */


// --- CEK LOGIN ---
if (!isset($_SESSION['idinv'])) {
    header('Location: login.php');
    exit();
}

// --- AMBIL DATA ADMIN LOGIN ---
$id = (int) $_SESSION['idinv'];

$query = mysqli_query(
    $koneksi,
    "SELECT nama, foto FROM tb_admin WHERE nomor = $id LIMIT 1"
);

$admin = mysqli_fetch_assoc($query);

// fallback kalau data kosong
if (!$admin) {
    $admin = [
        'nama' => 'Administrator',
        'foto' => 'default.png'
    ];
}

// --- JUDUL HALAMAN ---
$judul = __('Dashboard Admin');

// --- FUNGSI HITUNG (VERSI AMAN) ---
function get_count($koneksi, $query) {
    $result = mysqli_query($koneksi, $query);
    if (!$result) {
        return 0; // CEGAH ERROR
    }
    $row = mysqli_fetch_array($result);
    return (int)($row[0] ?? 0);
}

// --- HITUNG DATA (FIX: PAKAI COUNT(*) AGAR TIDAK TERGANTUNG NAMA KOLOM) ---
$jadmin    = get_count($koneksi, "SELECT COUNT(*) FROM tb_admin");
$jpetugas  = get_count($koneksi, "SELECT COUNT(*) FROM tb_petugas");
$jbarang   = get_count($koneksi, "SELECT COUNT(*) FROM tb_barang");
$jbrg_in   = get_count($koneksi, "SELECT COUNT(*) FROM tb_barang_in");
$jbrg_out  = get_count($koneksi, "SELECT COUNT(*) FROM tb_barang_out");

?>
<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($judul) ?></title>
 <!-- Favicon / Logo di tab browser -->
    <link rel="icon" type="image/png" href="../images/logo_huabao.png">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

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
        font-weight: 400;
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
    .admin-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        object-fit: cover;
        box-shadow: 0 2px 5px rgba(0,0,0,0.15);
    }
    .page-title {
        font-size: 28px;
        font-weight: 600;
        color: #1a1a1a;
    }
    .card-stat {
        border-radius: 14px;
        padding: 18px;
        border: none;
        background: #ffffff;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
        transition: 0.2s;
    }
    .card-stat:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.10);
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
                <span class="fw-bold"><?= htmlspecialchars($admin['nama']) ?></span>
                <img src="../images/admin/<?= htmlspecialchars($admin['foto']) ?>" class="rounded-circle" width="40">
            </div>
        </nav>

        <div class="collapse d-lg-none" id="mobileMenu">
            <div class="bg-white p-3 border-bottom">
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link" href="?m=awal"><?= __('beranda') ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="?m=admin&s=awal"><?= __('data_admin') ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="?m=petugas&s=awal"><?= __('data_petugas') ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="?m=barang&s=awal"><?= __('data_barang') ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="?m=barangMasuk&s=awal"><?= __('barang_masuk') ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="?m=barangKeluar&s=awal"><?= __('barang_keluar') ?></a></li>
                    <li class="nav-item mt-2"><a class="nav-link text-danger" href="logout.php"><?= __('logout') ?></a></li>
                </ul>
            </div>
        </div>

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
                    <a class="nav-link active" href="?m=awal">
                        <i class="fa-solid fa-house me-2"></i>
                        <?= __('beranda') ?>
                    </a>
                </li>

                <li>
                    <a class="nav-link" href="?m=admin&s=awal">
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
                        onclick="return confirm('<?= $lang === 'id' ? 'Yakin ingin logout?' : '是否确定退出？' ?>')">
                        <i class="fa fa-sign-out-alt me-2"></i> <?= __('logout') ?>
                    </a>
                </li>
                </li>
            </ul>
        </nav>

        <!-- CONTENT -->
        <main class="col-lg-10 p-4">

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="page-title">
                    <?= __('welcome') ?>, <?= htmlspecialchars($admin['nama']); ?>
                </h1>

            <div class="d-flex align-items-center">

                    <!-- DROPDOWN BAHASA -->
                <div class="dropdown me-3">
                    <button class="btn btn-outline-secondary dropdown-toggle"
                        data-bs-toggle="dropdown">
                        <i class="fa-solid fa-globe me-2"></i> <?= $lang === 'id' ? 'Bahasa Indonesia' : '中文' ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="?lang=id">🇮🇩 Bahasa Indonesia</a></li>
                        <li><a class="dropdown-item" href="?lang=cn">🇨🇳 中文</a></li>
                    </ul>
                </div>

                    <!-- INFO ADMIN -->
                    <div class="text-end me-3">
                        <strong><?= htmlspecialchars($admin['nama']) ?></strong><br>
                        <small class="text-muted"><?= __('administrator') ?></small>
                    </div>

                    <!-- FOTO ADMIN (FIX FINAL) -->
                    <img
                        src="../images/admin/<?= htmlspecialchars($admin['foto']) ?>"
                        class="admin-avatar"
                        onerror="this.onerror=null;this.src='../images/admin/default.png';">
                </div>
            </div>

            <!-- STATISTIK -->
            <div class="row g-3">

                <!-- JUMLAH ADMIN -->
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card-stat">
                        <div class="d-flex align-items-center">
                            <i class="fa fa-user icon text-primary me-3"></i>
                            <div>
                                <small class="text-muted"><?= __('jumlah_admin') ?></small>
                                <div class="h4 m-0"><?= $jadmin ?></div>
                            </div>
                        </div>
                        <a href="?m=admin&s=awal" class="small text-decoration-none">
                            <?= __('view') ?> →
                        </a>
                    </div>
                </div>

                <!-- JUMLAH PETUGAS -->
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card-stat">
                        <div class="d-flex align-items-center">
                            <i class="fa fa-users icon text-dark me-3"></i>
                            <div>
                                <small class="text-muted"><?= __('jumlah_petugas') ?></small>
                                <div class="h4 m-0"><?= $jpetugas ?></div>
                            </div>
                        </div>
                        <a href="?m=petugas&s=awal" class="small text-decoration-none">
                            <?= __('view') ?> →
                        </a>
                    </div>
                </div>

                <!-- JUMLAH BARANG -->
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card-stat">
                        <div class="d-flex align-items-center">
                            <i class="fa fa-archive icon text-success me-3"></i>
                            <div>
                                <small class="text-muted"><?= __('jumlah_barang') ?></small>
                                <div class="h4 m-0"><?= $jbarang ?></div>
                            </div>
                        </div>
                        <a href="?m=barang&s=awal" class="small text-decoration-none">
                            <?= __('view') ?> →
                        </a>
                    </div>
                </div>

                <!-- BARANG MASUK -->
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card-stat">
                        <div class="d-flex align-items-center">
                            <i class="fa fa-cart-plus icon text-primary me-3"></i>
                            <div>
                                <small class="text-muted"><?= __('barang_masuk') ?></small>
                                <div class="h4 m-0"><?= $jbrg_in ?></div>
                            </div>
                        </div>
                        <a href="?m=barangMasuk&s=awal" class="small text-decoration-none">
                            <?= __('view') ?> →
                        </a>
                    </div>
                </div>

                <!-- BARANG KELUAR -->
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card-stat">
                        <div class="d-flex align-items-center">
                            <i class="fa fa-cart-arrow-down icon text-danger me-3"></i>
                            <div>
                                <small class="text-muted"><?= __('barang_keluar') ?></small>
                                <div class="h4 m-0"><?= $jbrg_out ?></div>
                            </div>
                        </div>
                        <a href="?m=barangKeluar&s=awal" class="small text-decoration-none">
                            <?= __('view') ?> →
                        </a>
                    </div>
                </div>
            </div>
        </main>
            <footer class="text-center text-muted">
                &copy; <script>document.write(new Date().getFullYear());</script>
                <?= __('footer') ?>
            </footer>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
