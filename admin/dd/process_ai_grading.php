<?php
// Bật dọn bộ đệm đầu ra để ép output luôn luôn là chuỗi JSON sạch
ob_start();
header('Content-Type: application/json; charset=utf-8');

// Tắt hiển thị các lỗi Warning/Notice vặt của PHP chèn xen ngang làm hỏng cấu trúc chuỗi JSON
ini_set('display_errors', 0);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Phương thức truyền dữ liệu không hợp lệ.']);
    exit;
}

// 1. KẾT NỐI DATABASE ĐỂ TỰ ĐỘNG CẬP NHẬT CỘT AI_CHAM
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');
if (!isset($conn) && isset($connect)) { $conn = $connect; }
if (!isset($conn) && isset($db)) { $conn = $db; }

if (!isset($conn)) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Hệ thống không thể kết nối tới cơ sở dữ liệu.']);
    exit;
}

// Nhận tham số từ Ajax FormData gửi qua
$ket_qua_id = isset($_POST['ket_qua_id']) ? intval($_POST['ket_qua_id']) : 0;
$skill = isset($_POST['skill']) ? $_POST['skill'] : 'Writing';
$topic = isset($_POST['topic']) ? trim($_POST['topic']) : '';
$submission = isset($_POST['submission']) ? trim($_POST['submission']) : '';

if ($ket_qua_id === 0) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Mã ID bài làm gửi lên bị trống.']);
    exit;
}

// -----------------------------------------------------------------
// ĐÓN NHẬN VÀ THỰC THI LỆNH XÓA KẾT QUẢ AI
// -----------------------------------------------------------------
if (isset($_POST['action']) && $_POST['action'] === 'delete_ai') {
    $sql_delete_ai = "UPDATE ket_qua SET ai_cham = NULL WHERE id = $ket_qua_id";
    if (mysqli_query($conn, $sql_delete_ai)) {
        ob_clean();
        echo json_encode(['success' => true]);
        exit;
    } else {
        ob_clean();
        echo json_encode(['success' => false, 'message' => 'Lỗi kết nối cơ sở dữ liệu, không thể xóa dữ liệu AI.']);
        exit;
    }
}

// Kiểm tra bổ sung: Nếu không phải hành động xóa thì nội dung bài nộp không được rỗng
if (empty($submission)) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Nội dung bài nộp gửi lên bị trống.']);
    exit;
}

// CẤU HÌNH API KEY CỦA GROQ
$api_key = "NHAP_KEY_GROQ_VAO_DAY";

// -----------------------------------------------------------------
// TỰ ĐỘNG XỬ LÝ SPEECH-TO-TEXT NẾU PHÁT HIỆN LÀ FILE ÂM THANH
// -----------------------------------------------------------------
$prefix_text = "";

// Nhận diện bất kỳ chuỗi nào kết thúc bằng đuôi âm thanh phổ biến
if (preg_match('/[a-zA-Z0-9_\-\.]+\.(webm|mp3|wav|ogg|m4a|aac)/i', $submission, $matches)) {
    
    // Tìm đường dẫn file tuyệt đối chính xác trên máy chủ XAMPP
    $clean_filename = $matches[0];
    $absolute_path = '';

    // Khảo sát thử các đường dẫn lưu tệp âm thanh thực tế trong project Webluyenthi
    $possible_paths = [
        'C:\xampp\htdocs\Webluyenthi\uploads\audio\\' . $clean_filename,
        'C:\xampp\htdocs\Webluyenthi\uploads\\' . $clean_filename,
        'C:\xampp\htdocs\Webluyenthi\\' . str_replace('/', '\\', $submission)
    ];

    foreach ($possible_paths as $path) {
        if (file_exists($path)) {
            $absolute_path = $path;
            break;
        }
    }

    // Nếu tìm thấy file âm thanh tồn tại trên ổ đĩa, tiến hành gọi API dịch giọng nói sang văn bản (STT)
    if (!empty($absolute_path)) {
        $cFile = new CURLFile($absolute_path);
        $ch_whisper = curl_init();
        curl_setopt($ch_whisper, CURLOPT_URL, 'https://api.groq.com/openai/v1/audio/transcriptions');
        curl_setopt($ch_whisper, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch_whisper, CURLOPT_POST, true);
        // Tắt kiểm tra SSL phòng lỗi môi trường localhost của XAMPP không kết nối được
        curl_setopt($ch_whisper, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch_whisper, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $groq_key,
            'Content-Type: multipart/form-data'
        ]);
        curl_setopt($ch_whisper, CURLOPT_POSTFIELDS, [
            'file' => $cFile,
            'model' => 'whisper-large-v3',
            'temperature' => '0.0',
            'response_format' => 'json',
            'language' => 'en'
        ]);

        $response_whisper = curl_exec($ch_whisper);
        
        if (curl_errno($ch_whisper)) {
            $error_msg = curl_error($ch_whisper);
            ob_clean();
            echo json_encode(['success' => false, 'message' => 'Lỗi kết nối Whisper STT: ' . $error_msg]);
            curl_close($ch_whisper);
            exit;
        }
        curl_close($ch_whisper);

        $result_whisper = json_decode($response_whisper, true);
        if (isset($result_whisper['text']) && !empty(trim($result_whisper['text']))) {
            $submission = trim($result_whisper['text']);
            $prefix_text = "<div class='alert alert-info py-2 small'><i class='fas fa-microphone-alt'></i> <strong>Bản dịch bài nói tự động (Transcript):</strong> <br><span class='font-italic'>\"" . htmlspecialchars($submission) . "\"</span></div><hr>";
        } else {
            ob_clean();
            echo json_encode([
                'success' => false, 
                'message' => 'AI không thể nhận diện được giọng nói từ file ghi âm này. Vui lòng kiểm tra lại micrô hoặc thiết bị ghi.'
            ]);
            exit;
        }
    } else {
        ob_clean();
        echo json_encode(['success' => false, 'message' => 'Hệ thống tìm thấy tên file âm thanh nhưng tệp tin không tồn tại thực tế trên máy chủ: ' . $submission]);
        exit;
    }
}

