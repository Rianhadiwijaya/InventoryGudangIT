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
        'tambah_barang_keluar' => 'Tambah Barang Keluar',
        'tanggal_keluar' => 'Tanggal Keluar',
        'departemen' => 'Departemen',
        'pengambil' => 'Pengambil',
        'posisi' => 'Posisi',
        'no_barang' => 'No Barang',
        'nama_barang' => 'Nama Barang',
        'spesifikasi' => 'Spesifikasi',
        'satuan' => 'Satuan',
        'jenis_material' => 'Jenis Material',
        'jumlah_keluar' => 'Jumlah Keluar',
        'harga_satuan' => 'Harga Satuan',
        'total_harga' => 'Total Harga',
        'no_project' => 'No Project',
        'project' => 'Project',
        'catatan1' => 'Catatan 1',
        'catatan2' => 'Catatan 2',
        'aksi' => 'Aksi',
        'simpan' => 'Simpan',
        'previous' => 'sebelumnya',
        'next' => 'berikutnya',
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
        'tambah_barang_keluar' => '新增出库',
        'tanggal_keluar' => '出库日期',
        'departemen' => '部门',
        'pengambil' => '领取人',
        'posisi' => '库位',
        'no_barang' => '物料编号',
        'nama_barang' => '物料名称',
        'spesifikasi' => '规格',
        'satuan' => '单位',
        'jenis_material' => '物料类型',
        'jumlah_keluar' => '出库数量',
        'harga_satuan' => '单价',
        'total_harga' => '总价',
        'no_project' => '项目编号',
        'project' => '项目',
        'catatan1' => '备注1',
        'catatan2' => '备注2',
        'aksi' => '操作',
        'simpan' => '保存',
        'previous' => '上一页',
        'next' => '下一页',
        'nomor_seri' => '序号',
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

$judul = __('barang_keluar');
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
        body { background: #f5f7fa; font-family: "Inter", sans-serif; }
        .sidebar { min-height: 100vh; background: #fff; border-right: 1px solid #e5e7eb; padding: 20px 14px; }
        .sidebar .nav-link { color: #2c3e50; padding: 10px 14px; border-radius: 8px; transition: 0.2s; }
        .sidebar .nav-link:hover { background: #f0f4ff; color: #0d6efd; }
        .sidebar .nav-link.active { background: #e8f0ff; color: #0d6efd; font-weight: 500; }
        thead { background: #0d6efd !important; color: white !important; }
        tbody tr:hover { background: #f3f7ff; }

        /* --- Tambahan Perapian Tabel --- */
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

        .table-responsive {
            border-radius: 6px;
            overflow-x: auto;
            box-shadow: 0 0 4px rgba(0,0,0,0.08);
        }
    </style>

</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- ================= SIDEBAR ================= -->
        <nav class="col-lg-2 sidebar d-none d-lg-block">
            <div class="text-center mb-4">
                <img src="../images/logo_huabao.png" style="width:140px;">
            </div>

            <ul class="nav nav-pills flex-column">
                <li>
                    <a class="nav-link" href="?m=awal">
                        <i class="fa fa-house me-2"></i> <?= __('beranda') ?>
                    </a>
                </li>
                <li>
                    <a class="nav-link" href="?m=admin&s=awal">
                        <i class="fa fa-user me-2"></i> <?= __('data_admin') ?>
                    </a>
                </li>
                <li>
                    <a class="nav-link" href="?m=petugas&s=awal">
                        <i class="fa fa-users me-2"></i> <?= __('data_petugas') ?>
                    </a>
                </li>
                <li>
                    <a class="nav-link" href="?m=barang&s=awal">
                        <i class="fa fa-archive me-2"></i> <?= __('data_barang') ?>
                    </a>
                </li>
                <li>
                    <a class="nav-link" href="?m=barangMasuk&s=awal">
                        <i class="fa fa-cart-plus me-2"></i> <?= __('barang_masuk') ?>
                    </a>
                </li>
                <li>
                    <a class="nav-link active" href="?m=barangKeluar&s=awal">
                        <i class="fa fa-cart-arrow-down me-2"></i> <?= __('barang_keluar') ?>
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

        <!-- ================= CONTENT ================= -->
        <main class="col-lg-10 p-4">

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="page-title"><?= __('barang_keluar') ?></h1>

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

            <!-- ================= MODAL TAMBAH ================= -->
            <div class="modal fade" id="modalTambah">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title"><?= __('tambah_barang_keluar') ?></h5>
                            <button class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <form action="?m=barangKeluar&s=simpan" method="POST">

                            <div class="modal-body row g-3">

                                <div class="col-md-6">
                                    <label><?= __('tanggal_keluar') ?></label>
                                    <input type="date" class="form-control" name="tanggal_out"
                                           value="<?= $tanggalSekarang ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('departemen') ?></label>
                                    <input type="text" class="form-control" name="dept" required>
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('pengambil') ?></label>
                                    <input type="text" class="form-control" name="pengambil_out" required>
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('posisi') ?></label>
                                    <input type="text" class="form-control" name="posisi_out" required>
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('no_barang') ?></label>
                                    <input type="text" class="form-control" name="no_barang_out" required>
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('nama_barang') ?></label>
                                    <input type="text" class="form-control" name="nama_barang_out" required>
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('spesifikasi') ?></label>
                                    <input type="text" class="form-control" name="spesifikasi_out">
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('satuan') ?></label>
                                    <input type="text" class="form-control" name="satuan_out">
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('jenis_material') ?></label>
                                    <input type="text" class="form-control" name="jenis_material">
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('jumlah_keluar') ?></label>
                                    <input type="number" class="form-control" name="jumlah_out" required>
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('harga_satuan') ?></label>
                                    <input type="number" step="0.01" class="form-control" name="harga_satuan">
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('total_harga') ?></label>
                                    <input type="number" step="0.01" class="form-control" name="total_harga">
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('no_project') ?></label>
                                    <input type="text" class="form-control" name="no_project">
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('project') ?></label>
                                    <input type="text" class="form-control" name="project">
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('catatan1') ?></label>
                                    <input type="text" class="form-control" name="catatan1_out">
                                </div>

                                <div class="col-md-6">
                                    <label><?= __('catatan2') ?></label>
                                    <input type="text" class="form-control" name="catatan2_out">
                                </div>

                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-secondary" data-bs-dismiss="modal">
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

            <!-- ================= TABLE ================= -->
            <div class="table-responsive mt-3">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th><?= __('nomor_seri')?></th>
                            <th><?= __('tanggal_keluar') ?></th>
                            <th><?= __('departemen') ?></th>
                            <th><?= __('pengambil') ?></th>
                            <th><?= __('posisi') ?></th>
                            <th><?= __('no_barang') ?></th>
                            <th><?= __('nama_barang') ?></th>
                            <th><?= __('spesifikasi') ?></th>
                            <th><?= __('satuan') ?></th>
                            <th><?= __('jenis_material') ?></th>
                            <th><?= __('jumlah_keluar') ?></th>
                            <th><?= __('harga_satuan') ?></th>
                            <th><?= __('total_harga') ?></th>
                            <th><?= __('no_project') ?></th>
                            <th><?= __('project') ?></th>
                            <th><?= __('catatan1') ?></th>
                            <th><?= __('catatan2') ?></th>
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
            </div>

        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
