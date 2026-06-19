<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

// 1. Thống kê số lượng tổng quan
$total_students = 0;
$res_st = mysqli_query($conn, "SELECT COUNT(id) AS total FROM hocvien");
if ($res_st) { $row = mysqli_fetch_assoc($res_st); $total_students = $row['total']; }

// Đếm số lượng giảng viên (users có role = 2)
$total_teachers = 0;
$res_tc = mysqli_query($conn, "SELECT COUNT(id) AS total FROM users WHERE role = 2");
if ($res_tc) { $row = mysqli_fetch_assoc($res_tc); $total_teachers = $row['total']; }

$total_classes = 0;
$res_cl = mysqli_query($conn, "SELECT COUNT(id) AS total FROM lophoc");
if ($res_cl) { $row = mysqli_fetch_assoc($res_cl); $total_classes = $row['total']; }

// 2. Tính toán tỷ lệ học viên đã hoàn thành học phí (hocphi_id = 3 tương ứng "Đã đóng")
$paid_students = 0;
$res_pay = mysqli_query($conn, "SELECT COUNT(id) AS total FROM hocvien WHERE hocphi_id = 3");
if ($res_pay) { $row = mysqli_fetch_assoc($res_pay); $paid_students = $row['total']; }
$payment_percentage = ($total_students > 0) ? round(($paid_students / $total_students) * 100) : 0;

// 3. Thống kê số lượng học viên phân bổ theo trạng thái đóng học phí
$count_chua_dong = 0; $count_mot_phan = 0; $count_da_dong = 0;
$res_status = mysqli_query($conn, "SELECT hocphi_id, COUNT(id) as total FROM hocvien GROUP BY hocphi_id");
if ($res_status) {
    while($r = mysqli_fetch_assoc($res_status)) {
        if($r['hocphi_id'] == 1) $count_chua_dong = $r['total'];
        if($r['hocphi_id'] == 2) $count_mot_phan = $r['total'];
        if($r['hocphi_id'] == 3) $count_da_dong = $r['total'];
    }
}
?>

