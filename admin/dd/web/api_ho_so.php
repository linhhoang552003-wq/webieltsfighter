<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');

// --- ĐỒNG BỘ KẾT NỐI DATABASE ---
if (!isset($conn) && isset($connect)) { $conn = $connect; }
if (!isset($conn) && isset($db)) { $conn = $db; }

// --- KIỂM TRA ĐĂNG NHẬP ---
$student_id = isset($_SESSION['student_id']) ? intval($_SESSION['student_id']) : 4; 

if (isset($_POST['action'])) {
    header('Content-Type: application/json; charset=utf-8');
    
    // Luồng 1: Đổi avatar học viên bằng AJAX
    if ($_POST['action'] === 'update_avatar') {
        if (!isset($_FILES['student_avatar']) || $_FILES['student_avatar']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng chọn một file ảnh hợp lệ!']);
            exit();
        }

        $file = $_FILES['student_avatar'];
        
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($mime_type, $allowed_mimes)) {
            echo json_encode(['success' => false, 'message' => 'Định dạng file không hợp lệ!']);
            exit();
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($ext, $allowed_exts)) {
            echo json_encode(['success' => false, 'message' => 'Đuôi mở rộng không được hỗ trợ!']);
            exit();
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            echo json_encode(['success' => false, 'message' => 'Kích thước ảnh quá lớn! Vui lòng chọn ảnh dưới 2MB.']);
            exit();
        }

        $target_dir = "C:/xampp/htdocs/Webluyenthi/uploads/avatar/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $new_filename = "student_" . $student_id . "_" . time() . "." . $ext;
        $target_file = $target_dir . $new_filename;

        $sql_old = "SELECT avatar FROM hocvien WHERE id = ?";
        $stmt_old = mysqli_prepare($conn, $sql_old);
        mysqli_stmt_bind_param($stmt_old, "i", $student_id);
        mysqli_stmt_execute($stmt_old);
        $res_old = mysqli_stmt_get_result($stmt_old);
        
        if ($res_old && $row_old = mysqli_fetch_assoc($res_old)) {
            $old_avatar = $row_old['avatar'];
            if (!empty($old_avatar)) {
                $old_avatar_clean = str_replace(['uploads/', 'avatar/'], '', $old_avatar);
                $old_path1 = "C:/xampp/htdocs/Webluyenthi/uploads/avatar/" . $old_avatar_clean;
                $old_path2 = "C:/xampp/htdocs/Webluyenthi/uploads/" . $old_avatar_clean;
                if (file_exists($old_path1) && is_file($old_path1)) { unlink($old_path1); }
                elseif (file_exists($old_path2) && is_file($old_path2)) { unlink($old_path2); }
            }
        }
        mysqli_stmt_close($stmt_old);

        if (move_uploaded_file($file['tmp_name'], $target_file)) {
            $db_save_path = "uploads/avatar/" . $new_filename;
            
            $sql_img_update = "UPDATE hocvien SET avatar = ? WHERE id = ?";
            $stmt_img = mysqli_prepare($conn, $sql_img_update);
            mysqli_stmt_bind_param($stmt_img, "si", $db_save_path, $student_id);
            
            if (mysqli_stmt_execute($stmt_img)) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Thay đổi ảnh đại diện thành công!',
                    'new_url' => "/Webluyenthi/uploads/avatar/" . $new_filename
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Không thể cập nhật đường dẫn ảnh vào database!']);
            }
            mysqli_stmt_close($stmt_img);
        } else {
            echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống không thể lưu file ảnh!']);
        }
        exit();
    }
    
    // Luồng 2: Cập nhật thông tin cá nhân
    if ($_POST['action'] === 'update_profile') {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $sdt = trim($_POST['sdt']);
        $diachi = trim($_POST['diachi']);
        $ngaysinh = trim($_POST['ngaysinh']);
        
        if (empty($name) || empty($sdt) || empty($email)) {
            echo json_encode(['success' => false, 'message' => 'Họ tên, Email và Số điện thoại không được bỏ trống!']);
            exit();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Định dạng Email không hợp lệ!']);
            exit();
        }
        
        $sql_update = "UPDATE hocvien SET name = ?, email = ?, sdt = ?, diachi = ?, ngaysinh = ? WHERE id = ?";
        $stmt_update = mysqli_prepare($conn, $sql_update);
        mysqli_stmt_bind_param($stmt_update, "sssssi", $name, $email, $sdt, $diachi, $ngaysinh, $student_id);
        
        if (mysqli_stmt_execute($stmt_update)) {
            echo json_encode(['success' => true, 'message' => 'Cập nhật thông tin hồ sơ thành công!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Lỗi kết nối cơ sở dữ liệu: ' . mysqli_error($conn)]);
        }
        mysqli_stmt_close($stmt_update);
        exit();
    }
    
    // Luồng 3: Đổi mật khẩu độc lập
    if ($_POST['action'] === 'change_password') {
        $old_pass = trim($_POST['old_password']);
        $new_pass = trim($_POST['new_password']);
        
        if (empty($old_pass) || empty($new_pass)) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng nhập đầy đủ mật khẩu cũ và mới!']);
            exit();
        }
        
        $sql_check = "SELECT password FROM hocvien WHERE id = ?";
        $stmt_check = mysqli_prepare($conn, $sql_check);
        mysqli_stmt_bind_param($stmt_check, "i", $student_id);
        mysqli_stmt_execute($stmt_check);
        $res_check = mysqli_stmt_get_result($stmt_check);
        $user = mysqli_fetch_assoc($res_check);
        mysqli_stmt_close($stmt_check);
        
        if ($user && ($old_pass === $user['password'] || password_verify($old_pass, $user['password']) || md5($old_pass) === $user['password'])) {
            $secure_pass = password_hash($new_pass, PASSWORD_DEFAULT);
            
            $sql_pass = "UPDATE hocvien SET password = ? WHERE id = ?";
            $stmt_pass = mysqli_prepare($conn, $sql_pass);
            mysqli_stmt_bind_param($stmt_pass, "si", $secure_pass, $student_id);
            
            if (mysqli_stmt_execute($stmt_pass)) {
                echo json_encode(['success' => true, 'message' => 'Thay đổi mật khẩu mới thành công!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Không thể cập nhật mật khẩu mới!']);
            }
            mysqli_stmt_close($stmt_pass);
        } else {
            echo json_encode(['success' => false, 'message' => 'Mật khẩu hiện tại không chính xác!']);
        }
        exit();
    }
}