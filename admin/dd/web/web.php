<?php
session_start();
require_once('C:\xampp\htdocs\Webluyenthi\db\connect.php');

// Kiểm tra trạng thái đăng nhập của học viên
$isLoggedIn = isset($_SESSION['student_logged_in']) && $_SESSION['student_logged_in'] === true;
$studentName = $isLoggedIn ? $_SESSION['student_name'] : "";

// --- KHỞI TẠO BIẾN CHỨA DỮ LIỆU THÔNG BÁO ---
$hasNotification = false;
$noti_ten_lop = "";
$noti_ten_gv = "";
$noti_diem_danh = "";
$noti_chu_de = "";
$noti_bai_tap = "";
$noti_ngay_hoc = "";
$noti_ca_hoc = "Đang cập nhật";
$noti_phong_hoc = "Đang cập nhật";
$noti_nhan_xet = "Giảng viên chưa để lại nhận xét.";

// Khởi tạo mảng lưu dữ liệu Đề kiểm tra
$data_giua_ky = ['status' => 'chua_co', 'diem' => null, 'so_cau' => ''];
$data_cuoi_ky = ['status' => 'chua_co', 'diem' => null, 'so_cau' => ''];

// Nếu học viên đã đăng nhập, tiến hành vớt dữ liệu mới nhất
if ($isLoggedIn) {
    $student_id = isset($_SESSION['student_id']) ? intval($_SESSION['student_id']) : 4; 

    // SQL CHUẨN HOÁ: An toàn và lấy đầy đủ các cột phòng học, ca học từ bảng lichhoc
    $sql_noti = "SELECT lh.id AS lophoc_id, lh.name AS ten_lop, u.name AS ten_giangvien, 
                        dg.chu_de, dg.bai_tap, lc.ngayhoc, dd.trang_thai,
                        lc.phonghoc_id, lc.cahoc_id, dg.id AS danh_gia_id
                 FROM danh_gia_buoi_hoc dg
                 JOIN lichhoc lc ON dg.lichhoc_id = lc.id
                 JOIN lophoc lh ON lc.lophoc_id = lh.id
                 JOIN lophoc_hocvien lhv ON lh.id = lhv.lophoc_id
                 LEFT JOIN users u ON lh.giangvien_id = u.id
                 LEFT JOIN diem_danh dd ON lc.id = dd.lichhoc_id AND dd.hocvien_id = $student_id
                 WHERE lhv.hocvien_id = $student_id
                 ORDER BY lc.ngayhoc DESC, lc.id DESC
                 LIMIT 1";

    $res_noti = mysqli_query($conn, $sql_noti);
    if ($res_noti && mysqli_num_rows($res_noti) > 0) {
        $row_noti = mysqli_fetch_assoc($res_noti);
        $hasNotification = true;
        
        $lophoc_id = intval($row_noti['lophoc_id']);
        $noti_ten_lop = $row_noti['ten_lop'];
        $noti_ten_gv = $row_noti['ten_giangvien'] ? $row_noti['ten_giangvien'] : "Đang cập nhật";
        $noti_chu_de = $row_noti['chu_de'] ? $row_noti['chu_de'] : "Chưa có nội dung";
        $noti_bai_tap = $row_noti['bai_tap'] ? $row_noti['bai_tap'] : "Không có bài tập";
        $noti_ngay_hoc = $row_noti['ngayhoc'] ? date('d/m/Y', strtotime($row_noti['ngayhoc'])) : "Chưa cập nhật";
        
        $noti_phong_hoc = $row_noti['phonghoc_id'] ? "Phòng " . $row_noti['phonghoc_id'] : "Chưa xếp phòng";
        $noti_ca_hoc = $row_noti['cahoc_id'] ? "Ca " . $row_noti['cahoc_id'] : "Chưa xếp ca";

        // Kiểm tra an toàn sự tồn tại của cột nhan_xet để tránh lỗi Fatal error
        $check_nx = mysqli_query($conn, "SHOW COLUMNS FROM `danh_gia_buoi_hoc` LIKE 'nhan_xet'");
        if(mysqli_num_rows($check_nx) > 0) {
            $dg_id = intval($row_noti['danh_gia_id']);
            $res_nx = mysqli_query($conn, "SELECT nhan_xet FROM danh_gia_buoi_hoc WHERE id = $dg_id");
            if($res_nx && mysqli_num_rows($res_nx) > 0) {
                $row_nx = mysqli_fetch_assoc($res_nx);
                if(!empty($row_nx['nhan_xet'])) $noti_nhan_xet = $row_nx['nhan_xet'];
            }
        }

        // Xử lý hiển thị trạng thái điểm danh đầy đủ màu sắc
        if ($row_noti['trang_thai'] !== null) {
            if (trim($row_noti['trang_thai']) === 'V') {
                $noti_diem_danh = '<span class="badge bg-danger-subtle text-danger border border-danger-subtle"><i class="fas fa-user-times me-1"></i>Vắng mặt</span>';
            } else {
                $noti_diem_danh = '<span class="badge bg-success-subtle text-success border border-success-subtle"><i class="fas fa-user-check me-1"></i>Có mặt</span>';
            }
        } else {
            $noti_diem_danh = '<span class="badge bg-warning-subtle text-warning border border-warning-subtle"><i class="fas fa-clock me-1"></i>Chưa điểm danh</span>';
        }

        // --- TRUY VẤN TÌNH TRẠNG ĐỀ KIỂM TRA THEO LỚP HỌC VÀ ĐIỂM SỐ ---
        $sql_kq = "SELECT dt.loai_de, kq.diem, kq.so_cau_dung, kq.tong_so_cau 
                   FROM dethi dt
                   LEFT JOIN ket_qua_thi kq ON dt.id = kq.dethi_id AND kq.student_id = $student_id
                   WHERE dt.lophoc_id = $lophoc_id";
        
        $res_kq = mysqli_query($conn, $sql_kq);
        if ($res_kq) {
            while ($row_kq = mysqli_fetch_assoc($res_kq)) {
                if ($row_kq['loai_de'] == 1 || $row_kq['loai_de'] == 'giua_ky') {
                    if ($row_kq['diem'] !== null) {
                        $data_giua_ky = [
                            'status' => 'da_lam', 
                            'diem' => $row_kq['diem'], 
                            'so_cau' => $row_kq['so_cau_dung'] . '/' . $row_kq['tong_so_cau']
                        ];
                    } else {
                        $data_giua_ky = ['status' => 'chua_lam', 'diem' => null, 'so_cau' => ''];
                    }
                }
                if ($row_kq['loai_de'] == 2 || $row_kq['loai_de'] == 'cuoi_ky') {
                    if ($row_kq['diem'] !== null) {
                        $data_cuoi_ky = [
                            'status' => 'da_lam', 
                            'diem' => $row_kq['diem'], 
                            'so_cau' => $row_kq['so_cau_dung'] . '/' . $row_kq['tong_so_cau']
                        ];
                    } else {
                        $data_cuoi_ky = ['status' => 'chua_lam', 'diem' => null, 'so_cau' => ''];
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IELTS Fighter - Landing Page</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../css/webstyle.css">
    
    <style>
        /* --- CSS CHO NÚT THÔNG BÁO TRÒN --- */
        .btn-notify-toggle {
            position: fixed;
            bottom: 95px; 
            right: 20px;
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background-color: #e12323; 
            color: #fff;
            border: none;
            z-index: 1050;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(225, 35, 35, 0.4);
            transition: transform 0.3s ease, background-color 0.3s ease;
        }
        .btn-notify-toggle:hover {
            transform: scale(1.1);
            color: #fff;
            background-color: #c71f1f;
        }
        .notify-pulse {
            position: absolute;
            top: 2px;
            right: 2px;
            width: 12px;
            height: 12px;
            background-color: #ffc107; 
            border-radius: 50%;
            border: 2px solid #e12323;
            animation: pulse-animation 1.5s infinite;
        }
        @keyframes pulse-animation {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(255, 193, 7, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 193, 7, 0); }
        }

        /* --- CSS CHO KHUNG NỘI DUNG THÔNG BÁO MỞ RỘNG --- */
        .floating-notify-box {
            position: fixed;
            bottom: 160px; 
            right: 20px;
            width: 360px; 
            max-height: 530px;
            overflow-y: auto;
            z-index: 1060;
            border-top: 4px solid #e12323 !important;
            border-radius: 12px !important;
            opacity: 0;
            transform: translateY(20px) scale(0.95);
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            pointer-events: none; 
        }
        .floating-notify-box.show {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }
        .info-item-row {
            display: flex;
            align-items: flex-start;
            margin-bottom: 8px;
            padding-bottom: 8px;
            border-bottom: 1px dashed #f1f5f9;
        }
        .info-item-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .info-icon-width {
            width: 24px;
            color: #64748b;
            text-align: center;
            margin-right: 8px;
            margin-top: 2px;
        }
        .shadow-xs {
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

    <?php include('header_hocvien.php'); ?>

    <section class="py-5 mt-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-5 mb-lg-0">
                    <p class="text-brand fw-bold text-uppercase mb-2" style="font-size: 14px; letter-spacing: 1px;">Hành trình chinh phục IELTS</p>
                    <h1 class="display-5 fw-bold text-dark mb-4" style="line-height: 1.2;">IELTS Fighter Hải Phòng</h1>
                    <p class="text-muted mb-4 fs-6">
                        <?php if($isLoggedIn): ?>
                            Chào mừng <strong><?php echo htmlspecialchars($studentName); ?></strong> quay trở lại! Bạn đã sẵn sàng chinh phục mục tiêu IELTS hôm nay chưa?
                        <?php else: ?>
                            Chúng tôi nỗ lực mỗi ngày để cùng các bạn chinh phục đỉnh cao IELTS, phục vụ các mục tiêu du học, định cư và công việc phía trước.
                        <?php endif; ?>
                    </p>
                    <div class="d-flex gap-3">
                        <a href="danhsachluyenthi.php" class="btn btn-brand rounded-pill px-4 py-2 fw-semibold">THI THỬ NGAY</a>
                        <a href="tuvan.php" class="btn btn-outline-dark rounded-pill px-4 py-2 fw-semibold">NHẬN TƯ VẤN</a>
                    </div>
                </div>

                <div class="col-lg-7 text-center">
                    <img src="../img/banner.jpg" class="img-fluid rounded-4 shadow-lg" alt="Banner IELTS Fighter">
                </div>
            </div>
        </div>
    </section>

    <section class="py-4">
        <div class="container">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h3 class="fw-bold text-dark mb-4" style="font-size: 1.5rem; letter-spacing: -0.5px;">Tình trạng đề kiểm tra theo lớp học</h3>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 d-flex justify-content-between align-items-center bg-white shadow-xs">
                            <div>
                                <span class="text-muted text-uppercase fw-bold d-block mb-1" style="font-size: 0.72rem; letter-spacing: 0.5px;">Giai đoạn 1</span>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="far fa-file-alt text-primary fs-4"></i>
                                    <strong class="text-dark fs-5">Đề Giữa kỳ</strong>
                                </div>
                            </div>
                            <div>
                                <?php if(!$isLoggedIn): ?>
                                    <span class="badge bg-secondary rounded-pill px-3 py-2 small"><i class="fas fa-lock me-1"></i> Đăng nhập xem</span>
                                <?php else: ?>
                                    <?php if($data_giua_ky['status'] == 'da_lam'): ?>
                                        <div class="text-end">
                                            <span class="badge bg-success rounded-pill px-3 py-1.5 fw-bold mb-1">Đã hoàn thành</span>
                                            <small class="d-block text-success fw-semibold" style="font-size:0.8rem;">Điểm: <?php echo $data_giua_ky['diem']; ?> (<?php echo $data_giua_ky['so_cau']; ?> câu)</small>
                                        </div>
                                    <?php elseif($data_giua_ky['status'] == 'chua_lam'): ?>
                                        <a href="lambai.php?type=giuaky" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1.5 fw-semibold">Làm bài ngay</a>
                                    <?php else: ?>
                                        <span class="badge bg-secondary rounded-pill px-3 py-1.5 text-white opacity-75"><i class="fas fa-times-circle me-1"></i> Chưa có đề</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 d-flex justify-content-between align-items-center bg-white shadow-xs">
                            <div>
                                <span class="text-muted text-uppercase fw-bold d-block mb-1" style="font-size: 0.72rem; letter-spacing: 0.5px;">Giai đoạn 2</span>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="far fa-file-alt text-danger fs-4"></i>
                                    <strong class="text-dark fs-5">Đề Cuối kỳ</strong>
                                </div>
                            </div>
                            <div>
                                <?php if(!$isLoggedIn): ?>
                                    <span class="badge bg-secondary rounded-pill px-3 py-2 small"><i class="fas fa-lock me-1"></i> Đăng nhập xem</span>
                                <?php else: ?>
                                    <?php if($data_cuoi_ky['status'] == 'da_lam'): ?>
                                        <div class="text-end">
                                            <span class="badge bg-success rounded-pill px-3 py-1.5 fw-bold mb-1">Đã hoàn thành</span>
                                            <small class="d-block text-success fw-semibold" style="font-size:0.8rem;">Điểm: <?php echo $data_cuoi_ky['diem']; ?> (<?php echo $data_cuoi_ky['so_cau']; ?> câu)</small>
                                        </div>
                                    <?php elseif($data_cuoi_ky['status'] == 'chua_lam'): ?>
                                        <a href="lambai.php?type=cuoiky" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1.5 fw-semibold">Làm bài ngay</a>
                                    <?php else: ?>
                                        <span class="badge bg-secondary rounded-pill px-3 py-1.5 text-white opacity-75"><i class="fas fa-times-circle me-1"></i> Chưa có đề</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-6 col-md-3">
                    <div class="stat-card p-4 bg-white shadow-sm rounded-3">
                        <div class="stat-title text-brand fw-bold fs-2">100+</div>
                        <div class="stat-subtitle mt-1 small fw-bold text-muted text-uppercase">Cơ sở toàn quốc</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card p-4 bg-white shadow-sm rounded-3">
                        <div class="stat-title text-brand fw-bold fs-2">1M+</div>
                        <div class="stat-subtitle mt-1 small fw-bold text-muted text-uppercase">Học viên tin dùng</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card p-4 bg-white shadow-sm rounded-3">
                        <div class="stat-title text-brand fw-bold fs-2">8.5</div>
                        <div class="stat-subtitle mt-1 small fw-bold text-muted text-uppercase">Điểm GV trung bình</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card p-4 bg-white shadow-sm rounded-3">
                        <div class="stat-title text-brand fw-bold fs-2">89K</div>
                        <div class="stat-subtitle mt-1 small fw-bold text-muted text-uppercase">Học phí chỉ từ/h</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-dark text-uppercase section-title">Tại sao nên học tại IELTS Fighter?</h2>
            </div>

            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="feature-card p-4 border rounded-4 h-100 shadow-sm bg-white">
                        <div class="feature-icon fs-1 mb-3">🎯</div>
                        <h4 class="feature-title fw-bold">Phương pháp RIPL</h4>
                        <p class="feature-desc mt-2 text-muted">Đột phá kỹ năng thông qua logic và truyền cảm hứng, giúp việc học IELTS không còn là gánh nặng.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card p-4 border rounded-4 h-100 shadow-sm bg-white">
                        <div class="feature-icon fs-1 mb-3">👨‍🏫</div>
                        <h4 class="feature-title fw-bold">Đội ngũ chuyên gia</h4>
                        <p class="feature-desc mt-2 text-muted">100% giảng viên sở hữu chứng chỉ 8.5+ IELTS, giàu kinh nghiệm và tận tâm với từng học viên.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card p-4 border rounded-4 h-100 shadow-sm bg-white">
                        <div class="feature-icon fs-1 mb-3">📚</div>
                        <h4 class="feature-title fw-bold">Giáo trình độc quyền</h4>
                        <p class="feature-desc mt-2 text-muted">Hệ thống tài liệu được biên soạn tinh gọn, bám sát đề thi thực tế tại IDP và British Council.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light border-top border-bottom">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-5">
                    <span class="text-danger fw-bold text-uppercase d-block mb-2" style="font-size: 0.8rem; letter-spacing: 1px;"><i class="fas fa-map-marked-alt me-1"></i> Hệ thống cơ sở</span>
                    <h3 class="fw-bold text-dark mb-4">IELTS Fighter - Cơ Sở Hải Phòng</h3>
                    
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex gap-3 align-items-start">
                            <div class="bg-white text-danger rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px; flex-shrink: 0;">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <strong class="text-dark d-block">Địa chỉ cơ sở:</strong>
                                <span class="text-muted small">Số 428 Lạch Tray, Quận Ngô Quyền, Thành phố Hải Phòng.</span>
                            </div>
                        </div>

                        <div class="d-flex gap-3 align-items-start">
                            <div class="bg-white text-danger rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px; flex-shrink: 0;">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div>
                                <strong class="text-dark d-block">Hotline tư vấn 24/7:</strong>
                                <span class="text-muted small">0225 629 1888 / 0903 412 799</span>
                            </div>
                        </div>

                        <div class="d-flex gap-3 align-items-start">
                            <div class="bg-white text-danger rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px; flex-shrink: 0;">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <strong class="text-dark d-block">Giờ làm việc trung tâm:</strong>
                                <span class="text-muted small">Thứ 2 - Chủ nhật: Từ 08:00 đến 21:30 cả trưa.</span>
                            </div>
                        </div>

                        <div class="d-flex gap-3 align-items-start">
                            <div class="bg-white text-danger rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px; flex-shrink: 0;">
                                <i class="fas fa-globe"></i>
                            </div>
                            <div>
                                <strong class="text-dark d-block">Kênh thông tin chính thức:</strong>
                                <span class="text-muted small">Website: ielts-fighter.com | Email: haiphong@ielts-fighter.com</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden p-1 bg-white">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!11m18!1m12!1m3!1d3728.4523583274315!2d106.6923485759648!3d20.85379639375107!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x314a7bca5bc6be71%3A0x6fb878dc2362fcdb!2zNDI4IEzhuqFjaCBUcmF5LCBLw6puaCBExrDGoW5nLCBOZ8priorityUXV54buBbiwgSOG6o2kgUGjDsm5nLCBWaWV0bmFt!5e0!3m2!1sen!2s!4v1710000000000!5m2!1sen!2s" 
                            width="100%" 
                            height="320" 
                            style="border:0; border-radius: 12px;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <button type="button" class="btn-notify-toggle shadow-lg" id="btnNotifyToggle" onclick="toggleNotification()">
        <i class="fas fa-bell fs-4"></i>
        <span class="notify-pulse" id="notifyDot"></span>
    </button>

    <div id="popup-notification" class="card shadow-lg border-0 floating-notify-box">
        <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-graduation-cap text-danger me-2"></i>Nhật Ký Học Tập Mới Nhất</h6>
            <button type="button" class="btn-close small" onclick="toggleNotification()"></button>
        </div>
        <div class="card-body py-3">
            <?php if($isLoggedIn): ?>
                <?php if($hasNotification): ?>
                    <div class="p-2.5 bg-dark text-white rounded-3 mb-3 shadow-sm px-3">
                        <div class="small text-warning fw-semibold mb-0" style="font-size: 0.75rem;"><i class="fas fa-door-open me-1"></i> LỚP ĐANG THEO HỌC</div>
                        <h6 class="fw-bold mb-0 mt-0 text-white"><?php echo htmlspecialchars($noti_ten_lop); ?></h6>
                        <div class="small opacity-75 mt-0.5" style="font-size: 0.85rem;"><i class="fas fa-user-tie me-1"></i>Giảng viên: <?php echo htmlspecialchars($noti_ten_gv); ?></div>
                    </div>
                    
                    <div class="small text-dark pe-1">
                        <div class="info-item-row">
                            <div class="info-icon-width"><i class="fas fa-calendar-day text-primary"></i></div>
                            <div><strong>Buổi học ngày:</strong> <span class="text-secondary"><?php echo $noti_ngay_hoc; ?></span></div>
                        </div>
                        <div class="info-item-row">
                            <div class="info-icon-width"><i class="fas fa-clock text-info"></i></div>
                            <div><strong>Lịch học hiện tại:</strong> <span class="badge bg-dark text-light"><?php echo htmlspecialchars($noti_ca_hoc); ?></span> <span class="badge bg-secondary"><?php echo htmlspecialchars($noti_phong_hoc); ?></span></div>
                        </div>
                        <div class="info-item-row">
                            <div class="info-icon-width"><i class="fas fa-fingerprint text-success"></i></div>
                            <div><strong>Trạng thái chuyên cần:</strong> <?php echo $noti_diem_danh; ?></div>
                        </div>
                        <div class="info-item-row">
                            <div class="info-icon-width"><i class="fas fa-book-open" style="color: #8b5cf6;"></i></div>
                            <div><strong>Chủ đề bài học:</strong> <br><span class="text-muted italic"><?php echo htmlspecialchars($noti_chu_de); ?></span></div>
                        </div>
                        <div class="info-item-row">
                            <div class="info-icon-width"><i class="fas fa-pencil-ruler text-warning"></i></div>
                            <div><strong>Bài tập về nhà:</strong> <br><span class="text-danger fw-medium"><?php echo htmlspecialchars($noti_bai_tap); ?></span></div>
                        </div>
                        
                        <div class="info-item-row p-2 bg-light rounded-2 border-start border-3 border-warning mt-2">
                            <div>
                                <strong class="text-dark small"><i class="fas fa-comment-dots text-warning me-1"></i>Lời khuyên từ Thầy Cô:</strong>
                                <p class="text-secondary mb-0 mt-1" style="font-size: 0.85rem; font-style: italic; line-height: 1.4;"><?php echo htmlspecialchars($noti_nhan_xet); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <a href="web_khoahoc.php" class="btn btn-sm btn-brand rounded-pill px-3 py-2 fw-semibold small mt-3 w-100 text-center shadow-sm"><i class="fas fa-calendar-alt me-1"></i> Xem Chi Tiết Toàn Bộ Lịch Học</a>
                <?php else: ?>
                    <p class="mb-2 text-secondary small">Chào <strong><?php echo htmlspecialchars($studentName); ?></strong>, hiện tại chưa có đánh giá lớp học mới nào dành cho bạn.</p>
                <?php endif; ?>
            <?php else: ?>
                <p class="mb-2 text-secondary small">Chương trình <strong>Thi thử IELTS Mock Test miễn phí</strong> chuẩn đề IDP & BC đang diễn ra. Đăng ký test ngay!</p>
                <a href="tuvan.php" class="btn btn-sm btn-brand rounded-pill px-3 py-1 fw-semibold small">Đăng ký ngay</a>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <?php include('chatbot.php'); ?>

    <script>
        function toggleNotification() {
            const notifyBox = document.getElementById('popup-notification');
            const notifyDot = document.getElementById('notifyDot');
            
            if (notifyBox) {
                notifyBox.classList.toggle('show');
                if (notifyBox.classList.contains('show') && notifyDot) {
                    notifyDot.style.display = 'none'; // Tắt chấm nhấp nháy khi đã xem
                }
            }
        }

        // Tự động bung sau 2 giây để nhắc nhở học viên học tập
        document.addEventListener("DOMContentLoaded", function() {
            setTimeout(function() {
                toggleNotification();
            }, 2000); 
        });
    </script>
</body>
</html>