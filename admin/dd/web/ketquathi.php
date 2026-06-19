<?php
session_start();

// 1. Kết nối cơ sở dữ liệu
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');
if (!isset($conn) && isset($connect)) { $conn = $connect; }

$student_id = isset($_SESSION['student_id']) ? intval($_SESSION['student_id']) : 1;
$ngay_lam = date('Y-m-d H:i:s');

// 2. CHẾ ĐỘ 1: XỬ LÝ NỘP BÀI (POST METHOD)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $dethi_id = isset($_POST['dethi_id']) ? intval($_POST['dethi_id']) : 0;
    $user_answers = isset($_POST['answer']) ? $_POST['answer'] : []; 
    $audio_answers = isset($_POST['audio_answer']) ? $_POST['audio_answer'] : []; 

    // Lấy thông tin đề thi
    $stmt_dethi = $conn->prepare("SELECT * FROM dethi WHERE id = ?");
    $stmt_dethi->bind_param("i", $dethi_id);
    $stmt_dethi->execute();
    $dethi = $stmt_dethi->get_result()->fetch_assoc();

    if (!$dethi) {
        die("<h3 class='text-center mt-5 font-weight-bold text-danger'>Đề thi không tồn tại!</h3>");
    }

    $ky_nang = $dethi['ky_nang'];

    // Lấy danh sách câu hỏi
    $sql_q = "SELECT c.*, b.tieu_de_bai_doc FROM cau_hoi c
              JOIN bai_doc_audio b ON c.bai_doc_id = b.id
              WHERE b.dethi_id = ?
              ORDER BY b.id ASC, c.thu_tu ASC";
    $stmt_q = $conn->prepare($sql_q);
    $stmt_q->bind_param("i", $dethi_id);
    $stmt_q->execute();
    $res_q = $stmt_q->get_result();

    $total_auto_questions = 0;
    $correct_answers = 0;
    $chi_tiet_insert_data = []; 

    // Cấu hình thư mục lưu file ghi âm
    $upload_dir = 'uploads/audio/';
    $full_upload_path = 'C:/xampp/htdocs/Webluyenthi/' . $upload_dir;
    if (!is_dir($full_upload_path)) {
        mkdir($full_upload_path, 0777, true);
    }

    if ($res_q && $res_q->num_rows > 0) {
        while ($q = $res_q->fetch_assoc()) {
            $q_id = $q['id'];
            $correct_ans = trim($q['dap_an_dung']);
            $u_text = isset($user_answers[$q_id]) ? trim($user_answers[$q_id]) : '';
            $u_audio = isset($audio_answers[$q_id]) ? trim($audio_answers[$q_id]) : '';
            
            $final_ans = !empty($u_audio) ? $u_audio : $u_text; 
            $saved_file_path = NULL; 

            // Xử lý file ghi âm Base64 an toàn
            if (!empty($u_audio) && preg_match('/^data:audio\/(\w+);base64,/', $u_audio, $type)) {
                $ext = strtolower($type[1]);
                $allowed_extensions = ['webm', 'mp3', 'wav', 'ogg'];
                if (!in_array($ext, $allowed_extensions)) { $ext = 'webm'; }
                
                $base64_data = substr($u_audio, strpos($u_audio, ',') + 1);
                $audio_binary = base64_decode($base64_data);
                
                if ($audio_binary !== false) {
                    $file_name = 'audio_' . $q_id . '_' . uniqid() . '_' . time() . '.' . $ext;
                    if (file_put_contents($full_upload_path . $file_name, $audio_binary)) {
                        $saved_file_path = $upload_dir . $file_name; 
                        $final_ans = $saved_file_path;
                    }
                }
            }
            
            // Phân loại tự động chấm hay giáo viên chấm
            $loai_cau_hoi = isset($q['loai_cau_hoi']) ? strtolower(trim($q['loai_cau_hoi'])) : '';
            $loai_ky_nang = isset($q['loai_ky_nang']) ? intval($q['loai_ky_nang']) : 0;
            $is_teacher_graded = ($ky_nang == 'Writing' || $ky_nang == 'Speaking' || $loai_cau_hoi === 'essay' || in_array($loai_ky_nang, [4, 5]));

            if (!$is_teacher_graded) {
                $total_auto_questions++;
                if (strtolower($correct_ans) == strtolower($final_ans) && $final_ans !== '') {
                    $correct_answers++;
                }
            }

            $chi_tiet_insert_data[$q_id] = [
                'text'  => ($saved_file_path !== NULL) ? "" : $u_text,
                'audio' => $saved_file_path
            ];
        }
    }

    // Tính điểm trắc nghiệm ban đầu
    $diem_khoi_tao = 0;
    if ($total_auto_questions > 0) {
        $diem_khoi_tao = round(($correct_answers / $total_auto_questions) * 10, 1); 
    }

    // Lưu kết quả tổng quan
    $sql_insert_kq = "INSERT INTO ket_qua (student_id, dethi_id, diem, so_cau_dung, tong_so_cau, ngay_lam) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt_ins_kq = $conn->prepare($sql_insert_kq);
    $stmt_ins_kq->bind_param("iidiis", $student_id, $dethi_id, $diem_khoi_tao, $correct_answers, $total_auto_questions, $ngay_lam);
    
    if (!$stmt_ins_kq->execute()) {
        die("Lỗi lưu kết quả: " . $conn->error);
    }
    $ket_qua_id = $conn->insert_id;

    // Lưu chi tiết đáp án
    if (!empty($chi_tiet_insert_data)) {
        $sql_chitiet = "INSERT INTO chi_tiet_ket_qua (ket_qua_id, cau_hoi_id, bai_lam_text, file_ghi_am) VALUES (?, ?, ?, ?)";
        $stmt_chitiet = $conn->prepare($sql_chitiet);
        foreach ($chi_tiet_insert_data as $cau_hoi_id => $data_rows) {
            $stmt_chitiet->bind_param("iiss", $ket_qua_id, $cau_hoi_id, $data_rows['text'], $data_rows['audio']);
            $stmt_chitiet->execute();
        }
    }

    header("Location: " . $_SERVER['PHP_SELF'] . "?ket_qua_id=" . $ket_qua_id);
    exit();
}

