<?php
// Khởi động session nếu chưa được khởi động
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require_once('C:/xampp/htdocs/Webluyenthi/db/connect.php');

// Lấy ID người dùng đang đăng nhập
$user_id = isset($_SESSION['id']) ? (int)$_SESSION['id'] : (isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 1);

// Thực hiện câu lệnh truy vấn (Đã tích hợp u.avatar)
$sql_str = "SELECT u.id, u.name, u.phone, u.email, u.ngaysinh, u.status, u.role, u.loaigiangvien_id, u.avatar,
                    l.name AS loaigiangvien_name
            FROM users u
            LEFT JOIN loaigiangvien l ON u.loaigiangvien_id = l.id
            WHERE u.id = $user_id";

$result = mysqli_query($conn, $sql_str);
$user = mysqli_fetch_assoc($result);

if ($user) {
    $role_text = 'Học viên';
    if ($user['role'] == 1) {
        $role_text = 'Admin';
    } elseif ($user['role'] == 2) {
        $role_text = 'Giảng viên (' . ($user['loaigiangvien_name'] ?? 'Chưa phân loại') . ')';
    }

    $display_date = (!empty($user['ngaysinh']) && $user['ngaysinh'] != '0000-00-00 00:00:00') 
                    ? date('d/m/Y', strtotime($user['ngaysinh'])) 
                    : 'Chưa cập nhật';
    
    // Lấy chữ cái đầu tiên của tên làm Avatar viết tắt phòng trường hợp không có ảnh
    $words = explode(' ', trim($user['name']));
    $first_letter = mb_strtoupper(mb_substr(end($words), 0, 1, 'utf-8'), 'utf-8');

    // ⚡ XỬ LÝ ĐƯỜNG DẪN ẢNH: Xóa bỏ tiền tố lặp nếu DB lưu cả chữ 'uploads/'
    $clean_avatar = $user['avatar'];
    if (!empty($clean_avatar)) {
        $clean_avatar = str_replace('uploads/', '', $clean_avatar);
        $clean_avatar = str_replace('avatar/', '', $clean_avatar);
    }

    // Kiểm tra file tồn tại thực tế
    $has_avatar = false;
    $avatar_url = "";
    if (!empty($clean_avatar) && $clean_avatar != 'default-avatar.png') {
        $path1 = "C:/xampp/htdocs/Webluyenthi/uploads/avatar/" . $clean_avatar;
        $path2 = "C:/xampp/htdocs/Webluyenthi/uploads/" . $clean_avatar;
        
        if (file_exists($path1)) {
            $has_avatar = true;
            $avatar_url = "/Webluyenthi/uploads/avatar/" . $clean_avatar;
        } elseif (file_exists($path2)) {
            $has_avatar = true;
            $avatar_url = "/Webluyenthi/uploads/" . $clean_avatar;
        }
    }
} else {
    echo "<div class='container-fluid mt-4'><div class='alert alert-danger'>Không tìm thấy thông tin tài khoản cá nhân!</div></div>";
    require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php');
    exit;
}
?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h3 class="h3 mb-0 text-gray-800">Hồ sơ cá nhân</h3>
        <div>
            <button type="button" class="d-none d-sm-inline-block btn btn-sm btn-warning shadow-sm px-3 mr-2 font-weight-bold text-dark" data-toggle="modal" data-target="#modalDoiMatKhau">
                <i class="fas fa-key fa-sm mr-2 text-dark"></i>Đổi mật khẩu
            </button>
            <a href="nguoidung_edit.php?id=<?= $user['id'] ?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm px-3 font-weight-bold">
                <i class="fas fa-user-edit fa-sm text-white-50 mr-2"></i>Cập nhật hồ sơ
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-body text-center pt-5 pb-4">
                    
                    <div class="mx-auto mb-3" style="width: 100px; height: 100px;">
                        <?php if ($has_avatar && !empty($avatar_url)): ?>
                            <img src="<?= $avatar_url ?>" 
                                 class="rounded-circle border shadow" 
                                 style="width: 100px; height: 100px; object-fit: cover;">
                        <?php else: ?>
                            <div class="bg-gradient-primary text-white d-flex align-items-center justify-content-center rounded-circle border shadow" 
                                 style="width: 100px; height: 100px; font-size: 2.2rem; font-weight: 700; text-transform: uppercase; user-select: none;">
                                <?= htmlspecialchars($first_letter) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <h5 class="font-weight-bold text-gray-900 mb-1"><?= htmlspecialchars($user['name']) ?></h5>
                    <p class="text-muted small mb-3">Mã số thành viên: <span class="text-primary font-weight-bold">#<?= $user['id'] ?></span></p>
                    
                    <div class="mb-4">
                        <?php if($user['role'] == 1): ?>
                            <span class="badge badge-danger p-2 px-3 shadow-sm" style="font-size: 85%">Hệ thống Admin</span>
                        <?php elseif($user['role'] == 2): ?>
                            <span class="badge badge-warning text-dark p-2 px-3 shadow-sm" style="font-size: 85%">Giảng viên ban</span>
                        <?php else: ?>
                            <span class="badge badge-info p-2 px-3 shadow-sm" style="font-size: 85%">Học viên</span>
                        <?php endif; ?>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="d-flex justify-content-between align-items-center px-3">
                        <span class="text-muted small font-weight-bold text-uppercase">Trạng thái</span>
                        <span class="font-weight-bold <?= (trim($user['status']) == 'Hoạt động' || $user['status'] == '1') ? 'text-success' : 'text-secondary' ?>">
                            <i class="fas fa-circle fa-sm mr-1"></i> <?= htmlspecialchars($user['status'] ?? 'Hoạt động') ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-white d-flex align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-id-card mr-2"></i>Thông tin chi tiết hồ sơ</h6>
                </div>
                <div class="card-body px-4 py-2">
                    
                    <div class="row align-items-center py-3 border-bottom">
                        <div class="col-sm-4 text-muted font-weight-bold mb-1 mb-sm-0">
                            <i class="fas fa-user-circle mr-2 text-gray-400"></i>Họ và tên
                        </div>
                        <div class="col-sm-8 text-gray-900 font-weight-bold">
                            <?= htmlspecialchars($user['name']) ?>
                        </div>
                    </div>

                    <div class="row align-items-center py-3 border-bottom">
                        <div class="col-sm-4 text-muted font-weight-bold mb-1 mb-sm-0">
                            <i class="fas fa-briefcase mr-2 text-gray-400"></i>Vai trò hệ thống
                        </div>
                        <div class="col-sm-8 text-gray-700">
                            <?= htmlspecialchars($role_text) ?>
                        </div>
                    </div>

                    <div class="row align-items-center py-3 border-bottom">
                        <div class="col-sm-4 text-muted font-weight-bold mb-1 mb-sm-0">
                            <i class="fas fa-calendar-alt mr-2 text-gray-400"></i>Ngày tháng năm sinh
                        </div>
                        <div class="col-sm-8 text-gray-700">
                            <?= $display_date ?>
                        </div>
                    </div>

                    <div class="row align-items-center py-3 border-bottom">
                        <div class="col-sm-4 text-muted font-weight-bold mb-1 mb-sm-0">
                            <i class="fas fa-phone mr-2 text-gray-400"></i>Số điện thoại
                        </div>
                        <div class="col-sm-8 text-gray-700 font-weight-bold text-primary">
                            <?= htmlspecialchars($user['phone'] ?? 'Chưa cập nhật') ?>
                        </div>
                    </div>

                    <div class="row align-items-center py-3 border-bottom">
                        <div class="col-sm-4 text-muted font-weight-bold mb-1 mb-sm-0">
                            <i class="fas fa-envelope mr-2 text-gray-400"></i>Địa chỉ Email
                        </div>
                        <div class="col-sm-8 text-gray-700">
                            <?= htmlspecialchars($user['email'] ?? 'Chưa cập nhật') ?>
                        </div>
                    </div>

                    <div class="row py-4">
                        <div class="col-12 text-right">
                            <button type="button" class="btn btn-warning shadow-sm font-weight-bold text-dark mr-2" data-toggle="modal" data-target="#modalDoiMatKhau">
                                <i class="fas fa-key mr-1"></i> Đổi mật khẩu tài khoản
                            </button>
                            <a href="nguoidung_edit.php?id=<?= $user['id'] ?>" class="btn btn-primary btn-icon-split shadow-sm">
                                <span class="icon text-white-50">
                                    <i class="fas fa-edit"></i>
                                </span>
                                <span class="text">Chỉnh sửa thông tin cá nhân</span>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalDoiMatKhau" tabindex="-1" role="dialog" aria-labelledby="modalDoiMatKhauLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 12px; border: none;">
            <div class="modal-header bg-warning text-dark py-3" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                <h5 class="modal-title font-weight-bold" id="modalDoiMatKhauLabel">
                    <i class="fas fa-shield-alt mr-2"></i>Thay đổi mật khẩu tài khoản
                </h5>
                <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formDoiMatKhau" method="post" action="doimatkhau_process.php" onsubmit="return validateDoiMatKhauForm()">
                <div class="modal-body p-4">
                    <input type="hidden" name="user_id" value="<?= $user['id'] ?>">

                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-lock mr-1 text-muted"></i> Mật khẩu hiện tại <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="old_password" name="old_password" placeholder="Nhập mật khẩu hiện tại..." style="border-top-left-radius: 6px; border-bottom-left-radius: 6px;" required>
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary btn-toggle-password" type="button" data-target="old_password" style="border-top-right-radius: 6px; border-bottom-right-radius: 6px;">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_old_password"></small>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-key mr-1 text-muted"></i> Mật khẩu mới <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Nhập mật khẩu mới..." style="border-top-left-radius: 6px; border-bottom-left-radius: 6px;" required>
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary btn-toggle-password" type="button" data-target="new_password" style="border-top-right-radius: 6px; border-bottom-right-radius: 6px;">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_new_password"></small>
                    </div>

                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-check-double mr-1 text-muted"></i> Xác nhận mật khẩu mới <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Nhập lại mật khẩu mới..." style="border-top-left-radius: 6px; border-bottom-left-radius: 6px;" required>
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary btn-toggle-password" type="button" data-target="confirm_password" style="border-top-right-radius: 6px; border-bottom-right-radius: 6px;">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_confirm_password"></small>
                    </div>
                </div>
                <div class="modal-footer bg-light py-3" style="border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
                    <button type="button" class="btn btn-secondary px-3 font-weight-bold" style="border-radius: 6px;" data-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" class="btn btn-warning px-4 font-weight-bold text-dark" style="border-radius: 6px;">
                        <i class="fas fa-save mr-1"></i> Cập nhật mật khẩu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Logic xử lý ẩn hiện mật khẩu dùng chung bằng JavaScript thuần (Vanilla JS)
