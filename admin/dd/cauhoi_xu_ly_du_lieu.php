<?php
// 1. KẾT NỐI DATABASE VÀ INCLUDE HEADER
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');

if (!isset($conn) && isset($connect)) { $conn = $connect; }
if (!isset($conn) && isset($db)) { $conn = $db; }

$passage_id = isset($_GET['passage_id']) ? (int)$_GET['passage_id'] : 0;
$sub_skill_get = isset($_GET['sub_skill']) ? trim($_GET['sub_skill']) : '';

// -----------------------------------------------------------------
// CỔNG XỬ LÝ UPLOAD ẢNH TOÀN CỤC CHO CKEDITOR
// -----------------------------------------------------------------
if (isset($_GET['upload_type']) && $_GET['upload_type'] == 'ckeditor') {
    if (isset($_FILES['upload']) && $_FILES['upload']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['upload']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $upload_dir = 'C:/xampp/htdocs/Webluyenthi/uploads/dethi/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $new_filename = 'img_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
            $target_path = $upload_dir . $new_filename;
            $web_url = '/Webluyenthi/uploads/dethi/' . $new_filename;
            
            if (move_uploaded_file($_FILES['upload']['tmp_name'], $target_path)) {
                $CKEditorFuncNum = isset($_GET['CKEditorFuncNum']) ? (int)$_GET['CKEditorFuncNum'] : 1;
                echo "<script type='text/javascript'>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$web_url', 'Tải ảnh lên thành công!');</script>";
                exit;
            }
        }
    }
    exit;
}

$passage = null;
if ($passage_id > 0) {
    $sql_p = "SELECT p.*, d.tieu_de as ten_de, d.ky_nang as ky_nang_tong 
              FROM bai_doc_audio p 
              JOIN dethi d ON p.dethi_id = d.id 
              WHERE p.id = $passage_id";
    $res_p = mysqli_query($conn, $sql_p);
    $passage = mysqli_fetch_assoc($res_p);
}

if (!$passage) {
    die("<div class='alert alert-danger m-4'>Dữ liệu phân đoạn đề thi không tồn tại!</div>");
}

$ky_nang = $passage['ky_nang_tong'];
if ($ky_nang == 'FullTest') {
    if (!empty($sub_skill_get)) {
        $ky_nang = $sub_skill_get;
    } else {
        $check_string = mb_strtolower($passage['tieu_de_bai_doc'] . ' ' . ($passage['loai_thanh_phan'] ?? ''), 'UTF-8');
        if (strpos($check_string, 'listen') !== false) { $ky_nang = 'Listening'; }
        elseif (strpos($check_string, 'read') !== false) { $ky_nang = 'Reading'; }
        elseif (strpos($check_string, 'write') !== false) { $ky_nang = 'Writing'; }
        elseif (strpos($check_string, 'speak') !== false) { $ky_nang = 'Speaking'; }
    }
}

$ky_nang_id = 3; 
switch (strtolower($ky_nang)) {
    case 'reading':   $ky_nang_id = 2; break;
    case 'listening': $ky_nang_id = 3; break;
    case 'writing':   $ky_nang_id = 4; break;
    case 'speaking':  $ky_nang_id = 5; break;
}

$is_reading   = ($ky_nang_id === 2);
$is_listening = ($ky_nang_id === 3);
$is_writing   = ($ky_nang_id === 4);
$is_speaking  = ($ky_nang_id === 5);

$next_order = 1;
$sql_max = "SELECT MAX(thu_tu) as max_stt FROM cau_hoi WHERE bai_doc_id = $passage_id";
$res_max = mysqli_query($conn, $sql_max);
if ($res_max && $row_max = mysqli_fetch_assoc($res_max)) {
    if ($row_max['max_stt'] !== null) {
        $next_order = (int)$row_max['max_stt'] + 1;
    }
}

