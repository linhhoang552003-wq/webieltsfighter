<?php
// =================================================================
// MODULE THÀNH PHẦN: CHỈ CHỨA LOGIC XỬ LÝ BACKGROUND VÀ AJAX AI
// =================================================================

$ai_payload_text = ""; 
$ai_skill_detected = "Writing";
$file_am_thanh_he_thong = "";

// TỰ ĐỘNG PHÂN TÍCH VÀ ĐÓNG GÓI CHUỖI PAYLOAD
if (isset($res_ct) && $res_ct && mysqli_num_rows($res_ct) > 0) {
    $arr_answers = [];
    mysqli_data_seek($res_ct, 0); 

    while ($row_ct = mysqli_fetch_assoc($res_ct)) {
        if (intval($row_ct['loai_ky_nang']) == 5) {
            $ai_skill_detected = "Speaking";
        }

        $txt_content = isset($row_ct['bai_lam_text']) ? trim($row_ct['bai_lam_text']) : '';
        $audio_content = isset($row_ct['file_ghi_am']) ? trim($row_ct['file_ghi_am']) : '';

        if (!empty($txt_content)) {
            $arr_answers[] = $txt_content;
        } elseif (!empty($audio_content)) {
            $arr_answers[] = "[Học viên nộp bài bằng file âm thanh: " . $audio_content . "]. Vui lòng xóa dòng này và nhập nội dung transcript bài nói để AI bắt đầu phân tích.";
            $file_am_thanh_he_thong = $audio_content;
        }
    }

    if (!empty($arr_answers)) {
        $ai_payload_text = implode("\n", $arr_answers);
    }
    
    mysqli_data_seek($res_ct, 0); 
}
?>

<div class="card shadow-sm mb-4 d-none">
    <textarea id="hidden_ai_payload"><?= htmlspecialchars($ai_payload_text) ?></textarea>
</div>

<input type="hidden" id="hidden_ket_qua_id" value="<?= isset($info['id']) ? intval($info['id']) : 0 ?>">
<input type="hidden" id="hidden_ai_skill" value="<?= $ai_skill_detected ?>">
<input type="hidden" id="hidden_ai_topic" value="<?= htmlspecialchars($info['ten_de_thi'] ?? '') ?>">
<input type="hidden" id="hidden_system_audio" value="<?= htmlspecialchars($file_am_thanh_he_thong) ?>">

<script>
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
        alert("Không tìm thấy nội dung văn bản bài làm hoặc ID bài làm để gửi lên AI!");
        return;
    }

    var btn = document.getElementById('btn_run_ai');
    var container = document.getElementById('ai_result_container');
    var responseArea = document.getElementById('ai_response_area');
    var aiChamInput = document.getElementById('ai_cham_input');

    btn.disabled = true;
    
    if (skillType === 'Speaking' && submissionText.includes('uploads/audio/')) {
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Bước 1/2: Đang dịch file...';
        responseArea.innerHTML = '<div class="text-center p-3"><span class="text-purple font-weight-bold"><i class="fas fa-microphone-alt fa-pulse mr-2"></i> Đang truyền file qua Groq Whisper, vui lòng chờ...</span></div>';
    } else {
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Trợ lý AI đang chấm bài...';
        responseArea.innerHTML = '<span class="text-muted font-italic">Đang kết nối AI và phân tích barem chấm điểm IELTS...</span>';
    }
    
    container.classList.remove('d-none');

    var formData = new FormData();
    formData.append('ket_qua_id', ketQuaId); 
    formData.append('skill', skillType);
    formData.append('topic', topicTitle);
    formData.append('submission', submissionText);

    fetch('process_ai_grading.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) throw new Error('HTTP ' + response.status);
        return response.json();
    })
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-magic"></i> AI CHẤM THỬ BÀI NÀY';
        
        if (data.success) {
            responseArea.innerHTML = data.feedback;
            if (aiChamInput) {
                aiChamInput.value = data.feedback; 
            }
            alert("🎉 AI đã chấm điểm và tự động lưu trực tiếp vào cơ sở dữ liệu thành công!");
        } else {
            responseArea.innerHTML = '<span class="text-danger font-weight-bold"><i class="fas fa-exclamation-triangle"></i> Lỗi: ' + data.message + '</span>';
        }
    })
    .catch(error => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-magic"></i> AI CHẤM THỬ BÀI NÀY';
        responseArea.innerHTML = '<span class="text-danger"><i class="fas fa-wifi-slash"></i> Lỗi kết nối mạng: ' + error.message + '</span>';
    });
}

