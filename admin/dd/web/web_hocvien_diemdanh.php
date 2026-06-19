<?php
// Tự động kiểm tra và nhận diện kết nối Database từ file cha truyền xuống
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('C:/xampp/htdocs/Webluyenthi/db/connect.php');
if (!isset($conn) && isset($connect)) { $conn = $connect; }

// Nếu file chạy độc lập không qua file cha, tự động gom ID từ Session hoặc URL
if (!isset($hocvien_id) || $hocvien_id == 0) {
    $hocvien_id = isset($_SESSION['student_id']) ? intval($_SESSION['student_id']) : (isset($_SESSION['hocvien_id']) ? intval($_SESSION['hocvien_id']) : 4);
}
if (!isset($lophoc_id)) {
    $lophoc_id = isset($_GET['lophoc_id']) ? intval($_GET['lophoc_id']) : 0;
}

// THỰC HIỆN TRUY VẤN LẤY NHẬT KÝ ĐIỂM DANH
$sql_history = "SELECT * FROM diem_danh 
                WHERE hocvien_id = $hocvien_id AND lophoc_id = $lophoc_id 
                ORDER BY ngay_diem_danh DESC";
$res_history = mysqli_query($conn, $sql_history);
?>

<div class="card main-card p-4 p-md-5 border-0 shadow-sm">
    <h5 class="fw-bold text-dark mb-2"><i class="fas fa-history text-primary me-2"></i>NHẬT KÝ ĐIỂM DANH CHI TIẾT</h5>
    <p class="text-muted small mb-4">
        <i class="fas fa-info-circle me-1"></i> Hệ thống đang hiển thị lịch sử của lớp học mã số: <b>#<?= $lophoc_id ?></b>
    </p>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle border-top">
            <thead class="table-light">
                <tr>
                    <th style="width: 80px;" class="text-center">STT</th>
                    <th class="text-center">Ngày học</th>
                    <th class="text-center">Trạng thái</th>
                    <th>Ghi chú học tập</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if ($res_history && mysqli_num_rows($res_history) > 0): 
                    $stt = 1;
                    while ($att = mysqli_fetch_assoc($res_history)):
                        $status_char = strtoupper(trim($att['trang_thai'])); 
                        if ($status_char === 'V') {
                            $status_str = "Có mặt";
                            $badge_class = "bg-success-subtle text-success border border-success-subtle";
                        } else if ($status_char === 'M') {
                            $status_str = "Đi muộn";
                            $badge_class = "bg-warning-subtle text-warning-emphasis border border-warning-subtle";
                        } else { 
                            $status_str = "Vắng mặt";
                            $badge_class = "bg-danger-subtle text-danger border border-danger-subtle";
                        }
                ?>
                    <tr>
                        <td class="text-center fw-bold text-muted"><?= $stt++ ?></td>
                        <td class="text-center fw-semibold"><?= !empty($att['ngay_diem_danh']) ? date('d/m/Y', strtotime($att['ngay_diem_danh'])) : 'N/A' ?></td>
                        <td class="text-center">
                            <span class="badge px-3 py-2 rounded-pill fw-bold <?= $badge_class ?>">
                                <?= htmlspecialchars($status_str) ?> (<?= htmlspecialchars($status_char) ?>)
                            </span>
                        </td>
                        <td class="text-muted small"><?= !empty($att['ghi_chu']) ? htmlspecialchars($att['ghi_chu']) : '<em class="text-black-50">Không có ghi chú</em>' ?></td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="fas fa-calendar-times fa-3x mb-3 d-block text-black-50"></i>
                            Chưa có dữ liệu điểm danh nào của bạn tại lớp học này trong hệ thống.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>