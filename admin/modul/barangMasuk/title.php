<?php
// ================= SESSION =================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ================= DATE ====================
date_default_timezone_set("Asia/Jakarta");
$tanggalSekarang = date("Y-m-d");
$tanggalSebelumya =date("Y-m-d", strtotime("-30 year"));
$jamSekarang = date("H:i:s");

// ================= DB ======================
include '../koneksi.php';

// ================= MULTI LANGUAGE =================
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
        'tambah_data' => 'Tambah Data',
        'tambah_barang_masuk' => 'Tambah Barang Masuk',
        'tanggal' => 'Tanggal',
        'asal_material' => 'Asal Material',
        'nomor_nota' => 'Nomor Nota',
        'departemen' => 'Departemen',
        'pengambil' => 'Pengambil',
        'cari_barang' => 'Cari Barang',
        'posisi' => 'Posisi',
        'no_barang' => 'No Barang',
        'nama_barang' => 'Nama Barang',
        'spesifikasi' => 'Spesifikasi',
        'satuan' => 'Satuan',
        'jumlah_masuk' => 'Jumlah Masuk',
        'catatan1' => 'Catatan 1',
        'catatan2' => 'Catatan 2',
        'catatan3' => 'Catatan 3',
        'aksi' => 'Aksi',
        'simpan' => 'Simpan',
        'previous' => 'Sebelumnya',
        'next' => 'Berikutnya',
        'nomor_seri' => 'No',
        'tutup' => 'Tutup'
    ],
    'cn' => [
        'beranda' => '首页',
        'data_admin' => '管理员数据',
        'data_petugas' => '员工数据',
        'data_barang' => '物品数据',
        'barang_masuk' => '入库物品',
        'barang_keluar' => '出库物品',
        'logout' => '退出',
        'tambah_data' => '新增数据',
        'tambah_barang_masuk' => '新增入库',
        'tanggal' => '日期',
        'asal_material' => '物料来源',
        'nomor_nota' => '单据编号',
        'departemen' => '部门',
        'pengambil' => '领取人',
        'cari_barang' => '搜索物品',
        'posisi' => '库位',
        'no_barang' => '物料编号',
        'nama_barang' => '物料名称',
        'spesifikasi' => '规格',
        'satuan' => '单位',
        'jumlah_masuk' => '入库数量',
        'catatan1' => '备注1',
        'catatan2' => '备注2',
        'catatan3' => '备注3',
        'aksi' => '操作',
        'simpan' => '保存',
        'previous' => '上一页',
        'next' => '下一页',
        'nomor_seri'=> '序号',
        'tutup' => '关闭'
    ]
];

function __($key) {
    global $LANG, $lang;
    return $LANG[$lang][$key] ?? $key;
}

