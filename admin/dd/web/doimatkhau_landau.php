<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');

// Bảo vệ bảo mật trang
if (!isset($_SESSION['student_id'])) {
    header("Location: login_hocvien.php");
    exit();
}

$student_id = intval($_SESSION['student_id']);
$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_pass = trim($_POST['new_pass']);
    $confirm_pass = trim($_POST['confirm_pass']);

    if (strlen($new_pass) < 6) {
        $error = "Mật khẩu mới phải có độ dài từ 6 ký tự trở lên!";
    } elseif ($new_pass !== $confirm_pass) {
        $error = "Xác nhận mật khẩu mới không trùng khớp!";
    } else {
        // Tự động kiểm tra xem cấu trúc bảng dùng 'password' hay 'mat_khau' để cập nhật chính xác
        $check_column = mysqli_query($conn, "SHOW COLUMNS FROM hocvien LIKE 'password'");
        $column_name = (mysqli_num_rows($check_column) > 0) ? 'password' : 'mat_khau';

        // Thực hiện câu lệnh cập nhật dữ liệu và tắt cờ 'is_first_login = 0'
        $sql_update = "UPDATE hocvien SET $column_name = '$new_pass', is_first_login = 0 WHERE id = $student_id";
        
        if (mysqli_query($conn, $sql_update)) {
            $success = "Đổi mật khẩu thành công! Đang tiến vào hệ thống...";
            header("refresh:2; url=web.php"); 
        } else {
            $error = "Có lỗi xảy ra trong quá trình cập nhật. Vui lòng thử lại!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Kích hoạt tài khoản - Đổi mật khẩu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .bg-login-pattern {
            background-color: #fdfefe;
            background-image: 
                radial-gradient(rgba(220, 53, 69, 0.05) 15%, transparent 16%),
                radial-gradient(rgba(220, 53, 69, 0.05) 15%, transparent 16%),
                linear-gradient(135deg, #fff5f5 0%, #ffe3e3 100%);
            background-size: 20px 20px, 20px 20px, 100% 100%; background-position: 0 0, 10px 10px, 0 0;
            position: relative; overflow: hidden; min-height: 350px;
        }
        .logo-highlight { max-height: 200px; object-fit: contain; background: #ffffff; padding: 1.5rem !important; border-radius: 1rem; box-shadow: 0 10px 25px rgba(220, 20, 20, 0.12); }
    </style>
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
                                <h4 class="text-center mb-2 fw-bold text-danger">ĐỔI MẬT KHẨU LẦN ĐẦU</h4>
                                <p class="text-muted small text-center mb-4">Để bảo mật tài khoản, vui lòng thay đổi mật khẩu mặc định trước khi tiếp tục học tập.</p>
                                
                                <?php if(!empty($error)): ?>
                                    <div class="alert alert-danger text-center small py-2"><?= $error ?></div>
                                <?php endif; ?>

                                <?php if(!empty($success)): ?>
                                    <div class="alert alert-success text-center small py-2"><?= $success ?></div>
                                <?php endif; ?>
                                
                                <form action="" method="POST">
                                    <div class="mb-3">
                                        <label class="form-label text-secondary small fw-bold">Mật khẩu mới:</label>
                                        <input type="password" name="new_pass" class="form-control" placeholder="Tối thiểu 6 ký tự..." required />
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label text-secondary small fw-bold">Xác nhận mật khẩu mới:</label>
                                        <input type="password" name="confirm_pass" class="form-control" placeholder="Nhập lại mật khẩu mới..." required />
                                    </div>
                                    
                                    <button type="submit" class="btn btn-danger w-100 py-2 fw-bold mt-3">XÁC NHẬN THAY ĐỔI</button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>