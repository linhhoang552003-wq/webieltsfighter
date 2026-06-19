<?php
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

$loi = '';
$thanh_cong = '';

// 1. LẤY ID LỚP HỌC CẦN SỬA
$ma_lop_hoc = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($ma_lop_hoc == 0) {
    echo "<div class='container mt-5 alert alert-danger text-center'>Không tìm thấy mã lớp học! <a href='lophoc.php'>Quay lại</a></div>";
    require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php');
    exit();
}

// 2. XỬ LÝ KHI BẤM NÚT CẬP NHẬT (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ten_lop = mysqli_real_escape_string($conn, trim($_POST['ten_lop']));
    $khoa_hoc_id = intval($_POST['khoa_hoc_id']);
    $giang_vien_id = intval($_POST['giang_vien_id']);
    $gioi_han = intval($_POST['gioi_han']); 
    $trang_thai = mysqli_real_escape_string($conn, $_POST['trang_thai']);
    $ma_hoc_vien_da_chon = isset($_POST['ma_hoc_vien_da_chon']) ? $_POST['ma_hoc_vien_da_chon'] : [];

    // KIỂM TRA LỖI NHẬP LIỆU
    if (empty($ten_lop) || $khoa_hoc_id == 0 || $giang_vien_id == 0 || $gioi_han <= 0) {
        $loi = 'Vui lòng điền đầy đủ tên lớp, chọn khóa học, giảng viên và giới hạn học viên hợp lệ!';
    } elseif (count($ma_hoc_vien_da_chon) > $gioi_han) {
        $loi = 'Số lượng học viên bạn vừa chọn (' . count($ma_hoc_vien_da_chon) . ') đã vượt quá giới hạn của lớp (' . $gioi_han . ')!';
    } else {
        mysqli_begin_transaction($conn);
        try {
            // Cập nhật thông tin cơ bản của lớp
            $sql_cap_nhat_lop = "UPDATE lophoc SET 
                                    name = '$ten_lop', 
                                    khoahoc_id = $khoa_hoc_id, 
                                    giangvien_id = $giang_vien_id, 
                                    gioihan = $gioi_han,
                                    status = '$trang_thai' 
                               WHERE id = $ma_lop_hoc";
            mysqli_query($conn, $sql_cap_nhat_lop);

            // Xóa danh sách học viên cũ để cập nhật lại
            $sql_xoa_hoc_vien_cu = "DELETE FROM lophoc_hocvien WHERE lophoc_id = $ma_lop_hoc";
            mysqli_query($conn, $sql_xoa_hoc_vien_cu);

            // Thêm lại danh sách học viên mới được tích chọn
            if (!empty($ma_hoc_vien_da_chon)) {
                foreach ($ma_hoc_vien_da_chon as $hoc_vien_id) {
                    $hoc_vien_id = intval($hoc_vien_id);
                    $sql_them_hoc_vien = "INSERT INTO lophoc_hocvien (lophoc_id, hocvien_id) 
                                          VALUES ($ma_lop_hoc, $hoc_vien_id)";
                    mysqli_query($conn, $sql_them_hoc_vien);
                }
            }

            mysqli_commit($conn);
            $thanh_cong = "Cập nhật thông tin lớp học và danh sách học viên thành công!";
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $loi = "Có lỗi xảy ra: " . $e->getMessage();
        }
    }
}

// 3. LẤY THÔNG TIN HIỆN TẠI CỦA LỚP HỌC ĐỂ ĐỔ VÀO FORM
$sql_thong_tin_lop = "SELECT * FROM lophoc WHERE id = $ma_lop_hoc";
$ket_qua_lop = mysqli_query($conn, $sql_thong_tin_lop);
$thong_tin_lop = mysqli_fetch_assoc($ket_qua_lop);

if (!$thong_tin_lop) {
    echo "<div class='container mt-5 alert alert-danger text-center'>Lớp học không tồn tại! <a href='lophoc.php'>Quay lại</a></div>";
    require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php');
    exit();
}

// 4. LẤY DANH SÁCH ID HỌC VIÊN HIỆN ĐANG THUỘC LỚP NÀY
$hoc_vien_hien_tai = [];
$sql_lay_hoc_vien_lop = "SELECT hocvien_id FROM lophoc_hocvien WHERE lophoc_id = $ma_lop_hoc";
$ket_qua_hoc_vien_lop = mysqli_query($conn, $sql_lay_hoc_vien_lop);
while ($dong = mysqli_fetch_assoc($ket_qua_hoc_vien_lop)) {
    $hoc_vien_hien_tai[] = $dong['hocvien_id'];
}

// Lấy danh sách khóa học, học viên và giảng viên cho các ô chọn hiển thị ở giao diện
$du_lieu_khoa_hoc = mysqli_query($conn, "SELECT id, name FROM khoahoc ORDER BY id DESC");
$du_lieu_hoc_vien = mysqli_query($conn, "SELECT id, name, sdt FROM hocvien ORDER BY name ASC");
$du_lieu_giang_vien = mysqli_query($conn, "SELECT id, name FROM users WHERE role = 2 AND status = 'Hoạt động' ORDER BY id DESC"); 
?>  