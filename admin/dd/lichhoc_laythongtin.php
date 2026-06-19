<?php
// Bật hiển thị lỗi PHP để bẫy lỗi chính xác
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Kết nối database phục vụ cho Ajax
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

if (isset($_GET['action']) && $_GET['action'] == 'get_class_info') {
    if (ob_get_length()) ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    
    $lich_id = isset($_GET['lich_id']) ? intval($_GET['lich_id']) : 0;
    
    // Lấy thông tin lịch học, lớp học, ngày học và thông tin đánh giá
    $sql_info = "SELECT lc.id as lich_id, lc.lophoc_id, lc.ngayhoc, lh.name as ten_lop, u.name as ten_giangvien,
                        dg.chu_de, dg.bai_tap, dg.ghi_chu
                 FROM lichhoc lc
                 JOIN lophoc lh ON lc.lophoc_id = lh.id
                 LEFT JOIN users u ON lh.giangvien_id = u.id
                 LEFT JOIN danh_gia_buoi_hoc dg ON lc.id = dg.lichhoc_id
                 WHERE lc.id = $lich_id";
    $res_info = mysqli_query($conn, $sql_info);
    
    if (!$res_info) {
        echo json_encode(['status' => 'error', 'message' => 'Lỗi SQL (info): ' . mysqli_error($conn)], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    $info = mysqli_fetch_assoc($res_info);
    
    if ($info) {
        $lophoc_id = $info['lophoc_id'];
        $ngayhoc = $info['ngayhoc']; 

        // 1. ĐẾM SĨ SỐ
        $sql_siso = "SELECT COUNT(*) as tong_so FROM lophoc_hocvien WHERE lophoc_id = $lophoc_id";
        $res_siso = mysqli_query($conn, $sql_siso);
        $siso_row = mysqli_fetch_assoc($res_siso);
        $tong_hocvien = $siso_row ? intval($siso_row['tong_so']) : 0;

        // 2. KIỂM TRA ĐÃ ĐIỂM DANH CHƯA
        $sql_check_dd = "SELECT COUNT(*) as check_count FROM diem_danh WHERE lophoc_id = $lophoc_id AND ngay_diem_danh = '$ngayhoc'";
        $res_check_dd = mysqli_query($conn, $sql_check_dd);
        $check_dd_row = mysqli_fetch_assoc($res_check_dd);
        $da_diem_danh = ($check_dd_row && $check_dd_row['check_count'] > 0) ? true : false;

        $txt_attendance_html = "";

        if (!$da_diem_danh) {
            $txt_attendance_html = 'Sĩ số lớp: <span class="font-weight-bold text-dark">' . $tong_hocvien . ' học viên</span><br>';
            $txt_attendance_html .= '<span class="text-warning font-weight-bold" style="font-size: 0.95rem;"><i class="fas fa-exclamation-triangle mr-1"></i> Chưa điểm danh</span>';
        } else {
            $sql_dd = "SELECT hv.name, dd.trang_thai 
                         FROM diem_danh dd
                         JOIN hocvien hv ON dd.hocvien_id = hv.id
                         WHERE dd.lophoc_id = $lophoc_id AND dd.ngay_diem_danh = '$ngayhoc'";
            $res_dd = mysqli_query($conn, $sql_dd);
            
            $danh_sach_vang = [];
            $so_hocvien_di_hoc = 0;

            if($res_dd) {
                while($row_dd = mysqli_fetch_assoc($res_dd)) {
                    if (trim($row_dd['trang_thai']) === 'V') {
                        $so_hocvien_di_hoc++;
                    } else {
                        $danh_sach_vang[] = $row_dd['name'];
                    }
                }
            }
            
            $txt_attendance_html = 'Sĩ số đi học: <span class="font-weight-bold text-success">' . $so_hocvien_di_hoc . '/' . $tong_hocvien . '</span><br>';
            
            if(count($danh_sach_vang) > 0) {
                $txt_attendance_html .= 'Học viên vắng: <span class="text-danger font-weight-bold">' . implode(', ', $danh_sach_vang) . '</span>';
            } else {
                $txt_attendance_html .= 'Học viên vắng: <span class="text-muted italic">Không có (Đi học đầy đủ)</span>';
            }
        }
        
        echo json_encode([
            'status' => 'success',
            'ten_lop' => $info['ten_lop'],
            'ten_giangvien' => $info['ten_giangvien'] ? $info['ten_giangvien'] : 'Chưa phân công',
            'attendance_html' => $txt_attendance_html,
            'chu_de' => $info['chu_de'] ? $info['chu_de'] : '',
            'bai_tap' => $info['bai_tap'] ? $info['bai_tap'] : '',
            'ghi_chu' => $info['ghi_chu'] ? $info['ghi_chu'] : ''
        ], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Không tìm thấy thông tin lịch học!'], JSON_UNESCAPED_UNICODE);
    }
    exit; 
}