<?php
require_once('C:/xampp/htdocs/Webluyenthi/db/connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $diachi = mysqli_real_escape_string($conn, $_POST['diachi']); 

    $role = (int)$_POST['role']; 
    $ngaysinh = mysqli_real_escape_string($conn, date('Y-m-d', strtotime($_POST['ngaysinh'])));
    
    // ĐÃ SỬA: Phân nhánh logic xử lý chuyên môn và chức vụ dựa trên vai trò mới
    if ($role === 2) {
        $status = mysqli_real_escape_string($conn, $_POST['status']);
        $loaigiangvien_id = (int)$_POST['loaigiangvien_id'];
        $chucvu_id = "NULL";
    } elseif ($role === 3) {
        $status = mysqli_real_escape_string($conn, $_POST['status_normal']);
        $loaigiangvien_id = "NULL";
        $chucvu_id = 1; // Gán mặc định ID chức vụ cho nhân viên (có thể đổi thành giá trị phù hợp trong DB của bạn)
    } else {
        $status = mysqli_real_escape_string($conn, $_POST['status_normal']);
        $loaigiangvien_id = "NULL"; 
        $chucvu_id = "NULL";
    }

    // CHECK PASSWORD
    if ($_POST['pass1'] !== $_POST['pass2']) {
        echo "<script>alert('Mật khẩu không khớp!'); window.history.back();</script>";
        exit();
    } 
    
    // CHECK TRÙNG
    $check_sql = "SELECT id FROM `users` 
                  WHERE `phone` = '$phone' OR `email` = '$email' 
                  LIMIT 1";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>alert('Thêm thất bại! Số điện thoại hoặc Email đã tồn tại.'); window.history.back();</script>";
        exit();
    }

    // --- ⚡ XỬ LÝ UPLOAD ẢNH ĐẠI DIỆN ---
    $avatar_name = "default-avatar.png"; 

    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
        $target_dir = "C:/xampp/htdocs/Webluyenthi/uploads/";
        
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_name = $_FILES['avatar']['name'];
        $file_size = $_FILES['avatar']['size'];
        $file_tmp  = $_FILES['avatar']['tmp_name'];
        
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_exts = array("jpg", "jpeg", "png", "gif", "webp");

        if (in_array($file_ext, $allowed_exts)) {
            if ($file_size <= 2 * 1024 * 1024) {
                $new_file_name = time() . '_' . uniqid() . '.' . $file_ext;
                $target_file = $target_dir . $new_file_name;

                if (move_uploaded_file($file_tmp, $target_file)) {
                    $avatar_name = $new_file_name; 
                }
            } else {
                echo "<script>alert('Dung lượng ảnh upload không được vượt quá 2MB!'); window.history.back();</script>";
                exit();
            }
        } else {
            echo "<script>alert('Định dạng file không hợp lệ! Chỉ chấp nhận JPG, JPEG, PNG, GIF, WEBP.'); window.history.back();</script>";
            exit();
        }
    }
    // -----------------------------------

    // HASH PASS
    $hashed_pass = mysqli_real_escape_string($conn, password_hash($_POST['pass1'], PASSWORD_DEFAULT));

    $val_loaigiangvien = ($loaigiangvien_id === "NULL") ? "NULL" : "'$loaigiangvien_id'";
    $val_chucvu = ($chucvu_id === "NULL") ? "NULL" : "'$chucvu_id'";
    $avatar_db = mysqli_real_escape_string($conn, $avatar_name);

    // ✅ ĐÃ SỬA: Bổ sung thêm cột `chucvu_id` vào câu lệnh SQL INSERT để lưu trữ đúng logic của bảng dữ liệu
    $sql_str = "INSERT INTO `users` 
                (`name`, `password`, `ngaysinh`, `phone`, `email`, `role`, `loaigiangvien_id`, `chucvu_id`, `status`, `diachi`, `avatar`) 
                VALUES 
                ('$name', '$hashed_pass', '$ngaysinh', '$phone', '$email', $role, $val_loaigiangvien, $val_chucvu, '$status', '$diachi', '$avatar_db')";

    if (mysqli_query($conn, $sql_str)) {
        echo "<script>alert('Thêm thành công!'); window.location.href = 'nguoidung.php';</script>";
        exit();
    } else {
        die("Lỗi SQL: " . mysqli_error($conn));
    }
}
?>