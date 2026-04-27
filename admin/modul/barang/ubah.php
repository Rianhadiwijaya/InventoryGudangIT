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

        'edit_barang' => 'Ubah Data Barang',
        'simpan' => 'Simpan Perubahan',
        'kembali' => 'Kembali'
    ],
    'cn' => [
        'beranda' => '首页',
        'data_admin' => '管理员数据',
        'data_petugas' => '员工数据',
        'data_barang' => '物品数据',
        'barang_masuk' => '入库物品',
        'barang_keluar' => '出库物品',
        'logout' => '退出',

        'edit_barang' => '编辑物品',
        'simpan' => '保存修改',
        'kembali' => '返回'
    ]
];

function __($key) {
    global $LANG, $lang;
    return $LANG[$lang][$key] ?? $key;
}
/* ================================================= */

/* ---------- DATA BARANG YANG DIEDIT ---------- */
$id = $_GET['posisi_库位'];
$sql = "SELECT * FROM tb_barang WHERE posisi_库位 = '$id'";
$query = mysqli_query($koneksi, $sql);
$r = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= __('edit_barang') ?></title>

<link rel="icon" type="image/png" href="../images/logo_huabao.png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    background:#f5f7fa;
    font-family:"Inter","Segoe UI",sans-serif;
    color:#2c3e50;
}
.sidebar {
    min-height:100vh;
    background:#fff;
    border-right:1px solid #e5e7eb;
    padding:20px 14px;
}
.sidebar .nav-link {
    color:#2c3e50;
    padding:10px 14px;
    border-radius:8px;
}
.sidebar .nav-link:hover,
.sidebar .nav-link.active {
    background:#eef4ff;
    color:#0d6efd;
}
.page-title {
    font-size:28px;
    font-weight:600;
}
label {
    font-weight:500;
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
                       onclick="return confirm('<?= $lang === 'id' ? 'Yakin ingin logout?' : '确定要退出吗？' ?>')">
                        <i class="fa fa-sign-out-alt me-2"></i> <?= __('logout') ?>
                    </a>
                </li>
            </ul>
        </nav>

<!-- CONTENT -->
<main class="col-lg-10 p-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title"><?= __('edit_barang') ?></h1>

        <!-- DROPDOWN BAHASA -->
        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fa-solid fa-globe me-2"></i>
                <?= $lang === 'id' ? 'Bahasa Indonesia' : '中文' ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="?posisi_库位=<?= $id ?>&lang=id">🇮🇩 Bahasa Indonesia</a>
                </li>
                <li>
                    <a class="dropdown-item" href="?posisi_库位=<?= $id ?>&lang=cn">🇨🇳 中文</a>
                </li>
            </ul>
        </div>
    </div>

    <!-- FORM -->
    <div class="card shadow-sm">
        <div class="card-body">

            <form action="index.php?m=barang&s=update" method="POST">

                <!-- PRIMARY KEY -->
                <input type="hidden" name="posisi_库位" value="<?= $r['posisi_库位']; ?>">

                <div class="mb-3">
                    <label>Posisi 库位</label>
                    <input type="text" value="<?= $r['posisi_库位']; ?>" class="form-control" readonly>
                </div>

                <div class="mb-3">
                    <label>Nomor Barang 物料代码</label>
                    <input type="text" name="nomor_brg" value="<?= $r['nomor_brg']; ?>" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Nama Barang 物料名称</label>
                    <input type="text" name="nama_brg" value="<?= $r['nama_brg']; ?>" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Spesifikasi 规格型号</label>
                    <input type="text" name="spesifikasi_规格型号" value="<?= $r['spesifikasi_规格型号']; ?>" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Satuan 单位</label>
                    <input type="text" name="satuan_单位" value="<?= $r['satuan_单位']; ?>" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Jumlah Stok 库存量</label>
                    <input type="number" name="jumlah_stok_库存量" value="<?= $r['jumlah_stok_库存量']; ?>" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Klasifikasi 归属</label>
                    <input type="text" name="klasifikasi_归属" value="<?= $r['klasifikasi_归属']; ?>" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Catatan 备注1</label>
                    <input type="text" name="Catatan_备注1" value="<?= $r['Catatan_备注1']; ?>" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Catatan 备注2</label>
                    <input type="text" name="Catatan_备注2" value="<?= $r['Catatan_备注2']; ?>" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> <?= __('simpan') ?>
                </button>

                <a href="index.php?m=barang&s=awal" class="btn btn-secondary">
                    <?= __('kembali') ?>
                </a>

            </form>

        </div>
    </div>

</main>
</div>
</div>

<footer class="text-center text-muted py-3">
    &copy; <script>document.write(new Date().getFullYear());</script>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
