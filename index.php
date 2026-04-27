<!DOCTYPE html>
<html lang="id" lang="cn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Website Inventory</title>

    <link rel="icon" type="image/png" href="images/logo_huabao.png">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: "Segoe UI", sans-serif;
        }

        .navbar {
            background: rgba(255,255,255,0.95);
        }

        .navbar-brand img {
            height: 50px;
        }

        .carousel,
        .carousel-inner,
        .carousel-item {
            height: 100vh;
        }

        .carousel-item img {
            width: 100%;
            height: 100vh;
            object-fit: cover;
        }

        .carousel-item::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, rgba(0,0,0,0.7), rgba(0,0,0,0.3));
            z-index: 1;
        }

        .carousel-caption {
            z-index: 2;
            top: 50%;
            transform: translateY(-50%);
        }

        section.full-screen {
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .login-card {
            transition: 0.3s;
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        footer {
            background: #f8f9fa;
            padding: 30px 0;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="#">
            <img src="images/logo_huabao.png">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="#home" data-id="Beranda" data-zh="首页">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#login" data-id="Masuk" data-zh="登录">Masuk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#tentang" data-id="Tentang" data-zh="关于我们">Tentang</a>
                </li>

                <!-- DROPDOWN BAHASA -->
                <li class="nav-item dropdown ms-3">
                    <a class="nav-link dropdown-toggle d-flex align-items-center"
                       href="#"
                       role="button"
                       data-bs-toggle="dropdown">
                        <i class="fa-solid fa-globe me-2"></i>
                        <span id="activeLang">Bahasa Indonesia</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="#" onclick="changeLang('id','Bahasa Indonesia')">
                                🇮🇩 Bahasa Indonesia
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#" onclick="changeLang('zh','中文')">
                                🇨🇳 中文
                            </a>
                        </li>
                    </ul>
                </li>
                <!-- END DROPDOWN -->

            </ul>
        </div>
    </div>
</nav>

<section id="home" class="p-0">
    <div id="carouselExample" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-inner">

            <!-- Single Carousel Item -->
            <div class="carousel-item active">
                <img src="images/huabao2.jpg" class="d-block w-100" alt="Inventory">
                <div class="carousel-caption text-white">
                    <h1 data-id="Website Inventory Gudang" data-zh="仓库库存网站">
                        Website Inventory Gudang
                    </h1>
                    <p data-id="Manajemen barang masuk & keluar secara terintegrasi"
                       data-zh="集成化的出入库管理系统">
                        Manajemen barang masuk & barang keluar
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


<section id="login" class="full-screen">
    <div class="container text-center">
        <h2 class="mb-5" data-id="MASUK SEBAGAI" data-zh="登录身份">MASUK SEBAGAI</h2>

        <div class="row justify-content-center g-4">
            <div class="col-md-4">
                <div class="card login-card p-4">
                    <i class="fa-solid fa-user-shield fa-3x mb-3 text-primary"></i>
                    <h4 data-id="ADMIN" data-zh="管理员">ADMIN</h4>
                    <p data-id="Kelola data & laporan inventory"
                       data-zh="管理库存数据与报表">
                        Kelola data & laporan inventory
                    </p>
                    <a href="admin/login.php" class="btn btn-primary w-100"
                       data-id="Login Admin" data-zh="管理员登录">
                        Login Admin
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card login-card p-4">
                    <i class="fa-solid fa-warehouse fa-3x mb-3 text-warning"></i>
                    <h4 data-id="PETUGAS" data-zh="仓库员工">PETUGAS</h4>
                    <p data-id="Input barang masuk & keluar"
                       data-zh="录入出入库数据">
                        Input barang masuk & keluar
                    </p>
                    <a href="petugas/login_petugas.php" class="btn btn-warning w-100"
                       data-id="Login Petugas" data-zh="员工登录">
                        Login Petugas
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="tentang" class="full-screen bg-light">
    <div class="container text-center">
        <h2 class="mb-4" data-id="Tentang Website Inventory" data-zh="关于库存管理系统">
            Tentang Website Inventory
        </h2>

        <p class="fs-5 mx-auto" style="max-width:900px"
           data-id="Website inventory gudang IT adalah aplikasi berbasis web yang digunakan untuk mengelola dan mencatat keluar masuk barang serta aset IT pada setiap gudang dalam satu perusahaan secara terpusat dan terintegrasi."
           data-zh="IT 仓库库存网站是一个基于网络的应用程序，用于以集中和集成的方式管理和记录公司中每个仓库的进出货物和 IT 资产。">
            Website inventory gudang IT adalah aplikasi berbasis web yang digunakan untuk mengelola dan mencatat keluar masuk barang serta aset IT pada setiap gudang dalam satu perusahaan secara terpusat dan terintegrasi.
        </p>
    </div>
</section>

<footer>
    <div class="container text-center">
        <p class="text-muted mb-0">
            © <script>document.write(new Date().getFullYear());</script>
            Website Inventory Gudang IT
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function setLanguage(lang) {
        document.querySelectorAll("[data-id]").forEach(el => {
            el.innerHTML = el.getAttribute("data-" + lang);
        });
        document.documentElement.lang = lang;
    }

    function changeLang(lang, label) {
        setLanguage(lang);
        document.getElementById("activeLang").innerText = label;
    }
</script>

</body>
</html>
