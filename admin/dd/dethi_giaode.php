<?php 
// 1. Kết nối database và include header
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');

// Đồng bộ biến kết nối nếu file connect.php đặt tên khác
if (!isset($conn) && isset($connect)) { $conn = $connect; }
if (!isset($conn) && isset($db)) { $conn = $db; }

// 2. Lấy ID đề thi từ URL truyền sang
$dethi_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 3. Truy vấn lấy thông tin chi tiết của đề thi này
$sql_de = "SELECT * FROM dethi WHERE id = $dethi_id";
$res_de = mysqli_query($conn, $sql_de);
$dethi = mysqli_fetch_assoc($res_de);

// Nếu không tìm thấy đề thi, báo lỗi và dừng thực thi
if (!$dethi) {
    echo "<div class='alert alert-danger m-4 shadow-sm' style='border-radius: 10px;'><i class='fas fa-exclamation-triangle mr-2'></i> Đề thi không tồn tại hoặc đã bị xóa!</div>";
    require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php');
    exit();
}

// 4. Xử lý dữ liệu khi Admin nhấn nút "Xác nhận giao đề"
if (isset($_POST['btnAssign'])) {
    // Xóa toàn bộ các lớp đã giao cũ của đề này để cập nhật mới
    mysqli_query($conn, "DELETE FROM lop_dethi WHERE dethi_id = $dethi_id");
    
    // Nếu Admin có tích chọn ít nhất 1 lớp
    if (isset($_POST['lop_ids']) && is_array($_POST['lop_ids'])) {
        foreach ($_POST['lop_ids'] as $lop_id) {
            $lop_id = intval($lop_id);
            
            // Lấy ngày thi tương ứng của lớp này (nếu có nhập)
            $ngay_thi = isset($_POST['ngay_thi_' . $lop_id]) ? $_POST['ngay_thi_' . $lop_id] : '';
            
            if (!empty($ngay_thi)) {
                $ngay_thi_str = "'" . mysqli_real_escape_string($conn, $ngay_thi) . "'";
            } else {
                $ngay_thi_str = "NULL"; // Nếu không chọn ngày thì để mặc định trống
            }
            
            // Tiến hành lưu liên kết
            mysqli_query($conn, "INSERT INTO lop_dethi (lop_id, dethi_id, ngay_giao) VALUES ($lop_id, $dethi_id, $ngay_thi_str)");
        }
    }
    
    echo "<div class='alert alert-success m-4 shadow-sm' style='border-radius: 10px; border-left: 5px solid #1cc88a;'>
            <i class='fas fa-check-circle mr-2'></i> 🎉 Phân phối đề thi và cấu hình lịch thi thành công! Đang quay lại danh sách...
          </div>";
    echo "<script>
            setTimeout(function(){ 
                window.location.href = 'dethi_quanly.php'; 
            }, 1500);
          </script>";
}

// 5. Lấy danh sách ID các lớp và ngày thi đã được giao đề này từ trước
$assigned_classes = [];
$assigned_dates = [];
$sql_assigned = "SELECT lop_id, ngay_giao FROM lop_dethi WHERE dethi_id = $dethi_id";
$res_assigned = mysqli_query($conn, $sql_assigned);
if ($res_assigned) {
    while($row_as = mysqli_fetch_assoc($res_assigned)) {
        $assigned_classes[] = $row_as['lop_id'];
        $assigned_dates[$row_as['lop_id']] = $row_as['ngay_giao'];
    }
}
?>

