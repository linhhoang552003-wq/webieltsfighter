<?php 
// Gọi file xử lý logic
require('xulylich.php'); 

// ==========================================
// XỬ LÝ AJAX LẤY THÔNG TIN BUỔI HỌC CHO HỌC VIÊN
// ==========================================
if (isset($_GET['action']) && $_GET['action'] == 'get_lesson_info') {
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    
    $lich_id = isset($_GET['lich_id']) ? intval($_GET['lich_id']) : 0;
    $student_id = isset($_SESSION['student_id']) ? intval($_SESSION['student_id']) : (isset($student_id) ? $student_id : 0);
    
    // Lấy thông tin lịch, lớp và đánh giá buổi học
    $sql_info = "SELECT lc.id as lich_id, lc.lophoc_id, lc.ngayhoc, lh.name as ten_lop, u.name as ten_giangvien,
                        dg.chu_de, dg.bai_tap, dg.ghi_chu
                 FROM lichhoc lc
                 JOIN lophoc lh ON lc.lophoc_id = lh.id
                 LEFT JOIN users u ON lh.giangvien_id = u.id
                 LEFT JOIN danh_gia_buoi_hoc dg ON lc.id = dg.lichhoc_id
                 WHERE lc.id = $lich_id";
    $res_info = mysqli_query($conn, $sql_info);
    
    if ($info = mysqli_fetch_assoc($res_info)) {
        $lophoc_id = $info['lophoc_id'];
        $ngayhoc = $info['ngayhoc']; 

        // KIỂM TRA ĐIỂM DANH CÁ NHÂN CỦA HỌC VIÊN NÀY
        $sql_dd = "SELECT trang_thai FROM diem_danh WHERE lophoc_id = $lophoc_id AND ngay_diem_danh = '$ngayhoc' AND hocvien_id = $student_id";
        $res_dd = mysqli_query($conn, $sql_dd);
        
        $trang_thai_diem_danh = '<span class="badge bg-secondary">Chưa điểm danh</span>';
        if ($res_dd && mysqli_num_rows($res_dd) > 0) {
            $row_dd = mysqli_fetch_assoc($res_dd);
            // Áp dụng logic: 'V' (tích V) là Đi học, khác là Vắng
            if (trim($row_dd['trang_thai']) === 'V') {
                $trang_thai_diem_danh = '<span class="badge bg-success"><i class="fas fa-check me-1"></i>Có mặt</span>';
            } else {
                $trang_thai_diem_danh = '<span class="badge bg-danger"><i class="fas fa-times me-1"></i>Vắng mặt</span>';
            }
        }

        echo json_encode([
            'status' => 'success',
            'ten_lop' => $info['ten_lop'],
            'ten_giangvien' => $info['ten_giangvien'] ? $info['ten_giangvien'] : 'Đang cập nhật',
            'diem_danh' => $trang_thai_diem_danh,
            'chu_de' => $info['chu_de'] ? $info['chu_de'] : 'Chưa có thông tin chủ đề',
            'bai_tap' => $info['bai_tap'] ? $info['bai_tap'] : 'Không có bài tập',
            'ghi_chu' => $info['ghi_chu'] ? $info['ghi_chu'] : 'Không có ghi chú'
        ], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Không tìm thấy dữ liệu!'], JSON_UNESCAPED_UNICODE);
    }
    exit; 
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách đề thi IELTS - IELTS Fighter</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../css/webstyle.css">
    <link rel="stylesheet" href="../css/calendar.css">
    <style>
        .lesson-badge { cursor: pointer; transition: transform 0.2s; display: block; margin-bottom: 4px; }
        .lesson-badge:hover { transform: scale(1.03); opacity: 0.9; }
    </style>
</head>
<body>

    <?php include('header_hocvien.php'); ?>

    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="fw-bold text-dark text-uppercase section-title">LUYỆN THI IELTS ONLINE</h1>
            <p class="lead text-muted mt-3">Chào mừng <strong><?= isset($_SESSION['student_name']) ? htmlspecialchars($_SESSION['student_name']) : "Bạn" ?></strong></p>
        </div>

        <div class="filter-box">
            <div class="d-flex flex-wrap justify-content-center align-items-center gap-3">
                <span class="fw-bold text-secondary"><i class="fas fa-graduation-cap me-2 text-brand"></i>Chặng đang học:</span>
                <div class="btn-group shadow-sm">
                    <a href="?month=<?= $month ?>&year=<?= $year ?>" class="btn btn-outline-danger <?= $khoahoc_id == 0 ? 'active' : '' ?>">Tất cả chặng</a>
                    <?php 
                    $sql_chang = "SELECT DISTINCT kh.* FROM khoahoc kh
                                  JOIN lophoc l ON kh.id = l.khoahoc_id
                                  JOIN lophoc_hocvien lhv ON l.id = lhv.lophoc_id
                                  WHERE lhv.hocvien_id = $student_id";
                                  
                    $result_chang = mysqli_query($conn, $sql_chang);
                    if ($result_chang && mysqli_num_rows($result_chang) > 0) {
                        while($kh = mysqli_fetch_assoc($result_chang)) {
                            $active = ($khoahoc_id == $kh['id']) ? 'active' : '';
                            echo "<a href='?month={$month}&year={$year}&khoahoc={$kh['id']}' class='btn btn-outline-danger $active'>" . htmlspecialchars($kh['name']) . "</a>";
                        }
                    }
                    ?>
                </div>
            </div>
        </div>

        <div class="calendar-container mb-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-dark mb-0">
                    <i class="far fa-calendar-check text-brand me-2"></i>
                    Lịch Học & Kiểm Tra Tháng <?= $month; ?> / <?= $year; ?>
                </h4>
                <div class="btn-group shadow-sm">
                    <a href="?month=<?= ($month - 1); ?>&year=<?= $year . (isset($khoahoc_param) ? $khoahoc_param : ''); ?>" class="btn btn-outline-dark btn-sm"><i class="fas fa-chevron-left"></i> Tháng trước</a>
                    <a href="?month=<?= date('m'); ?>&year=<?= date('Y') . (isset($khoahoc_param) ? $khoahoc_param : ''); ?>" class="btn btn-outline-secondary btn-sm">Hiện tại</a>
                    <a href="?month=<?= ($month + 1); ?>&year=<?= $year . (isset($khoahoc_param) ? $khoahoc_param : ''); ?>" class="btn btn-outline-dark btn-sm">Tháng sau <i class="fas fa-chevron-right"></i></a>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-3 mb-3 justify-content-end px-2 small font-weight-bold">
                <div><span class="badge bg-danger"><i class="fas fa-clock me-1"></i> Lịch học cố định</span></div>
                <div><span class="badge bg-secondary opacity-75"><i class="fas fa-lock me-1"></i> Đề thi (Chưa mở)</span></div>
                <div><span class="badge bg-primary"><i class="fas fa-file-alt me-1"></i> Đề thi (Sẵn sàng làm)</span></div>
                <div><span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Đề thi (Đã hoàn thành)</span></div>
            </div>

            <div class="calendar-grid">
                <div class="calendar-header-day text-center fw-bold py-2 bg-light border">T2</div>
                <div class="calendar-header-day text-center fw-bold py-2 bg-light border">T3</div>
                <div class="calendar-header-day text-center fw-bold py-2 bg-light border">T4</div>
                <div class="calendar-header-day text-center fw-bold py-2 bg-light border">T5</div>
                <div class="calendar-header-day text-center fw-bold py-2 bg-light border">T6</div>
                <div class="calendar-header-day text-center fw-bold py-2 bg-light border">T7</div>
                <div class="calendar-header-day text-center fw-bold py-2 bg-light border text-brand">CN</div>

                <?php
                // Điền các ô trống đầu tháng
                for ($i = 1; $i < $day_of_week; $i++) {
                    echo '<div class="calendar-day empty bg-light opacity-50"></div>';
                }

                // Điền các ngày trong tháng và sự kiện tương ứng
                for ($day = 1; $day <= $total_days_in_month; $day++) {
                    $is_today = ($day == intval(date('d')) && $month == intval(date('m')) && $year == intval(date('Y'))) ? 'today border-danger' : '';
                    $current_date_str = sprintf('%04d-%02d-%02d', $year, $month, $day);
                    
                    echo '<div class="calendar-day ' . $is_today . '">';
                    echo '<div class="day-number fw-bold text-secondary mb-1">' . $day . '</div>';
                    
                    if (isset($daily_events[$current_date_str])) {
                        foreach ($daily_events[$current_date_str] as $event) {
                            if ($event['type'] == 'lesson') {
                                // Lấy lich_id nếu mảng xulylich.php có lưu (dùng id hoặc lich_id)
                                $lich_id = isset($event['lich_id']) ? $event['lich_id'] : (isset($event['id']) ? $event['id'] : 0);
                                
                                echo '<div class="lesson-badge bg-danger text-white rounded p-1" onclick="openLessonInfo(' . $lich_id . ')" title="Click để xem chi tiết buổi học">';
                                echo '<i class="fas fa-clock me-1"></i>' . htmlspecialchars($event['ten_lop']);
                                if(!empty($event['phonghoc_id'])) {
                                    echo ' (P.' . htmlspecialchars($event['phonghoc_id']) . ')';
                                }
                                echo '</div>';
                            } 
                            elseif ($event['type'] == 'exam') {
                                $gio_thi = date('H:i', strtotime($event['ngay_giao']));
                                
                                if (isset($event['diem']) && $event['diem'] !== null) {
                                    $title_hover = "[Đã làm] " . $event['loai_de_thi'] . ": " . $event['tieu_de'] . " - Kết quả: " . $event['diem'] . " Điểm.";
                                    echo '<a href="xem_ketqua.php?id=' . $event['ketqua_id'] . '" class="lesson-badge bg-success text-white rounded p-1 text-decoration-none" title="' . htmlspecialchars($title_hover) . '">';
                                    echo '<i class="fas fa-check-circle me-1"></i>[' . $event['diem'] . 'đ] ' . htmlspecialchars($event['tieu_de']);
                                    echo '</a>';
                                } else {
                                    // --- LOGIC CHẶN CHƯA ĐẾN NGÀY/GIỜ THI ---
                                    $timestamp_ngay_giao = strtotime($event['ngay_giao']);
                                    $timestamp_hien_tai  = time(); 
                                    
                                    if ($timestamp_hien_tai < $timestamp_ngay_giao) {
                                        // Khóa đề thi, chuyển màu xám và ngăn chặn click bằng JS alert
                                        $time_open_format = date('H:i \n\g\à\y d/m/Y', $timestamp_ngay_giao);
                                        $title_hover = "[Chưa mở] Đề thi sẽ mở vào lúc: " . $time_open_format;
                                        
                                        echo '<a href="javascript:void(0);" class="lesson-badge bg-secondary text-white rounded p-1 text-decoration-none opacity-50" title="' . htmlspecialchars($title_hover) . '" onclick="alert(\'Bài thi này chưa đến giờ làm! Thời gian mở đề: ' . $time_open_format . '\'); return false;">';
                                        echo '<i class="fas fa-lock me-1"></i>[' . $gio_thi . '] ' . htmlspecialchars($event['tieu_de']);
                                        echo '</a>';
                                    } else {
                                        // Đã đến giờ làm đề -> Cho phép click mở đề bình thường
                                        $title_hover = "[Chưa làm] " . $event['loai_de_thi'] . ": " . $event['tieu_de'] . " - Click làm ngay!";
                                        echo '<a href="lambai.php?id=' . $event['dethi_id'] . '" class="lesson-badge bg-primary text-white rounded p-1 text-decoration-none" title="' . htmlspecialchars($title_hover) . '" onclick="return confirm(\'Bạn có chắc chắn muốn bắt đầu làm bài thi này không?\');">';
                                        echo '<i class="fas fa-file-alt me-1"></i>[' . $gio_thi . '] ' . htmlspecialchars($event['tieu_de']);
                                        echo '</a>';
                                    }
                                }
                            }
                        }
                    }
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalLessonInfo" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="fas fa-info-circle me-2"></i>Nội Dung Buổi Học</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3 border-bottom pb-2">
                        <small class="text-muted d-block">Lớp - Giảng viên</small>
                        <strong class="fs-5 text-dark" id="modal_ten_lop">Đang tải...</strong>
                    </div>
                    <div class="mb-3 border-bottom pb-2">
                        <small class="text-muted d-block mb-1">Điểm danh cá nhân</small>
                        <div id="modal_diem_danh">Đang tải...</div>
                    </div>
                    <div class="mb-3">
                        <small class="text-primary fw-bold d-block"><i class="fas fa-book me-1"></i>Chủ đề bài học</small>
                        <div class="bg-light p-2 rounded border" id="modal_chu_de">Đang tải...</div>
                    </div>
                    <div class="mb-3">
                        <small class="text-success fw-bold d-block"><i class="fas fa-tasks me-1"></i>Bài tập về nhà</small>
                        <div class="bg-light p-2 rounded border" id="modal_bai_tap" style="white-space: pre-wrap;">Đang tải...</div>
                    </div>
                    <div class="mb-2">
                        <small class="text-warning fw-bold d-block"><i class="fas fa-comment-dots me-1"></i>Ghi chú thêm</small>
                        <div class="bg-light p-2 rounded border" id="modal_ghi_chu" style="white-space: pre-wrap;">Đang tải...</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Instance Modal Bootstrap 5
        let lessonModal;
        document.addEventListener("DOMContentLoaded", function() {
            lessonModal = new bootstrap.Modal(document.getElementById('modalLessonInfo'));
        });

        function openLessonInfo(lichId) {
            if (!lichId || lichId == 0) {
                alert("Dữ liệu lịch học không hợp lệ (Thiếu ID).");
                return;
            }

            // Reset dữ liệu cũ
            document.getElementById('modal_ten_lop').innerHTML = 'Đang tải...';
            document.getElementById('modal_diem_danh').innerHTML = 'Đang tải...';
            document.getElementById('modal_chu_de').innerHTML = 'Đang tải...';
            document.getElementById('modal_bai_tap').innerHTML = 'Đang tải...';
            document.getElementById('modal_ghi_chu').innerHTML = 'Đang tải...';
            
            // Hiển thị Modal ngay lập tức
            lessonModal.show();

            // Gọi API fetch dữ liệu (Thay cho Ajax jQuery)
            fetch('?action=get_lesson_info&lich_id=' + lichId)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        document.getElementById('modal_ten_lop').innerHTML = data.ten_lop + ' - ' + data.ten_giangvien;
                        document.getElementById('modal_diem_danh').innerHTML = data.diem_danh;
                        document.getElementById('modal_chu_de').innerHTML = data.chu_de;
                        document.getElementById('modal_bai_tap').innerHTML = data.bai_tap;
                        document.getElementById('modal_ghi_chu').innerHTML = data.ghi_chu;
                    } else {
                        alert('LỖI: ' + (data.message || 'Không xác định'));
                        lessonModal.hide();
                    }
                })
                .catch(error => {
                    console.error("Lỗi:", error);
                    alert("Không thể kết nối đến máy chủ để lấy dữ liệu.");
                    lessonModal.hide();
                });
        }
    </script>
</body>
</html>