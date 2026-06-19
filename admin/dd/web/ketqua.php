<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); } // Bắt buộc phải có để lấy thông tin tài khoản đang đăng nhập

// Kết nối cơ sở dữ liệu
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');

if (!isset($conn) && isset($connect)) { $conn = $connect; }

// Kiểm tra xem người dùng có nộp bài qua Form không
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    die("<h3 class='text-center mt-5 font-weight-bold'>Vui lòng làm bài và nộp bài qua giao diện thi!</h3>");
}

$dethi_id = isset($_POST['dethi_id']) ? intval($_POST['dethi_id']) : 0;
// Mảng chứa đáp án người dùng nhập: [id_cau_hoi => 'đáp án']
$user_answers = isset($_POST['answer']) ? $_POST['answer'] : []; 

// Lấy thông tin đề thi
$sql_dethi = "SELECT * FROM dethi WHERE id = $dethi_id";
$res_dethi = mysqli_query($conn, $sql_dethi);
$dethi = mysqli_fetch_assoc($res_dethi);

if (!$dethi) {
    die("<h3 class='text-center mt-5 font-weight-bold text-danger'>Đề thi không tồn tại!</h3>");
}

$ky_nang = $dethi['ky_nang'];

// Truy vấn lấy tất cả câu hỏi và đáp án đúng của đề thi này (c.* đã bao gồm loai_ky_nang)
$sql_q = "SELECT c.*, b.tieu_de_bai_doc FROM cau_hoi c
          JOIN bai_doc_audio b ON c.bai_doc_id = b.id
          WHERE b.dethi_id = $dethi_id
          ORDER BY b.id ASC, c.thu_tu ASC";
$res_q = mysqli_query($conn, $sql_q);

// Khởi tạo các mảng dữ liệu tách biệt cho 2 nhóm kỹ năng
$review_auto = [];       // Chứa câu hỏi Reading, Listening (Máy chấm)
$review_teacher = [];    // Chứa câu hỏi Speaking, Writing (Giáo viên chấm)

$total_auto_questions = 0;
$correct_auto_answers = 0;
$total_teacher_questions = 0;
$total_questions = 0;

if ($res_q && mysqli_num_rows($res_q) > 0) {
    while ($q = mysqli_fetch_assoc($res_q)) {
        $total_questions++;
        $q_id = $q['id'];
        $correct_ans = trim($q['dap_an_dung']);
        $user_ans = isset($user_answers[$q_id]) ? trim($user_answers[$q_id]) : '';
        
        // --- CẤU HÌNH ĐỒNG BỘ: Điền ID các kỹ năng tự luận (Ví dụ: 3 là Viết, 4 là Nói) ---
        $id_ky_nang_tu_luan = [3, 4]; 
        
        $current_loai_ky_nang = intval($q['loai_ky_nang']);
        
        // Kiểm tra xem câu hỏi này thuộc nhóm tự luận hay trắc nghiệm dựa vào ID số
        $is_teacher_graded = in_array($current_loai_ky_nang, $id_ky_nang_tu_luan);

        // PHẦN 1: NHÓM MÁY TỰ CHẤM (Mặc định không nằm trong nhóm tự luận -> Là Reading/Listening)
        if (!$is_teacher_graded) {
            $total_auto_questions++;
            $is_correct = false;
            
            if (strtolower($correct_ans) == strtolower($user_ans) && $user_ans !== '') {
                $is_correct = true;
                $correct_auto_answers++;
            }
            
            $review_auto[] = [
                'thu_tu' => $q['thu_tu'],
                'part_name' => $q['tieu_de_bai_doc'],
                'user_ans' => $user_ans,
                'correct_ans' => $correct_ans,
                'is_correct' => $is_correct
            ];
        } 
        // PHẦN 2: NHÓM GIÁO VIÊN CHẤM TAY (SPEAKING & WRITING)
        else {
            $total_teacher_questions++;
            $review_teacher[] = [
                'thu_tu' => $q['thu_tu'],
                'part_name' => $q['tieu_de_bai_doc'],
                'user_ans' => $user_ans
            ];
        }
    }
}

// ==========================================
// XỬ LÝ LƯU KẾT QUẢ VÀO DATABASE
// ==========================================

// Tính điểm trắc nghiệm tự động (Thang điểm 10) dựa trên số câu máy chấm
$diem = 0;
if ($total_auto_questions > 0) {
    $diem = round(($correct_auto_answers / $total_auto_questions) * 10, 1); 
}

