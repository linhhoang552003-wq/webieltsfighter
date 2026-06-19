<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');

// --- ĐỒNG BỘ KẾT NỐI DATABASE ---
if (!isset($conn) && isset($connect)) { $conn = $connect; }
if (!isset($conn) && isset($db)) { $conn = $db; }

// --- 1. KIỂM TRA ĐĂNG NHẬP ---
$student_id = isset($_SESSION['student_id']) ? intval($_SESSION['student_id']) : 4; 

// --- 2. TRUY VẤN DANH SÁCH ĐỀ THI ĐÃ LÀM (ĐÃ THÊM CỘT KQ.DIEM) ---
$sql = "SELECT kq.id AS ketqua_id, kq.ngay_lam, kq.nhan_xet, kq.ai_cham, kq.diem, d.tieu_de, d.loai_de_thi 
        FROM ket_qua kq
        JOIN dethi d ON kq.dethi_id = d.id
        WHERE kq.student_id = $student_id
        ORDER BY kq.ngay_lam DESC";

$result = mysqli_query($conn, $sql);
$total_exams = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch sử làm bài & Kết quả thi</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root { 
            --primary-color: #e12d2d; 
            --success-color: #198754;
            --dark-color: #2b2d42; 
            --info-color: #0dcaf0;
            --purple-color: #764ba2;
            --purple-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        body { 
            font-family: 'Montserrat', sans-serif; 
            background-color: #f4f6f9; 
        }
        .page-header {
            background: linear-gradient(135deg, var(--dark-color), #454766);
            color: #ffffff;
            padding: 40px 0;
            border-radius: 0 0 25px 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .stats-card {
            background: #ffffff;
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        .history-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            border: none;
            overflow: hidden;
        }
        .search-box {
            border-radius: 30px;
            padding-left: 20px;
            border: 1px solid #ced4da;
        }
        .search-box:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(225, 45, 45, 0.25);
        }
        .filter-select {
            border-radius: 30px;
            border: 1px solid #ced4da;
        }
        .table-history tbody tr {
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .table-history tbody tr:hover {
            background-color: #f8f9fa;
            transform: scale(1.005);
        }
        .btn-view {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
            border-radius: 20px;
            padding: 5px 18px;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            border: none;
        }
        .btn-view:hover {
            background-color: #b81d1d;
            color: white;
            box-shadow: 0 4px 10px rgba(225, 45, 45, 0.3);
        }
        .badge-custom {
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 0.75rem;
        }
        .badge-ai {
            background: var(--purple-gradient);
            color: white;
        }
    </style>
</head>
<body>

    <?php include('header_hocvien.php'); ?>

    <div class="page-header mb-4">
        <div class="container text-center text-md-start">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="fw-bold m-0 text-white"><i class="fas fa-history me-2 text-danger"></i>LỊCH SỬ LUYỆN THI</h2>
                    <p class="text-white-50 m-0 mt-1">Xem lại danh sách kết quả, lời phê của giáo viên và điểm số ước lượng từ Trợ lý AI.</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <div class="card stats-card d-inline-block text-start p-3 bg-white text-dark shadow-sm">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-3 bg-danger bg-opacity-10 text-danger rounded-circle">
                                <i class="fas fa-file-alt fa-2x"></i>
                            </div>
                            <div>
                                <span class="text-muted small fw-bold d-block text-uppercase">Đã hoàn thành</span>
                                <span class="fs-3 fw-bold text-dark"><?= $total_exams ?> bài thi</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-4">
        <div class="card history-card p-4">
            
            <div class="row g-3 mb-4">
                <div class="col-md-6 col-lg-7">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 rounded-start-pill text-muted">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" id="searchExam" class="form-control search-box border-start-0 rounded-end-pill" placeholder="Nhập tên đề thi cần tìm kiếm...">
                    </div>
                </div>
                <div class="col-md-6 col-lg-5">
                    <div class="d-flex gap-2">
                        <select id="filterType" class="form-select filter-select rounded-pill">
                            <option value="">Tất cả thể loại đề</option>
                            <option value="Full Test">Full Test</option>
                            <option value="Reading">Reading</option>
                            <option value="Listening">Listening</option>
                            <option value="Writing">Writing</option>
                            <option value="Speaking">Speaking</option>
                        </select>
                        <a href="danhsachluyenthi.php" class="btn btn-dark rounded-pill px-4 text-nowrap fw-bold btn-sm d-flex align-items-center">
                            <i class="fas fa-plus me-1"></i> Làm đề mới
                        </a>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle table-history mb-0" id="examTable">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%" class="text-center">STT</th>
                            <th width="35%">Tên đề thi đã nộp</th>
                            <th width="15%">Phân loại đề</th>
                            <th width="15%">Thời gian nộp bài</th>
                            <th width="15%" class="text-center">Trạng thái chấm</th>
                            <th width="15%" class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($total_exams > 0): ?>
                            <?php 
                            $stt = 1;
                            while ($row = mysqli_fetch_assoc($result)): 
                                $loai_de = trim(strtolower($row['loai_de_thi']));
                                $is_tu_luan = ($loai_de == 'writing' || $loai_de == 'speaking');
                            ?>
                                <tr data-title="<?= strtolower(htmlspecialchars($row['tieu_de'])) ?>" data-type="<?= htmlspecialchars($row['loai_de_thi']) ?>">
                                    <td class="text-center fw-bold text-secondary"><?= $stt++ ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($row['tieu_de']) ?></div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary badge-custom text-uppercase"><?= htmlspecialchars($row['loai_de_thi']) ?></span>
                                    </td>
                                    <td class="text-muted small">
                                        <i class="far fa-clock me-1"></i><?= date('H:i - d/m/Y', strtotime($row['ngay_lam'])) ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex flex-column gap-1 align-items-center">
                                            
                                            <?php if (!empty($row['nhan_xet'])): ?>
                                                <span class="badge bg-success badge-custom" title="Giáo viên đã phê chỉnh sửa"><i class="fas fa-user-check me-1"></i> GV đã phê</span>
                                            <?php else: ?>
                                                <?php if ($is_tu_luan && ($row['diem'] === null || $row['diem'] == '')): ?>
                                                    <span class="badge bg-warning text-dark badge-custom" title="Đang chờ giáo viên chấm phần tự luận"><i class="fas fa-hourglass-half me-1"></i> Chờ GV chấm</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success bg-opacity-75 text-white badge-custom" title="Bài làm đã hoàn tất ghi nhận"><i class="fas fa-check-circle me-1"></i> Đã chấm</span>
                                                <?php endif; ?>
                                            <?php endif; ?>

                                            <?php if (!empty($row['ai_cham'])): ?>
                                                <span class="badge badge-ai badge-custom" title="Đã có điểm số ước lượng lưu trong hệ thống"><i class="fas fa-robot me-1"></i> Sẵn sàng AI</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <a href="xem_ketqua.php?id=<?= $row['ketqua_id'] ?>" class="btn btn-view shadow-sm text-nowrap">
                                            <i class="fas fa-eye me-1"></i> Xem điểm
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" alt="Empty" style="width: 80px; opacity: 0.5;" class="mb-3">
                                    <h5 class="fw-bold text-secondary">Bạn chưa thực hiện bài thi nào!</h5>
                                    <p class="small">Hãy tham gia luyện tập ngay hôm nay để cải thiện kỹ năng của mình.</p>
                                    <a href="dethi.php" class="btn btn-danger rounded-pill px-4 btn-sm mt-2 fw-bold"><i class="fas fa-graduation-cap me-1"></i> Vào làm đề ngay</a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function(){
            function filterTable() {
                var searchText = $("#searchExam").val().toLowerCase().trim();
                var filterType = $("#filterType").val();

                $("#examTable tbody tr").each(function() {
                    var rowTitle = $(this).attr("data-title");
                    var rowType = $(this).attr("data-type");

                    var matchSearch = rowTitle ? rowTitle.includes(searchText) : true;
                    var matchType = filterType === "" ? true : (rowType === filterType);

                    if (matchSearch && matchType) {
                        $(this).show();
                    } else {
                        if ($(this).find("td").attr("colspan") != "6") {
                            $(this).hide();
                        }
                    }
                });
            }

            $("#searchExam").on("keyup", filterTable);
            $("#filterType").on("change", filterTable);
        });
    </script>
</body>
</html>