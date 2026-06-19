<?php
session_start();
// 1. Kết nối database
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');

// Đồng bộ biến kết nối nếu file connect.php đặt tên khác
if (!isset($conn) && isset($connect)) { $conn = $connect; }
if (!isset($conn) && isset($db)) { $conn = $db; }

// Lấy ID đề thi từ URL
$dethi_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($dethi_id > 0) {
    // BƯỚC 1: Tìm và xóa file âm thanh .mp3 thực tế trên ổ cứng (nếu có)
    $sql_audio = "SELECT file_audio FROM bai_doc_audio WHERE dethi_id = $dethi_id AND file_audio != '' AND file_audio IS NOT NULL";
    $res_audio = mysqli_query($conn, $sql_audio);
    
    if ($res_audio && mysqli_num_rows($res_audio) > 0) {
        while ($row = mysqli_fetch_assoc($res_audio)) {
            $full_path = "C:/xampp/htdocs/Webluyenthi/" . $row['file_audio'];
            // Nếu file tồn tại thì xóa khỏi thư mục uploads
            if (file_exists($full_path) && is_file($full_path)) {
                unlink($full_path);
            }
        }
    }

    // BƯỚC 2: Xóa lịch sử giao đề thi này cho các lớp học
    // Tránh lỗi khóa ngoại (Foreign Key) khi đề thi đang được gán cho một lớp nào đó
    mysqli_query($conn, "DELETE FROM lop_dethi WHERE dethi_id = $dethi_id");

    // BƯỚC 3: Xóa toàn bộ câu hỏi liên kết thông qua bảng bài đọc (Reading / Listening)
    $sql_del_q1 = "DELETE FROM cau_hoi WHERE bai_doc_id IN (SELECT id FROM bai_doc_audio WHERE dethi_id = $dethi_id)";
    mysqli_query($conn, $sql_del_q1);

    // BƯỚC 4: SỬA LỖI - Kiểm tra xem bảng cau_hoi có cột dethi_id không, nếu có thì mới xóa 
    // Tránh việc lỗi sập trang khi chạy sang đề tự luận (Writing/Speaking)
    $check_column = mysqli_query($conn, "SHOW COLUMNS FROM `cau_hoi` LIKE 'dethi_id'");
    if (mysqli_num_rows($check_column) > 0) {
        mysqli_query($conn, "DELETE FROM cau_hoi WHERE dethi_id = $dethi_id");
    }

    // BƯỚC 5: Xóa toàn bộ bài đọc/audio trong bảng trung gian bai_doc_audio
    mysqli_query($conn, "DELETE FROM bai_doc_audio WHERE dethi_id = $dethi_id");

    // BƯỚC 6: Cuối cùng, xóa đề thi khỏi bảng dethi
    $sql_del_dethi = "DELETE FROM dethi WHERE id = $dethi_id";
    
    if (mysqli_query($conn, $sql_del_dethi)) {
        echo "<script>
                alert('Đã xóa thành công đề thi và toàn bộ dữ liệu liên quan (câu hỏi, audio, lịch sử giao bài)!');
                window.location.href = 'dethi_quanly.php';
              </script>";
    } else {
        echo "<script>
                alert('Lỗi hệ thống không thể xóa đề thi: " . mysqli_error($conn) . "');
                window.location.href = 'dethi_quanly.php';
              </script>";
    }
} else {
    echo "<script>
            alert('Mã đề thi không hợp lệ!');
            window.location.href = 'dethi_quanly.php';
          </script>";
}
exit();
?>