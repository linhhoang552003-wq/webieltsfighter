<?php
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Chống SQL Injection và xóa khoảng trắng thừa
    $ten_phong = mysqli_real_escape_string($conn, trim($_POST['ten_phong']));

    if (!empty($ten_phong)) {
        $sql_ins = "INSERT INTO phonghoc (ten_phong) VALUES ('$ten_phong')";
        
        if (mysqli_query($conn, $sql_ins)) {
            echo "<script>alert('Thêm phòng học thành công!'); window.location.href='phonghoc.php';</script>";
        } else {
            die("<div class='alert alert-danger'>Lỗi thêm phòng học: " . mysqli_error($conn) . "</div>");
        }
    } else {
        echo "<script>alert('Tên phòng không được để trống!'); window.history.back();</script>";
    }
} else {
    // Nếu truy cập trực tiếp file này thì đẩy về trang danh sách
    header("Location: phonghoc.php");
    exit();
}
?>