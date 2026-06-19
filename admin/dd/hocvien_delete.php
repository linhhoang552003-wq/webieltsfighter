<?php
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Câu lệnh thực hiện xóa học viên
    $sql_delete = "DELETE FROM hocvien WHERE id = $id";
    
    if (mysqli_query($conn, $sql_delete)) {
        // Trường hợp 1: Xóa thành công (Học viên mới, chưa có ràng buộc dữ liệu)
        echo "<script>
                alert('Đã xóa học viên thành công!');
                window.location.href = 'hocvien.php';
              </script>";
        exit();
    } else {
        // Trường hợp 2: Thất bại do dính ràng buộc khóa ngoại (Mã lỗi MySQL là 1451)
        if (mysqli_errno($conn) == 1451) {
            echo "<script>
                    alert('Không thể xóa! Học viên này đã có điểm thi hoặc lịch sử làm bài trên hệ thống.\\n\\nLời khuyên: Bạn nên vào phần Chỉnh sửa và chuyển trạng thái sang \"Tạm khóa\" để ẩn học viên này đi.');
                    window.location.href = 'hocvien.php';
                  </script>";
        } else {
            // Các lỗi phát sinh khác từ cơ sở dữ liệu
            $error_text = addslashes(mysqli_error($conn));
            echo "<script>
                    alert('Lỗi hệ thống không thể xóa học viên: $error_text');
                    window.location.href = 'hocvien.php';
                  </script>";
        }
        exit();
    }
} else {
    // Nếu truy cập lén vào file mà không truyền id thì đá về trang danh sách
    header("Location: hocvien.php");
    exit();
}
?>