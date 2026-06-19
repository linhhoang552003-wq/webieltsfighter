<?php
session_start();
$conn = mysqli_connect("localhost:3306", "root", "", "webluyenthi");

// Bảo mật: Nếu chưa xác thực OTP thành công thì không cho vào trang này
if (!isset($_SESSION['otp_verified']) || !isset($_SESSION['recovery_email'])) {
    header("Location: quenmatkhau.php");
    exit();
}

$email = $_SESSION['recovery_email']; // Biến chứa email chính xác lấy từ Session

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action_reset'])) {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password !== $confirm_password) {
        $error = "Mật khẩu xác nhận nhập lại không trùng khớp.";
    } elseif (strlen($new_password) < 6) {
        $error = "Mật khẩu mới phải có độ dài ít nhất từ 6 ký tự.";
    } else {
        // Mã hóa mật khẩu mới (Sửa lại thành md5($new_password) nếu web của bạn dùng md5)
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // ĐÃ SỬA: Thay thế $email_post thành biến $email hợp lệ ở điều kiện WHERE
        $sql_update = "UPDATE users SET password = '$hashed_password', reset_otp = NULL, reset_expires = NULL WHERE email = '$email'";
        
        if (mysqli_query($conn, $sql_update)) {
            // Kiểm tra xem thực tế có hàng nào trong database bị ảnh hưởng (được cập nhật thành công) không
            if (mysqli_affected_rows($conn) > 0) {
                // Xóa sạch Session khôi phục sau khi đổi thành công
                unset($_SESSION['recovery_email']);
                unset($_SESSION['otp_verified']);

                echo "<script>
                    alert('Đổi mật khẩu thành công! Hệ thống sẽ chuyển bạn về trang đăng nhập.');
                    window.location.href = 'login.html';
                </script>";
                exit();
            } else {
                // Trường hợp câu lệnh chạy thành công nhưng không tìm thấy dòng nào có email này trong DB
                $error = "Không tìm thấy tài khoản tương ứng với email này để cập nhật mật khẩu.";
            }
        } else {
            // Hiển thị trực tiếp lỗi MySQL ra màn hình nếu có sai sót về tên cột hoặc cú pháp
            $error = "Lỗi cơ sở dữ liệu: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Tạo mật khẩu mới - Hệ thống luyện thi</title>
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
</head>
<body class="bg-gradient-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-8">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="p-5">
                            <div class="text-center mb-4">
                                <h4 class="font-weight-bold text-gray-900"><i class="fas fa-key text-success mr-2"></i>Đặt mật khẩu mới</h4>
                                <p class="small text-muted">Tài khoản khôi phục: <strong><?= htmlspecialchars($email) ?></strong></p>
                            </div>

                            <?php if (isset($error)): ?>
                                <div class="alert alert-danger small font-weight-bold"><i class="fas fa-exclamation-circle mr-1"></i> <?= $error ?></div>
                            <?php endif; ?>

                            <form class="user" action="quenmatkhau_datlai.php" method="POST">
                                <input type="hidden" name="action_reset" value="1">
                                <div class="form-group">
                                    <label class="small font-weight-bold text-gray-700 pl-2">Mật khẩu mới:</label>
                                    <input type="password" class="form-control form-control-user" name="new_password" required placeholder="Nhập mật khẩu mới...">
                                </div>
                                <div class="form-group">
                                    <label class="small font-weight-bold text-gray-700 pl-2">Xác nhận lại mật khẩu:</label>
                                    <input type="password" class="form-control form-control-user" name="confirm_password" required placeholder="Gõ lại mật khẩu mới...">
                                </div>
                                <button type="submit" class="btn btn-success btn-user btn-block font-weight-bold shadow">
                                    <i class="fas fa-save mr-2"></i>Thay đổi mật khẩu
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>