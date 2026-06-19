<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');

$error = "";

// XỬ LÝ KHI HỌC VIÊN NHẤN NÚT ĐĂNG NHẬP
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Đã đổi tên biến thành $login_input để đại diện cho cả SĐT hoặc Email
    $login_input = mysqli_real_escape_string($conn, trim($_POST['login_input']));
    $password = trim($_POST['password']);

    // --- CẢI TIẾN SQL: Kiểm tra trùng khớp SĐT HOẶC Email (Bỏ qua khoảng trắng thừa bằng LIKE) ---
    $sql = "SELECT * FROM hocvien WHERE sdt = '$login_input' OR email LIKE '$login_input%' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        // --- SỬA LỖI UNDEFINED ARRAY KEY "MAT_KHAU" ---
        $db_password = isset($user['password']) ? $user['password'] : (isset($user['mat_khau']) ? $user['mat_khau'] : '');
        
        // --- GIẢI PHÁP ĐĂNG NHẬP BẢO HIỂM ĐA TẦNG ---
        $is_valid_password = false;

        // Tầng 1: Kiểm tra nếu mật khẩu trong DB đã được mã hóa bằng password_hash()
        if (password_get_info($db_password)['algo'] !== 0) {
            if (password_verify($password, $db_password)) {
                $is_valid_password = true;
            }
        } 
        
        // Tầng 2: Dự phòng nếu tài khoản cũ trong DB vẫn đang để mật khẩu thuần chưa mã hóa
        if (!$is_valid_password && $password === $db_password) {
            $is_valid_password = true;
        }

        if ($is_valid_password) { 
            
            // --- ĐỒNG BỘ SESSION ĐỂ BẬT THANH HEADER ĐỘNG ---
            $_SESSION['student_logged_in'] = true; 
            $_SESSION['student_id'] = $user['id'];
            $_SESSION['student_name'] = $user['name']; 
            
            // KIỂM TRA ĐỔI MẬT KHẨU LẦN ĐẦU
            if (isset($user['is_first_login']) && intval($user['is_first_login']) === 1) {
                // Bắt buộc đổi mật khẩu
                header("Location: doimatkhau_landau.php");
                exit();
            } else {
                // Đã đổi rồi -> Vào thẳng trang chủ
                header("Location: web.php"); 
                exit();
            }
        } else {
            $error = "Mật khẩu nhập vào chưa chính xác!";
        }
    } else {
        $error = "Tài khoản (Số điện thoại hoặc Email) không tồn tại!";
    }
}
?>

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
                <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 12px;">
                    <div class="row g-0">
                        
                        <div class="col-md-6 d-none d-md-flex align-items-center justify-content-center bg-login-pattern">
                            <img src="/Webluyenthi/admin/dd/img/logo.png" alt="Logo" class="img-fluid logo-highlight" />
                        </div>
                        
                        <div class="col-md-6 bg-white d-flex align-items-center">
                            <div class="card-body p-4 p-sm-5">
                                <h3 class="text-center mb-4 fw-bold text-dark">HỌC VIÊN ĐĂNG NHẬP</h3>
                                
                                <?php if(!empty($error)): ?>
                                    <div class="alert alert-danger text-center small py-2 mb-3 fw-bold"><?= $error ?></div>
                                <?php endif; ?>
                                
                                <form action="" method="POST">
                                    <div class="mb-3">
                                        <label class="form-label text-secondary">Số điện thoại hoặc Email:</label>
                                        <input type="text" name="login_input" class="form-control" placeholder="Nhập SĐT hoặc Email của bạn..." required />
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label text-secondary">Mật khẩu:</label>
                                        <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu..." required />
                                    </div>
                                    
                                    <button type="submit" class="btn btn-danger w-100 py-2 fw-bold mt-2" style="background-color: #e01a39; border-color: #e01a39;">ĐĂNG NHẬP</button>
                                </form>
                                
                                <hr class="mt-4" />
                                <div class="text-center">
                                    <a class="forgot-link text-decoration-none small fw-bold" href="quenmatkhau_hocvien.php" style="color: #6c757d;">Quên mật khẩu?</a>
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