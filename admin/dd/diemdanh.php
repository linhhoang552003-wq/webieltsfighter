<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

// Lấy ID lớp học từ URL
$lophoc_id = isset($_GET['lophoc_id']) ? intval($_GET['lophoc_id']) : 0;

// Lấy ngày hôm nay dưới định dạng Y-m-d để so sánh chặn lịch tương lai
$today = date('Y-m-d');

// 1. Tự động kiểm tra cấu trúc bảng thực tế và sửa lỗi nếu thiếu cột
$check_date_column = mysqli_query($conn, "SHOW COLUMNS FROM diem_danh LIKE 'ngay_diem_danh'");
if (mysqli_num_rows($check_date_column) == 0) {
    mysqli_query($conn, "ALTER TABLE diem_danh ADD COLUMN ngay_diem_danh DATE NULL AFTER id");
}

$check_note_column = mysqli_query($conn, "SHOW COLUMNS FROM diem_danh LIKE 'ghi_chu'");
if (mysqli_num_rows($check_note_column) == 0) {
    mysqli_query($conn, "ALTER TABLE diem_danh ADD COLUMN ghi_chu VARCHAR(255) NULL AFTER trang_thai");
}

$check_lich_column = mysqli_query($conn, "SHOW COLUMNS FROM diem_danh LIKE 'lichhoc_id'");
if (mysqli_num_rows($check_lich_column) == 0) {
    mysqli_query($conn, "ALTER TABLE diem_danh ADD COLUMN lichhoc_id INT(11) NULL AFTER hocvien_id");
}

// 2. Truy vấn thông tin lớp học hiện tại
$sql_lop = "SELECT lh.*, u.name AS ten_giangvien 
            FROM lophoc lh 
            LEFT JOIN users u ON lh.giangvien_id = u.id 
            WHERE lh.id = $lophoc_id";
$res_lop = mysqli_query($conn, $sql_lop);
$lophoc = mysqli_fetch_assoc($res_lop);

if (!$lophoc) {
    die("<div class='alert alert-danger m-3'>Lớp học không tồn tại hoặc dữ liệu lịch học không hợp lệ!</div>");
}

// 3. LẤY TẤT CẢ CÁC NGÀY HỌC CỦA LỚP TỪ BẢNG LICHHOC
$sql_lich = "SELECT id, ngayhoc FROM lichhoc WHERE lophoc_id = $lophoc_id ORDER BY ngayhoc ASC";
$res_lich = mysqli_query($conn, $sql_lich);
$cac_ngay_hoc = [];
$mapping_ngay_hoc = []; 
while ($row_lich = mysqli_fetch_assoc($res_lich)) {
    $cac_ngay_hoc[] = $row_lich;
    $mapping_ngay_hoc[$row_lich['id']] = $row_lich['ngayhoc'];
}

// 4. XỬ LÝ FORM: Khi nhấn nút "Lưu kết quả điểm danh"
if (isset($_POST['btnLuuDiemDanh'])) {
    if (isset($_POST['buoihoc_ids']) && is_array($_POST['buoihoc_ids'])) {
        // Lấy trước danh sách học viên hiện tại của lớp để đối chiếu vòng lặp, tối ưu hiệu suất Backend
        $sql_students_temp = "SELECT s.id AS hocvien_id FROM lophoc_hocvien lhv JOIN hocvien s ON lhv.hocvien_id = s.id WHERE lhv.lophoc_id = $lophoc_id";
        $res_std_temp = mysqli_query($conn, $sql_students_temp);
        $list_students_active = [];
        while ($std = mysqli_fetch_assoc($res_std_temp)) {
            $list_students_active[] = intval($std['hocvien_id']);
        }

        foreach ($_POST['buoihoc_ids'] as $buoihoc_id) {
            $buoihoc_id = intval($buoihoc_id);
            $ngay_thuc_te = isset($mapping_ngay_hoc[$buoihoc_id]) ? $mapping_ngay_hoc[$buoihoc_id] : '';
            
            // Chặn xử lý dữ liệu của ngày tương lai trên Backend để đảm bảo bảo mật
            if ($ngay_thuc_te > $today) {
                continue;
            }
            
            foreach ($list_students_active as $hocvien_id) {
                // Kiểm tra xem có tích chọn trạng thái nào không
                $status = isset($_POST['diemdanh'][$hocvien_id][$buoihoc_id]) ? mysqli_real_escape_string($conn, $_POST['diemdanh'][$hocvien_id][$buoihoc_id]) : '';
                $note = isset($_POST['ghichu'][$hocvien_id][$buoihoc_id]) ? mysqli_real_escape_string($conn, trim($_POST['ghichu'][$hocvien_id][$buoihoc_id])) : '';
                
                if (empty($status)) {
                    // Nếu không có trạng thái nào được tích -> Thực hiện XÓA bản ghi điểm danh
                    $sql_delete = "DELETE FROM diem_danh WHERE lophoc_id = $lophoc_id AND hocvien_id = $hocvien_id AND (lichhoc_id = $buoihoc_id OR ngay_diem_danh = '$ngay_thuc_te')";
                    mysqli_query($conn, $sql_delete);
                } else {
                    // Nếu có trạng thái -> Tiến hành lưu hoặc cập nhật bản ghi cũ
                    $sql_save = "INSERT INTO diem_danh (lophoc_id, hocvien_id, lichhoc_id, ngay_diem_danh, trang_thai, ghi_chu) 
                                 VALUES ($lophoc_id, $hocvien_id, $buoihoc_id, " . ($ngay_thuc_te ? "'$ngay_thuc_te'" : "NULL") . ", '$status', '$note')
                                 ON DUPLICATE KEY UPDATE 
                                    lichhoc_id = $buoihoc_id,
                                    trang_thai = '$status', 
                                    ghi_chu = '$note'";
                    mysqli_query($conn, $sql_save);
                }
            }
        }
        echo "<div class='alert alert-success m-3'><i class='fas fa-check-circle mr-1'></i> Đã cập nhật và lưu kết quả điểm danh thành công!</div>";
    }
}

