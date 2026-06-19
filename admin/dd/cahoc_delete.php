<?php
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Thực hiện lệnh xóa trực tiếp từ bảng cahoc dựa trên id được truyền vào
    $sql_del = "DELETE FROM cahoc WHERE id = $id";
    
    if (mysqli_query($conn, $sql_del)) {
        echo "<script>alert('Đã xóa ca học thành công!'); window.location.href='cahoc.php';</script>";
    } else {
        // Trong trường hợp ca học đã được xếp lịch (ràng buộc khóa ngoại), câu lệnh này sẽ bắt được lỗi để không làm sập ứng dụng
        echo "<script>alert('Không thể xóa ca học do đang có dữ liệu liên kết: " . mysqli_error($conn) . "'); window.location.href='cahoc.php';</script>";
    }
} else {
    // Nếu không có id truyền qua phương thức GET, tự động chuyển hướng về danh sách ca học
    header("Location: cahoc.php");
    exit();
}
?>