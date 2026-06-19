<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');

// --- ĐỒNG BỘ KẾT NỐI DATABASE ---
if (!isset($conn) && isset($connect)) { $conn = $connect; }
if (!isset($conn) && isset($db)) { $conn = $db; }

// --- 1. KIỂM TRA ĐĂNG NHẬP ---
$student_id = isset($_SESSION['student_id']) ? intval($_SESSION['student_id']) : 4; 

// --- 2. TRUY VẤN THÔNG TIN TÀI KHOẢN HỌC VIÊN ---
$sql_profile = "SELECT * FROM hocvien WHERE id = ?";
$stmt_profile = mysqli_prepare($conn, $sql_profile);
mysqli_stmt_bind_param($stmt_profile, "i", $student_id);
mysqli_stmt_execute($stmt_profile);
$res_profile = mysqli_stmt_get_result($stmt_profile);

if (!$res_profile || mysqli_num_rows($res_profile) == 0) {
    echo "<div class='container mt-5 alert alert-danger text-center'>Không tìm thấy thông tin tài khoản học viên này!</div>";
    exit();
}
$profile = mysqli_fetch_assoc($res_profile);
mysqli_stmt_close($stmt_profile);


// --- 3. TRUY VẤN TẤT CẢ KHÓA HỌC, LỚP HỌC VÀ TRẠNG THÁI HỌC ---
$sql_courses = "SELECT lh.id AS lophoc_id, lh.name AS ten_lophoc, kh.name AS ten_khoahoc, lhv.status AS trang_thai_lop
                FROM lophoc_hocvien lhv
                INNER JOIN lophoc lh ON lhv.lophoc_id = lh.id 
                INNER JOIN khoahoc kh ON lh.khoahoc_id = kh.id 
                WHERE lhv.hocvien_id = ?";

$stmt_courses = mysqli_prepare($conn, $sql_courses);
mysqli_stmt_bind_param($stmt_courses, "i", $student_id);
mysqli_stmt_execute($stmt_courses);
$res_courses = mysqli_stmt_get_result($stmt_courses);

$list_courses = [];
while ($row = mysqli_fetch_assoc($res_courses)) {
    $lh_id = $row['lophoc_id'];
    
    // Khởi tạo trạng thái đề thi mặc định
    $row['co_giuaky'] = false;
    $row['co_cuoiky'] = false;
    $row['ten_de_giuaky'] = '';
    $row['ten_de_cuoiky'] = '';

    // ĐÃ SỬA: ldt.lop_id thành ldt.lophoc_id để đúng với cấu trúc DB
    $sql_exams = "SELECT dt.tieu_de AS ten_dethi, dt.loai_de_thi AS loai_dethi 
                  FROM lop_dethi ldt
                  INNER JOIN dethi dt ON ldt.dethi_id = dt.id
                  WHERE ldt.lop_id = ?";
    
    $stmt_exams = mysqli_prepare($conn, $sql_exams);
    mysqli_stmt_bind_param($stmt_exams, "i", $lh_id);
    mysqli_stmt_execute($stmt_exams);
    $res_exams = mysqli_stmt_get_result($stmt_exams);
    
    while ($exam = mysqli_fetch_assoc($res_exams)) {
        $type = trim($exam['loai_dethi']);
        
        if ($type == 'giuaky' || $type == '1' || mb_strpos(mb_strtolower($type), 'giữa') !== false) {
            $row['co_giuaky'] = true;
            $row['ten_de_giuaky'] = $exam['ten_dethi'];
        } elseif ($type == 'cuoiky' || $type == '2' || mb_strpos(mb_strtolower($type), 'cuối') !== false) {
            $row['co_cuoiky'] = true;
            $row['ten_de_cuoiky'] = $exam['ten_dethi'];
        }
    }
    mysqli_stmt_close($stmt_exams);

    $list_courses[] = $row;
}
mysqli_stmt_close($stmt_courses);


// Xử lý hình ảnh hiển thị
$dbStudentAvatar = isset($profile['avatar']) ? $profile['avatar'] : '';
if (!empty($dbStudentAvatar)) {
    $dbStudentAvatar = str_replace('uploads/', '', $dbStudentAvatar);
    $dbStudentAvatar = str_replace('avatar/', '', $dbStudentAvatar);
}

$has_stud_avatar = false;
$stud_avatar_url = "";
if (!empty($dbStudentAvatar) && $dbStudentAvatar != 'default-avatar.png') {
    $pathStud1 = "C:/xampp/htdocs/Webluyenthi/uploads/avatar/" . $dbStudentAvatar;
    $pathStud2 = "C:/xampp/htdocs/Webluyenthi/uploads/" . $dbStudentAvatar;
    
    if (file_exists($pathStud1)) {
        $has_stud_avatar = true;
        $stud_avatar_url = "/Webluyenthi/uploads/avatar/" . $dbStudentAvatar;
    } elseif (file_exists($pathStud2)) {
        $has_stud_avatar = true;
        $stud_avatar_url = "/Webluyenthi/uploads/" . $dbStudentAvatar;
    }
}