function copyToFeedbackForm() {
    var aiText = document.getElementById('ai_response_area').innerText;
    var feedbackTextarea = document.getElementById('nhan_xet');
    if (feedbackTextarea) {
        feedbackTextarea.value = aiText;
    } else {
        alert("Không tìm thấy form nhận xét để sao chép!");
    }
}

// =================================================================
// 💥 2 HÀM MỚI BỔ SUNG: XỬ LÝ HÀNH ĐỘNG XÓA KẾT QUẢ AI & GIÁO VIÊN
// =================================================================

// 1. Hàm xóa vĩnh viễn kết quả AI thông qua Ajax ngầm gửi lên Server
function deleteAiResult() {
    var ketQuaId = document.getElementById('hidden_ket_qua_id').value;
    
    if (ketQuaId == 0) {
        alert("Không tìm thấy ID kết quả hợp lệ để tiến hành xóa!");
        return;
    }

    if (!confirm("Bạn có chắc chắn muốn xóa vĩnh viễn kết quả chấm thử của AI cho bài làm này không?")) {
        return;
    }

    var btnDelete = document.getElementById('btn_delete_ai');
    btnDelete.disabled = true;
    btnDelete.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xóa...';

    var formData = new FormData();
    formData.append('action', 'delete_ai'); // Đóng gói action để file process_ai_grading nhận diện
    formData.append('ket_qua_id', ketQuaId);

    fetch('process_ai_grading.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) throw new Error('HTTP ' + response.status);
        return response.json();
    })
    .then(data => {
        btnDelete.disabled = false;
        btnDelete.innerHTML = '<i class="fas fa-trash-alt"></i> Xóa AI';
        
        if (data.success) {
            alert("Đã dọn dẹp và xóa sạch kết quả chấm của AI trong cơ sở dữ liệu!");
            // Giấu vùng hiển thị AI đi và dọn sạch dữ liệu cũ trên màn hình
            document.getElementById('ai_result_container').classList.add('d-none');
            document.getElementById('ai_response_area').innerHTML = '';
            if (document.getElementById('ai_cham_input')) {
                document.getElementById('ai_cham_input').value = '';
            }
        } else {
            alert("Gặp lỗi khi xóa dữ liệu từ máy chủ: " + data.message);
        }
    })
    .catch(error => {
        btnDelete.disabled = false;
        btnDelete.innerHTML = '<i class="fas fa-trash-alt"></i> Xóa AI';
        alert("Lỗi đường truyền mạng: " + error.message);
    });
}

// 2. Hàm xóa nhanh dữ liệu nhận xét thô trên màn hình của Giáo viên
function clearTeacherFeedback() {
    var feedbackTextarea = document.getElementById('nhan_xet');
    if (feedbackTextarea) {
        if (feedbackTextarea.value.trim() === "") {
            alert("Form nhận xét của giáo viên hiện tại đã trống sẵn!");
            return;
        }
        if (confirm("Bạn có chắc chắn muốn xóa trắng nội dung trên form nhận xét không? (Lưu ý: Để cập nhật trạng thái xóa trắng này vào Database, bạn hãy bấm tiếp nút 'LƯU NHẬN XÉT CHÍNH THỨC' sau khi xóa).")) {
            feedbackTextarea.value = '';
            feedbackTextarea.focus();
        }
    }
}
</script>