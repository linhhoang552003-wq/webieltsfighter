<?php 
session_start();

// Tự động tính toán đường dẫn từ admin/dd/web/ đi lùi ra thư mục gốc để vào db/connect.php
$connect_path = dirname(__DIR__, 3) . '/db/connect.php';
if (file_exists($connect_path)) {
    require_once $connect_path;
} else {
    require_once 'C:\xampp\htdocs\Webluyenthi\db\connect.php';
}

// Nếu file connect.php dùng biến $connect hoặc $db thay vì $conn, ta gán ngược lại để tránh lỗi
if (!isset($conn) && isset($connect)) { $conn = $connect; }
if (!isset($conn) && isset($db)) { $conn = $db; }

// --- SỬA LỖI TẠI ĐÂY: Chỉ lấy ID nếu học viên thực sự đăng nhập, không lấy ké $_SESSION['user_id'] của Admin ---
$hocvien_id = (isset($_SESSION['student_logged_in']) && $_SESSION['student_logged_in'] === true && isset($_SESSION['student_id'])) ? intval($_SESSION['student_id']) : 0;

// Đường dẫn trang đăng nhập chuẩn của học viên
$trang_dang_nhap = "login_hocvien.php"; 
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách đề thi IELTS - IELTS Fighter</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../css/webstyle.css">
    <link rel="stylesheet" href="../css/sidebar_filter.css">
</head>
<body>

    <?php include('header_hocvien.php'); ?>

    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="fw-bold text-dark text-uppercase section-title">LUYỆN THI IELTS ONLINE</h1>
            <p class="lead text-muted mt-3">Chào mừng <strong><?= ($hocvien_id > 0 && isset($_SESSION['student_name'])) ? htmlspecialchars($_SESSION['student_name']) : "Bạn" ?></strong>, hãy chọn đề thi mục tiêu hôm nay!</p>
        </div>

        <div class="row">
            <div class="col-lg-3 mb-4">
                <?php include('sidebar_bocloc.php'); ?>
            </div>

            <div class="col-lg-9">
                <div class="row">
                    <?php 
                    $conditions = [];
                    $conditions[] = "d.loai_de_thi = 'Luyện tập'";

                    if (isset($_GET['sub_cat']) && is_array($_GET['sub_cat'])) {
                        $sub_cat_ids = array_map('intval', $_GET['sub_cat']);
                        $sub_cat_string = implode(',', $sub_cat_ids);
                        $conditions[] = "d.danhmuc_chitiet_id IN ($sub_cat_string)";
                    }

                    $where = "";
                    if (count($conditions) > 0) {
                        $where = "WHERE " . implode(" AND ", $conditions);
                    }

                    $sql = "SELECT d.*, dct.ten_chitiet 
                            FROM dethi d 
                            LEFT JOIN danhmuc_chitiet dct ON d.danhmuc_chitiet_id = dct.id
                            $where ORDER BY d.id DESC";
                    
                    $result = mysqli_query($conn, $sql);

                    if($result && mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            $dethi_id = $row['id']; 
                            $ky_nang = $row['ky_nang'];
                            
                            $da_lam = false;
                            $diem_so = 0;
                            $so_cau_dung = 0;
                            $tong_cau = 0;
                            $ketqua_id = 0;

                            if ($hocvien_id > 0) {
                                $sql_kq = "SELECT * FROM ket_qua 
                                           WHERE student_id = $hocvien_id AND dethi_id = $dethi_id 
                                           ORDER BY id DESC LIMIT 1";
                                $res_kq = mysqli_query($conn, $sql_kq);
                                
                                if ($res_kq && mysqli_num_rows($res_kq) > 0) {
                                    $kq = mysqli_fetch_assoc($res_kq);
                                    $da_lam = true;
                                    $diem_so = isset($kq['diem']) ? $kq['diem'] : 0;
                                    $so_cau_dung = isset($kq['so_cau_dung']) ? $kq['so_cau_dung'] : 0;
                                    $tong_cau = isset($kq['tong_so_cau']) ? $kq['tong_so_cau'] : 0;
                                    $ketqua_id = $kq['id'];
                                }
                            }
                    ?>
                        <div class="col-md-6 col-xl-4 mb-4">
                            <div class="card card-test shadow-sm h-100 <?= $da_lam ? 'card-completed' : '' ?>">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="badge bg-danger p-2 rounded-pill px-3">IELTS <?= htmlspecialchars($ky_nang) ?></span>
                                        <?php if ($da_lam): ?>
                                            <span class="badge bg-success badge-status"><i class="fas fa-check-circle me-1"></i> Đã làm</span>
                                        <?php else: ?>
                                            <span class="badge bg-light text-secondary border badge-status">Chưa làm</span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <h5 class="card-title fw-bold text-dark mb-3" style="min-height: 50px;"><?= htmlspecialchars($row['tieu_de']) ?></h5>
                                    
                                    <?php if ($da_lam): ?>
                                        <div class="d-flex align-items-center justify-content-between my-2 p-2 rounded shadow-sm bg-white border">
                                            <small class="text-muted fw-bold"><i class="fas fa-chart-line me-1 text-success"></i> Kết quả:</small>
                                            <span class="score-box">
                                                <?php 
                                                if ($ky_nang == 'Writing' || $ky_nang == 'Speaking') {
                                                    echo "Đã nộp bài";
                                                } else {
                                                    echo ($diem_so > 0) ? "Band $diem_so" : "$so_cau_dung/$tong_cau Câu";
                                                }
                                                ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>

                                    <hr class="text-muted opacity-25">
                                    <div class="d-flex justify-content-between text-muted small mt-3">
                                        <span><i class="far fa-clock me-1 text-brand"></i> <?= htmlspecialchars($row['thoi_gian']) ?> phút</span>
                                        <span>
                                            <i class="fas fa-check-circle me-1 text-success"></i> 
                                            <?= !empty($row['ten_chitiet']) ? htmlspecialchars($row['ten_chitiet']) : 'Full Test' ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="card-footer bg-transparent border-0 pb-4 px-4">
                                    <?php if ($da_lam): ?>
                                        <div class="d-grid gap-2">
                                            <a href="xem_ketqua.php?id=<?= $ketqua_id ?>" class="btn btn-outline-success btn-sm py-2 shadow-sm fw-bold">
                                                <i class="fas fa-eye me-1"></i> XEM LẠI BÀI LÀM
                                            </a>
                                            
                                            <a href="lambai.php?id=<?= $row['id'] ?>" class="btn btn-light btn-sm py-1 border text-muted small" onclick="return confirm('Bạn muốn làm lại đề thi này để cải thiện điểm số chứ?');">
                                                Làm lại đề <i class="fas fa-redo ms-1" style="font-size: 10px;"></i>
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <a href="lambai.php?id=<?= $row['id'] ?>" class="btn btn-start w-100 py-2 shadow-sm text-uppercase">
                                            LÀM BÀI NGAY <i class="fas fa-arrow-right ms-2" style="font-size: 12px;"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php 
                        } 
                    } else {
                        echo "
                        <div class='col-12 text-center py-5'>
                            <img src='https://cdn-icons-png.flaticon.com/512/7486/7486744.png' width='80' class='opacity-50'>
                            <p class='mt-3 text-muted fw-bold'>Hiện chưa có đề thi khớp với bộ lọc này.</p>
                            <a href='danhsachluyenthi.php' class='btn btn-link text-brand mt-2'>Xem tất cả đề thi</a>
                        </div>";
                    } 
                    ?>
                </div>
            </div>
        </div> 
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>