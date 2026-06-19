<?php
// Kiểm tra session và lấy quyền người dùng
if (session_status() == PHP_SESSION_NONE) { session_start(); }
$role = isset($_SESSION['role']) ? intval($_SESSION['role']) : 0; 
?>

<ul class="navbar-nav bg-custom-sidebar sidebar sidebar-dark accordion" id="accordionSidebar">

<a class="sidebar-brand d-flex align-items-center justify-content-center py-4" href="index.php">
    <div class="sidebar-brand-icon">
        <i class="fas fa-user-graduate"></i>
    </div>
    <div class="sidebar-brand-text mx-3 font-weight-bold" style="letter-spacing: 1px;">
        IELTS FIGHTER
    </div>
</a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item active">
        <a class="nav-link" href="index.php">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Tổng quan</span></a>
    </li>

    <hr class="sidebar-divider">

    <?php if($role == 1 || $role == 3): ?>
        <div class="sidebar-heading">
            Trung tâm
        </div>
    <?php endif; ?>

    <?php if($role == 1): ?>
        <li class="nav-item">
            <a class="nav-link" href="nguoidung.php">
                <i class="fas fa-users"></i>
                <span>Quản lý Người dùng</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseDanhmuc"
                aria-expanded="true" aria-controls="collapseDanhmuc">
                <i class="fas fa-stream"></i>
                <span>Quản lý Danh mục</span>
            </a>
            <div id="collapseDanhmuc" class="collapse" aria-labelledby="headingUtilities"
                data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Chức năng:</h6>
                    <a class="collapse-item" href="chinhanh.php">Chi nhánh</a>
                    <a class="collapse-item" href="loaide.php">Loại đề thi</a>
                    <a class="collapse-item" href="loaihocvien.php">Loại học viên</a>
                    <a class="collapse-item" href="cahoc.php">Ca học</a>
                    <a class="collapse-item" href="loaigiangvien.php">Loại giảng viên</a>
                    <a class="collapse-item" href="phonghoc.php">Phòng học</a>
                </div>
            </div>
        </li>
    <?php endif; ?>

    <?php if($role == 1 || $role == 3): ?>
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseHocvien"
                aria-expanded="true" aria-controls="collapseHocvien">
                <i class="fas fa-users"></i>
                <span>Quản lý Cơ sở</span>
            </a>
            <div id="collapseHocvien" class="collapse" aria-labelledby="headingUtilities"
                data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Chức năng:</h6>
                    <a class="collapse-item" href="hocvien.php">Học viên</a>
                    <a class="collapse-item" href="giangvien.php">Giảng viên</a>
                </div>
            </div>
        </li>
    <?php endif; ?>


    <div class="sidebar-heading">
        Học tập & Luyện thi
    </div>

    <?php if($role == 1): ?>
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseSanpham"
                aria-expanded="true" aria-controls="collapseSanpham">
                <i class="fas fa-book"></i>
                <span>Quản lý Khóa học</span>
            </a>
            <div id="collapseSanpham" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Tùy chọn:</h6>
                    <a class="collapse-item" href="khoahoc.php">Khóa học</a>
                    <a class="collapse-item" href="lophoc.php">Quản lý lớp học</a>
                    <a class="collapse-item" href="lichhoc.php">Lịch học và phòng học</a>
                </div>
            </div>
        </li>
    <?php elseif($role == 2): ?>
        <li class="nav-item">
            <a class="nav-link" href="lichhoc.php">
                <i class="fas fa-calendar-alt"></i>
                <span>Lịch học và phòng học</span>
            </a>
        </li>
    <?php endif; ?>

    <?php if($role == 1 || $role == 2 || $role == 3): ?>
        <li class="nav-item">
            <a class="nav-link" href="diemdanh_quanly.php">
                <i class="fas fa-users"></i>
                <span>Điểm danh</span>
            </a>
        </li>
    <?php endif; ?>

    <?php if($role == 1 || $role == 2 || $role == 3): ?>
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBanhang"
                aria-expanded="true" aria-controls="collapseBanhang">
                <i class="fas fa-file-alt"></i>
                <span>Quản lý Đề thi</span>
            </a>
            <div id="collapseBanhang" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Chức năng:</h6>
                    <a class="collapse-item" href="dethi_quanly.php">Đề thi</a>
                    <a class="collapse-item" href="chamdiem.php">Chấm điểm</a>
                </div>
            </div>
        </li>
    <?php endif; ?>

    <?php if($role == 1 || $role == 3): ?>
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseThongkebaoca"
                aria-expanded="true" aria-controls="collapseThongkebaoca">
                <i class="fas fa-comment-dots"></i>
                <span>Tư vấn mới</span>
            </a>
            <div id="collapseThongkebaoca" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Chức năng:</h6>
                    <a class="collapse-item" href="tuvan.php">Liên hệ</a>
                </div>
            </div>
        </li>
    <?php endif; ?>

    <li class="nav-item">
        <a class="nav-link" href="web/web.php">
            <i class="fas fa-globe-asia"></i>
            <span>Website</span></a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>