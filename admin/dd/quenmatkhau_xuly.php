<?php
session_start();

// 1. Kết nối database của bạn
$conn = mysqli_connect("localhost:3306", "root", "", "webluyenthi");

if (!$conn) {
    $_SESSION['error'] = "Lỗi kết nối cơ sở dữ liệu: " . mysqli_connect_error();
    header("Location: quenmatkhau.php");
    exit();
}

// 2. Nhúng thư viện gửi mail tự động PHPMailer lưu tại local
require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['recovery_input'])) {
    $input = mysqli_real_escape_string($conn, trim($_POST['recovery_input']));

    if (empty($input)) {
        $_SESSION['error'] = "Vui lòng nhập Email hoặc Số điện thoại.";
        header("Location: quenmatkhau.php");
        exit();
    }

    // Kiểm tra tài khoản tồn tại
    $sql = "SELECT * FROM users WHERE email = '$input' OR phone = '$input' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $user_email = $user['email'];
        $user_id = $user['id'];

        // Tạo mã OTP ngẫu nhiên gồm 6 chữ số và thời gian hết hạn (5 phút)
        $otp = rand(100000, 999999);
        $expires = date("Y-m-d H:i:s", strtotime("+5 minutes"));

        // Cập nhật OTP vào database
        $sql_update = "UPDATE users SET reset_otp = '$otp', reset_expires = '$expires' WHERE id = $user_id";
        mysqli_query($conn, $sql_update);

        // Lưu email vào Session để sử dụng đối chiếu ở trang sau
        $_SESSION['recovery_email'] = $user_email;

        // =============================================================
        // ĐOẠN CODE CẤU HÌNH GỬI MAIL THẬT QUA SMTP GMAIL
        // =============================================================
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com'; 
            $mail->SMTPAuth   = true;
            
            // ĐIỀN THÔNG TIN TÀI KHOẢN CỦA BẠN VÀO ĐÂY:
            $mail->Username   = 'anh93868@st.vimaru.edu.vn';    // Địa chỉ Gmail của bạn dùng để gửi thư đi
            $mail->Password   = 'hndq hxfg dzek wrix';         // 16 ký tự "Mật khẩu ứng dụng" tạo từ tài khoản Google
            
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->CharSet    = 'UTF-8';

            // Cấu hình người nhận và người gửi
            $mail->setFrom('anh93868@st.vimaru.edu.vn', 'Hệ Thống Luyện Thi WebLuyenThi');
            $mail->addAddress($user_email); 

            // Nội dung Email gửi đi
            $mail->isHTML(true);
            $mail->Subject = "[$otp] Mã xác nhận khôi phục mật khẩu tài khoản";
            $mail->Body    = "
                <div style='font-family: Arial, sans-serif; padding: 20px; border: 1px solid #eee; max-width: 600px; margin: 0 auto;'>
                    <h2 style='color: #4e73df; text-align: center;'>Khôi phục mật khẩu tài khoản</h2>
                    <p>Chào bạn,</p>
                    <p>Chúng tôi đã nhận được yêu cầu lấy lại mật khẩu từ hệ thống <strong>WebLuyenThi</strong>.</p>
                    <p>Mã OTP xác thực của bạn là:</p>
                    <div style='text-align: center; margin: 20px 0;'>
                        <span style='background-color: #f8f9fc; border: 2px dashed #4e73df; padding: 10px 30px; font-size: 24px; font-weight: bold; color: #e74a3b; letter-spacing: 5px;'>$otp</span>
                    </div>
                    <p style='color: red; font-size: 13px;'>* Lưu ý: Mã này có hiệu lực trong vòng 5 phút và chỉ sử dụng được một lần duy nhất. Tuyệt đối không chia sẻ mã này cho bất kỳ ai khác.</p>
                    <hr style='border: none; border-top: 1px solid #eee; margin-top: 30px;'>
                    <p style='font-size: 11px; color: #858796; text-align: center;'>Đây là email tự động từ hệ thống, vui lòng không phản hồi lại email này.</p>
                </div>
            ";

            $mail->send();
            
            // Gửi thư thành công -> Chuyển hướng sang trang nhập mã OTP
            header("Location: quenmatkhau_nhap_otp.php");
            exit();

        } catch (Exception $e) {
            $_SESSION['error'] = "Hệ thống không thể gửi email. Lỗi chi tiết: {$mail->ErrorInfo}";
            header("Location: quenmatkhau.php");
            exit();
        }

    } else {
        $_SESSION['error'] = "Thông tin Email hoặc Số điện thoại không tồn tại trên hệ thống.";
        header("Location: quenmatkhau.php");
        exit();
    }
}
?>