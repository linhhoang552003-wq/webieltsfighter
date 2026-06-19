<?php
// Bật hiển thị lỗi tối đa để nếu có lỗi cú pháp hệ thống sẽ báo ngay chứ không ra trang trắng
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Nhận dữ liệu đầu vào linh hoạt từ form HTML
    $login_key = isset($_POST['login_input']) ? $_POST['login_input'] : (isset($_POST['username']) ? $_POST['username'] : (isset($_POST['id']) ? $_POST['id'] : ''));
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (empty($login_key) || empty($password)) {
        $_SESSION['error'] = "Vui lòng nhập đầy đủ tài khoản và mật khẩu!";
        header("Location: login.php");
        echo "<script>window.location.href='login.php';</script>";
        exit();
    }

    // Câu lệnh SQL hỗ trợ tìm theo ID HOẶC Số điện thoại (phone) HOẶC Email
    $sql = "SELECT * FROM users WHERE id = ? OR phone = ? OR email = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    
    // Gán biến $login_key cho cả 3 dấu chấm hỏi (?)
    $stmt->bind_param('sss', $login_key, $login_key, $login_key);
    
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // --- BẮT ĐẦU ĐOẠN KIỂM TRA MẬT KHẨU THÔNG MINH ---
        $is_valid_password = false;

        // Trường hợp 1: Nếu mật khẩu trong DB bắt đầu bằng $2y$ (Mật khẩu mới đã mã hóa bằng password_hash)
        if (strpos($user['password'], '$2y$') === 0) {
            if (password_verify($password, $user['password'])) {
                $is_valid_password = true;
            }
        } 
        // Trường hợp 2: Nếu mật khẩu trong DB là dạng chuỗi chữ thường thô (Tài khoản cũ chưa đổi)
        else {
            if ($password == $user['password']) {
                $is_valid_password = true;
            }
        }
        // --- KẾT THÚC ĐOẠN KIỂM TRA MẬT KHẨU THÔNG MINH ---

        // Nếu xác thực đúng mật khẩu bằng 1 trong 2 cách trên
        if ($is_valid_password) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role']; // Admin là 1, Giáo viên là 0
            
            // Xóa bỏ lỗi cũ nếu có
            unset($_SESSION['error']);
            
            header("Location: index.php");
            echo "<script>window.location.href='index.php';</script>";
            exit();
        } else {
            $_SESSION['error'] = "Sai mật khẩu! Vui lòng kiểm tra lại.";
        }
    } else {
        $_SESSION['error'] = "Tài khoản, số điện thoại hoặc email không tồn tại!";
    }
    
    // Khắc phục trang trắng: Ép quay lại trang login.php bằng cả PHP và Javascript dự phòng
    header("Location: login.php");
    echo "<script>window.location.href='login.php';</script>";
    exit();
}
?>