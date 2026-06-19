<?php
session_start();
$conn = mysqli_connect("localhost:3306", "root", "", "webluyenthi");

if (!$conn) {
    die("Lỗi kết nối cơ sở dữ liệu: " . mysqli_connect_error());
}

// Bảo mật: Nếu chưa xác thực OTP thành công thì đá văng ra ngoài
if (!isset($_SESSION['student_otp_verified']) || !isset($_SESSION['student_recovery_email'])) {
    header("Location: quenmatkhau_hocvien.php");
    exit();
}

$email = $_SESSION['student_recovery_email'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action_reset'])) {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password !== $confirm_password) {
        $error = "Mật khẩu nhập lại không trùng khớp.";
    } elseif (strlen($new_password) < 6) {
        $error = "Mật khẩu mới phải từ 6 ký tự trở lên.";
    } else {
        // Mã hóa mật khẩu mới đồng bộ với hệ thống bảo mật cao
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // ĐÃ CẢI TIẾN: Dùng LIKE '$email%' để chấp cả lỗi khoảng trắng vô hình trong DB
        $sql_update = "UPDATE hocvien SET password = '$hashed_password', reset_otp = NULL, reset_expires = NULL WHERE email LIKE '$email%'";
        
        if (mysqli_query($conn, $sql_update)) {
            // Xóa sạch dấu vết Session sau khi đổi thành công để bảo mật
            unset($_SESSION['student_recovery_email']);
            unset($_SESSION['student_otp_verified']);

            echo "<script>
                alert('Học viên đổi mật khẩu thành công! Hãy đăng nhập bằng mật khẩu mới.');
                window.location.href = 'login_hocvien.php'; 
            </script>";
            exit();
        } else {
            $error = "Lỗi hệ thống: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Học Viên - Đặt Lại Mật Khẩu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="webstyle.css">
    <style>
        .bg-login-pattern {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }
        .logo-highlight {
            max-height: 120px;
            filter: drop-shadow(0px 4px 8px rgba(0,0,0,0.1));
        }
        .form-control:focus {
            border-color: #e01a39;
            box-shadow: 0 0 0 0.25rem rgba(224, 26, 57, 0.25);
        }
    </style>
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
                                <div class="text-center mb-4">
                                    <h3 class="fw-bold text-dark mb-2">ĐẶT MẬT KHẨU MỚI</h3>
                                    <p class="small text-secondary">
                                        Tài khoản đang tiến hành khôi phục:<br>
                                        <strong class="text-dark"><?= htmlspecialchars($email) ?></strong>
                                    </p>
                                </div>
                                
                                <?php if (isset($error)): ?>
                                    <div class="alert alert-danger small py-2 fw-bold mb-3">
                                        <i class="fas fa-exclamation-circle me-1"></i> <?= $error ?>
                                    </div>
                                <?php endif; ?>
                                
                                <form method="POST" action="quenmatkhau_hocvien_datlai.php">
                                    <input type="hidden" name="action_reset" value="1">
                                    
                                    <div class="mb-3">
                                        <label class="form-label text-secondary small fw-bold">Mật khẩu mới:</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-secondary"><i class="fas fa-lock"></i></span>
                                            <input type="password" class="form-control" name="new_password" required placeholder="Tối thiểu 6 ký tự...">
                                        </div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label class="form-label text-secondary small fw-bold">Xác nhận lại mật khẩu:</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-secondary"><i class="fas fa-check-double"></i></span>
                                            <input type="password" class="form-control" name="confirm_password" required placeholder="Nhập lại mật khẩu mới...">
                                        </div>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-danger w-100 py-2 fw-bold" style="background-color: #e01a39; border-color: #e01a39;">
                                        <i class="fas fa-save me-2"></i>THAY ĐỔI MẬT KHẨU
                                    </button>
                                </form>
                                
                                <hr class="mt-4" />
                                <div class="text-center">
                                    <a class="text-decoration-none small fw-bold" href="login_hocvien.php" style="color: #6c757d;">
                                        Hủy bỏ & Quay lại đăng nhập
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