// 5. LẤY DANH SÁCH HỌC VIÊN THUỘC LỚP
$sql_students = "SELECT s.id AS hocvien_id, s.name AS hocvien_name, s.sdt
                 FROM lophoc_hocvien lhv
                 JOIN hocvien s ON lhv.hocvien_id = s.id
                 WHERE lhv.lophoc_id = $lophoc_id
                 ORDER BY s.name ASC";
$res_students = mysqli_query($conn, $sql_students);

// 6. TRÍCH XUẤT MA TRẬN DỮ LIỆU ĐIỂM DANH
$matrix_dd = [];
$sql_get_dd = "SELECT hocvien_id, lichhoc_id, ngay_diem_danh, trang_thai, ghi_chu FROM diem_danh WHERE lophoc_id = $lophoc_id";
$res_get_dd = mysqli_query($conn, $sql_get_dd);
if ($res_get_dd) {
    while ($dd_row = mysqli_fetch_assoc($res_get_dd)) {
        $data_item = [
            'status' => $dd_row['trang_thai'],
            'note' => $dd_row['ghi_chu']
        ];
        if (!empty($dd_row['lichhoc_id'])) {
            $matrix_dd[$dd_row['hocvien_id']][$dd_row['lichhoc_id']] = $data_item;
        }
        if (!empty($dd_row['ngay_diem_danh'])) {
            $matrix_dd[$dd_row['hocvien_id']][$dd_row['ngay_diem_danh']] = $data_item;
        }
    }
}
?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">📅 Bảng điểm danh lớp: <span class="text-primary"><?= htmlspecialchars($lophoc['name']) ?></span></h1>
        <a href="../dd/diemdanh_quanly.php" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Quay lại danh sách lớp
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body bg-white py-3 border-left-primary">
            <span class="text-muted">Giảng viên phụ trách: <strong><?= $lophoc['ten_giangvien'] ? htmlspecialchars($lophoc['ten_giangvien']) : 'Chưa phân công' ?></strong></span>
            <span class="mx-3">|</span>
            <span class="text-muted">Tổng số buổi học: <strong><?= count($cac_ngay_hoc) ?> buổi</strong></span>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary text-white">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-calendar-check mr-2"></i>Ma trận điểm danh chi tiết theo lịch học</h6>
        </div>
        <div class="card-body bg-white p-0">
            <?php if (count($cac_ngay_hoc) == 0): ?>
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-calendar-times fa-3x mb-3 text-gray-400"></i>
                    <p>Lớp học này chưa được thiết lập lịch học trong bảng <strong>lichhoc</strong>!</p>
                </div>
            <?php elseif (mysqli_num_rows($res_students) == 0): ?>
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-user-slash fa-3x mb-3 text-gray-400"></i>
                    <p>Lớp học này hiện chưa có học viên nào.</p>
                </div>
            <?php else: ?>
                <form method="POST" action="?lophoc_id=<?= $lophoc_id ?>">
                    <div class="table-scroll">
                        <table class="table table-bordered table-hover bg-white text-center align-middle mb-0" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr class="bg-light text-dark">
                                    <th class="text-left sticky-col-1" style="min-width: 210px; width: 210px; vertical-align: middle;">Họ và tên học viên</th>
                                    <th class="text-left sticky-col-2" style="min-width: 130px; width: 130px; vertical-align: middle;">Số điện thoại</th>
                                    
                                    <?php foreach ($cac_ngay_hoc as $index => $lich): 
                                        $is_future = ($lich['ngayhoc'] > $today); // Biến kiểm tra ngày tương lai
                                    ?>
                                        <th style="min-width: 200px; background-color: #f8f9fc; vertical-align: middle; <?= $is_future ? 'opacity: 0.5;' : '' ?>">
                                            <input type="hidden" name="buoihoc_ids[]" value="<?= $lich['id'] ?>">
                                            <span class="badge <?= $is_future ? 'badge-light text-muted' : 'badge-secondary' ?> mb-1">Buổi <?= $index + 1 ?></span><br>
                                            <small class="font-weight-bold text-dark"><?= date('d/m/Y', strtotime($lich['ngayhoc'])) ?></small>
                                            <?php if($is_future): ?>
                                                <br><small class="text-danger font-italic" style="font-size: 70%;">(Chưa diễn ra)</small>
                                            <?php endif; ?>
                                        </th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php mysqli_data_seek($res_students, 0); 
                                while ($student = mysqli_fetch_assoc($res_students)): 
                                    $hv_id = $student['hocvien_id'];
                                ?>
                                    <tr class="bg-white">
                                        <td class="text-left font-weight-bold text-dark sticky-col-1" style="vertical-align: middle;">
                                            <?= htmlspecialchars($student['hocvien_name']) ?>
                                        </td>
                                        <td class="text-left text-muted small sticky-col-2" style="vertical-align: middle;">
                                            <?= htmlspecialchars($student['sdt'] ? $student['sdt'] : 'Chưa có') ?>
                                        </td>

                                        <?php foreach ($cac_ngay_hoc as $lich): 
                                            $buoihoc_id = $lich['id'];
                                            $ngay_chuoi = $lich['ngayhoc'];
                                            $is_future = ($ngay_chuoi > $today); // Kiểm tra xem buổi học thuộc về tương lai không
                                            
                                            $saved_status = '';
                                            $saved_note = '';
                                            
                                            if (isset($matrix_dd[$hv_id][$buoihoc_id])) {
                                                $saved_status = $matrix_dd[$hv_id][$buoihoc_id]['status'];
                                                $saved_note = $matrix_dd[$hv_id][$buoihoc_id]['note'];
                                            } elseif (isset($matrix_dd[$hv_id][$ngay_chuoi])) {
                                                $saved_status = $matrix_dd[$hv_id][$ngay_chuoi]['status'];
                                                $saved_note = $matrix_dd[$hv_id][$ngay_chuoi]['note'];
                                            }
                                        ?>
                                            <td style="vertical-align: middle; <?= $is_future ? 'background-color: #fcfcfc; opacity: 0.6;' : '' ?>">
                                                <div class="d-flex flex-column align-items-center">
                                                    <div class="d-flex justify-content-center align-items-center mb-2">
                                                        
                                                        <label class="mx-1 my-0 px-2 rounded border btn-outline-success <?php echo ($saved_status == 'V') ? 'bg-success text-white' : ''; ?> <?= $is_future ? 'disabled' : '' ?>" title="Có mặt" style="<?= $is_future ? 'cursor: not-allowed;' : 'cursor: pointer;' ?> height: 28px; display: flex; align-items: center; justify-content: center; white-space: nowrap;">
                                                            <input type="radio" name="diemdanh[<?= $hv_id ?>][<?= $buoihoc_id ?>]" value="V" <?php echo ($saved_status == 'V') ? 'checked' : ''; ?> <?= $is_future ? 'disabled' : '' ?> style="display:none;" onchange="updateStyle(this)" onclick="toggleRadio(this)">
                                                            <span class="font-weight-bold" style="font-size: 0.75rem;">Có mặt</span>
                                                        </label>

                                                        <label class="mx-1 my-0 px-2 rounded border btn-outline-warning <?php echo ($saved_status == 'M') ? 'bg-warning text-white' : ''; ?> <?= $is_future ? 'disabled' : '' ?>" title="Đi muộn" style="<?= $is_future ? 'cursor: not-allowed;' : 'cursor: pointer;' ?> height: 28px; display: flex; align-items: center; justify-content: center; white-space: nowrap;">
                                                            <input type="radio" name="diemdanh[<?= $hv_id ?>][<?= $buoihoc_id ?>]" value="M" <?php echo ($saved_status == 'M') ? 'checked' : ''; ?> <?= $is_future ? 'disabled' : '' ?> style="display:none;" onchange="updateStyle(this)" onclick="toggleRadio(this)">
                                                            <span class="font-weight-bold" style="font-size: 0.75rem;">Muộn</span>
                                                        </label>

                                                        <label class="mx-1 my-0 px-2 rounded border btn-outline-danger <?php echo ($saved_status == 'X') ? 'bg-danger text-white' : ''; ?> <?= $is_future ? 'disabled' : '' ?>" title="Vắng mặt" style="<?= $is_future ? 'cursor: not-allowed;' : 'cursor: pointer;' ?> height: 28px; display: flex; align-items: center; justify-content: center; white-space: nowrap;">
                                                            <input type="radio" name="diemdanh[<?= $hv_id ?>][<?= $buoihoc_id ?>]" value="X" <?php echo ($saved_status == 'X') ? 'checked' : ''; ?> <?= $is_future ? 'disabled' : '' ?> style="display:none;" onchange="updateStyle(this)" onclick="toggleRadio(this)">
                                                            <span class="font-weight-bold" style="font-size: 0.75rem;">Vắng</span>
                                                        </label>
                                                    </div>

                                                    <div class="w-100 px-1">
                                                        <input type="text" name="ghichu[<?= $hv_id ?>][<?= $buoihoc_id ?>]" value="<?= htmlspecialchars($saved_note) ?>" <?= $is_future ? 'disabled' : '' ?> class="form-control form-control-sm text-center border-gray-300" placeholder="<?= $is_future ? 'Khóa...' : 'Lý do...' ?>" style="font-size: 0.75rem; height: 26px; padding: 2px 5px; border-radius: 4px;">
                                                    </div>
                                                </div>
                                            </td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="text-right p-3">
                        <button type="submit" name="btnLuuDiemDanh" class="btn btn-primary btn-lg px-5 font-weight-bold shadow">
                            <i class="fas fa-save mr-2"></i> Lưu kết quả điểm danh
                        </button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Hàm xử lý việc nhấn nút lần thứ 2 để hủy điểm danh (Uncheck)
