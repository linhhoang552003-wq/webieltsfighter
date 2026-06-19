<?php
require_once('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require_once('C:/xampp/htdocs/Webluyenthi/db/connect.php');

// 1. Kiểm tra ID học viên truyền vào
$hocvien_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($hocvien_id <= 0) {
    echo "<div class='container-fluid'><div class='alert alert-danger mt-3'>Mã học viên không hợp lệ!</div></div>";
    require_once('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php');
    exit;
}

// 2. XỬ LÝ CẬP NHẬT TRẠNG THÁI KHI ADMIN NHẤN LƯU
$msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btn_update_status'])) {
    $lophoc_id = intval($_POST['lophoc_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['trangthai_moi']);
    
    $sql_update = "UPDATE lophoc_hocvien 
                   SET status = '$new_status' 
                   WHERE hocvien_id = $hocvien_id AND lophoc_id = $lophoc_id";
                   
    if (mysqli_query($conn, $sql_update)) {
        $msg = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                    <i class='fas fa-check-circle'></i> Cập nhật trạng thái lớp học thành công!
                    <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                        <span aria-hidden='true'>&times;</span>
                    </button>
                </div>";
    } else {
        $msg = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                    <i class='fas fa-exclamation-triangle'></i> Lỗi khi cập nhật dữ liệu: " . mysqli_error($conn) . "
                </div>";
    }
}

// 3. Lấy thông tin cơ bản của học viên
$sql_hv = "SELECT hv.*, lhv.name AS loaihocvien_name 
           FROM hocvien hv
           LEFT JOIN loaihocvien lhv ON hv.loaihocvien_id = lhv.id 
           WHERE hv.id = $hocvien_id";
$res_hv = mysqli_query($conn, $sql_hv);
$hocvien = mysqli_fetch_assoc($res_hv);

if (!$hocvien) {
    echo "<div class='container-fluid'><div class='alert alert-danger mt-3'>Không tìm thấy thông tin học viên này!</div></div>";
    require_once('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php');
    exit;
}

// 4. Lấy danh sách lớp học, trạng thái học VÀ TÍNH TOÁN THEO CHUẨN BẢNG 'diem_danh'
$sql_lh = "SELECT 
                lh.id AS lophoc_id, 
                lh.name AS lophoc_name, 
                lhhv.status AS trangthai_hoc,
                
                -- Đếm tổng số buổi đã điểm danh từ bảng diem_danh chuẩn
                (SELECT COUNT(*) FROM diem_danh dd 
                 WHERE dd.hocvien_id = lhhv.hocvien_id AND dd.lophoc_id = lhhv.lophoc_id) AS tong_buoi,
                 
                -- Thuật toán tính đúng theo quy chuẩn: 'V' (Có mặt) hoặc 'M' (Đi muộn)
                (SELECT COUNT(*) FROM diem_danh dd 
                 WHERE dd.hocvien_id = lhhv.hocvien_id AND dd.lophoc_id = lhhv.lophoc_id 
                 AND (UPPER(TRIM(dd.trang_thai)) = 'V' OR UPPER(TRIM(dd.trang_thai)) = 'M')) AS so_buoi_di_hoc
                 
           FROM lophoc_hocvien lhhv
           INNER JOIN lophoc lh ON lhhv.lophoc_id = lh.id
           WHERE lhhv.hocvien_id = $hocvien_id";
$res_lh = mysqli_query($conn, $sql_lh);

// Hàm lấy chữ cái đầu tên
function getFirstLetter($name) {
    $name = trim($name);
    if (empty($name)) return '?';
    $parts = explode(' ', $name);
    $last_word = end($parts);
    return mb_strtoupper(mb_substr($last_word, 0, 1, 'UTF-8'), 'UTF-8');
}

$clean_avatar = $hocvien['avatar'];
if (!empty($clean_avatar)) {
    $clean_avatar = str_replace('uploads/', '', $clean_avatar);
    $clean_avatar = str_replace('uploads/avatar/', '', $clean_avatar);
}

$has_avatar = false;
$avatar_url = "";
if (!empty($clean_avatar) && $clean_avatar != 'default-avatar.png') {
    $path1 = "C:/xampp/htdocs/Webluyenthi/uploads/avatar/" . $clean_avatar;
    $path2 = "C:/xampp/htdocs/Webluyenthi/uploads/" . $clean_avatar;
    if (file_exists($path1)) {
        $has_avatar = true;
        $avatar_url = "/Webluyenthi/uploads/avatar/" . $clean_avatar;
    } elseif (file_exists($path2)) {
        $has_avatar = true;
        $avatar_url = "/Webluyenthi/uploads/" . $clean_avatar;
    }
}
$first_letter = getFirstLetter($hocvien['name']);
?>

<style>
.avatar-view {
    width: 120px; height: 120px; border-radius: 50%;
    background-color: #4e73df; color: white; font-weight: bold;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 42px; text-transform: uppercase; border: 3px solid #ddd;
    box-shadow: 0 .125rem .25rem rgba(0,0,0,.075);
}
.progress {
    height: 18px;
    border-radius: 10px;
}
</style>

<div class="container-fluid">
    <div class="mb-3 mt-3">
        <a href="hocvien_index.php" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left"></i> Quay lại danh sách
        </a>
    </div>

    <?= $msg ?>

    <div class="row">
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-user"></i> Thông tin học viên</h6>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <?php if ($has_avatar): ?>
                            <img src="<?= $avatar_url ?>" class="rounded-circle border img-thumbnail" style="width: 120px; height: 120px; object-fit: cover;">
                        <?php else: ?>
                            <div class="avatar-view"><?= $first_letter ?></div>
                        <?php endif; ?>
                    </div>
                    <h4 class="font-weight-bold text-dark mb-1"><?= htmlspecialchars($hocvien['name']) ?></h4>
                    <p class="text-muted small mb-3">Mã số: #<?= str_pad($hocvien['id'], 4, '0', STR_PAD_LEFT) ?></p>

                    <table class="table table-sm text-left table-borderless mt-3 text-dark">
                        <tr>
                            <td class="font-weight-bold text-gray-600" style="width: 35%;">Loại học viên:</td>
                            <td><span class="badge badge-info"><?= htmlspecialchars($hocvien['loaihocvien_name'] ?? 'Chưa phân loại') ?></span></td>
                        </tr>
                        <tr>
                            <td class="font-weight-bold text-gray-600">Số điện thoại:</td>
                            <td><?= htmlspecialchars($hocvien['sdt'] ?? '---') ?></td>
                        </tr>
                        <tr>
                            <td class="font-weight-bold text-gray-600">Email:</td>
                            <td style="word-break: break-all;"><?= htmlspecialchars($hocvien['email'] ?? '---') ?></td>
                        </tr>
                        <tr>
                            <td class="font-weight-bold text-gray-600">Ngày sinh:</td>
                            <td>
                                <?= (!empty($hocvien['ngaysinh']) && $hocvien['ngaysinh'] != '0000-00-00 00:00:00') 
                                    ? date('d/m/Y', strtotime($hocvien['ngaysinh'])) 
                                    : 'Chưa cập nhật' ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="font-weight-bold text-gray-600">Địa chỉ:</td>
                            <td><?= htmlspecialchars($hocvien['diachi'] ?? '---') ?></td>
                        </tr>
                        <tr>
                            <td class="font-weight-bold text-gray-600">Trạng thái:</td>
                            <td>
                                <span class="badge <?= ($hocvien['status'] == 'Đang học') ? 'badge-success' : 'badge-secondary' ?>">
                                    <?= htmlspecialchars($hocvien['status'] ?? 'Đang học') ?>
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-graduation-cap"></i> Tiến độ & Trạng thái lớp học</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 12%;">Mã Lớp</th>
                                    <th style="width: 33%;">Tên Lớp học</th>
                                    <th style="width: 25%;">Tỷ lệ điểm danh</th>
                                    <th style="width: 30%;">Trạng thái & Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($res_lh && mysqli_num_rows($res_lh) > 0): ?>
                                    <?php while ($lop = mysqli_fetch_assoc($res_lh)): 
                                        $status_lop = trim($lop['trangthai_hoc']);
                                        
                                        $tong_buoi = intval($lop['tong_buoi']);
                                        $so_buoi_di_hoc = intval($lop['so_buoi_di_hoc']);
                                        $tile_diemdanh = 0;
                                        
                                        if ($tong_buoi > 0) {
                                            $tile_diemdanh = round(($so_buoi_di_hoc / $tong_buoi) * 100);
                                        }
                                        
                                        $progress_color = "bg-danger"; 
                                        if ($tile_diemdanh >= 80) {
                                            $progress_color = "bg-success"; 
                                        } elseif ($tile_diemdanh >= 50) {
                                            $progress_color = "bg-warning"; 
                                        }
                                    ?>
                                        <tr>
                                            <td class="align-middle font-weight-bold text-secondary">
                                                #<?= str_pad($lop['lophoc_id'], 4, '0', STR_PAD_LEFT) ?>
                                            </td>
                                            <td class="align-middle font-weight-bold text-dark">
                                                <?= htmlspecialchars($lop['lophoc_name']) ?>
                                            </td>
                                            
                                            <td class="align-middle">
                                                <?php if ($tong_buoi > 0): ?>
                                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                                        <span class="small font-weight-bold text-dark"><?= $tile_diemdanh ?>%</span>
                                                        <span class="small text-muted">(<?= $so_buoi_di_hoc ?>/<?= $tong_buoi ?> buổi)</span>
                                                    </div>
                                                    <div class="progress shadow-sm">
                                                        <div class="progress-bar <?= $progress_color ?>" role="progressbar" 
                                                             style="width: <?= $tile_diemdanh ?>%;" 
                                                             aria-valuenow="<?= $tile_diemdanh ?>" aria-valuemin="0" aria-valuemax="100">
                                                        </div>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="text-muted small"><i>Chưa có dữ liệu điểm danh</i></span>
                                                <?php endif; ?>
                                            </td>
                                            
                                            <td class="align-middle">
                                                <form method="POST" action="">
                                                    <input type="hidden" name="lophoc_id" value="<?= $lop['lophoc_id'] ?>">
                                                    <div class="input-group input-group-sm">
                                                        <select name="trangthai_moi" class="form-control form-control-sm text-dark font-weight-bold">
                                                            <option value="Đang học" <?= ($status_lop == 'Đang học' || $status_lop == 'Active') ? 'selected' : '' ?>>🟢 Đang học</option>
                                                            <option value="Hoàn thành" <?= ($status_lop == 'Hoàn thành' || $status_lop == 'Đã tốt nghiệp') ? 'selected' : '' ?>>🔵 Hoàn thành</option>
                                                            <option value="Bảo lưu" <?= ($status_lop == 'Bảo lưu' || $status_lop == 'Tạm dừng') ? 'selected' : '' ?>>🟡 Bảo lưu</option>
                                                            <option value="Đã thôi học" <?= ($status_lop == 'Đã thôi học') ? 'selected' : '' ?>>🔴 Đã thôi học</option>
                                                        </select>
                                                        <div class="input-group-append">
                                                            <button type="submit" name="btn_update_status" class="btn btn-primary btn-sm">
                                                                <i class="fas fa-save"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            <i class="fas fa-folder-open mb-2 d-block fa-2x text-gray-400"></i>
                                            Học viên này hiện chưa được phân vào lớp học nào.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); ?>