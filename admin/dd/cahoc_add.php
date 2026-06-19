<?php
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Chống SQL Injection và xóa khoảng trắng thừa cho tên ca học và trạng thái
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $status = mysqli_real_escape_string($conn, trim($_POST['status']));

    if (!empty($name)) {
        // Thực hiện chèn cả dữ liệu name và status vào bảng cahoc
        $sql_ins = "INSERT INTO cahoc (name, status) VALUES ('$name', '$status')";
        
        if (mysqli_query($conn, $sql_ins)) {
            echo "<script>alert('Thêm ca học thành công!'); window.location.href='cahoc.php';</script>";
        } else {
            die("<div class='alert alert-danger'>Lỗi thêm ca học: " . mysqli_error($conn) . "</div>");
        }
    } else {
        echo "<script>alert('Tên ca học không được để trống!'); window.history.back();</script>";
    }
} else {
    // Nếu truy cập trực tiếp file này thì đẩy về trang danh sách ca học
    header("Location: cahoc.php");
    exit();
}
?>