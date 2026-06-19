<?php
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');

$loi = '';
$thanh_cong = '';

// XỬ LÝ KHI BẤM NÚT LƯU
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ten_lop = mysqli_real_escape_string($conn, trim($_POST['ten_lop']));
    $khoa_hoc_id = intval($_POST['khoa_hoc_id']);
    $giang_vien_id = intval($_POST['giang_vien_id']);
    $gioi_han = intval($_POST['gioi_han']); 
    $trang_thai = mysqli_real_escape_string($conn, $_POST['trang_thai']);
    $ma_hoc_vien_da_chon = isset($_POST['ma_hoc_vien_da_chon']) ? $_POST['ma_hoc_vien_da_chon'] : [];

    if (empty($ten_lop) || $khoa_hoc_id == 0 || $giang_vien_id == 0 || $gioi_han <= 0) {
        $loi = 'Vui lòng điền đầy đủ tên lớp, khóa học, giảng viên và giới hạn học viên!';
    } elseif (count($ma_hoc_vien_da_chon) > $gioi_han) {
        $loi = 'Số lượng học viên bạn vừa chọn (' . count($ma_hoc_vien_da_chon) . ') đã vượt quá giới hạn của lớp (' . $gioi_han . ')!';
    } else {
        // KIỂM TRA TRÙNG TÊN LỚP HỌC
        $sql_kiem_tra_ten = "SELECT id FROM lophoc WHERE name = '$ten_lop' LIMIT 1";
        $ket_qua_kiem_tra = mysqli_query($conn, $sql_kiem_tra_ten);

        if (mysqli_num_rows($ket_qua_kiem_tra) > 0) {
            $loi = "Tên lớp học '<strong>$ten_lop</strong>' đã tồn tại trong hệ thống. Vui lòng đặt tên khác!";
        } else {
            mysqli_begin_transaction($conn);
            try {
                // 1. Thêm mới vào bảng lophoc
                $sql_them_lop = "INSERT INTO lophoc (name, khoahoc_id, giangvien_id, gioihan, status) 
                                 VALUES ('$ten_lop', $khoa_hoc_id, $giang_vien_id, $gioi_han, '$trang_thai')";
                
                if (mysqli_query($conn, $sql_them_lop)) {
                    $ma_lop_hoc_moi = mysqli_insert_id($conn);

                    // 2. Thêm danh sách học sinh được chọn vào bảng trung gian
                    if (!empty($ma_hoc_vien_da_chon)) {
                        foreach ($ma_hoc_vien_da_chon as $hoc_vien_id) {
                            $hoc_vien_id = intval($hoc_vien_id);
                            $sql_them_hoc_vien = "INSERT INTO lophoc_hocvien (lophoc_id, hocvien_id) 
                                                  VALUES ($ma_lop_hoc_moi, $hoc_vien_id)";
                            mysqli_query($conn, $sql_them_hoc_vien);
                        }
                    }

                    mysqli_commit($conn);
                    $thanh_cong = "Thêm lớp học mới và phân bổ học viên thành công!";
                    unset($_POST); // Reset form
                } else {
                    throw new Exception(mysqli_error($conn));
                }
            } catch (Exception $e) {
                mysqli_rollback($conn);
                $loi = "Có lỗi xảy ra trong quá trình lưu dữ liệu: " . $e->getMessage();
            }
        }
    }
}

// LẤY DANH SÁCH CHO DROPDOWN
$sql_khoa_hoc = "SELECT id, name FROM khoahoc ORDER BY id DESC";
$du_lieu_khoa_hoc = mysqli_query($conn, $sql_khoa_hoc);

$sql_giang_vien = "SELECT id, name FROM users WHERE role = 2 AND status = 'Hoạt động' ORDER BY id DESC";
$du_lieu_giang_vien = mysqli_query($conn, $sql_giang_vien);

$sql_hoc_vien = "SELECT id, name, sdt FROM hocvien ORDER BY name ASC";
$du_lieu_hoc_vien = mysqli_query($conn, $sql_hoc_vien);
?>