// --- 4. TÍNH TOÁN % ĐIỂM DANH ---
$pt_diemdanh = 0;
$sql_attendance = "SELECT 
                    COUNT(*) as tong_buoi,
                    SUM(CASE WHEN UPPER(TRIM(trang_thai)) = 'V' OR UPPER(TRIM(trang_thai)) = 'M' THEN 1 ELSE 0 END) as so_buoi_di_hoc
                   FROM diem_danh 
                   WHERE hocvien_id = ?";

$stmt_att = mysqli_prepare($conn, $sql_attendance);
mysqli_stmt_bind_param($stmt_att, "i", $student_id);
mysqli_stmt_execute($stmt_att);
$res_attendance = mysqli_stmt_get_result($stmt_att);

if ($res_attendance) {
    $attendance_data = mysqli_fetch_assoc($res_attendance);
    $tong_buoi = intval($attendance_data['tong_buoi']);
    $so_buoi_di_hoc = intval($attendance_data['so_buoi_di_hoc']);
    if ($tong_buoi > 0) { $pt_diemdanh = round(($so_buoi_di_hoc / $tong_buoi) * 100, 1); }
}
mysqli_stmt_close($stmt_att);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hồ sơ cá nhân - Học viên</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root { 
            --primary-color: #e12d2d; 
            --dark-color: #2b2d42; 
            --purple-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        body { font-family: 'Montserrat', sans-serif; background-color: #f4f6f9; }
        .profile-header {
            background: linear-gradient(135deg, var(--dark-color), #454766);
            color: #ffffff; padding: 50px 0; border-radius: 0 0 25px 25px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .avatar-container { position: relative; width: 110px; height: 110px; margin: 0 auto 15px; }
        .avatar-wrapper {
            width: 100px; height: 100px; background: var(--purple-gradient); color: white;
            font-size: 2.5rem; font-weight: 700; display: flex; align-items: center; justify-content: center;
            border-radius: 50%; border: 4px solid white; box-shadow: 0 4px 15px rgba(0,0,0,0.15); overflow: hidden; margin: 0 auto;
        }
        .avatar-upload-btn {
            position: absolute; bottom: 5px; right: 5px; background: #ffffff; color: var(--dark-color);
            width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 0.9rem; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.2); border: 1px solid #ddd;
        }
        .main-card { background: #ffffff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.06); border: none; }
        .nav-pills .nav-link { color: var(--dark-color); font-weight: 600; border-radius: 20px; padding: 10px 20px; }
        .nav-pills .nav-link.active { background: var(--purple-gradient); color: white; }

        /* Đường gạch ngang tên Khóa Học */
        .course-title-divider {
            display: flex; align-items: center; text-align: center; color: var(--dark-color); font-weight: 700; margin-bottom: 15px;
        }
        .course-title-divider::before, .course-title-divider::after { content: ''; flex: 1; border-bottom: 2px dashed #ced4da; }
        .course-title-divider:not(:empty)::before { margin-right: .75em; }
        .course-title-divider:not(:empty)::after { margin-left: .75em; }
        
        .class-box {
            border: 2px solid #e9ecef; border-left: 5px solid var(--primary-color);
            background-color: #ffffff; border-radius: 12px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }
    </style>
</head>
<body>

    <?php include('header_hocvien.php'); ?>

    <div class="profile-header text-center mb-5">
        <div class="container">
            <div class="avatar-container">
                <div class="avatar-wrapper" id="avatar_preview_box">
                    <?php if ($has_stud_avatar && !empty($stud_avatar_url)): ?>
                        <img id="img_current_avatar" src="<?= htmlspecialchars($stud_avatar_url) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        <?php 
                            $name_parts = explode(' ', trim($profile['name'] ?? 'U'));
                            $last_word = end($name_parts);
                            $fallback_char = mb_strtoupper(mb_substr($last_word, 0, 1, 'utf-8'), 'utf-8');
                        ?>
                        <span id="txt_avatar_fallback"><?= $fallback_char ?></span>
                    <?php endif; ?>
                </div>
                <label for="student_avatar_input" class="avatar-upload-btn"><i class="fas fa-camera"></i></label>
                <input type="file" id="student_avatar_input" style="display: none;" accept="image/*">
            </div>
            
            <h3 class="fw-bold text-white mb-1"><?= htmlspecialchars($profile['name']) ?></h3>
            <p class="text-white-50 small mb-2"><i class="fas fa-id-card me-1"></i> Mã học viên: #<?= intval($profile['id']) ?></p>
            
            <div class="d-flex justify-content-center flex-wrap gap-2 mt-2">
                <span class="badge bg-success px-3 py-2 rounded-pill text-uppercase">Tài khoản: <?= htmlspecialchars($profile['status'] ?? 'Active') ?></span>
                <span class="badge bg-danger text-white px-3 py-2 rounded-pill fw-bold shadow-sm"><i class="fas fa-calendar-check me-1"></i> Tỉ lệ đi học: <?= $pt_diemdanh ?>%</span>
            </div>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-9">
                
                <ul class="nav nav-pills justify-content-center mb-4 gap-2" id="profileTab" role="tablist">
                    <li class="nav-item"><button class="nav-link active shadow-sm" id="info-tab" data-bs-toggle="tab" data-bs-target="#info-pane" type="button" role="tab"><i class="fas fa-user-edit me-2"></i>Thông tin cá nhân</button></li>
                    <li class="nav-item"><button class="nav-link shadow-sm" id="exam-tab" data-bs-toggle="tab" data-bs-target="#exam-pane" type="button" role="tab"><i class="fas fa-graduation-cap me-2"></i>Trạng thái khóa học</button></li>
                    <li class="nav-item"><button class="nav-link shadow-sm" id="attendance-tab" data-bs-toggle="tab" data-bs-target="#attendance-pane" type="button" role="tab"><i class="fas fa-calendar-alt me-2"></i>Lịch sử điểm danh</button></li>
                    <li class="nav-item"><button class="nav-link shadow-sm" id="password-tab" data-bs-toggle="tab" data-bs-target="#password-pane" type="button" role="tab"><i class="fas fa-key me-2"></i>Đổi mật khẩu</button></li>
                </ul>

                <div class="tab-content" id="profileTabContent">
                    
                    <div class="tab-pane fade show active" id="info-pane" role="tabpanel"><?php include('web_hocvien_hoso.php'); ?></div>

                    <div class="tab-pane fade" id="exam-pane" role="tabpanel">
                        <div class="card main-card p-4 shadow-sm">
                            <h4 class="fw-bold text-dark mb-4"><i class="fas fa-book-reader text-danger me-2"></i>Thông tin khóa học hiện tại</h4>
                            
                            <?php if (!empty($list_courses)): ?>
                                <?php foreach ($list_courses as $index => $course): ?>
                                    <div class="course-group <?= ($index > 0) ? 'mt-5' : '' ?>">
                                        
                                        <div class="course-title-divider h6 text-uppercase">
                                            <i class="fas fa-graduation-cap text-danger me-2"></i>
                                            Khóa học: <?= htmlspecialchars($course['ten_khoahoc']) ?>
                                        </div>
                                        
                                        <div class="class-box">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                                
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light text-danger rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; flex-shrink: 0;">
                                                        <i class="fas fa-school fa-lg"></i>
                                                    </div>
                                                    <div>
                                                        <span class="text-muted small text-uppercase fw-bold d-block mb-1">Lớp học đang tham gia</span>
                                                        <strong class="text-dark h5 mb-0 d-block"><?= htmlspecialchars($course['ten_lophoc']) ?></strong>
                                                    </div>
                                                </div>
                                                
                                                <div class="exam-status-badges d-flex flex-column gap-2 text-end align-items-end">
                                                    
                                                    <div>
                                                        <?php 
                                                        $status_lop = $course['trang_thai_lop'] ?? 'Đang học';
                                                        $badge_class = ($status_lop == 'Đã hoàn thành') ? 'bg-primary text-white' : 'bg-warning text-dark';
                                                        ?>
                                                        <span class="badge <?= $badge_class ?> p-2 shadow-sm fw-bold">
                                                            <i class="fas fa-info-circle me-1"></i> Trạng thái lớp: <?= htmlspecialchars($status_lop) ?>
                                                        </span>
                                                    </div>

                                                    <div>
                                                        <?php if ($course['co_giuaky']): ?>
                                                            <span class="badge bg-success p-2 shadow-sm" title="<?= htmlspecialchars($course['ten_de_giuaky']) ?>">
                                                                <i class="fas fa-check-circle me-1"></i> Đã có đề giữa kỳ
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="badge bg-secondary p-2 opacity-75">
                                                                <i class="fas fa-times-circle me-1"></i> Chưa có đề thi giữa kỳ
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                    
                                                    <div>
                                                        <?php if ($course['co_cuoiky']): ?>
                                                            <span class="badge bg-success p-2 shadow-sm" title="<?= htmlspecialchars($course['ten_de_cuoiky']) ?>">
                                                                <i class="fas fa-check-circle me-1"></i> Đã có đề cuối kỳ
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="badge bg-secondary p-2 opacity-75">
                                                                <i class="fas fa-times-circle me-1"></i> Chưa có đề thi cuối kỳ
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="alert alert-warning text-center my-3 shadow-sm">
                                    <i class="fas fa-exclamation-triangle fa-lg me-2"></i> Học viên chưa được phân vào lớp học nào!
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="attendance-pane" role="tabpanel">
                        <?php 
                        $hocvien_id = isset($student_id) ? intval($student_id) : 4;
                        
                        if (isset($_GET['lophoc_id'])) {
                            $lophoc_id = intval($_GET['lophoc_id']);
                        } else {
                            $lophoc_id = (!empty($list_courses) && isset($list_courses[0]['lophoc_id'])) ? intval($list_courses[0]['lophoc_id']) : 0;
                        }
                        
                        include('web_hocvien_diemdanh.php'); 
                        ?>
                    </div>
                    
                    <div class="tab-pane fade" id="password-pane" role="tabpanel"><?php include('web_hocvien_matkhau.php'); ?></div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>