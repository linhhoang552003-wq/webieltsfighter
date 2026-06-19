<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');

// Đồng bộ biến kết nối database nếu file connect.php đặt tên khác
if (!isset($conn) && isset($connect)) { $conn = $connect; }
if (!isset($conn) && isset($db)) { $conn = $db; }

// Lấy và kiểm tra ID lớp học cần xóa
$id_input = isset($_GET['id']) ? intval($_GET['id']) : 0;

echo '<div class="container-fluid mt-4">';
echo '<h3 class="mb-4 text-gray-800">Xử lý xóa lớp học</h3>';

if ($id_input <= 0) {
    echo "<div class='alert alert-danger shadow'><i class='fas fa-exclamation-triangle'></i> Mã ID lớp học không hợp lệ!</div>";
    echo "<a href='javascript:history.back()' class='btn btn-secondary btn-sm'><i class='fas fa-arrow-left'></i> Quay lại</a>";
} else {
    // Lấy thông tin lớp học trước khi xóa để hiển thị trong thông báo
    $sql_check = "SELECT name FROM lophoc WHERE id = $id_input";
    $res_check = mysqli_query($conn, $sql_check);
    
    if ($res_check && mysqli_num_rows($res_check) > 0) {
        $row_class = mysqli_fetch_assoc($res_check);
        $ten_lop = $row_class['name'];

        // BẮT ĐẦU QUÁ TRÌNH XÓA (Sử dụng Transaction để đảm bảo an toàn dữ liệu)
        mysqli_begin_transaction($conn);

        try {
            // Bước 1: Xóa các học viên đang liên kết với lớp này trong bảng lophoc_hocvien
            $sql_del_junction = "DELETE FROM lophoc_hocvien WHERE lophoc_id = $id_input";
            mysqli_query($conn, $sql_del_junction);

            // Bước 2: Xóa chính lớp học đó trong bảng lophoc
            $sql_del_class = "DELETE FROM lophoc WHERE id = $id_input";
            mysqli_query($conn, $sql_del_class);

            // Nếu không có lỗi, commit dữ liệu
            mysqli_commit($conn);

            echo "<div class='alert alert-success shadow py-3'>";
            echo "  <h5 class='font-weight-bold'><i class='fas fa-check-circle'></i> Xóa thành công!</h5>";
            echo "  <p class='mb-0'>Đã xóa lớp học: <strong>" . htmlspecialchars($ten_lop) . "</strong> (Mã: #$id_input) và mọi dữ liệu học viên liên quan liên kết.</p>";
            echo "</div>";
            echo "<p class='text-muted small'><i class='fas fa-spinner fa-spin mr-1'></i> Hệ thống đang tự động quay lại danh sách lớp học...</p>";

            // Tự động redirect về trang trước đó sau 2 giây
            echo "<script>
                    setTimeout(function(){
                        window.location.href = 'lophoc.php'; 
                    }, 2000);
                  </script>";

        } catch (Exception $e) {
            // Nếu có lỗi xảy ra, rollback lại dữ liệu ban đầu
            mysqli_rollback($conn);
            echo "<div class='alert alert-danger shadow'>";
            echo "  <h5 class='font-weight-bold'><i class='fas fa-times-circle'></i> Lỗi hệ thống!</h5>";
            echo "  <p class='mb-0'>Không thể xóa lớp học do có lỗi ràng buộc dữ liệu nghiêm trọng.</p>";
            echo "</div>";
            echo "<a href='lophoc.php' class='btn btn-secondary'><i class='fas fa-arrow-left'></i> Quay lại danh sách</a>";
        }

    } else {
        echo "<div class='alert alert-warning shadow'><i class='fas fa-search'></i> Lớp học này không tồn tại hoặc đã bị xóa trước đó!</div>";
        echo "<a href='lophoc.php' class='btn btn-secondary'><i class='fas fa-arrow-left'></i> Quay lại danh sách</a>";
    }
}

echo '</div>';

require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php');
?>