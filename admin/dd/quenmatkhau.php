<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Quên mật khẩu - Hệ thống luyện thi</title>

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        .bg-forgot-logo-panel {
            background-color: #ffeae8;
            background-image: radial-gradient(#ffdfdc 20%, transparent 20%), radial-gradient(#ffdfdc 20%, transparent 20%);
            background-size: 15px 15px;
            background-position: 0 0, 7.5px 7.5px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 400px;
        }
        .forgot-logo-box {
            background: #ffffff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            max-width: 180px;
        }
    </style>
</head>

<body class="bg-gradient-primary">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="row">
                            
                            <div class="col-lg-6 d-none d-lg-flex bg-forgot-logo-panel">
                                <div class="forgot-logo-box text-center">
                                    <img src="img/logo.png" alt="Logo" class="img-fluid" style="max-height: 100px; object-fit: contain;">
                                    <h5 class="font-weight-bold text-gray-900 m-0 mt-2" style="font-size: 16px;">WebLuyenThi</h5>
                                </div>
                            </div>
                            
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-left mb-4">
                                        <h4 class="font-weight-bold text-gray-900 mb-2">
                                            <i class="fas fa-unlock-alt text-warning mr-2"></i>Khôi phục mật khẩu
                                        </h4>
                                        <p class="small text-muted" style="line-height: 1.5;">
                                            Vui lòng nhập thông tin tài khoản bên dưới, hệ thống sẽ xác thực và gửi hướng dẫn cấp lại mật khẩu mới cho bạn.
                                        </p>
                                    </div>

                                    <?php if (isset($_SESSION['error'])): ?>
                                        <div class="alert alert-danger small font-weight-bold">
                                            <i class="fas fa-exclamation-circle mr-1"></i> <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (isset($_SESSION['success'])): ?>
                                        <div class="alert alert-success small font-weight-bold">
                                            <i class="fas fa-check-circle mr-1"></i> <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <form class="user" action="quenmatkhau_xuly.php" method="POST">
                                        <div class="form-group">
                                            <label class="small font-weight-bold text-gray-700 pl-2">
                                                <i class="fas fa-envelope mr-1"></i> Email hoặc <i class="fas fa-phone mr-1"></i> Số điện thoại:
                                            </label>
                                            <input type="text" class="form-control form-control-user"
                                                id="userRecoveryInput" name="recovery_input" required
                                                placeholder="Nhập email hoặc số điện thoại đăng ký...">
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-user btn-block font-weight-bold shadow">
                                            <i class="fas fa-paper-plane mr-2"></i>Gửi yêu cầu khôi phục
                                        </button>
                                    </form>
                                    
                                    <hr class="my-4">
                                    <div class="text-center">
                                        <a class="small font-weight-bold text-decoration-none" href="register.html">Chưa có tài khoản? Đăng ký ngay!</a>
                                    </div>
                                    <div class="text-center mt-2">
                                        <a class="small font-weight-bold text-secondary text-decoration-none" href="login.html">
                                            <i class="fas fa-sign-in-alt mr-1"></i>Quay lại trang Đăng nhập
                                        </a>
                                    </div>
                                    
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
</body>
</html>