<?php
// =================================================================
// HỆ THỐNG XỬ LÝ LOGIC CHẤM ĐIỂM TỰ LUẬN (WRITING & SPEAKING)
// Cập nhật: Làm sạch logic - Đã bóc tách module xử lý AI
// =================================================================

// 1. KẾT NỐI DATABASE VÀ INCLUDE HEADER HỆ THỐNG
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');

if (!isset($conn) && isset($connect)) { $conn = $connect; }
if (!isset($conn) && isset($db)) { $conn = $db; }

$id_input = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_input == 0) {
    die("<div class='alert alert-danger m-3'>Mã ID không hợp lệ!</div>");
}

// -----------------------------------------------------------------
// BƯỚC 1: XÁC ĐỊNH ID ĐỀ THI TỪ ID ĐẦU VÀO
// -----------------------------------------------------------------
$dethi_id = 0;
$sql_check_id = "SELECT dethi_id FROM ket_qua WHERE id = $id_input";
$res_check_id = mysqli_query($conn, $sql_check_id);

if ($res_check_id && mysqli_num_rows($res_check_id) > 0) {
    $row_check = mysqli_fetch_assoc($res_check_id);
    $dethi_id = intval($row_check['dethi_id']);
} else {
    $dethi_id = $id_input;
}

// -----------------------------------------------------------------
// BƯỚC 2: LẤY DANH SÁCH TẤT CẢ HỌC SINH ĐA LÀM ĐỀ THI NÀY
// -----------------------------------------------------------------
$sql_ds_hocvien = "SELECT kq.id AS kq_id, h.name AS ten_hoc_vien, h.id AS student_id
                   FROM ket_qua kq
                   LEFT JOIN hocvien h ON kq.student_id = h.id
                   WHERE kq.dethi_id = $dethi_id
                   ORDER BY kq.id DESC";
$res_ds_hocvien = mysqli_query($conn, $sql_ds_hocvien);

// -----------------------------------------------------------------
// BƯỚC 3: XÁC ĐỊNH BẢN GHI KẾT QUẢ ĐANG ĐƯỢC CHỌN ĐỂ CHẤM ĐIỂM
// -----------------------------------------------------------------
$info = null;
$sql_kq = "SELECT kq.*, h.name AS text_ten_hv, d.tieu_de AS ten_de_thi, d.ky_nang
           FROM ket_qua kq
           LEFT JOIN hocvien h ON kq.student_id = h.id
           LEFT JOIN dethi d ON kq.dethi_id = d.id
           WHERE kq.id = $id_input";
$res_kq = mysqli_query($conn, $sql_kq);

if ($res_kq && mysqli_num_rows($res_kq) > 0) {
    $info = mysqli_fetch_assoc($res_kq);
} else {
    $sql_kq_by_dethi = "SELECT kq.*, h.name AS text_ten_hv, d.tieu_de AS ten_de_thi, d.ky_nang
                        FROM ket_qua kq
                        LEFT JOIN hocvien h ON kq.student_id = h.id
                        LEFT JOIN dethi d ON kq.dethi_id = d.id
                        WHERE kq.dethi_id = $dethi_id
                        ORDER BY kq.id DESC LIMIT 1";
    $res_kq_by_dethi = mysqli_query($conn, $sql_kq_by_dethi);
    if ($res_kq_by_dethi && mysqli_num_rows($res_kq_by_dethi) > 0) {
        $info = mysqli_fetch_assoc($res_kq_by_dethi);
    }
}

$ten_hoc_vien_hien_thi = !empty($info['text_ten_hv']) ? $info['text_ten_hv'] : 'Ẩn danh';

// -----------------------------------------------------------------
// BƯỚC 4: LẤY CHI TIẾT BÀI LÀM TỰ LUẬN ĐỂ HIỂN THỊ LÊN GIAO DIỆN
// -----------------------------------------------------------------
$res_ct = null;
if ($info) {
    $ket_qua_id = intval($info['id']);
    $sql_ct = "SELECT ct.*, ch.loai_ky_nang 
               FROM chi_tiet_ket_qua ct
               LEFT JOIN cau_hoi ch ON ct.cau_hoi_id = ch.id
               WHERE ct.ket_qua_id = $ket_qua_id 
               AND ch.loai_ky_nang IN (4, 5)"; 
    $res_ct = mysqli_query($conn, $sql_ct);
}
?>