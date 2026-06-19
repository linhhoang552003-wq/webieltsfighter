<?php
// ===== 1. SESSION =====
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// ===== 2. LOGIC ĐĂNG XUẤT TỰ ĐỘNG =====
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $_SESSION = array();
    if (ini_get("session_use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
    echo "<script>window.location.href = 'login.html';</script>";
    exit();
}

// ===== 3. LẤY THÔNG TIN USER TỪ SQL BẢNG USERS =====
$userName = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : "Khách";
$dbUserAvatar = ""; 

// Biến bổ sung phục vụ bẫy kiểm tra file vật lý và tạo đường dẫn hiển thị chuẩn xác
$hasTopAvatar = false;
$topAvatarUrl = "";

if (isset($_SESSION['user_id'])) {
    $session_user_id = intval($_SESSION['user_id']);
    
    if (!isset($conn)) {
        include_once('C:/xampp/htdocs/Webluyenthi/db/connect.php');
    }
    
    if (isset($conn)) {
        $sql_nav_user = "SELECT avatar FROM users WHERE id = $session_user_id LIMIT 1";
        $res_nav_user = mysqli_query($conn, $sql_nav_user);
        if ($res_nav_user && mysqli_num_rows($res_nav_user) > 0) {
            $row_nav_user = mysqli_fetch_assoc($res_nav_user);
            $dbUserAvatar = $row_nav_user['avatar'];
            
            // XỬ LÝ CHUỖI AN TOÀN: Loại bỏ các chuỗi thư mục lặp lại nếu DB có lưu sẵn
            if (!empty($dbUserAvatar)) {
                $dbUserAvatar = str_replace('uploads/', '', $dbUserAvatar);
                $dbUserAvatar = str_replace('avatar/', '', $dbUserAvatar);
            }
        }
    }
}

// Kiểm tra sự tồn tại vật lý của tệp ảnh để quyết định hiển thị Ảnh hay Chữ cái
if (!empty($dbUserAvatar) && $dbUserAvatar != 'default-avatar.png') {
    $pathTop1 = "C:/xampp/htdocs/Webluyenthi/uploads/avatar/" . $dbUserAvatar;
    $pathTop2 = "C:/xampp/htdocs/Webluyenthi/uploads/" . $dbUserAvatar;
    
    if (file_exists($pathTop1)) {
        $hasTopAvatar = true;
        $topAvatarUrl = "/Webluyenthi/uploads/avatar/" . $dbUserAvatar;
    } elseif (file_exists($pathTop2)) {
        $hasTopAvatar = true;
        $topAvatarUrl = "/Webluyenthi/uploads/" . $dbUserAvatar;
    }
}
?>

<nav class="navbar navbar-expand navbar-light topbar mb-4 static-top shadow-sm custom-topbar">

    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 navbar-search">
        <div class="input-group search-box">
            <input type="text" class="form-control border-0 small" placeholder="Tìm kiếm...">
            <div class="input-group-append">
                <button class="btn btn-search" type="button">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
    </form>

    <ul class="navbar-nav ml-auto align-items-center">

        <div class="topbar-divider d-none d-sm-block"></div>

        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown"
                role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                <span class="mr-2 d-none d-lg-inline username">
                    <?php echo htmlspecialchars($userName); ?>
                </span>

                <?php if ($hasTopAvatar && !empty($topAvatarUrl)): ?>
                    <img class="img-profile rounded-circle avatar" src="<?= $topAvatarUrl ?>" alt="avatar" style="width: 32px; height: 32px; object-fit: cover; border: 1px solid #ddd;">
                <?php else: 
                    // Nếu không tồn tại file ảnh, hệ thống tự động sinh vòng tròn chữ cái đại diện lấy từ tên
                    $nameTrimmed = trim($userName);
                    $words = explode(' ', $nameTrimmed);
                    $lastWord = end($words);
                    $firstLetter = mb_strtoupper(mb_substr($lastWord, 0, 1, 'UTF-8'), 'UTF-8');
                ?>
                    <div class="rounded-circle bg-primary text-white font-weight-bold d-inline-flex align-items-center justify-content-center border" 
                         style="width: 32px; height: 32px; font-size: 14px; text-transform: uppercase; user-select: none;">
                        <?= $firstLetter ?>
                    </div>
                <?php endif; ?>
            </a>

            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in">

                <a class="dropdown-item" href="thongtin.php">
                    <i class="fas fa-user mr-2"></i> Thông tin
                </a>

                <div class="dropdown-divider"></div>

                <a class="dropdown-item text-danger" href="?action=logout" onclick="return confirm('Bạn có chắc chắn muốn đăng xuất không?');">
                    <i class="fas fa-sign-out-alt mr-2"></i> Đăng xuất
                </a>

            </div>
        </li>

    </ul>
</nav>