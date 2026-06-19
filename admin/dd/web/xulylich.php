<?php
// process_calendar.php - File xử lý logic dữ liệu lịch học viên
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');

// --- 1. XỬ LÝ LOGIC ĐIỀU HƯỚNG LỊCH THÁNG ---
$month = isset($_GET['month']) ? intval($_GET['month']) : intval(date('m'));
$year = isset($_GET['year']) ? intval($_GET['year']) : intval(date('Y'));

if ($month < 1) { $month = 12; $year--; }
if ($month > 12) { $month = 1; $year++; }

$first_day_of_month = mktime(0, 0, 0, $month, 1, $year);
$day_of_week = date('w', $first_day_of_month);
$day_of_week = ($day_of_week == 0) ? 7 : $day_of_week; 

$total_days_in_month = cal_days_in_month(CAL_GREGORIAN, $month, $year);

// Lấy điều kiện lọc Khóa học / Chặng học
$khoahoc_id = isset($_GET['khoahoc']) ? intval($_GET['khoahoc']) : 0;
$khoahoc_param = $khoahoc_id > 0 ? '&khoahoc=' . $khoahoc_id : '';

// --- 2. LẤY ID HỌC VIÊN ĐANG ĐĂNG NHẬP ---
$student_id = isset($_SESSION['student_id']) ? intval($_SESSION['student_id']) : 4; 

// Mảng tổng hợp chứa tất cả sự kiện trong ngày
$daily_events = [];

// --- 3. SQL TRUY VẤN LỊCH HỌC TRONG THÁNG ---
// ĐÃ SỬA LỖI: Thêm `lh.id AS lich_id` vào câu SELECT
$sql_lich = "SELECT lh.id AS lich_id, lh.ngayhoc, l.name AS ten_lop, lh.phonghoc_id 
             FROM lichhoc lh
             JOIN lophoc l ON lh.lophoc_id = l.id
             JOIN lophoc_hocvien lhv ON l.id = lhv.lophoc_id
             WHERE lhv.hocvien_id = $student_id 
             AND MONTH(lh.ngayhoc) = $month 
             AND YEAR(lh.ngayhoc) = $year";
             
if ($khoahoc_id > 0) {
    $sql_lich .= " AND l.khoahoc_id = $khoahoc_id";
}

$result_lich = mysqli_query($conn, $sql_lich);
if ($result_lich) {
    while ($row = mysqli_fetch_assoc($result_lich)) {
        $row['type'] = 'lesson';
        // Lúc này trong $row đã có sẵn $row['lich_id'] từ câu SQL ở trên
        $daily_events[$row['ngayhoc']][] = $row;
    }
}

// --- 4. SQL TRUY VẤN LỊCH THI ---
$sql_thi = "SELECT 
                DATE(ld.ngay_giao) as ngaythi, 
                ld.ngay_giao, 
                d.id as dethi_id, 
                d.tieu_de, 
                d.loai_de_thi, 
                l.name as ten_lop,
                kq.diem, 
                kq.id as ketqua_id
            FROM lop_dethi ld
            JOIN dethi d ON ld.dethi_id = d.id
            JOIN lophoc l ON ld.lop_id = l.id
            JOIN lophoc_hocvien lhv ON l.id = lhv.lophoc_id
            LEFT JOIN ket_qua kq ON d.id = kq.dethi_id AND kq.student_id = $student_id
            WHERE lhv.hocvien_id = $student_id
            AND MONTH(ld.ngay_giao) = $month
            AND YEAR(ld.ngay_giao) = $year";

if ($khoahoc_id > 0) {
    $sql_thi .= " AND l.khoahoc_id = $khoahoc_id";
}

$sql_thi .= " ORDER BY ld.ngay_giao ASC, d.id ASC";

$result_thi = mysqli_query($conn, $sql_thi);
if ($result_thi) {
    $tracked = [];
    while ($row_thi = mysqli_fetch_assoc($result_thi)) {
        $key_check = $row_thi['ngaythi'] . '_' . $row_thi['dethi_id'];
        if (!isset($tracked[$key_check]) || ($row_thi['diem'] !== null)) {
            $row_thi['type'] = 'exam';
            $tracked[$key_check] = $row_thi;
        }
    }
    foreach ($tracked as $event_item) {
        $daily_events[$event_item['ngaythi']][] = $event_item;
    }
}
?>