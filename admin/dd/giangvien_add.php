<?php
    require_once('C:/xampp/htdocs/Webluyenthi/db/connect.php');
    
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, trim($_POST['email'])); 
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $diachi = mysqli_real_escape_string($conn, $_POST['diachi']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $loaigiangvien_id = (int)$_POST['loaigiangvien_id'];
    
    // Định dạng chuỗi ngày sinh an toàn tuyệt đối với cơ sở dữ liệu
    $raw_ngaysinh = $_POST['ngaysinh'];
    $ngaysinh = date('Y-m-d', strtotime($raw_ngaysinh));
    $ngaysinh = mysqli_real_escape_string($conn, $ngaysinh);
    
    $password = $_POST['password'];
    $pass2 = $_POST['pass2'];

    if ($password !== $pass2) {
        echo "<script>
                alert('Mật khẩu không khớp! Vui lòng kiểm tra lại.');
                window.history.back();
              </script>";
        exit();
    } 
    
    // BẪY LỖI: Kiểm tra email đã tồn tại trên hệ thống chưa
    $check_email_sql = "SELECT id FROM users WHERE email = '$email' LIMIT 1";
    $check_email_result = mysqli_query($conn, $check_email_sql);
    
    if (mysqli_num_rows($check_email_result) > 0) {
        echo "<script>
                alert('Thêm thất bại! Địa chỉ Email này đã được sử dụng cho một tài khoản khác.');
                window.history.back();
              </script>";
        exit();
    }

    // ⚡ XỬ LÝ TẢI ẢNH ĐẠI DIỆN (AVATAR) LÊN SERVER
    $avatar_name = "default-avatar.png"; // Giá trị mặc định nếu người dùng không chọn ảnh

    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
        $allowed_extensions = array("jpg", "jpeg", "png", "gif", "webp");
        $upload_dir = "C:/xampp/htdocs/Webluyenthi/uploads/";
        
        // Tự động tạo thư mục uploads nếu chưa tồn tại vật lý trên máy
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_name = $_FILES['avatar']['name'];
        $file_size = $_FILES['avatar']['size'];
        $file_tmp  = $_FILES['avatar']['tmp_name'];
        
        // Trích xuất đuôi mở rộng của tệp để kiểm tra hợp lệ
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        // Kiểm tra định dạng tệp ảnh
        if (in_array($file_ext, $allowed_extensions) === false) {
            echo "<script>
                    alert('Thêm thất bại! Chỉ chấp nhận các định dạng tệp ảnh: JPG, JPEG, PNG, GIF, WEBP.');
                    window.history.back();
                  </script>";
            exit();
        }

        // Kiểm tra dung lượng tệp tin (Giới hạn tối đa 2MB = 2.097.152 bytes)
        if ($file_size > 2 * 1024 * 1024) {
            echo "<script>
                    alert('Thêm thất bại! Kích thước ảnh vượt quá giới hạn cho phép (Tối đa 2MB).');
                    window.history.back();
                  </script>";
            exit();
        }

        // Băm tên file bằng hàm ngẫu nhiên để chống trùng lặp ghi đè tệp trên máy chủ
        $avatar_name = uniqid('avatar_', true) . '.' . $file_ext;
        $target_file = $upload_dir . $avatar_name;

        // Tiến hành di chuyển tệp từ thư mục tạm sang thư mục đích
        if (!move_uploaded_file($file_tmp, $target_file)) {
            echo "<script>
                    alert('Đã xảy ra lỗi hệ thống trong quá trình tải tệp tin lên Server.');
                    window.history.back();
                  </script>";
            exit();
        }
    }

    // Tối ưu bảo mật: Mã hóa băm mật khẩu
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $safe_password = mysqli_real_escape_string($conn, $hashed_password);
    
    // Gán cứng role = 2 cho Giảng viên để đồng bộ bộ lọc danh sách
    $role = 2; 

    // Bổ sung trường `avatar` vào câu lệnh SQL INSERT
    $sql_str = "INSERT INTO `users` (`name`, `email`, `phone`, `password`, `diachi`, `ngaysinh`, `loaigiangvien_id`, `status`, `role`, `avatar`) 
                VALUES ('$name', '$email', '$phone', '$safe_password', '$diachi', '$ngaysinh', '$loaigiangvien_id', '$status', '$role', '$avatar_name')";

    if (mysqli_query($conn, $sql_str)) {
        echo "<script>
                alert('Thêm giảng viên mới thành công!');
                window.location.href = 'giangvien.php';
              </script>";
    } else {
        // Nếu câu lệnh SQL thất bại, thực hiện dọn dẹp xóa ảnh vừa upload để tránh rác server
        if ($avatar_name !== "default-avatar.png" && file_exists($upload_dir . $avatar_name)) {
            unlink($upload_dir . $avatar_name);
        }
        die("<div class='alert alert-danger'>Lỗi thực thi SQL: " . mysqli_error($conn) . "</div>");
    }
?>