document.addEventListener("DOMContentLoaded", function() {
    const toggleButtons = document.querySelectorAll('.btn-toggle-password');
    
    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Lấy ID của input mục tiêu từ thuộc tính data-target
            const targetId = this.getAttribute('data-target');
            const passwordInput = document.getElementById(targetId);
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
});

// Hàm bẫy lỗi dữ liệu Form Đổi mật khẩu
function validateDoiMatKhauForm() {
    const oldPass = document.getElementById('old_password').value;
    const newPass = document.getElementById('new_password').value;
    const confirmPass = document.getElementById('confirm_password').value;

    const errorOld = document.getElementById('error_old_password');
    const errorNew = document.getElementById('error_new_password');
    const errorConfirm = document.getElementById('error_confirm_password');

    // Khởi tạo trạng thái ban đầu
    errorOld.innerText = "";
    errorNew.innerText = "";
    errorConfirm.innerText = "";

    let isFormValid = true;

    // 1. Kiểm tra độ dài mật khẩu mới
    if (newPass.length < 6) {
        errorNew.innerText = "Mật khẩu mới phải chứa ít nhất từ 6 ký tự trở lên!";
        document.getElementById('new_password').focus();
        isFormValid = false;
    } 
    // 2. Kiểm tra tính an toàn mật khẩu mới (chữ + số)
    else if (!/[a-zA-Z]/.test(newPass) || !/[0-9]/.test(newPass)) {
        errorNew.innerText = "Mật khẩu quá yếu! Vui lòng kết hợp cả chữ cái và chữ số.";
        document.getElementById('new_password').focus();
        isFormValid = false;
    }
    // 3. Tránh việc đặt mật khẩu mới trùng lặp mật khẩu cũ trực quan trên giao diện
    else if (oldPass === newPass) {
        errorNew.innerText = "Mật khẩu mới không được trùng với mật khẩu cũ hiện tại!";
        document.getElementById('new_password').focus();
        isFormValid = false;
    }

    // 4. Kiểm tra sự trùng khớp của mật khẩu xác nhận
    if (newPass !== confirmPass) {
        errorConfirm.innerText = "Xác nhận mật khẩu mới không chính xác! Vui lòng kiểm tra lại.";
        if (isFormValid) {
            document.getElementById('confirm_password').focus();
        }
        isFormValid = false;
    }

    return isFormValid;
}
</script>

<?php require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); ?>