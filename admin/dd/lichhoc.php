<?php
// Bật hiển thị lỗi PHP để bẫy lỗi chính xác
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Kết nối database phục vụ cho Giao diện
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

// Include header hệ thống
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
?>
<link rel="stylesheet" href="../css/custom.css">

<?php
$month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('m');
$year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');

$firstDayOfMonth = mktime(0, 0, 0, $month, 1, $year);
$numberDays = date('t', $firstDayOfMonth);
$dayOfWeek = date('w', $firstDayOfMonth); 

if (isset($_POST['btnLuuDanhGia'])) {
    $lichhoc_id = intval($_POST['eval_lichhoc_id']);
    $chu_de = mysqli_real_escape_string($conn, trim($_POST['chu_de']));
    $bai_tap = mysqli_real_escape_string($conn, trim($_POST['bai_tap']));
    $ghi_chu = mysqli_real_escape_string($conn, trim($_POST['ghi_chu']));

    $sql_save_eval = "INSERT INTO danh_gia_buoi_hoc (lichhoc_id, chu_de, bai_tap, ghi_chu) 
                      VALUES ($lichhoc_id, '$chu_de', '$bai_tap', '$ghi_chu')
                      ON DUPLICATE KEY UPDATE chu_de = '$chu_de', bai_tap = '$bai_tap', ghi_chu = '$ghi_chu'";
    mysqli_query($conn, $sql_save_eval);
    echo "<script>alert('Đã lưu thông tin đánh giá buổi học thành công!'); window.location.href='?month=$month&year=$year';</script>";
}

// NHẬN DỮ LIỆU BỘ LỌC TỪ URL (GET)
$f_lophoc = isset($_GET['f_lophoc']) ? intval($_GET['f_lophoc']) : 0;
$f_phonghoc = isset($_GET['f_phonghoc']) ? intval($_GET['f_phonghoc']) : 0;
$f_cahoc = isset($_GET['f_cahoc']) ? intval($_GET['f_cahoc']) : 0;

// Lấy danh sách để điền vào bộ lọc và modal thêm lịch
$classes = mysqli_query($conn, "SELECT id, name FROM lophoc ORDER BY name ASC");
$rooms = mysqli_query($conn, "SELECT id, ten_phong FROM phonghoc ORDER BY ten_phong ASC");
$shifts = mysqli_query($conn, "SELECT id, name FROM cahoc WHERE status = 'Active' ORDER BY id ASC");

// TÍCH HỢP ĐIỀU KIỆN BỘ LỌC VÀO SQL
$sql_filter_query = "";
if ($f_lophoc > 0) $sql_filter_query .= " AND lc.lophoc_id = $f_lophoc";
if ($f_phonghoc > 0) $sql_filter_query .= " AND lc.phonghoc_id = $f_phonghoc";
if ($f_cahoc > 0) $sql_filter_query .= " AND lc.cahoc_id = $f_cahoc";

$calendarData = [];
$sql_calendar = "SELECT lc.id as lich_id, lc.ngayhoc, lh.name as ten_lop, ph.ten_phong, ch.name as ten_ca
                 FROM lichhoc lc 
                 JOIN lophoc lh ON lc.lophoc_id = lh.id 
                 LEFT JOIN phonghoc ph ON lc.phonghoc_id = ph.id
                 LEFT JOIN cahoc ch ON lc.cahoc_id = ch.id
                 WHERE MONTH(lc.ngayhoc) = '$month' AND YEAR(lc.ngayhoc) = '$year' $sql_filter_query
                 ORDER BY ch.id ASC";

$res_calendar = mysqli_query($conn, $sql_calendar);
while($row = mysqli_fetch_assoc($res_calendar)) {
    $calendarData[$row['ngayhoc']][] = $row;
}

$todayDate = date('Y-m-d');
?>