<div class="container-fluid px-4" style="background-color: #f8f9fc; min-height: 100vh; padding-top: 24px;">
    
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 font-weight-bold text-gray-900">Báo cáo Thống kê Trung tâm</h1>
            <p class="text-muted small mb-0">Hệ thống quản lý dữ liệu đào tạo và phân tích tỷ lệ chuyên cần chuyên nghiệp</p>
        </div>
        <button onclick="window.print();" class="btn btn-white shadow-sm border font-weight-bold px-3 py-2 text-gray-700" style="border-radius: 10px; background: white;">
            <i class="fas fa-print mr-2 text-primary"></i> Xuất bản báo cáo
        </button>
    </div>

    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card custom-card shadow-sm py-2" style="border-left: 4px solid #4e73df !important;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Tổng học viên</div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800"><?= number_format($total_students) ?> <span class="text-xs font-weight-normal text-muted">Học viên</span></div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-shape"><i class="fas fa-user-graduate text-primary"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card custom-card shadow-sm py-2" style="border-left: 4px solid #1cc88a !important;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Đội ngũ Giảng viên</div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800"><?= number_format($total_teachers) ?> <span class="text-xs font-weight-normal text-muted">Giảng viên</span></div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-shape"><i class="fas fa-chalkboard-teacher text-success"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card custom-card shadow-sm py-2" style="border-left: 4px solid #36b9cc !important;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Hoàn thành học phí</div>
                            <div class="row no-gutters align-items-center mt-1">
                                <div class="col-auto">
                                    <div class="h4 mb-0 mr-3 font-weight-bold text-gray-800"><?= $payment_percentage ?>%</div>
                                </div>
                                <div class="col">
                                    <div class="progress progress-sm" style="height: 6px;">
                                        <div class="progress-bar bg-info" role="progressbar" style="width: <?= $payment_percentage ?>%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-shape"><i class="fas fa-credit-card text-info"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card custom-card shadow-sm py-2" style="border-left: 4px solid #f6c23e !important;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Lớp đang vận hành</div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800"><?= number_format($total_classes) ?> <span class="text-xs font-weight-normal text-muted">Lớp học</span></div>
                        </div>
                        <div class="col-auto">
                            <div class="icon-shape"><i class="fas fa-box text-warning"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="card custom-card shadow-sm h-100">
                <div class="card-header bg-white py-3 border-0 d-flex align-items-center justify-content-between">
                    <h5 class="m-0 font-weight-bold text-gray-800"><i class="fas fa-list-ol text-primary mr-2"></i>Sĩ số & Tỷ lệ chuyên cần thực tế</h5>
                    <span class="badge badge-soft-primary px-3 py-2 font-weight-bold" style="border-radius: 20px;">Thời gian thực</span>
                </div>
                <div class="card-body pt-0">
                    <div class="table-responsive">
                        <table class="table table-modern" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th width="12%">Mã Lớp</th>
                                    <th width="28%">Tên Lớp Học</th>
                                    <th width="22%">Sĩ số thực tế</th>
                                    <th width="38%">Chuyên cần thực tế (Có mặt / Muộn / Vắng)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Truy vấn lấy danh sách lớp học và tính tổng số học viên hiện tại của lớp từ bảng lophoc_hocvien
                                $sql_cl_stat = "SELECT lh.id, lh.name, COUNT(lh_hv.hocvien_id) AS siso 
                                                FROM lophoc lh 
                                                LEFT JOIN lophoc_hocvien lh_hv ON lh.id = lh_hv.lophoc_id 
                                                GROUP BY lh.id";
                                $res_cl_stat = mysqli_query($conn, $sql_cl_stat);
                                
                                if($res_cl_stat && mysqli_num_rows($res_cl_stat) > 0) {
                                    while($row_cl = mysqli_fetch_assoc($res_cl_stat)) {
                                        $lophoc_id = $row_cl['id'];
                                        $siso_hien_tai = $row_cl['siso'];
                                        $percentage_filled = round(($siso_hien_tai / 15) * 100);
                                        
                                        // Đếm số lượt dựa trên các ký tự 'V', 'M', 'X' trong bảng diem_danh của lớp này
                                        $di_hoc = 0; $di_muon = 0; $vang_mat = 0;
                                        
                                        $sql_dd = "SELECT trang_thai, COUNT(id) AS sub_total 
                                                   FROM diem_danh 
                                                   WHERE lophoc_id = $lophoc_id 
                                                   GROUP BY trang_thai";
                                        $res_dd = mysqli_query($conn, $sql_dd);
                                        
                                        if($res_dd) {
                                            while($row_dd = mysqli_fetch_assoc($res_dd)) {
                                                if($row_dd['trang_thai'] == 'V') $di_hoc = $row_dd['sub_total'];
                                                if($row_dd['trang_thai'] == 'M') $di_muon = $row_dd['sub_total'];
                                                if($row_dd['trang_thai'] == 'X') $vang_mat = $row_dd['sub_total'];
                                            }
                                        }
                                        
                                        $tong_luot_dd = $di_hoc + $di_muon + $vang_mat;
                                        
                                        // Quy đổi ra tỷ lệ phần trăm hiển thị trên thanh tiến trình gộp
                                        if($tong_luot_dd > 0) {
                                            $pct_present = round(($di_hoc / $tong_luot_dd) * 100);
                                            $pct_late    = round(($di_muon / $tong_luot_dd) * 100);
                                            $pct_absent  = 100 - $pct_present - $pct_late;
                                        } else {
                                            $pct_present = $pct_late = $pct_absent = 0;
                                        }
                                        ?>
                                        <tr>
                                            <td class="font-weight-bold text-primary">#<?= $lophoc_id ?></td>
                                            <td class="font-weight-bold text-gray-900"><?= htmlspecialchars($row_cl['name']) ?></td>
                                            <td>
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <span class="small font-weight-bold text-dark"><?= $siso_hien_tai ?> / 15 Bạn</span>
                                                    <span class="text-muted small" style="font-size: 11px;"><?= $percentage_filled ?>%</span>
                                                </div>
                                                <div class="progress" style="height: 6px;">
                                                    <div class="progress-bar bg-primary" role="progressbar" style="width: <?= $percentage_filled ?>%"></div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if($tong_luot_dd > 0): ?>
                                                    <div class="progress-stacked-custom mb-1">
                                                        <div class="progress-bar bg-success" role="progressbar" style="width: <?= $pct_present ?>%" title="Có mặt: <?= $di_hoc ?> lượt"><?= $pct_present ?>%</div>
                                                        <div class="progress-bar bg-warning text-dark" role="progressbar" style="width: <?= $pct_late ?>%" title="Muộn: <?= $di_muon ?> lượt"><?= $pct_late ?>%</div>
                                                        <div class="progress-bar bg-danger" role="progressbar" style="width: <?= $pct_absent ?>%" title="Vắng: <?= $vang_mat ?> lượt"><?= $pct_absent ?>%</div>
                                                    </div>
                                                    <div class="d-flex justify-content-between text-muted" style="font-size: 11px; letter-spacing: 0.2px;">
                                                        <span><i class="fas fa-circle text-success mr-1" style="font-size: 8px;"></i>Có mặt: <b><?= $di_hoc ?></b></span>
                                                        <span><i class="fas fa-circle text-warning mr-1" style="font-size: 8px;"></i>Muộn: <b><?= $di_muon ?></b></span>
                                                        <span><i class="fas fa-circle text-danger mr-1" style="font-size: 8px;"></i>Vắng: <b><?= $vang_mat ?></b></span>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="badge badge-soft-secondary py-1 px-2 text-xs" style="border-radius: 6px;"><i class="fas fa-calendar-minus mr-1"></i> Chưa có dữ liệu điểm danh</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='4' class='text-center py-4 text-muted'>Không tìm thấy dữ liệu lớp học nào trên hệ thống</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card custom-card shadow-sm h-100">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="m-0 font-weight-bold text-gray-800"><i class="fas fa-chart-pie text-success mr-2"></i>Trạng thái học phí</h5>
                </div>
                <div class="card-body pt-0 d-flex flex-column justify-content-between">
                    <div>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small font-weight-bold text-gray-700"><i class="fas fa-check-circle text-success mr-1"></i> Đã hoàn thành 100%</span>
                                <span class="badge badge-soft-success font-weight-bold"><?= $count_da_dong ?> Học viên</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: <?= ($total_students > 0) ? ($count_da_dong/$total_students)*100 : 0 ?>%"></div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small font-weight-bold text-gray-700"><i class="fas fa-adjust text-info mr-1"></i> Mới đóng một phần</span>
                                <span class="badge badge-soft-info font-weight-bold"><?= $count_mot_phan ?> Học viên</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-info" role="progressbar" style="width: <?= ($total_students > 0) ? ($count_mot_phan/$total_students)*100 : 0 ?>%"></div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small font-weight-bold text-gray-700"><i class="fas fa-exclamation-circle text-danger mr-1"></i> Còn nợ / Chưa đóng</span>
                                <span class="badge badge-soft-danger font-weight-bold"><?= $count_chua_dong ?> Học viên</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-danger" role="progressbar" style="width: <?= ($total_students > 0) ? ($count_chua_dong/$total_students)*100 : 0 ?>%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <hr class="my-3" style="border-top: 1px dashed #e2e8f0;">
                        <div class="p-3 rounded text-center small text-muted font-weight-bold" style="background-color: #f8f9fc; border: 1px dashed #cbd5e1;">
                            <i class="fas fa-shield-alt text-primary mr-1"></i> Đồng bộ dữ liệu kế toán tự động.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card custom-card shadow-sm">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="m-0 font-weight-bold text-gray-800"><i class="fas fa-calendar-alt text-warning mr-2"></i>Mật độ vận hành phòng học trong tuần</h5>
                </div>
                <div class="card-body pt-0">
                    <p class="text-muted small mb-3">Tình trạng điều phối phòng và lịch hoạt động cố định của trung tâm IELTS:</p>
                    <div class="row text-center font-weight-bold">
                        <div class="col m-2 p-0"><div class="day-pill shadow-sm">Thứ 2<br><span class="badge badge-soft-primary mt-2 px-3">4 Lớp / Ngày</span></div></div>
                        <div class="col m-2 p-0"><div class="day-pill shadow-sm">Thứ 3<br><span class="badge badge-soft-success mt-2 px-3">4 Lớp / Ngày</span></div></div>
                        <div class="col m-2 p-0"><div class="day-pill shadow-sm">Thứ 4<br><span class="badge badge-soft-primary mt-2 px-3">4 Lớp / Ngày</span></div></div>
                        <div class="col m-2 p-0"><div class="day-pill shadow-sm">Thứ 5<br><span class="badge badge-soft-success mt-2 px-3">4 Lớp / Ngày</span></div></div>
                        <div class="col m-2 p-0"><div class="day-pill shadow-sm">Thứ 6<br><span class="badge badge-soft-primary mt-2 px-3">4 Lớp / Ngày</span></div></div>
                        <div class="col m-2 p-0"><div class="day-pill shadow-sm">Thứ 7<br><span class="badge badge-soft-success mt-2 px-3">4 Lớp / Ngày</span></div></div>
                        <div class="col m-2 p-0"><div class="day-pill shadow-sm" style="background-color: #f1f5f9; opacity: 0.7;">Chủ Nhật<br><span class="badge badge-secondary mt-2 px-3">Nghỉ tuần</span></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php');
?>