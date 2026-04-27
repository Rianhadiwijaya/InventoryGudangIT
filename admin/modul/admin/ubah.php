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
        'edit_admin' => 'Edit Data Admin',
        'username' => 'Username',
        'password' => 'Password (kosongkan jika tidak diganti)',
        'nama' => 'Nama',
        'telepon' => 'Telepon',
        'foto' => 'Foto',
        'ubah_foto' => 'Centang jika ingin ubah foto',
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
        'edit_admin' => '编辑管理员',
        'username' => '用户名',
        'password' => '密码（如不修改请留空）',
        'nama' => '姓名',
        'telepon' => '电话',
        'foto' => '照片',
        'ubah_foto' => '勾选以更换照片',
        'simpan' => '保存修改',
        'kembali' => '返回'
    ]
];

function __($key) {
    global $LANG, $lang;
    return $LANG[$lang][$key] ?? $key;
}
/* ================================================= */

/* ---------- DATA ADMIN YANG DIEDIT ---------- */
$id = $_GET['id'];
$sql = "SELECT * FROM tb_admin WHERE nomor = '$id'";
$query = mysqli_query($koneksi, $sql);
$r = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= __('edit_admin') ?></title>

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
            <a class="nav-link text-danger" href="logout.php">
                <i class="fa-solid fa-right-from-bracket me-2"></i>
                <?= __('logout') ?>
            </a>
        </li>
    </ul>
</nav>

<!-- CONTENT -->
<main class="col-lg-10 p-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title"><?= __('edit_admin') ?></h1>

        <!-- DROPDOWN BAHASA -->
        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fa-solid fa-globe me-2"></i> <?= $lang === 'id' ? 'Bahasa Indonesia' : '中文' ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="?id=<?= $id ?>&lang=id">🇮🇩 Bahasa Indonesia</a></li>
                <li><a class="dropdown-item" href="?id=<?= $id ?>&lang=cn">🇨🇳 中文</a></li>
            </ul>
        </div>
    </div>

    <!-- FORM -->
    <div class="card shadow-sm">
        <div class="card-body">

            <form action="?m=admin&s=update" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="nomor" value="<?= $r['nomor']; ?>">

                <div class="mb-3">
                    <label><?= __('id_admin') ?></label>
                    <input type="text" name="id_admin" value="<?= $r['id_admin']; ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label><?= __('username') ?></label>
                    <input type="text" name="username" value="<?= $r['username']; ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label><?= __('password') ?></label>
                    <input type="password" name="password" class="form-control">
                </div>

                <div class="mb-3">
                    <label><?= __('nama') ?></label>
                    <input type="text" name="nama" value="<?= $r['nama']; ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label><?= __('telepon') ?></label>
                    <input type="text" name="telepon" value="<?= $r['telepon']; ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label><?= __('foto') ?></label><br>
                    <img src="../images/admin/<?= $r['foto']; ?>" style="height:150px;border-radius:8px;"><br><br>

                    <input type="checkbox" name="ubahfoto" value="true">
                    <?= __('ubah_foto') ?>

                    <input type="file" name="inpfoto" class="form-control mt-2">
                </div>

                <button type="submit" name="simpan" class="btn btn-primary">
                    <i class="fa fa-save"></i> <?= __('simpan') ?>
                </button>

                <a href="?m=admin&s=awal" class="btn btn-secondary">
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
