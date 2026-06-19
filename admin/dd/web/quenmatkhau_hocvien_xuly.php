<?php
session_start();

// Thiết lập kết nối trực tiếp đến database webluyenthi của bạn
$conn = mysqli_connect("localhost:3306", "root", "", "webluyenthi");

if (!$conn) {
    $_SESSION['error'] = "Lỗi kết nối cơ sở dữ liệu: " . mysqli_connect_error();
    header("Location: quenmatkhau_hocvien.php");
    exit();
}

// Đi lùi ra 1 cấp (vào thư mục dd) rồi đi thẳng vào thư mục PHPMailer
require '../PHPMailer/Exception.php';
require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['recovery_input'])) {
    $input = mysqli_real_escape_string($conn, strtolower(trim($_POST['recovery_input'])));

    if (empty($input)) {
        $_SESSION['error'] = "Vui lòng nhập Email hoặc Số điện thoại.";
        header("Location: quenmatkhau_hocvien.php");
        exit();
    }

    // Câu lệnh SQL bảo hiểm quét sạch khoảng trắng
    $sql = "SELECT * FROM hocvien WHERE LOWER(TRIM(email)) = '$input' OR LOWER(TRIM(sdt)) = '$input' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    // =========================================================================
    // KHU VỰC DEBUG - NẾU BỊ SAI, ĐOẠN NÀY SẼ HIỆN RA CHÍNH XÁC LÝ DO TRÊN MÀN HÌNH
    // =========================================================================
    if (mysqli_num_rows($result) == 0) {
        echo "<div style='padding: 20px; background: #fff3cd; border: 1px solid #ffeeba; font-family: monospace;'>";
        echo "<h3>[KHU VỰC KIỂM TRA LỖI TRỰC TIẾP]</h3>";
        echo "<strong>1. Chuỗi bạn vừa nhập ngoài giao diện:</strong> <span style='color:blue'>'$input'</span> (Độ dài: " . strlen($input) . " ký tự)<br><br>";
        
        echo "<strong>2. Thử liệt kê toàn bộ Email đang thực sự có trong bảng 'hocvien':</strong><br>";
        $check_all = mysqli_query($conn, "SELECT id, name, email, sdt FROM hocvien");
        if(mysqli_num_rows($check_all) == 0) {
            echo "<span style='color:red;'>- Cảnh báo: Bảng 'hocvien' đang hoàn toàn rỗng không có dữ liệu nào!</span><br>";
        } else {
            while($row = mysqli_fetch_assoc($check_all)) {
                $db_email = strtolower(trim($row['email']));
                echo "- ID: " . $row['id'] . " | Tên: " . $row['name'] . " | SĐT: '" . $row['sdt'] . "' | Email thực tế trong DB: <span style='color:green'>'" . $row['email'] . "'</span><br>";
            }
        }
        echo "<br><span style='color:red; font-weight:bold;'>Vui lòng so sánh chuỗi màu xanh (bạn nhập) và chuỗi màu xanh lá (trong DB) xem chúng có khớp nhau từng ký tự không nhé!</span><br>";
        echo "<hr><a href='quenmatkhau_hocvien.php'>Quay lại thử lại</a>";
        echo "</div>";
        exit(); // Dừng hệ thống tại đây để xem báo cáo dữ liệu
    }
    // =========================================================================

    // Nếu tìm thấy tài khoản (Code xử lý cũ tiếp tục chạy bên dưới)
    $user = mysqli_fetch_assoc($result);
    $user_email = trim($user['email']);
    $user_id = $user['id'];
    $user_sdt = $user['sdt'];

    $otp = rand(100000, 999999);
    $expires = date("Y-m-d H:i:s", strtotime("+5 minutes"));

    $sql_update = "UPDATE hocvien SET reset_otp = '$otp', reset_expires = '$expires' WHERE id = $user_id";
    mysqli_query($conn, $sql_update);

    $_SESSION['student_recovery_input'] = $input;
    $_SESSION['student_recovery_email'] = $user_email;
    $_SESSION['student_recovery_sdt'] = $user_sdt;

    if (empty($user_email)) {
        $_SESSION['success'] = "Tài khoản chưa đăng ký Email. Mã OTP của bạn là: <strong class='text-danger'>$otp</strong>. Vui lòng bấm vào <a href='quenmatkhau_hocvien_nhap_otp.php' class='alert-link'>Trang Nhập Mã OTP</a>.";
        header("Location: quenmatkhau_hocvien.php");
        exit();
    }

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; 
        $mail->SMTPAuth   = true;
        $mail->Username   = 'anh93868@st.vimaru.edu.vn';    
        $mail->Password   = 'hndq hxfg dzek wrix';         
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom('anh93868@st.vimaru.edu.vn', 'Hệ Thống Luyện Thi WebLuyenThi');
        $mail->addAddress($user_email); 

        $mail->isHTML(true);
        $mail->Subject = "[$otp] Mã OTP khôi phục mật khẩu Học Viên";
        $mail->Body    = "
            <div style='font-family: Arial, sans-serif; padding: 20px; border: 1px solid #eee; max-width: 600px; margin: 0 auto;'>
                <h2 style='color: #e01a39; text-align: center;'>Khôi Phục Mật Khẩu Học Viên</h2>
                <p>Chào học viên <strong>".$user['name']."</strong>,</p>
                <p>Mã OTP xác thực để đặt lại mật khẩu cho tài khoản học viên của bạn là:</p>
                <div style='text-align: center; margin: 20px 0;'>
                    <span style='background-color: #f8f9fc; border: 2px dashed #e01a39; padding: 10px 30px; font-size: 24px; font-weight: bold; color: #e01a39; letter-spacing: 5px;'>$otp</span>
                </div>
            </div>
        ";

        $mail->send();
        header("Location: quenmatkhau_hocvien_nhap_otp.php");
        exit();

    } catch (Exception $e) {
        $_SESSION['success'] = "Lỗi gửi mail SMTP. Mã OTP chạy tạm của bạn là: <strong class='text-danger'>$otp</strong>. Bấm vào <a href='quenmatkhau_hocvien_nhap_otp.php' class='alert-link'>Trang Nhập Mã OTP</a>.";
        header("Location: quenmatkhau_hocvien.php");
        exit();
    }
}
?>