// -----------------------------------------------------------------
// KHỞI TẠO ĐOẠN PHÂN TÍCH CHẤM ĐIỂM SỬ DỤNG MODEL MỚI THAY THẾ
// -----------------------------------------------------------------
$prompt = "You are an expert IELTS Examiner. Grade the following student response for the IELTS " . $skill . " exam.\n\n";
$prompt .= "Topic/Prompt: " . $topic . "\n\n";
$prompt .= "Student Submission:\n\"" . $submission . "\"\n\n";
$prompt .= "Provide a detailed evaluation with clear structured feedback, sub-scores for IELTS criteria, and correction for grammar/vocabulary errors.";

$post_data = [
    'model' => 'llama-3.3-70b-versatile', 
    'messages' => [
        ['role' => 'system', 'content' => 'You give strict but constructive feedback in Vietnamese, while quoting original sentences in English for correction.'],
        ['role' => 'user', 'content' => $prompt]
    ],
    'temperature' => 0.3
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://api.groq.com/openai/v1/chat/completions');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Tránh lỗi chứng chỉ SSL trên môi trường localhost
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $groq_key,
    'Content-Type: application/json'
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($post_data, JSON_UNESCAPED_UNICODE));

$response = curl_exec($ch);

if (curl_errno($ch)) {
    $error_msg = curl_error($ch);
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Lỗi kết nối tới máy chủ Groq Llama: ' . $error_msg]);
    curl_close($ch);
    exit;
}
curl_close($ch);

$result = json_decode($response, true);

// KIỂM TRA PHẢN HỒI LỖI TRỰC TIẾP TỪ SERVER API
if (isset($result['error']['message'])) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Lỗi từ nhà cung cấp Groq: ' . $result['error']['message']]);
    exit;
}

if (isset($result['choices'][0]['message']['content'])) {
    $ai_feedback = trim($result['choices'][0]['message']['content']);
    
    // LƯU CHUỖI VĂN BẢN MARKDOWN GỐC HOẶC ĐÃ SƠ CHẾ VÀO DATABASE
    $safe_ai_feedback = mysqli_real_escape_string($conn, $ai_feedback);
    $sql_auto_save = "UPDATE ket_qua SET ai_cham = '$safe_ai_feedback' WHERE id = $ket_qua_id";
    mysqli_query($conn, $sql_auto_save);

    // Chuyển đổi định dạng văn bản Markdown thô của AI sang mã HTML để hiển thị
    $formatted_feedback = htmlspecialchars($ai_feedback, ENT_QUOTES, 'UTF-8');
    $formatted_feedback = preg_replace('/^\s*[\-\*]\s+(.*)$/m', '<li>$1</li>', $formatted_feedback); 
    $formatted_feedback = preg_replace('/### (.*)/', '<h6 class="font-weight-bold text-dark mt-3 mb-1"><i class="fas fa-caret-right text-info mr-1"></i> $1</h6>', $formatted_feedback);
    $formatted_feedback = preg_replace('/## (.*)/', '<h5 class="font-weight-bold text-primary mt-4 mb-2">$1</h5>', $formatted_feedback);
    $formatted_feedback = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $formatted_feedback);
    $formatted_feedback = nl2br($formatted_feedback);
    
    // Khắc phục bọc các cặp <li> lỗi thành một cụm danh sách hoàn chỉnh
    $formatted_feedback = preg_replace('/(<li>.*<\/li>)/s', '<ul>$1</ul>', $formatted_feedback);

    // Xóa toàn bộ ký tự HTML thừa phát sinh ở đầu file nếu dính từ file gộp trước đó
    ob_clean(); 
    echo json_encode([
        'success' => true,
        'feedback' => $prefix_text . $formatted_feedback
    ]);
    exit;
} else {
    ob_clean();
    echo json_encode([
        'success' => false, 
        'message' => 'Cấu trúc phản hồi lỗi hoặc không xác định. Nội dung gốc từ server: ' . substr($response, 0, 150)
    ]);
    exit;
}