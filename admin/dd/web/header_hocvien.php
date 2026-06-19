<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
// Đồng bộ kiểm tra trạng thái đăng nhập chính xác bằng biến $_SESSION['student_logged_in']
$isLoggedIn = isset($_SESSION['student_logged_in']) && $_SESSION['student_logged_in'] === true;
$studentName = $isLoggedIn ? $_SESSION['student_name'] : "";
?>
<nav class="navbar navbar-expand-lg bg-white py-3 shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand text-brand fw-bold fs-3" href="web.php">IELTS FIGHTER</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 text-uppercase">
                <li class="nav-item"><a class="nav-link" href="web.php">Trang chủ</a></li>
                <li class="nav-item"><a class="nav-link" href="web_khoahoc.php">Khóa học</a></li>
                <li class="nav-item"><a class="nav-link" href="web_lichkhaigiang.php">Lịch khai giảng</a></li>
                <li class="nav-item">
                    <a class="nav-link fw-bold text-danger" href="danhsachluyenthi.php">Thi online</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                
                <?php if (!$isLoggedIn): ?>
                    <a href="tuvan.php" class="btn btn-outline-brand rounded-pill px-4">TƯ VẤN</a>
                    
                    <a href="login_hocvien.php" class="btn btn-brand rounded-pill px-4">ĐĂNG NHẬP</a>
                <?php else: ?>
                    <div class="dropdown">
                        <button class="btn btn-brand rounded-pill px-4 dropdown-toggle shadow-sm" type="button" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-graduate me-2"></i> <?php echo htmlspecialchars($studentName); ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow mt-3" aria-labelledby="userMenu">
                            <li><a class="dropdown-item py-2" href="web_hocvien.php"><i class="fas fa-id-card me-2 text-muted"></i> Hồ sơ của tôi</a></li>
                            <li><a class="dropdown-item py-2" href="ketqua_danhsach.php"><i class="fas fa-history me-2 text-muted"></i> Kết quả thi</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item py-2 text-danger" href="logout_hocvien.php"><i class="fas fa-sign-out-alt me-2"></i> Đăng xuất</a></li>
                        </ul>
                    </div>
                <?php endif; ?>
                
            </div>
        </div>
    </div>
</nav>