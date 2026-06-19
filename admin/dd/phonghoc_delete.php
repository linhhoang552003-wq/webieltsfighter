<?php
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Tùy chọn: Nếu phòng học có liên kết với lịch xếp lớp, có thể cần truy vấn kiểm tra trước khi xóa để tránh lỗi khóa ngoại.
    // Ở cấu trúc cơ bản, mình sẽ thực hiện xóa trực tiếp.
    $sql_del = "DELETE FROM phonghoc WHERE id = $id";
    
    if (mysqli_query($conn, $sql_del)) {
        echo "<script>alert('Đã xóa phòng học thành công!'); window.location.href='phonghoc.php';</script>";
    } else {
        echo "<script>alert('Không thể xóa phòng học do đang có dữ liệu liên kết: " . mysqli_error($conn) . "'); window.location.href='phonghoc.php';</script>";
    }
} else {
    header("Location: phonghoc.php");
}
?>