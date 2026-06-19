<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');

// --- ĐỒNG BỘ KẾT NỐI DATABASE ---
if (!isset($conn) && isset($connect)) { $conn = $connect; }
if (!isset($conn) && isset($db)) { $conn = $db; }

// =================================================================
// CỔNG AJAX TỰ ĐỘNG LƯU KẾT QUẢ AI CHẤM DÀNH CHO HỌC VIÊN
// =================================================================
if (isset($_POST['action']) && $_POST['action'] === 'save_ai_feedback_student') {
    header('Content-Type: application/json; charset=utf-8');
    $kq_id = isset($_POST['kq_id']) ? intval($_POST['kq_id']) : 0;
    $feedback_raw = isset($_POST['feedback']) ? trim($_POST['feedback']) : '';
    
    if ($kq_id > 0 && !empty($feedback_raw)) {
        // Sử dụng Prepared Statement để chống SQL Injection khi UPDATE
        $sql_save = "UPDATE ket_qua SET ai_cham = ? WHERE id = ?";
        $stmt_save = mysqli_prepare($conn, $sql_save);
        if ($stmt_save) {
            mysqli_stmt_bind_param($stmt_save, "si", $feedback_raw, $kq_id);
            if (mysqli_stmt_execute($stmt_save)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'error' => mysqli_stmt_error($stmt_save)]);
            }
            mysqli_stmt_close($stmt_save);
        } else {
            echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Dữ liệu truyền vào không hợp lệ.']);
    }
    exit();
}

// --- 1. KIỂM TRA ĐĂNG NHẬP ---
$student_id = isset($_SESSION['student_id']) ? intval($_SESSION['student_id']) : 4; 

// --- 2. LẤY ID KẾT QUẢ TỪ URL ---
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<div class='container mt-5 alert alert-danger text-center'>Không tìm thấy thông tin kết quả bài thi! <a href='ketqua_danhsach.php'>Quay lại danh sách</a></div>";
    exit();
}

$ketqua_id = intval($_GET['id']);

// --- 3. TRUY VẤN CHI TIẾT KẾT QUẢ BÀI THI (Dùng Prepared Statement) ---
$sql = "SELECT kq.*, d.tieu_de, d.loai_de_thi 
        FROM ket_qua kq
        JOIN dethi d ON kq.dethi_id = d.id
        WHERE kq.id = ? AND kq.student_id = ?";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    die("Lỗi hệ thống database: " . mysqli_error($conn));
}
mysqli_stmt_bind_param($stmt, "ii", $ketqua_id, $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "<div class='container mt-5 alert alert-warning text-center'>Bạn không có quyền truy cập kết quả này hoặc bài làm không tồn tại! <a href='ketqua_danhsach.php'>Quay lại danh sách</a></div>";
    exit();
}

$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// --- 4. KHỞI TẠO BIẾN THỐNG KÊ ĐIỂM 4 KỸ NĂNG ---
$skills_data = [
    1 => ['name' => 'Listening', 'correct' => 0, 'total' => 0, 'is_auto' => true, 'class' => 'success'],
    2 => ['name' => 'Reading',   'correct' => 0, 'total' => 0, 'is_auto' => true, 'class' => 'primary'],
    4 => ['name' => 'Writing',   'correct' => 0, 'total' => 0, 'is_auto' => false, 'class' => 'info'],
    5 => ['name' => 'Speaking',  'correct' => 0, 'total' => 0, 'is_auto' => false, 'class' => 'warning']
];

$review_auto = [];       // Nhóm máy tự chấm (Reading, Listening)
$review_teacher = [];    // Nhóm giáo viên chấm (Speaking, Writing)

$total_auto_questions = 0;
$correct_auto_answers = 0;
$total_teacher_questions = 0;

// Khởi tạo các biến thu gom văn bản để gửi sang hệ thống AI chấm điểm tự động
$ai_payload_text = ""; 
$ai_skill_detected = "Writing";

// Truy vấn chi tiết câu hỏi (Dùng Prepared Statement)
$sql_details = "SELECT ct.*, c.thu_tu, c.dap_an_dung, c.loai_ky_nang, c.loai_cau_hoi, b.tieu_de_bai_doc 
                FROM chi_tiet_ket_qua ct
                JOIN cau_hoi c ON ct.cau_hoi_id = c.id
                JOIN bai_doc_audio b ON c.bai_doc_id = b.id
                WHERE ct.ket_qua_id = ?
                ORDER BY b.id ASC, c.thu_tu ASC";

