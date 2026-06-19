<?php
session_start();
$conn = mysqli_connect("localhost:3306", "root", "", "webluyenthi");

// Nếu chưa qua bước gửi mail, bắt quay lại
if (!isset($_SESSION['recovery_email'])) {
    header("Location: quen_mat_khau.php");
    exit();
}

$email = $_SESSION['recovery_email'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['otp_input'])) {
    $otp_user = mysqli_real_escape_string($conn, trim($_POST['otp_input']));
    $current_time = date("Y-m-d H:i:s");

    // Kiểm tra xem OTP có khớp và còn hạn không
    $sql = "SELECT * FROM users WHERE email = '$email' AND reset_otp = '$otp_user' AND reset_expires >= '$current_time' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        // Cho phép đổi mật khẩu ở bước sau
        $_SESSION['otp_verified'] = true;
        header("Location: quenmatkhau_datlai.php");
        exit();
    } else {
        $error = "Mã OTP không chính xác hoặc đã hết hạn!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Xác thực mã OTP - Hệ thống luyện thi</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .card-custom {
            border-radius: 1.5rem;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            overflow: hidden;
            border: none;
        }
        .icon-circle {
            width: 80px;
            height: 80px;
            background: #e8f4f8;
            color: #36b9cc;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 1.5rem;
            box-shadow: 0 0 20px rgba(54, 185, 204, 0.2);
        }
        /* CSS cho ô nhập OTP duy nhất */
        .otp-single-input {
            height: 70px;
            text-align: center;
            font-size: 2.2rem;
            font-weight: 800;
            letter-spacing: 16px; /* Tạo khoảng cách rộng giữa các số */
            color: #4e73df;
            border: 2px solid #d1d3e2;
            border-radius: 15px;
            background-color: #f8f9fc;
            transition: all 0.2s ease;
            padding-left: 30px; /* Cân bằng chữ do letter-spacing đẩy về phải */
        }
        .otp-single-input:focus {
            border-color: #36b9cc;
            box-shadow: 0 0 0 0.25rem rgba(54, 185, 204, 0.25);
            background-color: #fff;
            outline: none;
            transform: translateY(-2px);
        }
        .otp-single-input::placeholder {
            font-size: 1.1rem;
            font-weight: 500;
            letter-spacing: normal; /* Trả lại khoảng cách bình thường cho placeholder */
            color: #b7b9cc;
            padding-left: 0;
        }
        /* Ẩn spinner của input number */
        .otp-single-input::-webkit-outer-spin-button,
        .otp-single-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .btn-custom {
            border-radius: 12px;
            padding: 14px;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
            background: linear-gradient(to right, #36b9cc, #1e92a4);
            border: none;
            transition: transform 0.2s;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(54, 185, 204, 0.4);
        }
        .email-badge {
            background-color: #eaecf4;
            padding: 6px 12px;
            border-radius: 20px;
            color: #4e73df;
            display: inline-block;
            margin-top: 8px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-8 col-sm-10">
                <div class="card card-custom my-5">
                    <div class="card-body p-0">
                        <div class="p-5">
                            
                            <div class="text-center mb-4">
                                <div class="icon-circle">
                                    <i class="fas fa-envelope-open-text"></i>
                                </div>
                                <h4 class="font-weight-bold text-gray-900 mb-2">Xác Thực Email</h4>
                                <p class="text-muted mb-1">Chúng tôi đã gửi mã OTP đến:</p>
                                <div class="email-badge font-weight-bold shadow-sm">
                                    <i class="fas fa-at mr-1"></i> <?= htmlspecialchars($email) ?>
                                </div>
                            </div>

                            <?php if (isset($error)): ?>
                                <div class="alert alert-danger font-weight-bold text-center" style="border-radius: 10px;">
                                    <i class="fas fa-exclamation-triangle mr-2"></i> <?= $error ?>
                                </div>
                            <?php endif; ?>

                            <form action="quenmatkhau_nhap_otp.php" method="POST">
                                <div class="form-group mb-4">
                                    <input type="text" name="otp_input" class="form-control otp-single-input" 
                                           maxlength="6" pattern="\d*" autocomplete="one-time-code" 
                                           placeholder="Nhập 6 số OTP tại đây..." required autofocus>
                                </div>

                                <button type="submit" class="btn btn-info btn-block btn-custom font-weight-bold text-white shadow">
                                    <i class="fas fa-check-circle mr-2"></i> Xác nhận mã
                                </button>
                            </form>
                            
                            <hr class="my-4">
                            
                            <div class="text-center">
                                <p class="small text-muted mb-1">Không nhận được email?</p>
                                <a class="small font-weight-bold text-primary text-decoration-none" href="quen_mat_khau.php">
                                    <i class="fas fa-redo-alt mr-1"></i> Gửi lại mã mới
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>