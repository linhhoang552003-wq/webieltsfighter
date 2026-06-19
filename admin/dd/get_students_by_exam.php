<?php
session_start();
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');

if (!isset($conn) && isset($connect)) { $conn = $connect; }
if (!isset($conn) && isset($db)) { $conn = $db; }

// Bắt cả 2 trường hợp tên biến truyền từ Ajax sang
$dethi_id = 0;
if (isset($_GET['dethi_id'])) {
    $dethi_id = intval($_GET['dethi_id']);
} elseif (isset($_GET['id'])) {
    $dethi_id = intval($_GET['id']);
}

$ky_nang = isset($_GET['ky_nang']) ? trim($_GET['ky_nang']) : '';

if ($dethi_id == 0) {
    echo '<div class="text-center text-danger py-3">Không nhận được Mã đề thi hợp lệ từ hệ thống!</div>';
    exit;
}

// CHUẨN HÓA: Đổi sang bảng hocvien theo đúng database thực tế của bà
$sql = "SELECT kq.id AS ket_qua_id, kq.diem, h.name AS ten_hoc_vien 
        FROM ket_qua kq
        LEFT JOIN hocvien h ON kq.student_id = h.id
        WHERE kq.dethi_id = $dethi_id
        ORDER BY kq.id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die('<div class="alert alert-danger m-2">Lỗi truy vấn SQL: ' . mysqli_error($conn) . '</div>');
}

if (mysqli_num_rows($result) > 0) {
    echo '<table class="table table-striped table-hover mb-0" style="font-size: 14px;">';
    echo '<thead class="bg-light">
            <tr>
                <th class="text-center" width="8%">STT</th>
                <th>Họ Tên Học Viên</th>
                <th class="text-center">Kết Quả</th>
                <th class="text-center" width="22%">Hành Động</th>
            </tr>
          </thead>';
    echo '<tbody>';
    $stt = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        $score = $row['diem'];
        // Hiển thị tên học viên từ bảng hocvien
        $ten_sinh_vien = !empty($row['ten_hoc_vien']) ? htmlspecialchars($row['ten_hoc_vien']) : 'Học viên (ID: ' . $row['ket_qua_id'] . ')';
        
        echo '<tr>';
        echo '<td class="text-center font-weight-bold">' . $stt++ . '</td>';
        echo '<td>
                <div class="font-weight-bold text-dark"><i class="fas fa-user-circle mr-2 text-secondary"></i>' . $ten_sinh_vien . '</div>
              </td>';
        
        echo '<td class="text-center">';
        if (stripos($ky_nang, 'Writing') !== false || stripos($ky_nang, 'Speaking') !== false) {
            if ($score > 0) {
                echo '<span class="badge badge-success p-2">Đã chấm: ' . $score . 'đ</span>';
            } else {
                echo '<span class="badge badge-warning p-2"><i class="fas fa-clock"></i> Chờ chấm</span>';
            }
        } else {
            echo '<span class="badge badge-info p-2">' . $score . 'đ</span>';
        }
        echo '</td>';
        
        echo '<td class="text-center">';
        echo '<a href="chamdiem_chitiet.php?id=' . $row['ket_qua_id'] . '" class="btn btn-purple btn-sm font-weight-bold text-white px-3 shadow-sm" style="background-color: #6f42c1;"><i class="fas fa-marker"></i> Chấm bài</a>';
        echo '</td>';
        echo '</tr>';
    }
    echo '</tbody>';
    echo '</table>';
} else {
    echo '<div class="text-center text-muted py-5"><i class="fas fa-folder-open fa-2x d-block mb-2 text-black-50"></i>Chưa có học sinh nào nộp bài làm cho đề thi này.</div>';
}
?>