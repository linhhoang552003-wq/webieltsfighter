<?php 
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');
if (!isset($conn) && isset($connect)) { $conn = $connect; }

// XỬ LÝ BIẾN TÌM KIẾM (FILTER) THEO THÁNG
$filter_thang = isset($_GET['thang']) ? intval($_GET['thang']) : 0;

/* TRUY VẤN CHUẨN HOÁ:
   - Tính tổng giới hạn (gioihan) bằng cách SUM(lh.gioihan) của các lớp học thuộc khóa.
   - Tính số học viên thực tế bằng cách đếm trực tiếp trên bảng lophoc_hocvien 
     ứng với các lớp thuộc khóa học đang xét (tránh hiện tượng nhân dòng khi JOIN).
*/
$sql_khoahoc = "SELECT kh.*, 
                IFNULL(SUM(lh.gioihan), 0) AS tong_gioihan,
                (
                    SELECT COUNT(*) 
                    FROM lophoc_hocvien lh_hv 
                    WHERE lh_hv.lophoc_id IN (SELECT id FROM lophoc WHERE khoahoc_id = kh.id)
                ) AS da_dang_ky
                FROM khoahoc kh
                LEFT JOIN lophoc lh ON kh.id = lh.khoahoc_id
                WHERE CURDATE() <= kh.hankhaigiang";

if ($filter_thang > 0) {
    $sql_khoahoc .= " AND MONTH(kh.khaigiang) = $filter_thang";
}

$sql_khoahoc .= " GROUP BY kh.id ORDER BY kh.khaigiang ASC";
$res_khoahoc = mysqli_query($conn, $sql_khoahoc);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch Khai Giảng - IELTS Fighter</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <link rel="stylesheet" href="../css/webstyle.css">
    <style>
        .date-box {
            background: #e1251b;
            color: white;
            text-align: center;
            padding: 8px;
            border-radius: 8px;
            width: 70px;
        }
        .date-box .month { font-size: 0.75rem; text-uppercase: uppercase; opacity: 0.9; }
        .date-box .day { font-size: 1.4rem; font-weight: bold; line-height: 1.1; }
        .badge-status { font-size: 0.8rem; padding: 6px 12px; border-radius: 50px; font-weight: bold; }
    </style>
</head>
<body>

    <?php include('header_hocvien.php'); ?>

    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="fw-bold text-dark text-uppercase section-title">LỊCH KHAI GIẢNG CÁC LỚP IELTS</h1>
            <p class="lead text-muted mt-3">Lộ trình bứt phá Band Score áp dụng phương pháp RIPL độc quyền tại cơ sở Hải Phòng.</p>
        </div>

        <div class="filter-box mb-5 p-4 bg-white rounded shadow-sm border-top border-danger border-3">
            <form action="" method="GET" class="row align-items-end justify-content-center">
                <div class="col-md-6 mb-3 mb-md-0">
                    <label class="fw-bold text-secondary mb-2"><i class="far fa-calendar-alt text-danger me-2"></i>Chọn tháng khai giảng</label>
                    <select class="form-select shadow-sm py-2" name="thang">
                        <option value="0">--- Tất cả các tháng ---</option>
                        <?php 
                        for($i = 1; $i <= 12; $i++) {
                            $selected = ($filter_thang == $i) ? 'selected' : '';
                            echo "<option value='$i' $selected>Tháng $i năm " . date('Y') . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-danger w-100 shadow-sm py-2 fw-bold">
                        <i class="fas fa-search me-2"></i> Lọc Lịch Học
                    </button>
                </div>
            </form>
        </div>

        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 bg-white">
                    <thead class="bg-light">
                        <tr>
                            <th width="12%" class="text-center py-3 text-secondary text-uppercase fs-6">Khai giảng</th>
                            <th width="38%" class="py-3 text-secondary text-uppercase fs-6">Khóa học / Lộ trình</th>
                            <th width="15%" class="text-center py-3 text-secondary text-uppercase fs-6">Trạng thái</th>
                            <th width="15%" class="text-center py-3 text-secondary text-uppercase fs-6">Hạn Đăng ký</th>
                            <th width="20%" class="text-center py-3 text-secondary text-uppercase fs-6">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if ($res_khoahoc && mysqli_num_rows($res_khoahoc) > 0) {
                            while($kh = mysqli_fetch_assoc($res_khoahoc)) {
                                $ngay_kg_db = isset($kh['khaigiang']) ? $kh['khaigiang'] : date('Y-m-d');
                                $date_obj = date_create($ngay_kg_db);
                                $day = date_format($date_obj, "d");
                                $month = date_format($date_obj, "m");

                                $display_hkg = !empty($kh['hankhaigiang']) ? date('d/m/Y', strtotime($kh['hankhaigiang'])) : 'Chưa cập nhật';

                                // --- LOGIC TÍNH TOÁN TRẠNG THÁI CHỖ TRỐNG ---
                                $tong_gioihan = intval($kh['tong_gioihan']);
                                $da_dang_ky   = intval($kh['da_dang_ky']);
                                
                                // Nếu khóa học đã có cấu hình lớp và số học viên đã nạp kín chỗ
                                if ($tong_gioihan > 0 && $da_dang_ky >= $tong_gioihan) {
                                    $is_full = true;
                                    $status_badge = '<span class="badge bg-secondary text-white badge-status"><i class="fas fa-ban me-1"></i> Hết chỗ</span>';
                                } else {
                                    $is_full = false;
                                    $con_lai = $tong_gioihan - $da_dang_ky;
                                    
                                    // Hiển thị chi tiết số slot còn trống nếu có thiết lập giới hạn học sinh
                                    $slot_text = ($tong_gioihan > 0) ? " (Còn $con_lai slot)" : "";
                                    $status_badge = '<span class="badge bg-success text-white badge-status"><i class="fas fa-check-circle me-1"></i> Còn chỗ'.$slot_text.'</span>';
                                }
                        ?>
                            <tr>
                                <td>
                                    <div class="d-flex justify-content-center">
                                        <div class="date-box">
                                            <div class="month">Tháng <?= $month ?></div>
                                            <div class="day"><?= $day ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-primary" style="font-size: 1.1rem; color: #005088 !important;"><?= htmlspecialchars($kh['name']) ?></div>
                                    <span class="badge bg-light text-secondary border mt-2 px-2 py-1"><i class="fas fa-map-marker-alt text-danger me-1"></i> 129 Trần Nguyên Hãn</span>
                                </td>
                                <td class="text-center">
                                    <?= $status_badge ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 fw-bold" style="font-size: 0.9rem;">
                                        <i class="far fa-clock me-1"></i> <?= $display_hkg ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php if ($is_full): ?>
                                        <button class="btn bg-secondary bg-opacity-10 text-secondary rounded-pill px-4 fw-bold border-0" disabled style="cursor: not-allowed;">
                                            <i class="fas fa-user-slash me-1"></i> Đầy lớp
                                        </button>
                                    <?php else: ?>
                                        <a href="tuvan.php?khoa=<?= urlencode($kh['name']) ?>" class="btn btn-danger rounded-pill px-4 fw-bold shadow-sm">
                                            <i class="fas fa-paper-plane me-1"></i> Đăng ký
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php 
                            }
                        } else {
                            echo '<tr><td colspan="5" class="text-center py-5 text-muted"><i class="fas fa-folder-open fa-2x mb-3 text-light"></i><br>Không có khóa học nào đang mở đăng ký.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>