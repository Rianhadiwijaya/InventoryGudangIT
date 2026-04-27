<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Petugas</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="../images/logo_huabao.png">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #edf3ff;
            font-family: "Inter", "Segoe UI", Roboto, Arial, sans-serif;
        }

        .login-container {
            min-height: 100vh;
        }

        .logo-box {
            margin-top: 30px;
            margin-bottom: 10px;
        }

        .login-card {
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .login-title {
            font-size: 26px;
            font-weight: 600;
            color: #1a1a1a;
        }

        .form-control {
            padding: 10px 12px;
            border-radius: 8px;
        }

        .btn-login {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border-radius: 8px;
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: #6c757d;
            font-size: 14px;
        }

        .social-icon i {
            margin: 0 10px;
            font-size: 26px;
            color: #6c757d;
            transition: .3s;
        }

        .social-icon i:hover {
            color: #0d6efd;
            transform: scale(1.2);
        }
    </style>
</head>

<body>

<div class="container login-container d-flex justify-content-center align-items-start">

    <div class="col-md-4">

        <!-- LANGUAGE DROPDOWN -->
        <div class="text-end mt-3">
            <div class="dropdown">
                <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown">
                    <i class="fa fa-globe"></i>
                    <span id="activeLang">Bahasa Indonesia</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="#"
                           onclick="changeLang('id','Bahasa Indonesia')">
                           🇮🇩 Bahasa Indonesia
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#"
                           onclick="changeLang('zh','中文')">
                           🇨🇳 中文
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- LOGO -->
        <div class="text-center logo-box">
            <img src="../images/logo_huabao.png" style="width:120px;">
        </div>

        <!-- CARD LOGIN -->
        <div class="card login-card mt-1">
            <h3 class="text-center login-title mb-3"
                data-id="Login Petugas"
                data-zh="员工登录">
                Login Petugas
            </h3>

            <!-- FORM LOGIN (TIDAK DIUBAH LOGIC) -->
            <form action="pro_login_petugas.php" method="POST">

                <div class="mb-3">
                    <label class="form-label"
                           data-id="Username"
                           data-zh="用户名">
                        Username
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-user"></i></span>
                        <input type="text"
                               name="user"
                               class="form-control"
                               placeholder="Masukkan Username"
                               data-id="Masukkan Username"
                               data-zh="请输入用户名"
                               required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label"
                           data-id="Password"
                           data-zh="密码">
                        Password
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-lock"></i></span>
                        <input type="password"
                               name="pass"
                               class="form-control"
                               placeholder="Masukkan Password"
                               data-id="Masukkan Password"
                               data-zh="请输入密码"
                               required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-login mt-2"
                        data-id="Masuk"
                        data-zh="登录">
                    <i class="fa fa-sign-in-alt"></i> Masuk
                </button>

                <a href="../index.php"
                   class="btn btn-secondary btn-login mt-2"
                   data-id="Batal"
                   data-zh="取消">
                    <i class="fa fa-times"></i> Batal
                </a>

            </form>
        </div>

        <!-- FOOTER -->
        <div class="footer mt-4">
            <div class="social-icon mb-2">
                <i class="fab fa-facebook"></i>
                <i class="fab fa-youtube"></i>
                <i class="fab fa-linkedin"></i>
                <i class="fab fa-instagram"></i>
            </div>
            <small>
                &copy; <script>document.write(new Date().getFullYear());</script>
                <span data-id="Website Inventory" data-zh="库存管理系统">
                    Website Inventory
                </span>
            </small>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function setLanguage(lang) {
        document.querySelectorAll("[data-id]").forEach(el => {
            if (el.tagName === "INPUT") {
                el.placeholder = el.getAttribute("data-" + lang);
            } else {
                el.innerHTML = el.getAttribute("data-" + lang);
            }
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
