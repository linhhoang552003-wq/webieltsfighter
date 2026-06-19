<?php
// 1. Khởi động cấu hình hệ thống và session chống rò rỉ dữ liệu
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once('C:/xampp/htdocs/Webluyenthi/db/connect.php');

// Tự động tìm trang trước đó để quay về nếu thất bại (mặc định quay về profile.php nếu không bắt được)
$referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'profile.php';

// Chốt chặn 2 lớp: Chỉ cho phép xử lý khi người dùng gửi dữ liệu qua phương thức POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = "Yêu cầu không hợp lệ! Vui lòng không can thiệp hệ thống.";
    header("Location: " . $referer);
    exit();
}

// 2. Tiếp nhận và làm sạch dữ liệu đầu vào cơ bản
$user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
$old_password = isset($_POST['old_password']) ? trim($_POST['old_password']) : '';
$new_password = isset($_POST['new_password']) ? trim($_POST['new_password']) : '';
$confirm_password = isset($_POST['confirm_password']) ? trim($_POST['confirm_password']) : '';

// 3. Kiểm tra tính hợp lệ dữ liệu thô (Backend Validation)
if (empty($user_id) || empty($old_password) || empty($new_password) || empty($confirm_password)) {
    $_SESSION['error'] = "Vui lòng nhập đầy đủ tất cả các trường dữ liệu bắt buộc!";
    header("Location: " . $referer);
    exit();
}

if ($new_password !== $confirm_password) {
    $_SESSION['error'] = "Mật khẩu xác nhận không khớp với mật khẩu mới!";
    header("Location: " . $referer);
    exit();
}

if (strlen($new_password) < 6) {
    $_SESSION['error'] = "Mật khẩu mới yêu cầu độ dài tối thiểu từ 6 ký tự trở lên!";
    header("Location: " . $referer);
    exit();
}

if (!preg_match('/[a-zA-Z]/', $new_password) || !preg_match('/[0-9]/', $new_password)) {
    $_SESSION['error'] = "Mật khẩu mới quá yếu! Vui lòng kết hợp ít nhất cả chữ cái và chữ số.";
    header("Location: " . $referer);
    exit();
}

if ($old_password === $new_password) {
    $_SESSION['error'] = "Mật khẩu mới không được trùng lặp với mật khẩu hiện tại!";
    header("Location: " . $referer);
    exit();
}

// 4. Thực thi kiểm tra thông tin trong cơ sở dữ liệu bằng Prepared Statement
$sql = "SELECT password FROM users WHERE id = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error'] = "Tài khoản cần đổi mật khẩu không tồn tại trên hệ thống!";
    header("Location: " . $referer);
    exit();
}

$user = $result->fetch_assoc();
$is_valid_old_password = false;

// --- ĐOẠN KIỂM TRA MẬT KHẨU HIỆN TẠI (TƯƠNG THÍCH ĐĂNG NHẬP THÔNG MINH) ---
if (strpos($user['password'], '$2y$') === 0) {
    // Trường hợp mật khẩu cũ trong DB là dạng đã mã hóa
    if (password_verify($old_password, $user['password'])) {
        $is_valid_old_password = true;
    }
} else {
    // Trường hợp tài khoản cũ chưa nâng cấp mật khẩu (Dạng chuỗi thô)
    if ($old_password === $user['password']) {
        $is_valid_old_password = true;
    }
}

// Nếu nhập sai mật khẩu hiện tại
if (!$is_valid_old_password) {
    $_SESSION['error'] = "Mật khẩu hiện tại không chính xác! Vui lòng thử lại.";
    header("Location: " . $referer);
    exit();
}

// 5. Tiến hành mã hóa mật khẩu mới và cập nhật vào hệ thống database
$hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

$update_sql = "UPDATE users SET password = ? WHERE id = ?";
$update_stmt = $conn->prepare($update_sql);
$update_stmt->bind_param('si', $hashed_password, $user_id);

if ($update_stmt->execute()) {
    // Gán thông báo thành công vào session để giao diện chính hứng dữ liệu hiển thị
    $_SESSION['success'] = "Chúc mừng! Bạn đã thay đổi mật khẩu tài khoản thành công.";
    unset($_SESSION['error']); // Xóa bỏ lỗi cũ phòng hờ rác dữ liệu
} else {
    $_SESSION['error'] = "Lỗi hệ thống: Không thể cập nhật mật khẩu mới vào cơ sở dữ liệu.";
}

// Điều hướng ngược lại trang hồ sơ cá nhân
header("Location: " . $referer);
exit();
?>