// 2. XỬ LÝ LƯU FORM DỮ LIỆU CÂU HỎI
if (isset($_POST['btnSaveQuestion'])) {
    $loai_cau_hoi = mysqli_real_escape_string($conn, $_POST['loai_cau_hoi']);
    $noi_dung_tong = $_POST['noi_dung_cau_hoi']; 
    $loai_ky_nang_safe = mysqli_real_escape_string($conn, $ky_nang_id);
    
    if ($loai_cau_hoi == 'essay' || $loai_cau_hoi == 'speaking') {
        $thu_tu = (int)$_POST['thu_tu_single'];
        $tieu_de_single = isset($_POST['tieu_de_cau_hoi_single']) ? trim($_POST['tieu_de_cau_hoi_single']) : '';
        
        $full_noi_dung = "<div class='wrapper-cau-hoi-thi'>";
        if (!empty($noi_dung_tong)) {
            $full_noi_dung .= "<div class='lbl-noi-dung-tong'>" . $noi_dung_tong . "</div>";
        }
        if (!empty($tieu_de_single)) {
            $full_noi_dung .= "<div class='lbl-tieu-de-cau-hoi'>" . htmlspecialchars($tieu_de_single) . "</div>";
        }
        $full_noi_dung .= "</div>";
        
        $noi_dung_final = mysqli_real_escape_string($conn, $full_noi_dung);
        $dap_an_dung = isset($_POST['dap_an_dung_single']) ? mysqli_real_escape_string($conn, trim($_POST['dap_an_dung_single'])) : '';
        if (empty($dap_an_dung)) { $dap_an_dung = "Giáo viên chấm thủ công"; }

        $sql_ins = "INSERT INTO cau_hoi (bai_doc_id, thu_tu, loai_cau_hoi, noi_dung_cau_hoi, dap_an_dung, loai_ky_nang) 
                    VALUES ($passage_id, $thu_tu, '$loai_cau_hoi', '$noi_dung_final', '$dap_an_dung', '$loai_ky_nang_safe')";
        if(mysqli_query($conn, $sql_ins)) {
            echo "<script>alert('Lưu dữ liệu đề thi thành công!'); window.location.href='cauhoi_them.php?passage_id=$passage_id&sub_skill=$ky_nang';</script>";
        }
    } else {
        $thu_tu_arr = isset($_POST['thu_tu_arr']) ? $_POST['thu_tu_arr'] : [];
        $tieu_de_arr = isset($_POST['tieu_de_cau_hoi_arr']) ? $_POST['tieu_de_cau_hoi_arr'] : [];
        
        // Nhận về mảng 2 chiều chứa danh sách các đáp án của từng hàng [rowIndex][subIndex]
        $dap_an_dung_arr = isset($_POST['dap_an_dung_arr']) ? $_POST['dap_an_dung_arr'] : [];
        $success_count = 0;
        
        // Trích xuất tuần tự các danh sách đáp án để tránh việc không đồng bộ khóa (keys) của mảng
        $dap_an_tuon_tu = array_values($dap_an_dung_arr);
        
        if (count($thu_tu_arr) > 0) {
            for ($i = 0; $i < count($thu_tu_arr); $i++) {
                
                $chuoi_gộp_dap_an = '';
                // Kiểm tra xem hàng hiện tại có chứa mảng đáp án không
                if (isset($dap_an_tuon_tu[$i]) && is_array($dap_an_tuon_tu[$i])) {
                    // Dùng array_map để trim khoảng trắng dư của từng ô đáp án thay thế
                    $sub_answers = array_map('trim', $dap_an_tuon_tu[$i]);
                    // Lọc bỏ toàn bộ các ô nhập bị trống
                    $sub_answers = array_filter($sub_answers, function($val) {
                        return $val !== '';
                    });
                    
                    // Gộp các đáp án đúng được chấp nhận lại bằng dấu gạch đứng " | "
                    $chuoi_gộp_dap_an = implode(' | ', $sub_answers);
                }
                
                // Chỉ thực hiện thêm vào database khi câu hỏi có ít nhất một đáp án đúng
                if ($chuoi_gộp_dap_an !== '') { 
                    $da_safe = mysqli_real_escape_string($conn, $chuoi_gộp_dap_an);
                    $stt = (int)$thu_tu_arr[$i];
                    $td = isset($tieu_de_arr[$i]) ? trim($tieu_de_arr[$i]) : '';
                    
                    $full_noi_dung = "<div class='wrapper-cau-hoi-thi'>";
                    if ($i === 0 && !empty($noi_dung_tong)) {
                        $full_noi_dung .= "<div class='lbl-noi-dung-tong'>" . $noi_dung_tong . "</div>";
                    }
                    if (!empty($td)) {
                        $full_noi_dung .= "<div class='lbl-tieu-de-cau-hoi'>" . htmlspecialchars($td) . "</div>";
                    }
                    $full_noi_dung .= "</div>";
                    
                    $noi_dung_safe = mysqli_real_escape_string($conn, $full_noi_dung);
                    
                    $sql_ins = "INSERT INTO cau_hoi (bai_doc_id, thu_tu, loai_cau_hoi, noi_dung_cau_hoi, dap_an_dung, loai_ky_nang) 
                                VALUES ($passage_id, $stt, '$loai_cau_hoi', '$noi_dung_safe', '$da_safe', '$loai_ky_nang_safe')";
                    if (mysqli_query($conn, $sql_ins)) { $success_count++; }
                }
            }
            echo "<script>alert('Đã tạo thành công $success_count câu hỏi!'); window.location.href='cauhoi_them.php?passage_id=$passage_id&sub_skill=$ky_nang';</script>";
        }
    }
}
?>