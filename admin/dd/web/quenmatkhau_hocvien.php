<?php 
session_start(); 
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Học Viên - Quên Mật Khẩu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="webstyle.css">
</head>
<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-9 col-lg-10">
                <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 12px;">
                    <div class="row g-0">
                        
                        <div class="col-md-6 d-none d-md-flex align-items-center justify-content-center bg-login-pattern">
                            <img src="/Webluyenthi/admin/dd/img/logo.png" alt="Logo" class="img-fluid logo-highlight" />
                        </div>
                        
                        <div class="col-md-6 bg-white d-flex align-items-center">
                            <div class="card-body p-4 p-sm-5">
                                <h3 class="text-center mb-2 fw-bold text-dark">QUÊN MẬT KHẨU</h3>
                                <p class="text-center small text-secondary mb-4">Vui lòng điền Email hoặc Số điện thoại đã đăng ký học để hệ thống gửi mã OTP khôi phục.</p>
                                
                                <?php if (isset($_SESSION['error'])): ?>
                                    <div class="alert alert-danger text-center small py-2 fw-bold mb-3">
                                        <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (isset($_SESSION['success'])): ?>
                                    <div class="alert alert-success text-center small py-2 mb-3">
                                        <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <form method="POST" action="quenmatkhau_hocvien_xuly.php">
                                    <div class="mb-3">
                                        <label class="form-label text-secondary">Email hoặc Số điện thoại:</label>
                                        <input 
                                            type="text" 
                                            class="form-control" 
                                            name="recovery_input" 
                                            required 
                                            placeholder="Nhập sđt hoặc email của bạn..."
                                        >
                                    </div>
                                    
                                    <button type="submit" class="btn btn-danger w-100 py-2 fw-bold mt-2">NHẬN MÃ XÁC NHẬN OTP</button>
                                </form>
                                
                                <hr class="mt-4" />
                                <div class="text-center">
                                    <a class="forgot-link text-decoration-none small fw-bold" href="login_hocvien.php" style="color: #6c757d;">
                                        Quay lại Đăng nhập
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