<div class="container-fluid pb-5">
    <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-3">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Phân phối Đề thi</h1>
        <a href="dethi_quanly.php" class="btn btn-light shadow-sm btn-study4 text-primary bg-white">
            <i class="fas fa-arrow-left mr-2"></i> Quay lại danh sách
        </a>
    </div>

    <div class="alert alert-secondary bg-white shadow-sm mb-4" style="border-radius: 12px; border-left: 5px solid #4e73df;">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h5 class="font-weight-bold text-dark mb-1"><i class="fas fa-file-signature text-primary mr-2"></i> <?= htmlspecialchars($dethi['tieu_de']) ?></h5>
                <p class="text-muted mb-0 small">Hãy tích chọn các lớp học bên dưới và thiết lập thời gian mở đề thi cho học viên.</p>
            </div>
            <div class="col-md-4 text-md-right mt-3 mt-md-0">
                <span class="badge badge-danger px-3 py-2 text-uppercase shadow-sm" style="font-size: 0.85rem;">
                    <i class="fas fa-bullseye mr-1"></i> <?= htmlspecialchars($dethi['loai_de_thi']) ?>
                </span>
            </div>
        </div>
    </div>

    <div class="card study4-card mb-4">
        <div class="study4-header-danger">
            <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-tasks mr-2"></i> Danh sách Lớp học</h6>
        </div>
        
        <div class="card-body p-0">
            <form method="POST" action="">
                <div class="table-responsive">
                    <table class="table table-custom table-hover mb-0" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th width="10%" class="text-center py-3">Chọn</th>
                                <th width="15%" class="text-center py-3">Mã lớp</th>
                                <th width="40%" class="py-3">Tên lớp học</th>
                                <th width="35%" class="py-3">Thời gian bắt đầu thi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $sql_lop = "SELECT * FROM lophoc ORDER BY id DESC"; 
                            $res_lop = mysqli_query($conn, $sql_lop);
                            
                            if ($res_lop && mysqli_num_rows($res_lop) > 0) {
                                while($lop = mysqli_fetch_assoc($res_lop)) {
                                    $lop_id = $lop['id'];
                                    $is_checked = in_array($lop_id, $assigned_classes) ? "checked" : "";
                                    
                                    $old_date = "";
                                    if (isset($assigned_dates[$lop_id]) && $assigned_dates[$lop_id] != null) {
                                        $old_date = date('Y-m-d\TH:i', strtotime($assigned_dates[$lop_id]));
                                    }
                                    
                                    // Highlight nhẹ cho lớp mẫu
                                    $row_bg = ($lop_id == 3) ? "background-color: #e8f4f8;" : "";
                            ?>
                                <tr style="<?= $row_bg ?>">
                                    <td class="text-center">
                                        <div class="custom-control custom-checkbox d-inline-block mt-2">
                                            <input type="checkbox" name="lop_ids[]" value="<?= $lop_id ?>" 
                                                   class="checkbox-lg" id="chk_lop_<?= $lop_id ?>" 
                                                   onchange="toggleDateField(<?= $lop_id ?>)" <?= $is_checked ?>>
                                        </div>
                                    </td>
                                    
                                    <td class="text-center">
                                        <span class="badge badge-light border p-2 text-muted">#<?= $lop_id ?></span>
                                    </td>
                                    
                                    <td>
                                        <label for="chk_lop_<?= $lop_id ?>" class="text-dark font-weight-bold mb-0" style="cursor: pointer; font-size: 1.05rem;">
                                            <?= htmlspecialchars($lop['name']) ?>
                                        </label>
                                        <?php if($lop_id == 3): ?>
                                            <span class='badge badge-success ml-2 px-2 py-1'><i class='fas fa-star mr-1'></i> Lớp test mẫu</span>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <td class="pr-4">
                                        <div class="input-group input-group-sm shadow-sm" style="border-radius: 8px;">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-white"><i class="fas fa-calendar-alt text-danger"></i></span>
                                            </div>
                                            <input type="datetime-local" name="ngay_thi_<?= $lop_id ?>" 
                                                   id="date_lop_<?= $lop_id ?>" class="form-control bg-white" 
                                                   value="<?= $old_date ?>" <?= $is_checked ? '' : 'disabled' ?>>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-center text-danger font-weight-bold py-5'><i class='fas fa-folder-open fa-2x mb-3 text-muted'></i><br>Chưa có lớp học nào trong hệ thống!</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <div class="card-footer bg-white border-top py-4 text-right">
                    <a href="dethi_quanly.php" class="btn btn-light btn-study4 mr-3 text-muted">Hủy bỏ</a>
                    <button type="submit" name="btnAssign" class="btn btn-danger btn-study4 shadow">
                        <i class="fas fa-check-double mr-2"></i> Xác nhận Phân phối Đề
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleDateField(lopId) {
    var checkBox = document.getElementById("chk_lop_" + lopId);
    var dateInput = document.getElementById("date_lop_" + lopId);
    
    if (checkBox.checked == true) {
        dateInput.disabled = false;
        dateInput.focus();
    } else {
        dateInput.disabled = true;
        dateInput.value = ""; 
    }
}
</script>

<?php 
// 6. Include footer
require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); 
?>