$student_id = isset($_SESSION['student_id']) ? intval($_SESSION['student_id']) : 4; 
$ngay_lam = date('Y-m-d H:i:s');

// Đẩy dữ liệu vào bảng ket_qua (Ghi nhận điểm phần máy chấm trước)
$sql_insert_kq = "INSERT INTO ket_qua (student_id, dethi_id, diem, so_cau_dung, tong_so_cau, ngay_lam) 
                  VALUES ($student_id, $dethi_id, $diem, $correct_auto_answers, $total_questions, '$ngay_lam')";
$res_insert = mysqli_query($conn, $sql_insert_kq);

if (!$res_insert) {
    die("Lỗi lưu kết quả vào bảng 'ket_qua': " . mysqli_error($conn));
}

$ket_qua_id = mysqli_insert_id($conn);

// Lưu chi tiết văn bản bài làm vào bảng chi_tiet_ket_qua (Bao gồm cả trắc nghiệm lẫn tự luận để xem lại)
if (!empty($user_answers)) {
    foreach ($user_answers as $q_id => $u_ans) {
        $q_id_clean = intval($q_id);
        $u_ans_clean = mysqli_real_escape_string($conn, trim($u_ans));
        
        $sql_chitiet = "INSERT INTO chi_tiet_ket_qua (ket_qua_id, cau_hoi_id, bai_lam_text) 
                        VALUES ($ket_qua_id, $q_id_clean, '$u_ans_clean')";
        mysqli_query($conn, $sql_chitiet);
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết quả làm bài | <?= htmlspecialchars($dethi['tieu_de']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #f4f5f7; }
        .result-header { background-color: #fff; padding: 35px 0; border-bottom: 1px solid #ddd; text-align: center; }
        .score-box { display: inline-block; margin: 0 20px; vertical-align: top; }
        .score-circle { width: 130px; height: 130px; border-radius: 50%; border: 8px solid #28a745; display: flex; flex-direction: column; align-items: center; justify-content: center; font-size: 2.2rem; font-weight: bold; color: #28a745; margin: 0 auto 10px; }
        .score-circle.warning { border-color: #ffc107; color: #ffc107; }
        .score-circle.danger { border-color: #dc3545; color: #dc3545; }
        .score-circle.info { border-color: #17a2b8; color: #17a2b8; }
        .table-review th { background-color: #e9ecef; }
        .ans-correct { color: #28a745; font-weight: bold; }
        .ans-incorrect { color: #dc3545; font-weight: bold; text-decoration: line-through; }
        .essay-container { background: #fff; border-left: 5px solid #ffc107; border-radius: 4px; }
    </style>
</head>
<body>

    <div class="result-header shadow-sm">
        <div class="container">
            <h2 class="font-weight-bold text-uppercase mb-2" style="color: #3a3b45;">BÁO CÁO KẾT QUẢ BÀI THI</h2>
            <h5 class="text-muted mb-4"><?= htmlspecialchars($dethi['tieu_de']) ?> - Kỹ năng: <span class="badge badge-dark"><?= htmlspecialchars($ky_nang) ?></span></h5>
            
            <div class="d-flex justify-content-center flex-wrap mt-3">
                <?php if ($total_auto_questions > 0): ?>
                    <?php 
                        $ratio = $correct_auto_answers / $total_auto_questions;
                        $circle_class = 'danger';
                        if ($ratio >= 0.8) $circle_class = ''; 
                        elseif ($ratio >= 0.5) $circle_class = 'warning'; 
                    ?>
                    <div class="score-box">
                        <div class="score-circle <?= $circle_class ?> bg-light shadow-sm">
                            <span style="font-size: 2.2rem;"><?= $correct_auto_answers ?>/<?= $total_auto_questions ?></span>
                        </div>
                        <h6 class="font-weight-bold text-dark mb-0">Reading & Listening</h6>
                        <small class="text-muted">(Hệ thống tự động chấm)</small>
                    </div>
                <?php endif; ?>

                <?php if ($total_teacher_questions > 0): ?>
                    <div class="score-box">
                        <div class="score-circle info bg-light shadow-sm" style="font-size: 1.2rem;">
                            <i class="fas fa-clock fa-lg mb-1"></i>
                            <span class="font-weight-bold text-uppercase" style="font-size: 0.85rem; letter-spacing: 0.5px;">Chờ Chấm</span>
                        </div>
                        <h6 class="font-weight-bold text-dark mb-0">Speaking & Writing</h6>
                        <small class="text-info font-weight-bold"><i class="fas fa-graduation-cap"></i> Giáo viên sẽ chấm sau</small>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="mt-4">
                <a href="../web/web_khoahoc.php" class="btn btn-outline-secondary font-weight-bold px-4 rounded-pill mr-2"><i class="fas fa-home"></i> Về danh sách đề</a>
                <button onclick="window.print()" class="btn btn-primary font-weight-bold px-4 rounded-pill"><i class="fas fa-print"></i> In kết quả</button>
            </div>
        </div>
    </div>

    <div class="container mt-5 mb-5">
        
        <?php if (!empty($review_auto)): ?>
            <div class="card shadow mb-5">
                <div class="card-header bg-success text-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold"><i class="fas fa-check-double mr-2"></i> KẾT QUẢ PHẦN TRẮC NGHIỆM (READING & LISTENING)</h6>
                    <span class="badge badge-light font-weight-bold p-2">Điểm số quy đổi: <?= $diem ?> / 10</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-review mb-0">
                            <thead>
                                <tr>
                                    <th width="10%" class="text-center">Câu số</th>
                                    <th width="25%">Phần thi</th>
                                    <th width="25%">Câu trả lời của bạn</th>
                                    <th width="25%">Đáp án chuẩn</th>
                                    <th width="15%" class="text-center">Kết quả</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($review_auto as $row): ?>
                                    <tr>
                                        <td class="text-center font-weight-bold align-middle"><?= $row['thu_tu'] ?></td>
                                        <td class="align-middle text-muted small"><?= htmlspecialchars($row['part_name']) ?></td>
                                        <td class="align-middle">
                                            <?php if ($row['user_ans'] === ''): ?>
                                                <span class="text-muted fst-italic">(Bỏ trống)</span>
                                            <?php else: ?>
                                                <span class="<?= $row['is_correct'] === false ? 'ans-incorrect' : 'text-dark font-weight-bold' ?>">
                                                    <?= htmlspecialchars($row['user_ans']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="align-middle font-weight-bold text-success">
                                            <?= htmlspecialchars($row['correct_ans']) ?>
                                        </td>
                                        <td class="text-center align-middle">
                                            <?php if ($row['is_correct'] === true): ?>
                                                <i class="fas fa-check-circle text-success fa-2x"></i>
                                            <?php else: ?>
                                                <i class="fas fa-times-circle text-danger fa-2x"></i>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($review_teacher)): ?>
            <div class="card shadow">
                <div class="card-header bg-dark text-white py-3">
                    <h6 class="m-0 font-weight-bold"><i class="fas fa-user-edit mr-2"></i> BÀI LÀM TỰ LUẬN ĐỂ GIÁO VIÊN CHẤM (SPEAKING & WRITING)</h6>
                </div>
                <div class="card-body bg-light p-4">
                    <div class="alert alert-warning border-warning font-weight-bold small">
                        <i class="fas fa-exclamation-triangle mr-2"></i> Lưu ý: Phần thi này không chấm điểm máy tự động. Nội dung bài viết/nói dưới đây đã được lưu lại để phục vụ quá trình chấm điểm thủ công của Hội đồng giảng viên.
                    </div>
                    
                    <?php foreach ($review_teacher as $row): ?>
                        <div class="essay-container p-3 mb-4 bg-white shadow-sm border border-left-warning rounded">
                            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                                <span class="font-weight-bold text-primary" style="font-size: 1.05rem;">
                                    <i class="far fa-file-alt mr-1"></i> Câu số: <?= $row['thu_tu'] ?> — <span class="text-secondary small"><?= htmlspecialchars($row['part_name']) ?></span>
                                </span>
                                <span class="badge badge-warning text-dark font-weight-bold px-3 py-2 text-uppercase"><i class="fas fa-spinner fa-spin mr-1"></i> Đang chờ chấm</span>
                            </div>
                            
                            <div class="px-2">
                                <strong class="text-muted d-block mb-2"><i class="fas fa-quote-left mr-1"></i> Nội dung văn bản bạn đã nộp:</strong>
                                <div class="p-3 border rounded text-dark bg-light font-italic" style="white-space: pre-wrap; line-height: 1.7; min-height: 60px; font-size: 0.95rem;">
                                    <?php if ($row['user_ans'] === ''): ?>
                                        <span class="text-danger font-weight-bold">(Học viên không nhập nội dung câu trả lời / Bỏ trống phần thi này)</span>
                                    <?php else: ?>
                                        <?= nl2br(htmlspecialchars($row['user_ans'])) ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>

</body>
</html>