<?php
session_start();

// --- KIỂM TRA PHÂN QUYỀN ĐỒNG BỘ ---
$is_guest = true;
$hocvien_id = -1;
$ten_nguoi_dung = "Khách vãng lai";
$sdt_khach = "";
$namsinh_khach = "";

if (isset($_SESSION['student_logged_in']) && $_SESSION['student_logged_in'] === true && isset($_SESSION['student_id'])) {
    $hocvien_id = intval($_SESSION['student_id']);
    $ten_nguoi_dung = isset($_SESSION['student_name']) ? $_SESSION['student_name'] : "Học viên";
    $is_guest = false; // Đây là học viên chính thức
}

// Tự động kết nối database
$connect_path = dirname(__DIR__, 2) . '/db/connect.php';
if (file_exists($connect_path)) {
    require_once $connect_path;
} else {
    require_once 'C:\xampp\htdocs\Webluyenthi\db\connect.php';
}
if (!isset($conn) && isset($connect)) { $conn = $connect; }
if (!isset($conn) && isset($db)) { $conn = $db; }

$dethi_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql_dethi = "SELECT * FROM dethi WHERE id = $dethi_id";
$res_dethi = mysqli_query($conn, $sql_dethi);
$dethi = mysqli_fetch_assoc($res_dethi);

if (!$dethi) {
    die("<h3 class='text-center mt-5'>Đề thi không tồn tại!</h3>");
}

$sql_parts = "SELECT * FROM bai_doc_audio WHERE dethi_id = $dethi_id ORDER BY id ASC";
$res_parts = mysqli_query($conn, $sql_parts);
$parts = [];
if ($res_parts) {
    while($row = mysqli_fetch_assoc($res_parts)) {
        $parts[] = $row;
    }
}