// ================= ADMIN LOGIN =================
$id = $_SESSION['idinv'];
$q = mysqli_query($koneksi, "SELECT * FROM tb_admin WHERE id_admin='$id'");
$r = mysqli_fetch_array($q);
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
</head>

    <style>
        body {
            background: #f5f7fa;
            font-family: "Inter", "Segoe UI", Roboto, Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: white;
            border-right: 1px solid #e5e7eb;
            padding: 20px 14px;
        }

        .sidebar .nav-link {
            color: #2c3e50;
            padding: 10px;
            border-radius: 8px;
        }

        .sidebar .nav-link:hover {
            background: #f0f4ff;
            color: #0d6efd;
        }

        .sidebar .nav-link.active {
            background: #e8f0ff;
            color: #0d6efd;
            font-weight: 500;
        }

        .page-title {
            font-size: 28px;
            font-weight: 600;
        }

        .table-responsive {
            border-radius: 6px;
            overflow-x: auto;
            box-shadow: 0 0 4px rgba(0,0,0,0.08);
        }

        table.table {
            border-collapse: separate;
            border-spacing: 0;
            font-size: 14px;
        }

        table th, table td {
            vertical-align: middle !important;
            padding: 8px 10px;
            text-align: center;
            white-space: nowrap;
        }

        table th {
            background: #0d6efd !important;
            color: white !important;
            border-bottom: 2px solid #dee2e6;
        }

        table td {
            border-bottom: 1px solid #e5e7eb;
            background: #fff;
        }

        tbody tr:hover {
            background: #eef4ff;
        }

        label {
            font-weight: 500;
        }

        /* Hilangkan pagination ATAS */
        .pagination:first-of-type {
            display: none !important;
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
                <li><a class="nav-link" href="?m=barang&s=awal"><i class="fa fa-archive me-2"></i> <?= __('data_barang') ?></a></li>
                <li><a class="nav-link active" href="?m=barangMasuk&s=awal"><i class="fa fa-cart-plus me-2"></i> <?= __('barang_masuk') ?></a></li>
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
                <h1 class="page-title"><?= __('barang_masuk') ?></h1>

                <!-- DROPDOWN BAHASA -->
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-globe me-2"></i>
                        <?= $lang === 'id' ? 'Bahasa Indonesia' : '中文' ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="?lang=id">🇮🇩 Bahasa Indonesia</a></li>
                        <li><a class="dropdown-item" href="?lang=cn">🇨🇳 中文</a></li>
                    </ul>
                </div>
            </div>

            <!-- BUTTON TAMBAH -->
            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fa fa-plus me-1"></i> <?= __('tambah_data') ?>
            </button>

            <!-- MODAL TAMBAH -->
            <div class="modal fade" id="modalTambah">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title"><?= __('tambah_barang_masuk') ?></h5>
                            <button class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <form action="?m=barangMasuk&s=simpan" method="POST">

                            <div class="modal-body row g-3">

                                <div class="col-md-6">
                                    <label><?= __('tanggal') ?></label>
                                    <input type="date" class="form-control" name="tanggal"
                                           value="<?= $tanggalSekarang ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('asal_material') ?></label>
                                    <input type="text" class="form-control" name="asal_material" required>
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('nomor_nota') ?></label>
                                    <input type="text" class="form-control" name="nomor_nota" required>
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('departemen') ?></label>
                                    <input type="text" class="form-control" name="departemen_pengambilan" required>
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('pengambil') ?></label>
                                    <input type="text" class="form-control" name="pengambil" required>
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('posisi') ?></label>
                                    <input type="text" class="form-control" name="posisi" required>
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('no_barang') ?></label>
                                    <input type="text" class="form-control" name="no_barang" required>
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('nama_barang') ?></label>
                                    <input type="text" class="form-control" name="nama_barang" required>
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('spesifikasi') ?></label>
                                    <input type="text" class="form-control" name="spesifikasi">
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('satuan') ?></label>
                                    <input type="text" class="form-control" name="satuan" required>
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('jumlah_masuk') ?></label>
                                    <input type="number" class="form-control" name="jumlah_masuk" required>
                                </div>

                                <div class="col-md-12">
                                    <label><?= __('catatan1') ?></label>
                                    <input type="text" class="form-control" name="catatan1">
                                </div>

                                <div class="col-md-12">
                                    <label><?= __('catatan2') ?></label>
                                    <input type="text" class="form-control" name="catatan2">
                                </div>

                                <div class="col-md-12">
                                    <label><?= __('catatan3') ?></label>
                                    <input type="text" class="form-control" name="catatan3">
                                </div>

                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-secondary" data-bs-dismiss="modal"><?= __('tutup') ?></button>
                                <button class="btn btn-primary" type="submit" name="simpan"><?= __('simpan') ?></button>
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

            <!-- TABLE -->
            <div class="table-responsive mt-3">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th><?= __('nomor_seri')?></th>
                            <th><?= __('tanggal') ?></th>
                            <th><?= __('asal_material') ?></th>
                            <th><?= __('nomor_nota') ?></th>
                            <th><?= __('departemen') ?></th>
                            <th><?= __('pengambil') ?></th>
                            <th><?= __('posisi') ?></th>
                            <th><?= __('no_barang') ?></th>
                            <th><?= __('nama_barang') ?></th>
                            <th><?= __('spesifikasi') ?></th>
                            <th><?= __('satuan') ?></th>
                            <th><?= __('jumlah_masuk') ?></th>
                            <th><?= __('catatan1') ?></th>
                            <th><?= __('catatan2') ?></th>
                            <th><?= __('catatan3') ?></th>
                            <th><?= __('aksi') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php include 'paging.php'; ?>
                    </tbody>
                </table>

                    <!-- PAGINATION UTAMA -->
                    <ul class="pagination justify-content-center mt-3">

                        <!-- PREVIOUS -->
                        <li class="page-item <?= $halaman <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link"
                            href="?m=barangMasuk&s=awal&halaman=<?= $previous ?>&lang=<?= $lang ?>">
                                <?= __('previous') ?>
                            </a>
                        </li>

                        <!-- NUMBER -->
                        <?php for ($x = 1; $x <= $total_halaman; $x++) { ?>
                            <li class="page-item <?= $halaman == $x ? 'active' : '' ?>">
                                <a class="page-link"
                                href="?m=barangMasuk&s=awal&halaman=<?= $x ?>&lang=<?= $lang ?>">
                                    <?= $x ?>
                                </a>
                            </li>
                        <?php } ?>

                        <!-- NEXT -->
                        <li class="page-item <?= $halaman >= $total_halaman ? 'disabled' : '' ?>">
                            <a class="page-link"
                            href="?m=barangMasuk&s=awal&halaman=<?= $next ?>&lang=<?= $lang ?>">
                                <?= __('next') ?>
                            </a>
                        </li>

                    </ul>

                    <!-- PAGINATION TAMBAHAN PALING BAWAH (TENGAH) -->
                    <ul class="pagination justify-content-center mt-3">

                        <!-- PREVIOUS -->
                        <li class="page-item <?= $halaman <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link"
                            href="?m=barangMasuk&s=awal&halaman=<?= $previous ?>&lang=<?= $lang ?>">
                                <?= __('previous') ?>
                            </a>
                        </li>
                        <!-- NUMBER -->
                        <?php for ($x = 1; $x <= $total_halaman; $x++) { ?>
                            <li class="page-item <?= $halaman == $x ? 'active' : '' ?>">
                                <a class="page-link"
                                href="?m=barangMasuk&s=awal&halaman=<?= $x ?>&lang=<?= $lang ?>">
                                    <?= $x ?>
                                </a>
                            </li>
                        <?php } ?>
                        <!-- NEXT -->
                        <li class="page-item <?= $halaman >= $total_halaman ? 'disabled' : '' ?>">
                            <a class="page-link"
                            href="?m=barangMasuk&s=awal&halaman=<?= $next ?>&lang=<?= $lang ?>">
                                <?= __('next') ?>
                            </a>
                        </li>
                    </ul>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
