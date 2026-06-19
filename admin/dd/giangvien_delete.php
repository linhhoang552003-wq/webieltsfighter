<?php
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Đảm bảo chỉ xóa tài khoản có role = 0 (Giảng viên) để tránh xóa nhầm Admin
    $sql_delete = "DELETE FROM users WHERE id = $id AND role = 0";
    
    if (mysqli_query($conn, $sql_delete)) {
        echo "<script>
                alert('Đã xóa giảng viên thành công!');
                window.location.href = 'giangvien.php';
              </script>";
    } else {
        echo "<script>
                alert('Lỗi không thể xóa giảng viên: " . mysqli_error($conn) . "');
                window.location.href = 'giangvien.php';
              </script>";
    }
} else {
    header("Location: giangvien.php");
}
?>