<div class="container-fluid">

    <div class="card shadow mb-4">
        <div class="card-header py-2 bg-light d-flex align-items-center">
            <h6 class="m-0 font-weight-bold text-secondary text-uppercase" style="font-size: 0.85rem;">
                <i class="fas fa-filter mr-1"></i> Bộ lọc hiển thị lịch
            </h6>
        </div>
        <div class="card-body py-3">
            <form method="GET" action="" class="form-row align-items-end">
                <input type="hidden" name="month" value="<?= $month ?>">
                <input type="hidden" name="year" value="<?= $year ?>">

                <div class="col-md-3 mb-3 mb-md-0">
                    <label class="small font-weight-bold text-secondary d-block mb-1">
                        <i class="fas fa-graduation-cap mr-1"></i>Theo Lớp Học
                    </label>
                    <select name="f_lophoc" class="form-control form-control-sm">
                        <option value="0">-- Tất cả các lớp --</option>
                        <?php mysqli_data_seek($classes, 0); while($lop = mysqli_fetch_assoc($classes)): ?>
                            <option value="<?= $lop['id'] ?>" <?= $f_lophoc == $lop['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($lop['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-3 mb-3 mb-md-0">
                    <label class="small font-weight-bold text-secondary d-block mb-1">
                        <i class="fas fa-door-open mr-1"></i>Theo Phòng Học
                    </label>
                    <select name="f_phonghoc" class="form-control form-control-sm">
                        <option value="0">-- Tất cả các phòng --</option>
                        <?php mysqli_data_seek($rooms, 0); while($phong = mysqli_fetch_assoc($rooms)): ?>
                            <option value="<?= $phong['id'] ?>" <?= $f_phonghoc == $phong['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($phong['ten_phong']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-3 mb-3 mb-md-0">
                    <label class="small font-weight-bold text-secondary d-block mb-1">
                        <i class="fas fa-clock mr-1"></i>Theo Ca Học
                    </label>
                    <select name="f_cahoc" class="form-control form-control-sm">
                        <option value="0">-- Tất cả các ca --</option>
                        <?php mysqli_data_seek($shifts, 0); while($ca = mysqli_fetch_assoc($shifts)): ?>
                            <option value="<?= $ca['id'] ?>" <?= $f_cahoc == $ca['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($ca['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-3 mb-0 d-flex align-items-center">
                    <button type="submit" class="btn btn-sm btn-success px-3 font-weight-bold shadow-sm d-inline-flex align-items-center justify-content-center" style="height: calc(1.5em + 0.5rem + 2px);">
                        <i class="fas fa-search fa-sm mr-1"></i> Lọc lịch
                    </button>
                    <?php if($f_lophoc > 0 || $f_phonghoc > 0 || $f_cahoc > 0): ?>
                        <a href="?month=<?= $month ?>&year=<?= $year ?>" class="btn btn-sm btn-secondary px-2 ml-2 shadow-sm d-inline-flex align-items-center justify-content-center" style="height: calc(1.5em + 0.5rem + 2px);" title="Xóa bộ lọc">
                            <i class="fas fa-sync-alt fa-sm mr-1"></i> Hủy
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0 font-weight-bold text-primary">Lịch Học & Phòng Tháng <?= $month ?>/<?= $year ?></h5>
            <div class="btn-group">
                <?php 
                  $url_ext = ($f_lophoc ? "&f_lophoc=$f_lophoc" : "") . ($f_phonghoc ? "&f_phonghoc=$f_phonghoc" : "") . ($f_cahoc ? "&f_cahoc=$f_cahoc" : "");
                ?>
                <a href="?month=<?= $month-1 < 1 ? 12 : $month-1 ?>&year=<?= $month-1 < 1 ? $year-1 : $year ?><?= $url_ext ?>" class="btn btn-sm btn-primary">Trước</a>
                <a href="?month=<?= $month+1 > 12 ? 1 : $month+1 ?>&year=<?= $month+1 > 12 ? $year+1 : $year ?><?= $url_ext ?>" class="btn btn-sm btn-primary">Sau</a>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table calendar-table m-0">
                <thead>
                    <tr class="text-center bg-dark text-white">
                        <th class="text-danger">CN</th><th>T2</th><th>T3</th><th>T4</th><th>T5</th><th>T6</th><th>T7</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                    <?php
                    for($i = 0; $i < $dayOfWeek; $i++) { echo "<td></td>"; }
                    for ($currentDay = 1; $currentDay <= $numberDays; $currentDay++) {
                        if ($dayOfWeek == 7) { $dayOfWeek = 0; echo "</tr><tr>"; }
                        $fullDate = $year . "-" . str_pad($month, 2, "0", STR_PAD_LEFT) . "-" . str_pad($currentDay, 2, "0", STR_PAD_LEFT);
                        $cellClass = ($fullDate === $todayDate) ? 'class="today-cell"' : '';
                    ?>
                        <td <?= $cellClass ?>>
                            <span class="day-number"><?= $currentDay ?></span>
                            <button type="button" class="btn btn-primary btn-sm btn-add-day" data-toggle="modal" data-target="#modalAdd" data-date="<?= $fullDate ?>"> + </button>
                            <div class="mt-2 text-wrap" style="max-height: 105px; overflow-y: auto;">
                                <?php if(isset($calendarData[$fullDate])): ?>
                                    <?php foreach($calendarData[$fullDate] as $item): 
                                        $isPassedOrToday = (strtotime($fullDate) <= strtotime($todayDate)) ? 'class-passed' : '';
                                    ?>
                                        <div class="class-item shadow-sm <?= $isPassedOrToday ?>" onclick="openEvaluationModal(<?= $item['lich_id'] ?>, event)">
                                            <b class="text-truncate" style="max-width: 82%"><?= $item['ten_lop'] ?></b>
                                            <span class="room-tag">🕒 <?= $item['ten_ca'] ? $item['ten_ca'] : 'Chưa xếp ca' ?></span>
                                            <span class="room-tag" style="border-top: none;">📍 <?= $item['ten_phong'] ? $item['ten_phong'] : 'Chưa chọn phòng' ?></span>
                                            
                                            <a href="lichhoc_xuly.php?delete_id=<?= $item['lich_id'] ?>" class="del-btn" onclick="event.stopPropagation(); return confirm('Xóa lịch?')">×</a>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </td>
                    <?php $dayOfWeek++; }
                    while ($dayOfWeek < 7) { echo "<td></td>"; $dayOfWeek++; }
                    ?>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEvaluation" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <form action="" method="POST" class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Thông Tin & Đánh Giá Buổi Học</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="eval_lichhoc_id" id="eval_lichhoc_id">
                
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label class="font-weight-bold text-dark">Tên lớp - Giáo viên phụ trách:</label>
                        <input type="text" id="eval_class_teacher" class="form-control bg-light" readonly style="font-weight: 500;">
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="font-weight-bold text-dark">Thông tin điểm danh buổi học:</label>
                        <div class="form-control bg-light h-auto py-2" id="eval_attendance_info" style="font-size: 0.9rem; min-height: 38px; line-height: 1.5;"></div>
                    </div>
                </div>
                <hr class="my-2">
                
                <div class="form-group">
                    <label class="font-weight-bold text-primary">Chủ đề bài học ngày hôm đó:</label>
                    <input type="text" name="chu_de" id="eval_chu_de" class="form-control" placeholder="Nhập tên bài học hoặc chủ đề giảng dạy..." required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-primary">Bài tập về nhà của buổi học:</label>
                    <textarea name="bai_tap" id="eval_bai_tap" class="form-control" rows="3" placeholder="Giao bài tập về nhà cho học viên..."></textarea>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-primary">Ghi chú thêm:</label>
                    <textarea name="ghi_chu" id="eval_ghi_chu" class="form-control" rows="2" placeholder="Nhận xét tinh thần học tập hoặc lưu ý đặc biệt khác..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary shadow" data-dismiss="modal">Đóng</button>
                <button type="submit" name="btnLuuDanhGia" class="btn btn-success shadow px-4"><i class="fas fa-save mr-1"></i> Lưu thông tin</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalAdd" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="lichhoc_xuly.php" method="POST" class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Xếp lịch ngày: <span id="display-date"></span></h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="ngayhoc" id="input-date">
                
                <div class="form-group">
                    <label>Chọn lớp học:</label>
                    <select name="lophoc_id" class="form-control" required>
                        <option value="">-- Chọn lớp --</option>
                        <?php mysqli_data_seek($classes, 0); while($c = mysqli_fetch_assoc($classes)): ?>
                            <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Chọn ca học:</label>
                    <select name="cahoc_id" class="form-control" required>
                        <option value="">-- Chọn ca --</option>
                        <?php mysqli_data_seek($shifts, 0); while($sh = mysqli_fetch_assoc($shifts)): ?>
                            <option value="<?= $sh['id'] ?>"><?= $sh['name'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Chọn phòng học:</label>
                    <select name="phonghoc_id" class="form-control" required>
                        <option value="">-- Chọn phòng --</option>
                        <?php mysqli_data_seek($rooms, 0); while($r = mysqli_fetch_assoc($rooms)): ?>
                            <option value="<?= $r['id'] ?>"><?= $r['ten_phong'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="save_lich" class="btn btn-primary btn-block">Lưu lịch học</button>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#modalAdd').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); 
        var date = button.data('date');
        $(this).find('#display-date').text(date);
        $(this).find('#input-date').val(date);
    });
});

function openEvaluationModal(lichId, event) {
    if(event) event.stopPropagation();

    $('#eval_lichhoc_id').val('');
    $('#eval_class_teacher').val('Đang tải...');
    $('#eval_attendance_info').html('Đang tải thông tin điểm danh...');
    $('#eval_chu_de').val('');
    $('#eval_bai_tap').val('');
    $('#eval_ghi_chu').val('');

    $.ajax({
        url: 'lichhoc_laythongtin.php', // Đã cập nhật sang tên file tiếng Việt mới
        type: 'GET',
        data: {
            action: 'get_class_info',
            lich_id: lichId
        },
        dataType: 'text',
        success: function(rawResponse) {
            try {
                var response = JSON.parse(rawResponse);
                if(response && response.status === 'success') {
                    $('#eval_lichhoc_id').val(lichId);
                    $('#eval_class_teacher').val(response.ten_lop + ' - ' + response.ten_giangvien);
                    $('#eval_attendance_info').html(response.attendance_html);
                    $('#eval_chu_de').val(response.chu_de);
                    $('#eval_bai_tap').val(response.bai_tap);
                    $('#eval_ghi_chu').val(response.ghi_chu);
                    
                    $('#modalEvaluation').modal('show');
                } else {
                    alert('LỖI SERVER: ' + (response.message ? response.message : 'Không xác định'));
                }
            } catch(e) {
                console.error("Dữ liệu lỗi từ Server:", rawResponse);
                alert("❌ LỖI HỆ THỐNG TRUY VẤN DỮ LIỆU:\n\n" + rawResponse);
            }
        },
        error: function(xhr, status, error) {
            alert('❌ LỖI KẾT NỐI SERVER (' + xhr.status + '):\n' + error);
        }
    });
}
</script>

<?php require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); ?>