function toggleRadio(radio) {
    if (radio.dataset.wasChecked === 'true') {
        radio.checked = false;
        radio.dataset.wasChecked = 'false';
        
        var container = radio.closest('.d-flex');
        var labels = container.querySelectorAll('label');
        labels.forEach(function(label) {
            label.classList.remove('bg-success', 'bg-warning', 'bg-danger', 'text-white');
        });
    } else {
        var container = radio.closest('.d-flex');
        var siblings = container.querySelectorAll('input[type="radio"]');
        siblings.forEach(function(sib) {
            sib.dataset.wasChecked = 'false';
        });
        radio.dataset.wasChecked = 'true';
    }
}

// Hàm cập nhật màu nền hiển thị ban đầu khi thay đổi lựa chọn
function updateStyle(radio) {
    var container = radio.closest('.d-flex');
    var labels = container.querySelectorAll('label');
    
    labels.forEach(function(label) {
        label.classList.remove('bg-success', 'bg-warning', 'bg-danger', 'text-white');
    });

    if (radio.checked) {
        if (radio.value === 'V') {
            radio.parentElement.classList.add('bg-success', 'text-white');
        } else if (radio.value === 'M') {
            radio.parentElement.classList.add('bg-warning', 'text-white');
        } else if (radio.value === 'X') {
            radio.parentElement.classList.add('bg-danger', 'text-white');
        }
    }
}

// Đoạn script tự động gán dữ liệu ban đầu cho việc nhận diện click hủy chọn khi tải trang xong
document.addEventListener("DOMContentLoaded", function() {
    var radios = document.querySelectorAll('input[type="radio"]');
    allowed_radios = Array.from(radios).filter(radio => !radio.disabled);
    allowed_radios.forEach(function(radio) {
        if (radio.checked) {
            radio.dataset.wasChecked = 'true';
        } else {
            radio.dataset.wasChecked = 'false';
        }
    });
});
</script>

<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php');
?>