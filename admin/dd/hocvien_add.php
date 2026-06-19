<?php
    // 1. Kết nối cơ sở dữ liệu
    require('C:/xampp/htdocs/Webluyenthi/db/connect.php');
    
    // 2. Lấy dữ liệu từ form và chống SQL Injection
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $ngaysinh = mysqli_real_escape_string($conn, trim($_POST['ngaysinh']));
    $sdt = mysqli_real_escape_string($conn, trim($_POST['sdt']));
    // ĐÃ THÊM: Nhận và làm sạch dữ liệu email học viên
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $diachi = mysqli_real_escape_string($conn, trim($_POST['diachi']));
    $status = mysqli_real_escape_string($conn, trim($_POST['status']));
    $loaihocvien_id = (int)$_POST['loaihocvien_id']; 
    $hocphi_id = isset($_POST['hocphi_id']) ? (int)$_POST['hocphi_id'] : 1; 

    $password = trim($_POST['password']);
    $pass2 = trim($_POST['pass2']);

    // 3. Kiểm tra mật khẩu xác nhận
    if ($password !== $pass2) {
        echo "<script>
                alert('Mật khẩu không khớp! Vui lòng kiểm tra lại.');
                window.history.back();
              </script>";
        exit();
    }

    // 4. BẪY LỖI: Kiểm tra số điện thoại đã tồn tại chưa
    $check_sdt_sql = "SELECT id FROM hocvien WHERE sdt = '$sdt' LIMIT 1";
    $check_sdt_result = mysqli_query($conn, $check_sdt_sql);

    if (mysqli_num_rows($check_sdt_result) > 0) {
        echo "<script>
                alert('Thêm thất bại! Số điện thoại này đã tồn tại trên hệ thống.');
                window.history.back();
              </script>";
        exit(); 
    }

    // ĐÃ THÊM BẪY LỖI: Kiểm tra Email đã tồn tại chưa
    if (!empty($email)) {
        $check_email_sql = "SELECT id FROM hocvien WHERE email = '$email' LIMIT 1";
        $check_email_result = mysqli_query($conn, $check_email_sql);

        if (mysqli_num_rows($check_email_result) > 0) {
            echo "<script>
                    alert('Thêm thất bại! Địa chỉ Email này đã tồn tại trên hệ thống.');
                    window.history.back();
                  </script>";
            exit(); 
        }
    }

    // ⚡ 5. XỬ LÝ UPLOAD ẢNH ĐẠI DIỆN (AVATAR)
    $avatar_name = 'default-avatar.png'; // Mặc định nếu học viên không tải ảnh lên

    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
        $file_tmp = $_FILES['avatar']['tmp_name'];
        $original_name = $_FILES['avatar']['name'];
        $file_size = $_FILES['avatar']['size'];
        
        // Lấy đuôi file ảnh (jpg, png, jpeg, gif, webp)
        $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
        $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif', 'webp');

        // Kiểm tra định dạng hợp lệ
        if (in_array($ext, $allowed_extensions)) {
            // Kiểm tra dung lượng file (Giới hạn tối đa 2MB)
            if ($file_size <= 2 * 1024 * 1024) {
                
                // Định nghĩa thư mục lưu trữ ảnh đại diện học viên
                $upload_dir = 'C:/xampp/htdocs/Webluyenthi/uploads/avatar/';
                
                // Tự động tạo thư mục nếu chưa tồn tại
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                // Mã hóa đặt lại tên file ngẫu nhiên để tránh trùng lặp file cũ trên server
                $avatar_name = 'hv_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
                $destination = $upload_dir . $avatar_name;

                // Di chuyển file từ thư mục tạm thời vào thư mục đích
                if (!move_uploaded_file($file_tmp, $destination)) {
                    // Nếu lỗi khi lưu file, quay về avatar mặc định
                    $avatar_name = 'default-avatar.png';
                }
            } else {
                echo "<script>
                        alert('Thêm thất bại! Kích thước ảnh vượt quá 2MB.');
                        window.history.back();
                      </script>";
                exit();
            }
        } else {
            echo "<script>
                    alert('Thêm thất bại! Định dạng file ảnh không hợp lệ (Chỉ chấp nhận JPG, PNG, JPEG, GIF, WEBP).');
                    window.history.back();
                  </script>";
            exit();
        }
    }

    // 6. Tiến hành thêm dữ liệu khi tất cả điều kiện đã hợp lệ
    $safe_password = mysqli_real_escape_string($conn, $password);

    // ⚡ ĐÃ CẬP NHẬT: Thêm trường `email` và giá trị biến `$email` vào câu lệnh SQL INSERT
    $sql_str = "INSERT INTO hocvien (name, sdt, email, password, diachi, ngaysinh, loaihocvien_id, status, hocphi_id, avatar) 
                VALUES ('$name', '$sdt', '$email', '$safe_password', '$diachi', '$ngaysinh', $loaihocvien_id, '$status', $hocphi_id, '$avatar_name')";

    $result = mysqli_query($conn, $sql_str);
    
    if ($result) {
        echo "<script>
                alert('Thêm học viên mới thành công!');
                window.location.href = 'hocvien.php';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Lỗi thực thi SQL: " . mysqli_error($conn) . "');
                window.history.back();
              </script>";
        exit();
    }
?>