$current_skill = isset($dethi['ky_nang']) ? strtolower(trim($dethi['ky_nang'])) : '';
$is_writing_or_speaking = ($current_skill === 'writing' || $current_skill === 'speaking');
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Làm bài: <?= htmlspecialchars($dethi['tieu_de']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; overflow: hidden; color: #1e293b; }
        
        /* Top Header UI */
        .top-header { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white; padding: 14px 24px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-bottom: 1px solid #334155; }
        .top-header .badge-skill { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: #fff; font-weight: 700; padding: 6px 14px; border-radius: 6px; margin-right: 12px; letter-spacing: 0.5px; text-transform: uppercase; font-size: 0.85rem; box-shadow: 0 2px 4px rgba(37,99,235,0.2); }
        .top-header .exam-title { font-size: 1.05rem; font-weight: 600; color: #f1f5f9; }
        .timer-box { font-size: 1.25rem; font-weight: 700; background: rgba(255,255,255,0.1); padding: 6px 16px; border-radius: 30px; border: 1px solid rgba(255,255,255,0.15); color: #38bdf8; display: flex; align-items: center; gap: 8px; }
        .btn-submit-test { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white !important; font-weight: 700; padding: 8px 24px; border-radius: 8px; border: none; box-shadow: 0 4px 6px rgba(220,38,38,0.2); transition: all 0.2s ease; }
        .btn-submit-test:hover { transform: translateY(-1px); box-shadow: 0 6px 12px rgba(220,38,38,0.3); }

        /* Workspace Layout */
        .content-wrapper { display: flex; height: calc(100vh - 67px); }
        .left-panel { flex: 7; background: #fff; padding: 24px 32px; overflow-y: auto; border-right: 1px solid #e2e8f0; }
        .right-panel { flex: 5; background: #f8fafc; padding: 24px; overflow-y: auto; display: flex; flex-direction: column; }
        
        <?php if ($is_writing_or_speaking): ?>
        .left-panel { display: none !important; }
        .right-panel { flex: 0 0 100% !important; max-width: 100% !important; padding: 24px 10%; background: #fff; } 
        <?php endif; ?>
        
        /* Content Elements */
        .reading-text { font-size: 16px; line-height: 1.8; color: #334155; }
        .reading-text img, .answer-row img { max-width: 100% !important; height: auto !important; display: block; margin: 20px auto; box-shadow: 0 4px 12px rgba(0,0,0,0.07); border-radius: 8px; border: 1px solid #e2e8f0; }
        .reading-text table { width: 100% !important; border-collapse: collapse; margin-bottom: 24px; border: 1px solid #cbd5e1; border-radius: 6px; overflow: hidden; }
        .reading-text th, .reading-text td { padding: 12px; border: 1px solid #cbd5e1; }
        .reading-text th { background-color: #f1f5f9; color: #0f172a; font-weight: 600; }
        
        /* Navigation Tabs */
        .nav-pills { background: #f1f5f9; padding: 6px; border-radius: 10px; gap: 4px; }
        .nav-pills .nav-link { background: transparent; color: #64748b; border-radius: 8px; padding: 8px 18px; font-weight: 600; font-size: 0.9rem; border: none; transition: all 0.2s ease; }
        .nav-pills .nav-link:hover { color: #1e293b; background: rgba(255,255,255,0.5); }
        .nav-pills .nav-link.active { background-color: #fff; color: #0f172a; box-shadow: 0 2px 6px rgba(0,0,0,0.06); }
        
        /* Answer Sheet Area */
        .answer-container-layout { display: flex; width: 100%; position: relative; flex: 1; overflow: hidden; gap: 16px; }
        .questions-scroll-area { flex: 1; overflow-y: auto; padding-right: 8px; }

        /* Question Box Styling */
        .answer-row { display: flex; flex-wrap: wrap; align-items: flex-start; margin-bottom: 18px; background: #fff; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.02), 0 4px 6px rgba(0,0,0,0.01); transition: border-color 0.2s ease; }
        .answer-row:focus-within { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
        
        .number-flag-zone { display: flex; flex-direction: column; align-items: center; margin-right: 18px; flex-shrink: 0; order: 2; margin-top: 2px; }
        .answer-number { background: #eff6ff; color: #2563eb; font-weight: 700; border-radius: 50%; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; font-size: 0.95rem; border: 1px solid #bfdbfe; }

        .flag-btn { background: none; border: none; color: #94a3b8; cursor: pointer; margin-top: 8px; font-size: 1.1rem; transition: color 0.2s; outline: none !important; }
        .flag-btn:hover { color: #64748b; }
        .flag-btn.flagged { color: #ef4444 !important; }
        
        .question-body-wrapper { flex: 1; display: flex; flex-direction: column; order: 3; width: 100%; }
        .answer-row .lbl-noi-dung-tong { flex: 0 0 100%; width: 100% !important; max-width: 100% !important; order: 1; margin-bottom: 14px; padding: 10px 14px; background-color: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 6px; font-style: italic; color: #475569; font-size: 0.9rem; }
        .answer-row .lbl-tieu-de-cau-hoi { order: 2; margin-bottom: 12px; font-weight: 600; color: #0f172a; background-color: #f0f7ff; padding: 8px 14px; border-left: 4px solid #2563eb; border-radius: 0 6px 6px 0; display: block; width: 100%; font-size: 0.95rem; }
        
        /* Inputs */
        .answer-input { border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px 14px; width: 100%; outline: none; margin-top: 6px; transition: all 0.2s; font-size: 0.95rem; background-color: #fff; }
        .answer-input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
        
        textarea.form-control { border-radius: 8px; border: 1px solid #cbd5e1; padding: 14px; font-size: 0.95rem; }
        textarea.form-control:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }

        /* Custom Radio Groups */
        .radio-group { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 8px; }
        .radio-group label { cursor: pointer; padding: 8px 20px; border: 1px solid #cbd5e1; border-radius: 8px; background: #fff; font-weight: 500; font-size: 0.9rem; display: flex; align-items: center; gap: 8px; margin: 0 !important; transition: all 0.15s ease; user-select: none; color: #475569; }
        .radio-group label:hover { background: #f1f5f9; border-color: #94a3b8; color: #0f172a; }
        .radio-group input[type="radio"] { width: 16px; height: 16px; margin: 0; accent-color: #2563eb; }
        .radio-group label:has(input:checked) { background: #eff6ff; border-color: #2563eb; color: #1e40af; box-shadow: 0 2px 4px rgba(37,99,235,0.05); }
        
        /* Right Navigation Panel */
        .navigation-panel { width: 150px; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; overflow-y: auto; flex-shrink: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.02); height: max-content; max-height: 100%; }
        .navigation-title { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #94a3b8; text-align: center; margin-bottom: 12px; letter-spacing: 0.5px; }
        .grid-nav-numbers { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; }
        
        .nav-num-btn { display: flex; align-items: center; justify-content: center; height: 34px; font-weight: 600; font-size: 0.85rem; background-color: #fff; color: #475569; border: 1px solid #cbd5e1; border-radius: 8px; cursor: pointer; transition: all 0.2s; }
        .nav-num-btn:hover { background-color: #f1f5f9; border-color: #94a3b8; }
        .nav-num-btn.answered { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%) !important; color: #fff !important; border-color: #1d4ed8 !important; box-shadow: 0 2px 4px rgba(29,78,216,0.15); }
        .nav-num-btn.btn-flagged { border: 2px solid #ef4444 !important; position: relative; }
        .nav-num-btn.btn-flagged::after { content: ''; position: absolute; top: 1px; right: 1px; width: 6px; height: 6px; background-color: #ef4444; border-radius: 50%; }
        
        /* Modal Info Enhancements */
        .modal-content { border: none; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); }
        .modal-header { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%) !important; border-bottom: none; padding: 20px; }
        .modal-body { background-color: #fff; }
        .form-control-lg { border-radius: 8px; font-size: 1rem; border: 1px solid #cbd5e1; padding: 12px 16px; height: auto; }
        .form-control-lg:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
        
        @keyframes blink { 50% { opacity: 0.3; } }
        .blink-text { animation: blink 1s linear infinite; }
        .blur-locked { filter: blur(6px); pointer-events: none; user-select: none; transition: filter 0.3s ease; }
    </style>
</head>
<body>

    <?php if ($is_guest): ?>
    <div class="modal fade" id="guestInfoModal" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header text-white text-center d-block">
                    <h5 class="modal-title font-weight-bold m-0"><i class="fas fa-user-edit mr-2 text-info"></i> THÔNG TIN THÍ SINH TỰ DO</h5>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted text-center small mb-4">Vui lòng cung cấp một số thông tin cơ bản để hệ thống lưu trữ kết quả và tiến độ làm bài thi thử của bạn.</p>
                    
                    <div class="form-group mb-3">
                        <label class="font-weight-bold small text-secondary">Họ và tên <span class="text-danger">*</span></label>
                        <input type="text" id="modal_guest_name" class="form-control form-control-lg" placeholder="Ví dụ: Nguyễn Văn A" required>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="font-weight-bold small text-secondary">Số điện thoại <span class="text-danger">*</span></label>
                        <input type="tel" id="modal_guest_phone" class="form-control form-control-lg" placeholder="Ví dụ: 0987654321" required>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="font-weight-bold small text-secondary">Năm sinh <span class="text-danger">*</span></label>
                        <input type="number" id="modal_guest_yob" class="form-control form-control-lg" placeholder="Ví dụ: 2002" min="1950" max="<?= date('Y') ?>" required>
                    </div>
                </div>
                <div class="modal-footer bg-light p-3 d-flex gap-2 border-0">
                    <a href="web_khoahoc.php" class="btn btn-outline-secondary btn-lg font-weight-bold flex-grow-1" style="border-radius: 8px; font-size: 0.95rem;">
                        <i class="fas fa-arrow-left mr-1"></i> Thoát ra ngoài
                    </a>
                    <button type="button" class="btn btn-primary btn-lg font-weight-bold shadow-sm flex-grow-1" style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); border: none; border-radius: 8px; font-size: 0.95rem;" onclick="submitGuestInfo()">
                        Vào làm bài <i class="fas fa-play-circle ml-1"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div id="mainExamContainer" class="<?= $is_guest ? 'blur-locked' : '' ?>">
        
        <div class="top-header">
            <div>
                <span class="badge-skill"><?= htmlspecialchars($dethi['ky_nang']) ?></span>
                <span class="exam-title">IELTS FIGHTER | <?= htmlspecialchars($dethi['tieu_de']) ?></span>
                <span class="ml-3 text-warning font-italic small" id="lbl-display-user">(Thí sinh: <?= htmlspecialchars($ten_nguoi_dung) ?>)</span>
            </div>
            <div class="timer-box">
                <i class="far fa-clock text-info"></i> <span id="time-display"><?= $dethi['thoi_gian'] ?>:00</span>
            </div>
            <button type="button" class="btn-submit-test" onclick="submitExam()">NỘP BÀI</button>
        </div>

        <form id="examForm" method="POST" action="ketquathi.php" enctype="multipart/form-data" class="m-0 p-0">
            <input type="hidden" name="dethi_id" value="<?= $dethi_id ?>">
            
            <input type="hidden" name="is_guest" value="<?= $is_guest ? '1' : '0' ?>">
            <input type="hidden" name="guest_name" id="hidden_guest_name" value="">
            <input type="hidden" name="guest_phone" id="hidden_guest_phone" value="">
            <input type="hidden" name="guest_yob" id="hidden_guest_yob" value="">

            <div class="content-wrapper">
                <?php 
                if (!$is_writing_or_speaking) {
                    include 'lambai_cauhoi.php'; 
                }
                ?>

                <?php include 'lambai_diendapan.php'; ?>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        let isGuest = <?= $is_guest ? 'true' : 'false' ?>;
        let timeLeft = <?= $dethi['thoi_gian'] ?> * 60; 
        let countdownInterval = null;

        let dethiId = <?= $dethi_id ?>;
        let userId = isGuest ? 'guest_temp' : "student_<?= $hocvien_id ?>";
        let STORAGE_ANSWER_KEY = `exam_answers_${dethiId}_${userId}`;
        let STORAGE_TIME_KEY = `exam_time_${dethiId}_${userId}`;

        $(document).ready(function() {
            let savedTime = localStorage.getItem(STORAGE_TIME_KEY);
            if (savedTime !== null) {
                timeLeft = parseInt(savedTime);
            } else {
                timeLeft = <?= $dethi['thoi_gian'] ?> * 60; 
            }

            if (isGuest) {
                $('#guestInfoModal').modal('show');
            } else {
                startExamTimer();
                loadSavedAnswers();
            }
        });

        function submitGuestInfo() {
    let name = $('#modal_guest_name').val().trim();
    let phone = $('#modal_guest_phone').val().trim();
    let yob = $('#modal_guest_yob').val().trim();

    // 1. Kiểm tra trống
    if(name === "" || phone === "" || yob === "") {
        alert("Vui lòng điền đầy đủ tất cả các trường thông tin bắt buộc!");
        return;
    }

    // 2. Bẫy lỗi Số điện thoại (Định dạng Việt Nam: 10 chữ số, bắt đầu bằng số 0)
    let phoneRegex = /^(0[3|5|7|8|9])[0-9]{8}$/;
    if(!phoneRegex.test(phone)) {
        alert("Số điện thoại không hợp lệ! Vui lòng nhập số điện thoại gồm 10 chữ số (Ví dụ: 0987654321).");
        $('#modal_guest_phone').focus();
        return;
    }

    // 3. Bẫy lỗi Năm sinh (Đủ 4 số và nằm trong khoảng hợp lý)
    let yobRegex = /^[0-9]{4}$/;
    let currentYear = new Date().getFullYear(); // Lấy năm hiện tại tự động
    let intYob = parseInt(yob);

    if(!yobRegex.test(yob)) {
        alert("Năm sinh không hợp lệ! Vui lòng nhập đúng định dạng 4 chữ số (Ví dụ: 2002).");
        $('#modal_guest_yob').focus();
        return;
    }
    
    if(intYob < 1950 || intYob > currentYear) {
        alert(`Năm sinh phải nằm trong khoảng từ 1950 đến ${currentYear}!`);
        $('#modal_guest_yob').focus();
        return;
    }

    // --- XỬ LÝ LƯU THÔNG TIN KHI CÁC ĐIỀU KIỆN TRÊN ĐÃ HỢP LỆ ---
    userId = 'guest_' + phone;
    STORAGE_ANSWER_KEY = `exam_answers_${dethiId}_${userId}`;
    STORAGE_TIME_KEY = `exam_time_${dethiId}_${userId}`;

    let savedTime = localStorage.getItem(STORAGE_TIME_KEY);
    if (savedTime !== null) timeLeft = parseInt(savedTime);

    document.getElementById('hidden_guest_name').value = name;
    document.getElementById('hidden_guest_phone').value = phone;
    document.getElementById('hidden_guest_yob').value = yob;

    document.getElementById('lbl-display-user').innerText = "(Thí sinh: " + name + " - Khách)";
    document.getElementById('mainExamContainer').classList.remove('blur-locked');
    $('#guestInfoModal').modal('hide');

    startExamTimer();
    loadSavedAnswers();
}

        function startExamTimer() {
            let timerElement = document.getElementById('time-display');
            clearInterval(countdownInterval);
            
            countdownInterval = setInterval(function() {
                if(timeLeft <= 0) {
                    clearInterval(countdownInterval);
                    clearExamStorage();
                    alert("Hết thời gian làm bài! Hệ thống tự động nộp bài.");
                    document.getElementById("examForm").submit();
                } else {
                    let hours = Math.floor(timeLeft / 3600);
                    let minutes = Math.floor((timeLeft % 3600) / 60);
                    let seconds = timeLeft % 60;
                    let display = (hours > 0 ? (hours < 10 ? "0" : "") + hours + ":" : "") + (minutes < 10 ? "0" : "") + minutes + ":" + (seconds < 10 ? "0" : "") + seconds;
                    timerElement.innerText = display;
                    
                    localStorage.setItem(STORAGE_TIME_KEY, timeLeft);
                    timeLeft--;
                }
            }, 1000);
        }

        function toggleFlag(qNum, btnElement) {
            var icon = btnElement.querySelector('i');
            var navBtn = document.getElementById('nav-btn-' + qNum);
            if (btnElement.classList.contains('flagged')) {
                btnElement.classList.remove('flagged'); icon.className = 'far fa-flag'; if (navBtn) navBtn.classList.remove('btn-flagged');
            } else {
                btnElement.classList.add('flagged'); icon.className = 'fas fa-flag'; if (navBtn) navBtn.classList.add('btn-flagged');
            }
        }

        function navigateToQuestion(qNum, partId) {
            var targetTabLink = $("#tab-" + partId);
            if (targetTabLink.length && !targetTabLink.hasClass('active')) {
                targetTabLink.tab('show');
                $("[id^=answer-]").removeClass("show active");
                $("#answer-" + partId).addClass("show active");
            }
            setTimeout(function() {
                var targetQuestion = document.getElementById("question-box-" + qNum);
                if (targetQuestion) targetQuestion.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }, 150);
        }

        function updateNavigationStatus() {
            let currentAnswers = {};

            document.querySelectorAll('.answer-row').forEach(row => {
                let qNum = row.getAttribute('data-qnum');
                let isAnswered = false;
                
                row.querySelectorAll('.exam-input-check').forEach(input => {
                    if (input.type === 'radio' && input.checked) {
                        isAnswered = true;
                        currentAnswers[input.name] = input.value;
                    }
                    if ((input.tagName === 'TEXTAREA' || input.type === 'text' || input.type === 'hidden') && input.value.trim().length > 0) {
                        isAnswered = true;
                        currentAnswers[input.name] = input.value;
                    }
                });
                let navBtn = document.getElementById('nav-btn-' + qNum);
                if (navBtn) isAnswered ? navBtn.classList.add('answered') : navBtn.classList.remove('answered');
            });

            localStorage.setItem(STORAGE_ANSWER_KEY, JSON.stringify(currentAnswers));
        }

        function loadSavedAnswers() {
            let savedAnswers = localStorage.getItem(STORAGE_ANSWER_KEY);
            if (!savedAnswers) return;

            savedAnswers = JSON.parse(savedAnswers);

            Object.keys(savedAnswers).forEach(inputName => {
                let value = savedAnswers[inputName];
                let input = document.querySelector(`[name="${inputName}"]`);

                if (input) {
                    if (input.type === 'radio') {
                        let radio = document.querySelector(`[name="${inputName}"][value="${value}"]`);
                        if (radio) radio.checked = true;
                    } else if (input.classList.contains('audio-hidden-input')) {
                        input.value = value;
                        let audioPreview = input.closest('.speaking-ui').querySelector('.audio-preview');
                        if (audioPreview && value) {
                            audioPreview.src = value;
                            audioPreview.style.display = 'block';
                        }
                    } else {
                        input.value = value;
                    }
                }
            });

            updateNavigationStatus();
        }

        function clearExamStorage() {
            localStorage.removeItem(STORAGE_ANSWER_KEY);
            localStorage.removeItem(STORAGE_TIME_KEY);
        }

        document.addEventListener('DOMContentLoaded', function() {
            let examForm = document.getElementById('examForm');
            examForm.addEventListener('input', updateNavigationStatus);
            examForm.addEventListener('change', updateNavigationStatus);
        });

        function submitExam() {
            if(confirm("Bạn có chắc chắn muốn nộp bài?")) {
                clearExamStorage();
                document.getElementById("examForm").submit();
            }
        }

        $('a[data-toggle="pill"]').on('shown.bs.tab', function (e) {
            var targetId = $(e.target).attr("href").replace("#content-", "");
            $("[id^=answer-]").removeClass("show active"); $("#answer-" + targetId).addClass("show active");
        });

        document.querySelectorAll('.speaking-ui').forEach(ui => {
            let btnRecord = ui.querySelector('.btn-record'); let btnStop = ui.querySelector('.btn-stop');
            let audioPreview = ui.querySelector('.audio-preview'); let hiddenInput = ui.querySelector('.audio-hidden-input');
            let mediaRecorder; let audioChunks = [];

            btnRecord.addEventListener('click', async () => {
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                    mediaRecorder = new MediaRecorder(stream);
                    mediaRecorder.ondataavailable = event => audioChunks.push(event.data);
                    mediaRecorder.onstop = () => {
                        const audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                        audioPreview.src = URL.createObjectURL(audioBlob); audioPreview.style.display = 'block';
                        const reader = new FileReader(); reader.readAsDataURL(audioBlob);
                        reader.onloadend = () => { hiddenInput.value = reader.result; updateNavigationStatus(); };
                        audioChunks = []; stream.getTracks().forEach(track => track.stop());
                    };
                    mediaRecorder.start(); btnRecord.style.display = 'none'; btnStop.style.display = 'inline-block';
                } catch (err) { alert('Không thể truy cập Microphone!'); }
            });
            btnStop.addEventListener('click', () => {
                if(mediaRecorder && mediaRecorder.state !== 'inactive') {
                    mediaRecorder.stop(); btnRecord.style.display = 'inline-block'; btnRecord.innerHTML = '<i class="fas fa-redo"></i> Thu âm lại'; btnStop.style.display = 'none';
                }
            });
        });

        document.querySelectorAll('.answer-row').forEach(row => {
            let inst = row.querySelector('.lbl-noi-dung-tong'); if(inst) row.insertBefore(inst, row.firstChild);
        });

        window.addEventListener('offline', function() {
            if (document.getElementById('network-alert')) return;
            let alertBox = document.createElement('div');
            alertBox.id = 'network-alert';
            alertBox.innerHTML = `<div style="position: fixed; top: 20px; left: 50%; transform: translateX(-50%); z-index: 9999; background: #ef4444; color: white; padding: 15px 30px; border-radius: 8px; font-weight: bold; box-shadow: 0 10px 25px rgba(239,68,68,0.3); text-align: center;">
                <i class="fas fa-wifi-slash mr-2"></i> MẤT KẾT NỐI INTERNET!<br><span style="font-size: 0.85rem; font-weight: normal; opacity: 0.9;">Hệ thống đã tự động chuyển sang chế độ lưu offline trên thiết bị. Bạn hãy làm bài bình thường, TUYỆT ĐỐI KHÔNG TẢI LẠI HOẶC TẮT TRÌNH DUYỆT.</span>
            </div>`;
            document.body.appendChild(alertBox);
        });

        window.addEventListener('online', function() {
            let alertBox = document.getElementById('network-alert');
            if (alertBox) {
                alertBox.innerHTML = `<div style="position: fixed; top: 20px; left: 50%; transform: translateX(-50%); z-index: 9999; background: #10b981; color: white; padding: 15px 30px; border-radius: 8px; font-weight: bold; box-shadow: 0 10px 25px rgba(16,185,129,0.3);">
                    <i class="fas fa-wifi mr-2"></i> ĐÃ KHÔI PHỤC KẾT NỐI! Toàn bộ tiến trình làm bài đã an toàn.
                </div>`;
                setTimeout(() => { if (alertBox) alertBox.remove(); }, 3500);
            }
        });
    </script>
</body>
</html>