$stmt_details = mysqli_prepare($conn, $sql_details);
mysqli_stmt_bind_param($stmt_details, "i", $ketqua_id);
mysqli_stmt_execute($stmt_details);
$res_details = mysqli_stmt_get_result($stmt_details);

if ($res_details && mysqli_num_rows($res_details) > 0) {
    while ($row = mysqli_fetch_assoc($res_details)) {
        $user_ans = trim($row['bai_lam_text'] ?? '');
        $correct_ans = trim($row['dap_an_dung'] ?? '');
        
        $current_loai_cau_hoi = strtolower(trim($row['loai_cau_hoi'] ?? ''));
        $current_loai_ky_nang = intval($row['loai_ky_nang']);
        
        // Định nghĩa ID tự luận: 4 là Writing, 5 là Speaking
        $id_ky_nang_tu_luan = [4, 5]; 
        $is_teacher_graded = ($current_loai_cau_hoi === 'essay' || in_array($current_loai_ky_nang, $id_ky_nang_tu_luan));
        
        // Tăng tổng số câu của kỹ năng tương ứng trong mảng tổng quan
        if (isset($skills_data[$current_loai_ky_nang])) {
            $skills_data[$current_loai_ky_nang]['total']++;
        }

        if (!$is_teacher_graded) {
            $total_auto_questions++;
            $is_correct = (strtolower($user_ans) == strtolower($correct_ans) && $user_ans !== '');
            if ($is_correct) {
                $correct_auto_answers++;
                if (isset($skills_data[$current_loai_ky_nang])) {
                    $skills_data[$current_loai_ky_nang]['correct']++;
                }
            }
            
            $review_auto[] = [
                'thu_tu' => $row['thu_tu'],
                'part_name' => $row['tieu_de_bai_doc'],
                'user_ans' => $user_ans,
                'correct_ans' => $correct_ans,
                'is_correct' => $is_correct
            ];
        } else {
            $total_teacher_questions++;
            
            // Nhận diện kỹ năng tự luận thực tế của bài làm
            if ($current_loai_ky_nang == 5) { 
                $ai_skill_detected = "Speaking"; 
            }
            
            // Gom bài làm văn bản hoặc đính kèm file âm thanh để làm giàu dữ liệu gửi sang AI
            if ($current_loai_ky_nang == 5) {
                if (!empty($row['file_ghi_am'])) {
                    $ai_payload_text .= "[Câu " . $row['thu_tu'] . " - Speaking Audio File]: " . $row['file_ghi_am'] . "\n";
                }
            } else {
                if (!empty($row['bai_lam_text'])) {
                    $ai_payload_text .= "[Câu " . $row['thu_tu'] . "]: " . $row['bai_lam_text'] . "\n";
                }
            }
            
            $review_teacher[] = [
                'thu_tu' => $row['thu_tu'],
                'part_name' => $row['tieu_de_bai_doc'],
                'user_ans' => $row['bai_lam_text'],
                'loai_ky_nang' => $current_loai_ky_nang,
                'audio_file' => isset($row['file_ghi_am']) ? $row['file_ghi_am'] : '' 
            ];
        }
    }
}
mysqli_stmt_close($stmt_details);

