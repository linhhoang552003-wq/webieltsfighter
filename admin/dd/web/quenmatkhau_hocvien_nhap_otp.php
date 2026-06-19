<?php
session_start();
$conn = mysqli_connect("localhost:3306", "root", "", "webluyenthi");

if (!$conn) {
    die("Lỗi kết nối cơ sở dữ liệu: " . mysqli_connect_error());
}

// Bảo mật: Nếu chưa qua bước tìm tài khoản, không cho vào trang này
if (!isset($_SESSION['student_recovery_email'])) {
    header("Location: quenmatkhau_hocvien.php");
    exit();
}

$email = $_SESSION['student_recovery_email'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['otp_input'])) {
    $otp_user = mysqli_real_escape_string($conn, trim($_POST['otp_input']));
    $current_time = date("Y-m-d H:i:s");

    // ĐÃ SỬA: Dùng LIKE để phòng ngừa khoảng trắng vô hình nếu có trong dữ liệu cột reset_otp
    $sql = "SELECT * FROM hocvien WHERE email = '$email' AND reset_otp LIKE '$otp_user%' AND reset_expires >= '$current_time' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        // Xác thực thành công, cấp quyền sang trang đặt lại mật khẩu
        $_SESSION['student_otp_verified'] = true;
        header("Location: quenmatkhau_hocvien_datlai.php");
        exit();
    } else {
        $error = "Mã OTP không chính xác hoặc đã hết hạn sử dụng!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Học Viên - Xác Thực OTP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="webstyle.css">
    <style>
        .otp-input-custom {
            font-size: 1.5rem;
            letter-spacing: 6px;
            font-weight: bold;
            text-align: center;
            border: 2px solid #ced4da;
            transition: all 0.2s ease-in-out;
        }
        .otp-input-custom:focus {
            border-color: #e01a39;
            box-shadow: 0 0 0 0.25rem rgba(224, 26, 57, 0.25);
            color: #e01a39;
        }
        .bg-login-pattern {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }
        .logo-highlight {
            max-height: 120px;
            filter: drop-shadow(0px 4px 8px rgba(0,0,0,0.1));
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
                                    <h3 class="fw-bold text-dark mb-2">XÁC THỰC MÃ OTP</h3>
                                    <p class="small text-secondary">
                                        Mã OTP đã được gửi thành công về địa chỉ email:<br>
                                        <strong class="text-dark"><?= htmlspecialchars($email) ?></strong>
                                    </p>
                                </div>
                                
                                <?php if (isset($error)): ?>
                                    <div class="alert alert-danger text-center small py-2 fw-bold mb-3">
                                        <i class="fas fa-exclamation-circle me-1"></i> <?= $error ?>
                                    </div>
                                <?php endif; ?>
                                
                                <form method="POST" action="quenmatkhau_hocvien_nhap_otp.php">
                                    <div class="mb-4">
                                        <label class="form-label text-secondary small d-block text-center fw-bold mb-2">Nhập 6 số mã xác nhận:</label>
                                        <input 
                                            type="text" 
                                            class="form-control otp-input-custom text-dark" 
                                            name="otp_input" 
                                            required 
                                            maxlength="6" 
                                            pattern="\d{6}"
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                            placeholder="------"
                                            autocomplete="off"
                                        >
                                    </div>
                                    
                                    <button type="submit" class="btn btn-danger w-100 py-2 fw-bold mb-2" style="background-color: #e01a39; border-color: #e01a39;">
                                        <i class="fas fa-shield-alt me-2"></i>XÁC NHẬN MÃ OTP
                                    </button>
                                </form>
                                
                                <hr class="mt-4" />
                                <div class="text-center">
                                    <a class="text-decoration-none small fw-bold" href="quenmatkhau_hocvien.php" style="color: #6c757d;">
                                        <i class="fas fa-redo me-1 small"></i> Gửi lại mã khác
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