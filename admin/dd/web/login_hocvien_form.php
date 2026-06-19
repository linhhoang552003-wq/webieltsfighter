<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Đăng nhập Học viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="webstyle.css">
</head>
<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-9 col-lg-10">
                <div class="card border-0 shadow-lg overflow-hidden">
                    <div class="row g-0">
                        
                        <div class="col-md-6 d-none d-md-flex align-items-center justify-content-center bg-login-pattern">
                            <img src="/Webluyenthi/admin/dd/img/logo.png" alt="Logo" class="img-fluid logo-highlight" />
                        </div>
                        
                        <div class="col-md-6 bg-white d-flex align-items-center">
                            <div class="card-body p-4 p-sm-5">
                                <h3 class="text-center mb-4 fw-bold text-dark">HỌC VIÊN ĐĂNG NHẬP</h3>
                                
                                <form action="login_hocvien.php" method="POST">
                                    <div class="mb-3">
                                        <label class="form-label text-secondary">Số điện thoại:</label>
                                        <input type="text" name="sdt" class="form-control" placeholder="Nhập số điện thoại..." required />
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label text-secondary">Mật khẩu:</label>
                                        <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu..." required />
                                    </div>
                                    
                                    <button type="submit" class="btn btn-danger w-100 py-2 fw-bold mt-2">ĐĂNG NHẬP</button>
                                </form>
                                
                                <hr class="mt-4" />
                                <div class="text-center">
                                    <a class="forgot-link" href="quenmatkhau_hocvien.php">
                                        Quên mật khẩu?
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>