// Tính toán điểm số phần trăm trắc nghiệm chung để hiển thị thanh tiến trình
$tile_phan_tram = ($total_auto_questions > 0) ? round(($correct_auto_answers / $total_auto_questions) * 100, 1) : 0;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả bài thi: <?= htmlspecialchars($data['tieu_de'] ?? '') ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root { 
            --primary-color: #e12d2d; 
            --success-color: #198754;
            --dark-color: #2b2d42; 
            --info-color: #0dcaf0;
            --warning-color: #ffc107;
            --purple-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        body { 
            font-family: 'Montserrat', sans-serif; 
            background-color: #f4f6f9; 
        }
        .result-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border: none;
            overflow: hidden;
        }
        .result-header {
            background: linear-gradient(135deg, var(--dark-color), #454766);
            color: #ffffff;
            padding: 35px 20px;
            text-align: center;
        }
        .score-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }
        .score-box-wrapper {
            text-align: center;
            min-width: 110px;
        }
        .score-circle {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            margin: 0 auto 10px auto;
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
            border: 4px solid var(--primary-color);
        }
        .score-circle.success { border-color: var(--success-color); color: var(--success-color); }
        .score-circle.primary { border-color: #0d6efd; color: #0d6efd; }
        .score-circle.info { border-color: var(--info-color); color: var(--info-color); }
        .score-circle.warning { border-color: var(--warning-color); color: var(--warning-color); }
        
        .score-number {
            font-size: 1.6rem;
            font-weight: 800;
            line-height: 1.1;
        }
        .score-sub {
            font-size: 0.7rem;
            font-weight: 700;
            color: #6c757d;
        }
        .score-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 700;
            color: #ffffff;
            display: block;
            margin-top: 5px;
        }
        .info-box {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 15px 20px;
            margin-bottom: 15px;
            border-left: 4px solid #ced4da;
        }
        .info-box.success { border-left-color: var(--success-color); }
        .info-box.primary { border-left-color: var(--primary-color); }
        
        .btn-back {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
            border-radius: 30px;
            padding: 10px 25px;
            transition: all 0.3s ease;
        }
        .btn-back:hover {
            background-color: #b81d1d;
            color: white;
            transform: translateY(-2px);
        }
        .ans-correct { color: #28a745; font-weight: bold; }
        .ans-incorrect { color: #dc3545; font-weight: bold; text-decoration: line-through; }
        .essay-block { background: #fff; border-left: 5px solid #ffc107; border-radius: 6px; }

        .ai-grading-card {
            background-color: #ffffff;
            border-left: 6px solid #667eea !important;
        }
        .btn-ai-action {
            background: var(--purple-gradient);
            color: white;
            font-weight: 600;
            border: none;
            border-radius: 30px;
            transition: all 0.3s ease;
        }
        .btn-ai-action:hover {
            color: white;
            opacity: 0.95;
            box-shadow: 0 4px 15px rgba(118, 75, 162, 0.3);
        }
        .ai-feedback-output {
            background-color: #f8f9fc;
            border-radius: 12px;
            line-height: 1.7;
            font-size: 0.95rem;
            white-space: pre-wrap; /* Bảo toàn ký tự xuống dòng từ AI */
        }
        .ai-feedback-output ul { padding-left: 20px; }
        .ai-feedback-output h5 { color: #4e73df; font-weight: 700; margin-top: 15px; }
        .ai-feedback-output h6 { color: #1cc88a; font-weight: 700; margin-top: 10px; }
    </style>
</head>
<body>

    <?php 
    if(file_exists('header_hocvien.php')){
        include('header_hocvien.php'); 
    }
    ?>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-11 col-lg-9">
                
                <div class="card result-card mb-5">
                    <div class="result-header">
                        <div class="score-container">
                            <?php foreach ($skills_data as $sk_id => $sk): ?>
                                <?php if ($sk['total'] > 0): ?>
                                    <div class="score-box-wrapper">
                                        <div class="score-circle <?= $sk['class'] ?>">
                                            <?php if ($sk['is_auto']): 
                                                $skill_score = round(($sk['correct'] / $sk['total']) * 10, 1);
                                            ?>
                                                <span class="score-number"><?= $skill_score ?></span>
                                                <span class="score-sub"><?= $sk['correct'] ?>/<?= $sk['total'] ?> câu</span>
                                            <?php else: ?>
                                                <i class="fas <?= $sk_id == 4 ? 'fa-pen-nib' : 'fa-microphone-alt' ?> fa-xl mb-1"></i>
                                                <span class="score-sub" style="font-weight:700;">Tự luận</span>
                                            <?php endif; ?>
                                        </div>
                                        <span class="score-label"><?= $sk['name'] ?></span>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>

                        <span class="badge bg-danger mb-2 px-3 py-2 text-uppercase"><?= htmlspecialchars($data['loai_de_thi'] ?? '') ?></span>
                        <h3 class="fw-bold mb-0 text-white"><?= htmlspecialchars($data['tieu_de'] ?? '') ?></h3>
                    </div>

                    <div class="card-body p-4">
                        <h5 class="fw-bold text-dark mb-4 text-center"><i class="fas fa-poll me-2 text-danger"></i>THÔNG TIN TỔNG QUAN</h5>
                        
                        <?php if ($total_auto_questions > 0): ?>
                            <div class="info-box success d-flex justify-content-between align-items-center">
                                <div>
                                    <strong class="text-secondary d-block">Kết quả trắc nghiệm tự động</strong>
                                    <span class="fs-5 fw-bold text-success"><?= $correct_auto_answers ?> / <?= $total_auto_questions ?> Câu đúng</span>
                                </div>
                                <i class="fas fa-check-circle text-success fs-2"></i>
                            </div>

                            <div class="mb-4 px-2">
                                <div class="d-flex justify-content-between small fw-bold text-muted mb-1">
                                    <span>Tỷ lệ chính xác trắc nghiệm chung</span>
                                    <span><?= $tile_phan_tram ?>%</span>
                                </div>
                                <div class="progress" style="height: 10px; border-radius: 10px;">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: <?= $tile_phan_tram ?>%" aria-valuenow="<?= $tile_phan_tram ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="info-box primary d-flex justify-content-between align-items-center">
                            <div>
                                <strong class="text-secondary d-block">Thời gian hoàn thành</strong>
                                <span class="fs-6 fw-bold text-dark">
                                    <?= isset($data['ngay_lam']) ? date('H:i:s - d/m/Y', strtotime($data['ngay_lam'])) : '' ?>
                                </span>
                            </div>
                            <i class="far fa-calendar-alt text-danger fs-2"></i>
                        </div>

                        <div class="mt-4 p-4 rounded-4 shadow-sm mb-4" 
                             style="background-color: <?= !empty($data['nhan_xet']) ? '#fff3cd' : '#f8f9fa' ?>; 
                                    border-left: 6px solid <?= !empty($data['nhan_xet']) ? '#ffc107' : '#6c757d' ?>;">
                            
                            <?php if (!empty($data['nhan_xet'])): ?>
                                <h6 class="fw-bold text-warning-emphasis mb-2">
                                    <i class="fas fa-comment-dots me-2"></i>NHẬN XÉT CỦA GIÁO VIÊN CHÍNH THỨC:
                                </h6>
                                <div class="text-dark fs-6" style="white-space: pre-wrap; line-height: 1.6;">
                                    <?= nl2br(htmlspecialchars($data['nhan_xet'])) ?>
                                </div>
                            <?php else: ?>
                                <h6 class="fw-bold text-secondary mb-2">
                                    <i class="far fa-comment-dots me-2"></i>NHẬN XÉT CỦA GIÁO VIÊN CHÍNH THỨC:
                                </h6>
                                <div class="text-muted small fst-italic">
                                    (Hiện tại giáo viên chưa để lại lời phê thủ công cho phần tự luận này.)
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if ($total_teacher_questions > 0): ?>
                            <div class="card ai-grading-card shadow-sm rounded-4 p-4 mb-2">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                    <div>
                                        <h6 class="fw-bold text-dark mb-1"><i class="fas fa-robot text-purple me-2"></i>ƯỚC LƯỢNG ĐIỂM SỐ TỰ LUẬN TỪ AI</h6>
                                        <p class="text-muted small mb-0">Học viên có thể bấm lựa chọn kích hoạt AI chấm để xem trước Band Score dự kiến.</p>
                                    </div>
                                    <button type="button" class="btn btn-ai-action px-4 py-2 shadow-sm btn-sm" id="btn_trigger_ai" onclick="toggleAndRunAi()">
                                        <?php if (!empty($data['ai_cham'])): ?>
                                            <i class="fas fa-eye-slash me-1"></i> Ẩn điểm số AI
                                        <?php else: ?>
                                            <i class="fas fa-magic me-1"></i> Kích hoạt AI chấm bài ngay
                                        <?php endif; ?>
                                    </button>
                                </div>

                                <div id="ai_response_panel" class="mt-3 p-3 border rounded-3 ai-feedback-output text-dark text-justify <?= !empty($data['ai_cham']) ? '' : 'd-none' ?>" <?= !empty($data['ai_cham']) ? 'data-loaded="true"' : '' ?>>
                                    <?php if (!empty($data['ai_cham'])): ?>
                                        <?= nl2br(htmlspecialchars($data['ai_cham'])) ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>

                <?php if (!empty($review_auto)): ?>
                    <div class="card shadow border-0 rounded-4 mb-5">
                        <div class="card-header bg-success text-white py-3">
                            <h6 class="m-0 fw-bold"><i class="fas fa-list-ol me-2"></i>CHI TIẾT BÀI LÀM TRẮC NGHIỆM</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="12%" class="text-center">Câu số</th>
                                            <th width="30%">Phần thi</th>
                                            <th width="24%">Bài làm của bạn</th>
                                            <th width="24%">Đáp án chuẩn</th>
                                            <th width="10%" class="text-center">Kết quả</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($review_auto as $row): ?>
                                            <tr>
                                                <td class="text-center fw-bold"><?= $row['thu_tu'] ?></td>
                                                <td class="text-muted small"><?= htmlspecialchars($row['part_name'] ?? '') ?></td>
                                                <td>
                                                    <?php if ($row['user_ans'] === ''): ?>
                                                        <span class="text-muted fst-italic">(Bỏ trống)</span>
                                                    <?php else: ?>
                                                        <span class="<?= !$row['is_correct'] ? 'ans-incorrect' : 'text-dark fw-bold' ?>">
                                                            <?= htmlspecialchars($row['user_ans']) ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="fw-bold text-success">
                                                    <?= htmlspecialchars($row['correct_ans']) ?>
                                                </td>
                                                <td class="text-center">
                                                    <?php if ($row['is_correct']): ?>
                                                        <i class="fas fa-check-circle text-success fs-4"></i>
                                                    <?php else: ?>
                                                        <i class="fas fa-times-circle text-danger fs-4"></i>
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
                    <div class="card shadow border-0 rounded-4 mb-5">
                        <div class="card-header bg-dark text-white py-3">
                            <h6 class="m-0 fw-bold"><i class="fas fa-keyboard me-2"></i>NỘI DUNG BÀI LÀM TỰ LUẬN</h6>
                        </div>
                        <div class="card-body p-4" style="background-color: #f8f9fa;">
                            <div class="alert alert-info d-flex align-items-center small fw-bold mb-4" role="alert">
                                <i class="fas fa-info-circle me-2 fs-5"></i>
                                <div>Phần tự luận này không chấm điểm số máy, vui lòng xem lời phê nhận xét chi tiết của giáo viên tại bảng tổng quan phía trên.</div>
                            </div>

                            <?php foreach ($review_teacher as $row): ?>
                                <div class="essay-block p-4 mb-4 bg-white shadow-sm rounded border border-start-warning">
                                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                                        <span class="fw-bold text-primary fs-5">
                                            <i class="far fa-edit me-1"></i> Câu số: <?= $row['thu_tu'] ?>
                                            <span class="text-secondary small fw-normal ms-2">(<?= htmlspecialchars($row['part_name'] ?? '') ?>)</span>
                                        </span>
                                    </div>
                                    
                                    <div class="mt-2">
                                        <?php if ($row['loai_ky_nang'] == 5): ?>
                                            <strong class="text-muted d-block mb-2"><i class="fas fa-microphone me-1"></i> File ghi âm bài làm:</strong>
                                            <div class="p-3 border rounded text-dark bg-light d-flex align-items-center" style="min-height: 70px;">
                                                <?php if (empty($row['audio_file'])): ?>
                                                    <span class="text-danger fw-bold">(Học viên không nộp file ghi âm / Bỏ trống)</span>
                                                <?php else: ?>
                                                    <audio controls class="w-100">
                                                        <source src="<?= htmlspecialchars($row['audio_file']) ?>" type="audio/mpeg">
                                                        Trình duyệt của bạn không hỗ trợ nghe file audio.
                                                    </audio>
                                                <?php endif; ?>
                                            </div>
                                        <?php else: ?>
                                            <strong class="text-muted d-block mb-2"><i class="fas fa-quote-left me-1"></i> Văn bản bài làm đã nộp:</strong>
                                            <div class="p-3 border rounded text-dark bg-light" style="white-space: pre-wrap; line-height: 1.7; min-height: 70px;">
                                                <?php if (($row['user_ans'] ?? '') === ''): ?>
                                                    <span class="text-danger fw-bold">(Học viên không nhập nội dung / Bỏ trống)</span>
                                                <?php else: ?>
                                                    <?= nl2br(htmlspecialchars($row['user_ans'])) ?>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="text-center mt-4">
                    <a href="ketqua_danhsach.php" class="btn btn-back shadow-sm px-5 py-2.5 fs-5">
                        <i class="fas fa-arrow-left me-2"></i> Quay lại Lịch sử thi
                    </a>
                </div>

            </div>
        </div>
    </div>

    <textarea id="hidden_ai_payload" class="d-none"><?= htmlspecialchars($ai_payload_text) ?></textarea>
    <input type="hidden" id="hidden_ai_skill" value="<?= htmlspecialchars($ai_skill_detected) ?>">
    <input type="hidden" id="hidden_ai_topic" value="<?= htmlspecialchars($data['tieu_de'] ?? '') ?>">
    <input type="hidden" id="hidden_kq_id" value="<?= $ketqua_id ?>">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    // Hàm phụ trợ xử lý đổi các ký tự markdown sang HTML cơ bản
    function formatMarkdownToHtml(text) {
        if (!text) return "";
        let formatted = text
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>') // Định dạng bold **
            .replace(/###\s*(.*?)(?=\n|$)/g, '<h5>$1</h5>')    // Định dạng heading ###
            .replace(/\n/g, '<br>');                           // Định dạng xuống dòng
        return formatted;
    }

    function toggleAndRunAi() {
        var panel = document.getElementById('ai_response_panel');
        var btn = document.getElementById('btn_trigger_ai');
        var submissionText = document.getElementById('hidden_ai_payload').value.trim();
        var skillType = document.getElementById('hidden_ai_skill').value;
        var topicTitle = document.getElementById('hidden_ai_topic').value;
        var kqId = document.getElementById('hidden_kq_id').value;

        if (!panel.classList.contains('d-none') && panel.getAttribute('data-loaded') === "true") {
            panel.classList.add('d-none');
            btn.innerHTML = '<i class="fas fa-magic me-1"></i> Kích hoạt AI chấm bài ngay';
            return;
        }

        if (panel.classList.contains('d-none') && panel.getAttribute('data-loaded') === "true") {
            panel.classList.remove('d-none');
            btn.innerHTML = '<i class="fas fa-eye-slash me-1"></i> Ẩn điểm số AI';
            return;
        }

        if (!submissionText) {
            alert("Không tìm thấy nội dung bài làm tự luận hoặc file âm thanh hợp lệ để AI phân tích!");
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> AI đang phân tích dữ liệu bài làm...';
        panel.classList.remove('d-none');
        panel.innerHTML = '<span class="text-muted font-italic"><i class="fas fa-network-wired me-1"></i> Đang tải dữ liệu và đối chiếu barem chấm điểm từ Trợ lý ảo... Vui lòng đợi!</span>';

        var formData = new FormData();
        formData.append('skill', skillType);
        formData.append('topic', topicTitle);
        formData.append('submission', submissionText);

        fetch('/Webluyenthi/process_ai_grading.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Đường truyền API lỗi mã ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            btn.disabled = false;
            if (data.success) {
                // Định dạng văn bản bằng HTML
                panel.innerHTML = formatMarkdownToHtml(data.feedback); 
                panel.setAttribute('data-loaded', 'true');
                btn.innerHTML = '<i class="fas fa-eye-slash me-1"></i> Ẩn điểm số AI';

                // Gửi dữ liệu lưu lại vào database
                var saveForm = new FormData();
                saveForm.append('action', 'save_ai_feedback_student');
                saveForm.append('kq_id', kqId);
                saveForm.append('feedback', data.feedback);

                fetch(window.location.href, {
                    method: 'POST',
                    body: saveForm
                });
            } else {
                panel.innerHTML = '<span class="text-danger fw-bold"><i class="fas fa-exclamation-triangle me-1"></i> Lỗi máy chủ AI: ' + (data.message || 'Không có phản hồi') + '</span>';
                btn.innerHTML = '<i class="fas fa-magic me-1"></i> Thử kích hoạt lại';
            }
        })
        .catch(error => {
            btn.disabled = false;
            panel.innerHTML = '<span class="text-danger fw-bold"><i class="fas fa-exclamation-triangle me-1"></i> Lỗi kết nối hệ thống: ' + error.message + '</span>';
            btn.innerHTML = '<i class="fas fa-magic me-1"></i> Thử kích hoạt lại';
        });
    }
    </script>
</body>
</html>