<?php
    require('C:/xampp/htdocs/Webluyenthi/db/connect.php');
    
    // Đồng bộ biến kết nối database nếu cần
    if (!isset($conn) && isset($connect)) { $conn = $connect; }
    
    $name = isset($_POST['name']) ? mysqli_real_escape_string($conn, trim($_POST['name'])) : '';
    $lich_hoc = isset($_POST['lich_hoc']) ? mysqli_real_escape_string($conn, trim($_POST['lich_hoc'])) : ''; // Bổ sung nhận dữ liệu lịch học
    $khaigiang = isset($_POST['khaigiang']) ? mysqli_real_escape_string($conn, $_POST['khaigiang']) : '';
    $hankhaigiang = isset($_POST['hankhaigiang']) ? mysqli_real_escape_string($conn, $_POST['hankhaigiang']) : '';

    // Kiểm tra điền đầy đủ thông tin (Thêm điều kiện empty cho lịch học)
    if (empty($name) || empty($lich_hoc) || empty($khaigiang) || empty($hankhaigiang)) {
        echo "<script>alert('Vui lòng điền đầy đủ thông tin khóa học và lịch học!'); window.history.back();</script>";
        exit();
    }

    // Kiểm tra ngày khai giảng (Không được chọn trước ngày hôm nay)
    $hom_nay = date('Y-m-d');
    if (strtotime($khaigiang) < strtotime($hom_nay)) {
        echo "<script>alert('Thêm thất bại! Ngày khai giảng không được chọn trước ngày hôm nay.'); window.history.back();</script>";
        exit();
    }

    // Kiểm tra logic ngày tháng: Hạn khai giảng không được nhỏ hơn Ngày khai giảng
    if (strtotime($hankhaigiang) < strtotime($khaigiang)) {
        echo "<script>alert('Thêm thất bại! Hạn khai giảng không được trước Ngày khai giảng.'); window.history.back();</script>";
        exit();
    }

    // Kiểm tra trùng tên khóa học
    $check_name_sql = "SELECT id FROM `khoahoc` WHERE `name` = '$name' LIMIT 1";
    $check_name_result = mysqli_query($conn, $check_name_sql);
    if (mysqli_num_rows($check_name_result) > 0) {
        echo "<script>alert('Thêm thất bại! Tên khóa học này đã tồn tại.'); window.history.back();</script>";
        exit();
    }

    // Câu lệnh SQL INSERT đã bổ sung cột `lich_hoc` khớp chính xác với cấu trúc bảng
    $sql_str = "INSERT INTO `khoahoc` (`name`, `lich_hoc`, `khaigiang`, `hankhaigiang`) 
                VALUES ('$name', '$lich_hoc', '$khaigiang', '$hankhaigiang')";

    if (mysqli_query($conn, $sql_str)) {
        echo "<script>alert('Thêm khóa học mới thành công!'); window.location.href = 'khoahoc.php';</script>";
        exit();
    } else {
        die("<div class='alert alert-danger'>Lỗi thực thi SQL: " . mysqli_error($conn) . "</div>");
    }
?>