// 3. CHẾ ĐỘ 2: HIỂN THỊ KẾT QUẢ (GET METHOD)
$ket_qua_id = isset($_GET['ket_qua_id']) ? intval($_GET['ket_qua_id']) : 0;
if ($ket_qua_id <= 0) {
    die("<h3 class='text-center mt-5 font-weight-bold'>Không tìm thấy dữ liệu bài thi hợp lệ!</h3>");
}

// Lấy thông tin bảng kết quả
$stmt_kq = $conn->prepare("SELECT kq.*, dt.tieu_de, dt.ky_nang 
                           FROM ket_qua kq 
                           JOIN dethi dt ON kq.dethi_id = dt.id 
                           WHERE kq.id = ? AND kq.student_id = ?");
$stmt_kq->bind_param("ii", $ket_qua_id, $student_id);
$stmt_kq->execute();
$ket_qua = $stmt_kq->get_result()->fetch_assoc();

if (!$ket_qua) {
    die("<h3 class='text-center mt-5 font-weight-bold text-danger'>Kết quả bài thi không tồn tại hoặc bạn không có quyền xem!</h3>");
}

// Lấy danh sách câu hỏi và bài làm chi tiết của sinh viên để hiển thị review
$sql_review = "SELECT c.thu_tu, c.dap_an_dung, c.loai_cau_hoi, c.loai_ky_nang,
                      b.tieu_de_bai_doc, ct.bai_lam_text, ct.file_ghi_am
               FROM chi_tiet_ket_qua ct
               JOIN cau_hoi c ON ct.cau_hoi_id = c.id
               JOIN bai_doc_audio b ON c.bai_doc_id = b.id
               WHERE ct.ket_qua_id = ?
               ORDER BY b.id ASC, c.thu_tu ASC";
$stmt_rev = $conn->prepare($sql_review);
$stmt_rev->bind_param("i", $ket_qua_id);
$stmt_rev->execute();
$res_review = $stmt_rev->get_result();

$review_auto = [];
$review_teacher = [];

$ai_payload_text = "";
$ai_skill_detected = !empty($ket_qua['ky_nang']) ? $ket_qua['ky_nang'] : "Writing";
$file_am_thanh_he_thong = "";
$arr_ai_answers = [];

while ($row = $res_review->fetch_assoc()) {
    $correct_ans = trim($row['dap_an_dung']);
    $user_ans = !empty($row['file_ghi_am']) ? trim($row['file_ghi_am']) : trim($row['bai_lam_text']);
    
    $loai_cau_hoi = strtolower(trim($row['loai_cau_hoi']));
    $loai_ky_nang = intval($row['loai_ky_nang']);
    $is_teacher_graded = ($ket_qua['ky_nang'] == 'Writing' || $ket_qua['ky_nang'] == 'Speaking' || $loai_cau_hoi === 'essay' || in_array($loai_ky_nang, [4, 5]));

    if (!$is_teacher_graded) {
        $is_correct = (strtolower($correct_ans) == strtolower($user_ans) && $user_ans !== '');
        $review_auto[] = [
            'thu_tu' => $row['thu_tu'],
            'part_name' => $row['tieu_de_bai_doc'],
            'user_ans' => $user_ans,
            'correct_ans' => $correct_ans,
            'is_correct' => $is_correct
        ];
    } else {
        $review_teacher[] = [
            'thu_tu' => $row['thu_tu'],
            'part_name' => $row['tieu_de_bai_doc'],
            'user_ans' => $user_ans,
            'is_audio' => !empty($row['file_ghi_am'])
        ];

        if (intval($row['loai_ky_nang']) == 5 || $ket_qua['ky_nang'] == 'Speaking') {
            $ai_skill_detected = "Speaking";
        }
        $txt_content = trim($row['bai_lam_text'] ?? '');
        $audio_content = trim($row['file_ghi_am'] ?? '');

        if (!empty($txt_content)) {
            $arr_ai_answers[] = $txt_content;
        } elseif (!empty($audio_content)) {
            $file_am_thanh_he_thong = $audio_content;
        }
    }
}

if (!empty($arr_ai_answers)) {
    $ai_payload_text = implode("\n", $arr_ai_answers);
}

$diem_hien_tai = floatval($ket_qua['diem']);
$nhan_xet_giao_vien = trim($ket_qua['nhan_xet'] ?? '');
$da_cham_xong = (!empty($nhan_xet_giao_vien) || ($ket_qua['tong_so_cau'] == 0 && $diem_hien_tai > 0)); 
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết quả làm bài | <?= htmlspecialchars($ket_qua['tieu_de']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #f4f5f7; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .result-header { background-color: #fff; padding: 40px 0; border-bottom: 1px solid #ddd; text-align: center; }
        .score-circle { width: 150px; height: 150px; border-radius: 50%; border: 8px solid #28a745; display: flex; align-items: center; justify-content: center; font-size: 3rem; font-weight: bold; color: #28a745; margin: 0 auto 20px; }
        .score-circle.warning { border-color: #ffc107; color: #ffc107; }
        .score-circle.danger { border-color: #dc3545; color: #dc3545; }
        .table-review th { background-color: #e9ecef; }
        .ans-correct { color: #28a745; font-weight: bold; }
        .ans-incorrect { color: #dc3545; font-weight: bold; text-decoration: line-through; }
        .teacher-box { background: #fff3cd; border-left: 6px solid #ffc107; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .essay-block { border-left: 4px solid #17a2b8; border-radius: 4px; }
        
        /* 💥 CẤU HÌNH BIẾN FORM TƯ VẤN THÀNH WIDGET GÓC DƯỚI PHẢI MÀN HÌNH */
        .consultation-box {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 1050;
            background: #ffffff;
            border: 2px solid #dc3545;
            border-radius: 16px;
            max-width: 340px; /* Thu nhỏ bớt chiều rộng để vừa vặn góc phải */
            margin: 0;
            box-shadow: 0 8px 30px rgba(220, 53, 69, 0.2);
            transition: all 0.3s ease;
            text-align: left !important; /* Đổi căn lề trái trông chuyên nghiệp hơn */
        }
        .consultation-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(220, 53, 69, 0.3);
        }
        .consultation-box .close-consultation {
            position: absolute;
            top: 10px;
            right: 12px;
            background: #f1f1f1;
            border: none;
            border-radius: 50%;
            width: 26px;
            height: 26px;
            font-size: 13px;
            color: #666;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        .consultation-box .close-consultation:hover {
            background: #dc3545;
            color: #fff;
        }
        @media (max-width: 576px) {
            .consultation-box {
                bottom: 10px;
                right: 10px;
                left: 10px;
                max-width: calc(100% - 20px);
            }
        }
        
        .ai-response-box {
            background: #fdfbff; 
            max-height: 450px; 
            overflow-y: auto; 
            line-height: 1.7;
            font-size: 14.5px;
        }
    </style>
</head>
<body>

    <div class="d-none">
        <textarea id="hidden_ai_payload"><?= htmlspecialchars($ai_payload_text) ?></textarea>
        <input type="hidden" id="hidden_ket_qua_id" value="<?= intval($ket_qua['id']) ?>">
        <input type="hidden" id="hidden_ai_skill" value="<?= $ai_skill_detected ?>">
        <input type="hidden" id="hidden_ai_topic" value="<?= htmlspecialchars($ket_qua['tieu_de'] ?? '') ?>">
        <input type="hidden" id="hidden_system_audio" value="<?= htmlspecialchars($file_am_thanh_he_thong) ?>">
    </div>

    <div class="result-header shadow-sm">
        <div class="container">
            <h2 class="font-weight-bold text-uppercase mb-3">BÁO CÁO KẾT QUẢ BÀI THI</h2>
            <h5 class="text-muted mb-4"><?= htmlspecialchars($ket_qua['tieu_de']) ?> - Kỹ năng: <span class="badge badge-info px-2 py-1"><?= htmlspecialchars($ket_qua['ky_nang']) ?></span></h5>
            
            <?php if ($ket_qua['tong_so_cau'] > 0): ?>
                <?php 
                    $ratio = ($ket_qua['so_cau_dung'] / $ket_qua['tong_so_cau']);
                    $circle_class = 'danger';
                    if ($ratio >= 0.8) $circle_class = ''; 
                    elseif ($ratio >= 0.5) $circle_class = 'warning'; 
                ?>
                <div class="score-circle <?= $circle_class ?> bg-light shadow-sm">
                    <?= $ket_qua['so_cau_dung'] ?>/<?= $ket_qua['tong_so_cau'] ?>
                </div>
                <h4 class="font-weight-bold text-dark mb-4">Số câu trắc nghiệm đúng (Điểm máy chấm: <?= $diem_hien_tai ?>)</h4>
            <?php endif; ?>

            <?php if (!empty($review_teacher)): ?>
                <?php if ($da_cham_xong): ?>
                    <div class="score-circle bg-light shadow-sm" style="border-color: #17a2b8; color: #17a2b8;">
                        <?= $diem_hien_tai ?>
                    </div>
                    <h4 class="font-weight-bold text-info mb-4"><i class="fas fa-check-double"></i> Đã có điểm chính thức từ Giáo viên</h4>
                <?php else: ?>
                    <div class="score-circle warning bg-light shadow-sm" style="font-size: 1.5rem; text-align: center; padding: 20px;">
                        Chờ<br>Chấm
                    </div>
                    <h4 class="font-weight-bold text-dark mb-4">Bài thi Tự luận / Nói đang chờ Giảng viên chấm điểm thêm</h4>
                <?php endif; ?>
            <?php endif; ?>
            
            <div class="mt-4">
                <a href="../web/web_khoahoc.php" class="btn btn-outline-secondary font-weight-bold px-4 rounded-pill mr-2">
                    <i class="fas fa-home mr-1"></i> Về danh sách đề
                </a>
                
                <button id="btn-ai-scoring" onclick="requestAiAssistance()" class="btn btn-info font-weight-bold px-4 rounded-pill mr-2">
                    <i class="fas fa-brain mr-1"></i> AI Chấm Điểm
                </button>

                <button onclick="window.print()" class="btn btn-primary font-weight-bold px-4 rounded-pill">
                    <i class="fas fa-print mr-1"></i> In kết quả
                </button>
            </div>

            <div class="card shadow border-left-success text-left mx-auto mt-4 <?= !empty($ket_qua['ai_cham']) ? '' : 'd-none' ?>" id="ai_result_container" style="max-width: 800px;">
                <div class="card-header py-3" style="background: linear-gradient(45deg, #28a745, #17a2b8);">
                    <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-robot"></i> Đánh giá kết quả kiểm tra tự động từ Trợ lý AI</h6>
                </div>
                <div class="card-body">
                    <div class="ai-response-box p-3 border rounded text-dark text-justify" id="ai_response_area">
                        <?= isset($ket_qua['ai_cham']) ? nl2br($ket_qua['ai_cham']) : '' ?>
                    </div>
                    <div class="text-right mt-3">
                        <button type="button" class="btn btn-outline-danger btn-sm font-weight-bold" id="btn_delete_ai" onclick="deleteAiResult()">
                            <i class="fas fa-trash-alt"></i> Xóa kết quả chấm AI
                        </button>
                    </div>
                </div>
            </div>

            <div class="consultation-box p-3 shadow" id="consultationPopup">
                <button type="button" class="close-consultation" onclick="closeConsultationForm()" title="Đóng lại">
                    <i class="fas fa-times"></i>
                </button>
                <h6 class="font-weight-bold text-danger mb-2 pr-3">
                    <i class="fas fa-lightbulb mr-1"></i> Tư vấn lộ trình học miễn phí!
                </h6>
                <p class="text-muted mb-3" style="font-size: 12.5px; line-height: 1.5;">Dựa trên kết quả thực tế bài thi này, chuyên gia từ IELTS Fighter sẽ giúp bạn thiết kế lộ trình bứt phá điểm số tối ưu nhất.</p>
                <a href="tuvan.php?khoa=<?= urlencode($ket_qua['tieu_de']) ?>&diem=<?= $diem_hien_tai ?>" class="btn btn-danger btn-sm btn-block font-weight-bold py-2 rounded-pill shadow-sm">
                    <i class="fas fa-paper-plane mr-1"></i> Đăng Ký Tư Vấn Ngay
                </a>
            </div>

        </div>
    </div>

    <div class="container mt-5 mb-5">
        
        <?php if ($da_cham_xong && !empty($nhan_xet_giao_vien)): ?>
            <div class="card teacher-box p-4 mb-5 border-0">
                <h5 class="font-weight-bold mb-3" style="color: #856404;">
                    <i class="fas fa-comment-dots mr-2"></i> LỜI PHÊ & NHẬN XÉT CHI TIẾT CỦA GIÁO VIÊN:
                </h5>
                <div class="p-3 bg-white text-dark rounded border border-warning shadow-sm" style="white-space: pre-line; line-height: 1.6; font-size: 16px;">
                    <?= htmlspecialchars($nhan_xet_giao_vien) ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($review_auto)): ?>
            <div class="card shadow mb-5 border-0">
                <div class="card-header bg-success text-white py-3">
                    <h6 class="m-0 font-weight-bold"><i class="fas fa-list-ol mr-2"></i> CHI TIẾT BÀI LÀM TRẮC NGHIỆM</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-review mb-0">
                            <thead>
                                <tr>
                                    <th width="10%" class="text-center">Câu số</th>
                                    <th width="25%">Phần thi</th>
                                    <th width="30%">Câu trả lời của bạn</th>
                                    <th width="25%">Đáp án chuẩn</th>
                                    <th width="10%" class="text-center">Kết quả</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($review_auto as $row): ?>
                                    <tr>
                                        <td class="text-center font-weight-bold align-middle"><?= $row['thu_tu'] ?></td>
                                        <td class="align-middle text-muted small"><?= htmlspecialchars($row['part_name']) ?></td>
                                        <td class="align-middle">
                                            <?php if ($row['user_ans'] === ''): ?>
                                                <span class="text-muted font-italic">(Bỏ trống)</span>
                                            <?php else: ?>
                                                <span class="<?= !$row['is_correct'] ? 'ans-incorrect' : 'text-dark font-weight-bold' ?>">
                                                    <?= htmlspecialchars($row['user_ans']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="align-middle font-weight-bold text-success">
                                            <?= htmlspecialchars($row['correct_ans']) ?>
                                        </td>
                                        <td class="text-center align-middle">
                                            <?php if ($row['is_correct']): ?>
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
            <div class="card shadow mb-5 border-0">
                <div class="card-header bg-dark text-white py-3">
                    <h6 class="m-0 font-weight-bold"><i class="fas fa-keyboard mr-2"></i> NỘI DUNG BÀI LÀM TỰ LUẬN / GHI ÂM</h6>
                </div>
                <div class="card-body bg-light p-4">
                    
                    <div class="alert alert-info d-flex align-items-center mb-4">
                        <i class="fas fa-info-circle mr-3 fa-2x"></i>
                        <div>Phần thi này đòi hỏi giáo viên chấm trực tiếp hoặc sử dụng tính năng Trợ lý AI ở phía trên để tham khảo đánh giá ngay lập tức.</div>
                    </div>

                    <?php foreach ($review_teacher as $row): ?>
                        <div class="essay-block p-4 mb-4 bg-white shadow-sm">
                            <div class="border-bottom pb-2 mb-3">
                                <span class="font-weight-bold text-info" style="font-size: 1.1rem;">
                                    <i class="far fa-edit mr-1"></i> Câu số: <?= $row['thu_tu'] ?>
                                </span>
                                <span class="text-secondary small ml-2">(<?= htmlspecialchars($row['part_name']) ?>)</span>
                            </div>
                            
                            <div class="mt-2">
                                <strong class="text-muted d-block mb-2"><i class="fas fa-quote-left mr-1"></i> Nội dung đã nộp:</strong>
                                
                                <div class="p-3 border rounded text-dark bg-light" style="min-height: 60px;">
                                    <?php if ($row['is_audio'] === true): ?>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-microphone-alt text-danger mr-3 fa-2x"></i>
                                            <audio controls src="/Webluyenthi/<?= htmlspecialchars($row['user_ans']) ?>" class="w-100" style="outline: none;"></audio>
                                        </div>
                                    <?php elseif ($row['user_ans'] === ''): ?>
                                        <span class="text-danger font-weight-bold">(Bỏ trống / Không có bài làm)</span>
                                    <?php else: ?>
                                        <div style="white-space: pre-wrap; line-height: 1.7;">
                                            <?= nl2br(htmlspecialchars($row['user_ans'])) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <script>
    // 💥 HÀM JAVASCRIPT XỬ LÝ ĐÓNG BOX TƯ VẤN KHI ẤN NÚT X
    function closeConsultationForm() {
        var popup = document.getElementById('consultationPopup');
        if (popup) {
            popup.style.opacity = '0';
            setTimeout(function() {
                popup.style.display = 'none';
            }, 300);
        }
    }

    function requestAiAssistance() {
        var submissionText = document.getElementById('hidden_ai_payload').value.trim();
        var skillType = document.getElementById('hidden_ai_skill').value;
        var topicTitle = document.getElementById('hidden_ai_topic').value;
        var audioFile = document.getElementById('hidden_system_audio').value.trim();
        var ketQuaId = document.getElementById('hidden_ket_qua_id').value; 

        if (skillType === 'Speaking' && submissionText === "" && audioFile !== "") {
            submissionText = "uploads/audio/" + audioFile;
        }

        if (!submissionText || ketQuaId == 0) {
            alert("Hệ thống không tìm thấy nội dung văn bản tự luận hoặc tệp tin âm thanh của bài làm này để tiến hành phân tích!");
            return;
        }

        var btn = document.getElementById('btn-ai-scoring');
        var container = document.getElementById('ai_result_container');
        var responseArea = document.getElementById('ai_response_area');

        btn.disabled = true;
        
        if (skillType === 'Speaking' && submissionText.includes('uploads/audio/')) {
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang phân tích âm thanh...';
            responseArea.innerHTML = '<div class="text-center p-3"><span class="text-info font-weight-bold"><i class="fas fa-microphone-alt fa-pulse mr-2"></i> Đang truyền dữ liệu âm thanh qua máy chủ AI, vui lòng đợi...</span></div>';
        } else {
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> AI đang phân tích...';
            responseArea.innerHTML = '<span class="text-muted font-italic"><i class="fas fa-circle-notch fa-spin mr-1"></i> Đang xử lý chấm điểm theo tiêu chí học thuật quốc tế...</span>';
        }
        
        container.classList.remove('d-none');

        var formData = new FormData();
        formData.append('ket_qua_id', ketQuaId); 
        formData.append('skill', skillType);
        formData.append('topic', topicTitle);
        formData.append('submission', submissionText);

        fetch('../process_ai_grading.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) throw new Error('HTTP ' + response.status);
            return response.json();
        })
        .then(data => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-brain mr-1"></i> AI Chấm Điểm';
            
            if (data.success) {
                responseArea.innerHTML = data.feedback;
                alert("🎉 Trợ lý AI đã hoàn tất chấm điểm và lưu dữ liệu thành công!");
            } else {
                responseArea.innerHTML = '<span class="text-danger font-weight-bold"><i class="fas fa-exclamation-triangle"></i> Lỗi hệ thống: ' + data.message + '</span>';
            }
        })
        .catch(error => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-brain mr-1"></i> AI Chấm Điểm';
            responseArea.innerHTML = '<span class="text-danger"><i class="fas fa-wifi-slash"></i> Lỗi kết nối mạng: ' + error.message + '</span>';
        });
    }

    function deleteAiResult() {
        var ketQuaId = document.getElementById('hidden_ket_qua_id').value;
        if (ketQuaId == 0) return;

        if (!confirm("Bạn có chắc chắn muốn xóa vĩnh viễn kết quả đánh giá của AI đối với bài thi này không?")) {
            return;
        }

        var btnDelete = document.getElementById('btn_delete_ai');
        btnDelete.disabled = true;
        btnDelete.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xóa...';

        var formData = new FormData();
        formData.append('action', 'delete_ai'); 
        formData.append('ket_qua_id', ketQuaId);

        fetch('../process_ai_grading.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) throw new Error('HTTP ' + response.status);
            return response.json();
        })
        .then(data => {
            btnDelete.disabled = false;
            btnDelete.innerHTML = '<i class="fas fa-trash-alt"></i> Xóa kết quả chấm AI';
            
            if (data.success) {
                alert("Đã xóa sạch dữ liệu chấm điểm của AI!");
                document.getElementById('ai_result_container').classList.add('d-none');
                document.getElementById('ai_response_area').innerHTML = '';
            } else {
                alert("Lỗi: " + data.message);
            }
        })
        .catch(error => {
            btnDelete.disabled = false;
            btnDelete.innerHTML = '<i class="fas fa-trash-alt"></i> Xóa kết quả chấm AI';
            alert("Lỗi kết nối: " + error.message);
        });
    }
    </script>
</body>
</html>