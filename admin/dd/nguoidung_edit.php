<?php 
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sql_str = "SELECT * FROM users WHERE id = $id";
$result = mysqli_query($conn, $sql_str);
$users = mysqli_fetch_assoc($result);

if (!$users) die("<div class='alert alert-warning m-3'>Không tìm thấy người dùng!</div>");

if (isset($_POST['btnUpdate'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $diachi = mysqli_real_escape_string($conn, $_POST['diachi']); 
    $role = (int)$_POST['role'];
    $ngaysinh = mysqli_real_escape_string($conn, date('Y-m-d', strtotime($_POST['ngaysinh'])));

    // 🛑 BẪY SỐ ĐIỆN THOẠI Ở BACKEND
    if (!preg_match('/^0[0-9]{9}$/', $phone)) {
        echo "<script>alert('Thất bại! Số điện thoại phải hợp lệ, bắt đầu bằng số 0 và đúng 10 chữ số.'); window.history.back();</script>";
        exit();
    }

    // ĐÃ SỬA: Cập nhật nhánh logic phân tách dữ liệu cho vai trò Nhân viên (Role 3)
    if ($role === 2) {
        $status = mysqli_real_escape_string($conn, $_POST['status']);
        $loaigiangvien_id = (int)$_POST['loaigiangvien_id'];
        $chucvu_id = "NULL";
    } elseif ($role === 3) {
        $status = mysqli_real_escape_string($conn, $_POST['status_normal']);
        $loaigiangvien_id = "NULL";
        $chucvu_id = 1; // Gán ID chức vụ mặc định cho nhân viên
    } else {
        $status = mysqli_real_escape_string($conn, $_POST['status_normal']);
        $loaigiangvien_id = "NULL";
        $chucvu_id = "NULL";
    }

    // CHECK TRÙNG
    $check_sql = "SELECT id FROM users 
                  WHERE (phone = '$phone' OR email = '$email') 
                  AND id != $id LIMIT 1";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>alert('Thất bại! SĐT hoặc Email bị trùng.'); window.history.back();</script>";
        exit();
    }

    // --- ⚡ XỬ LÝ CẬP NHẬT ẢNH ĐẠI DIỆN MỚI ---
    $avatar_name = $users['avatar']; 

    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
        $target_dir = "C:/xampp/htdocs/Webluyenthi/uploads/";
        
        $file_name = $_FILES['avatar']['name'];
        $file_size = $_FILES['avatar']['size'];
        $file_tmp  = $_FILES['avatar']['tmp_name'];
        
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_exts = array("jpg", "jpeg", "png", "gif", "webp");

        if (in_array($file_ext, $allowed_exts)) {
            if ($file_size <= 2 * 1024 * 1024) {
                $new_file_name = time() . '_' . uniqid() . '.' . $file_ext;
                $target_file = $target_dir . $new_file_name;

                if (move_uploaded_file($file_tmp, $target_file)) {
                    if (!empty($users['avatar']) && $users['avatar'] != 'default-avatar.png') {
                        $old_file_path = $target_dir . $users['avatar'];
                        if (file_exists($old_file_path)) {
                            unlink($old_file_path);
                        }
                    }
                    $avatar_name = $new_file_name; 
                }
            } else {
                echo "<script>alert('Dung lượng ảnh upload không được vượt quá 2MB!'); window.history.back();</script>";
                exit();
            }
        } else {
            echo "<script>alert('Định dạng file không hợp lệ! Chỉ chấp nhận JPG, JPEG, PNG, GIF, WEBP.'); window.history.back();</script>";
            exit();
        }
    }
    // ------------------------------------------

    $val_loaigiangvien = ($loaigiangvien_id === "NULL") ? "NULL" : "'$loaigiangvien_id'";
    $val_chucvu = ($chucvu_id === "NULL") ? "NULL" : "'$chucvu_id'";
    $avatar_db = mysqli_real_escape_string($conn, $avatar_name);

    // ✅ ĐÃ SỬA: Thêm thay đổi cho cột `chucvu_id` vào câu lệnh SQL UPDATE
    $sql_update = "UPDATE users 
                   SET name = '$name',
                       ngaysinh = '$ngaysinh',
                       phone = '$phone',
                       email = '$email',
                       diachi = '$diachi',
                       role = $role,
                       loaigiangvien_id = $val_loaigiangvien,
                       chucvu_id = $val_chucvu,
                       status = '$status',
                       avatar = '$avatar_db'
                   WHERE id = $id";
    
    if (mysqli_query($conn, $sql_update)) {
        echo "<script>alert('Cập nhật thành công!'); window.location.href = 'nguoidung.php';</script>";
        exit();
    }
}
?>

<style>
.avatar-text-lg {
    width: 130px; height: 130px; border-radius: 50%;
    background-color: #4e73df; color: white; font-weight: bold;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 50px; text-transform: uppercase; border: 2px solid #ddd;
    box-shadow: 0 .125rem .25rem rgba(0,0,0,.075)!important;
}
</style>

<div class="container-fluid pb-5">
    <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-2">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Quản lý Tài khoản</h1>
    </div>

    <div class="card shadow mb-4" style="border-radius: 12px; border: none;">
        <div class="card-header bg-primary text-white py-3" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-edit mr-2"></i>Cập nhật thông tin người dùng</h6>
        </div>
        
        <div class="card-body p-4 p-md-5">
            <form method="post" enctype="multipart/form-data">

                <div class="form-group row justify-content-center text-center mb-4">
                    <div class="col-md-4">
                        <label class="font-weight-bold text-dark small text-uppercase d-block mb-2">
                            <i class="fas fa-image mr-1 text-muted"></i> Ảnh đại diện hiện tại
                        </label>
                        <div class="position-relative d-inline-block">
                            <div id="avatar_container">
                                <?php 
                                    $has_avatar = (!empty($users['avatar']) && $users['avatar'] !== 'default-avatar.png');
                                    if ($has_avatar): 
                                ?>
                                    <img id="avatar_preview" src="/Webluyenthi/uploads/<?= htmlspecialchars($users['avatar']) ?>" 
                                         class="rounded-circle border shadow-sm" 
                                         style="width: 130px; height: 130px; object-fit: cover;"
                                         onerror="this.style.display='none'; document.getElementById('avatar_fallback').style.display='inline-flex';">
                                    <div id="avatar_fallback" class="avatar-text-lg" style="display: none;">?</div>
                                <?php else: ?>
                                    <div id="avatar_letter" class="avatar-text-lg">?</div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="custom-file mt-2" style="max-width: 250px; margin: 0 auto;">
                            <input type="file" class="custom-file-input" id="avatar" name="avatar" accept="image/*" onchange="previewImage(this)">
                            <label class="custom-file-label text-left small" for="avatar" id="avatar_label" style="border-radius: 6px;">Thay đổi ảnh...</label>
                        </div>
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_avatar"></small>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-user mr-1 text-muted"></i> Tên người dùng <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($users['name']) ?>" style="border-radius: 6px;" oninput="updateAvatarLetter()" required>
                    </div>

                    <div class="col-md-6">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-calendar-alt mr-1 text-muted"></i> Ngày sinh <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="ngaysinh" value="<?= date('Y-m-d', strtotime($users['ngaysinh'])) ?>" style="border-radius: 6px;" required>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-phone mr-1 text-muted"></i> Số điện thoại <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="phone" 
                               value="<?= htmlspecialchars($users['phone']) ?>" 
                               style="border-radius: 6px;" 
                               maxlength="10"
                               pattern="0[0-9]{9}"
                               title="Số điện thoại phải bắt đầu bằng số 0 và có đúng 10 chữ số."
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                    </div>

                    <div class="col-md-6">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-envelope mr-1 text-muted"></i> Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($users['email']) ?>" style="border-radius: 6px;" required>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-12">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-map-marker-alt mr-1 text-muted"></i> Địa chỉ hiện tại <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="diachi" value="<?= htmlspecialchars($users['diachi'] ?? '') ?>" style="border-radius: 6px;" required>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-user-shield mr-1 text-muted"></i> Vai trò <span class="text-danger">*</span></label>
                        <select class="form-control" id="role" name="role" onchange="toggleLecturerType()" style="border-radius: 6px;" required>
                            <option value="1" <?= $users['role'] == 1 ? 'selected' : '' ?>>Admin</option>
                            <option value="2" <?= $users['role'] == 2 ? 'selected' : '' ?>>Giảng viên</option>
                            <option value="3" <?= $users['role'] == 3 ? 'selected' : '' ?>>Nhân viên</option>
                        </select>
                    </div>

                    <div class="col-md-6" id="normal_status_container" style="display: <?= $users['role'] != 2 ? 'block' : 'none' ?>;">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-toggle-on mr-1 text-muted"></i> Trạng thái hoạt động <span class="text-danger">*</span></label>
                        <select class="form-control" name="status_normal" style="border-radius: 6px;">
                            <option value="Hoạt động" <?= $users['status']=='Hoạt động'?'selected':'' ?>>Hoạt động</option>
                            <option value="Tạm khóa" <?= $users['status']=='Tạm khóa'?'selected':'' ?>>Tạm khóa</option>
                        </select>
                    </div>
                </div>

                <div class="form-group row" id="lecturer_type_container" style="display: <?= $users['role'] == 2 ? 'flex' : 'none' ?>;">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-graduation-cap mr-1 text-muted"></i> Chuyên môn giảng viên <span class="text-danger">*</span></label>
                        <select class="form-control" name="loaigiangvien_id" style="border-radius: 6px;">
                            <?php
                            $res = mysqli_query($conn, "SELECT * FROM loaigiangvien");
                            while ($r = mysqli_fetch_assoc($res)) {
                                $selected = ($r['id'] == $users['loaigiangvien_id']) ? "selected" : "";
                                echo "<option value='{$r['id']}' $selected>{$r['name']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-toggle-on mr-1 text-muted"></i> Trạng thái hoạt động <span class="text-danger">*</span></label>
                        <select class="form-control" name="status" style="border-radius: 6px;">
                            <option value="Hoạt động" <?= $users['status']=='Hoạt động'?'selected':'' ?>>Hoạt động</option>
                            <option value="Tạm khóa" <?= $users['status']=='Tạm khóa'?'selected':'' ?>>Tạm khóa</option>
                        </select>
                    </div>
                </div>

                <hr class="my-4">

                <div class="text-center">
                    <button type="submit" class="btn btn-primary px-4 py-2 font-weight-bold shadow-sm mr-2" name="btnUpdate" style="border-radius: 6px;">
                        <i class="fas fa-save mr-1"></i> Lưu thay đổi
                    </button>
                    <a href="nguoidung.php" class="btn btn-secondary px-4 py-2 font-weight-bold shadow-sm" style="border-radius: 6px;">
                        <i class="fas fa-arrow-left mr-1"></i> Trở về
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
const originalHasAvatar = <?= $has_avatar ? 'true' : 'false' ?>;
const originalAvatarSrc = "/Webluyenthi/uploads/<?= htmlspecialchars($users['avatar']) ?>";

function updateAvatarLetter() {
    const avatarInput = document.getElementById('avatar');
    if ((avatarInput.files && avatarInput.files[0]) || originalHasAvatar) return;

    const nameValue = document.getElementById('name').value.trim();
    const container = document.getElementById('avatar_container');
    
    if (nameValue === "") {
        container.innerHTML = `<div id="avatar_letter" class="avatar-text-lg">?</div>`;
        return;
    }

    const words = nameValue.split(/\s+/);
    const lastWord = words[words.length - 1];
    const firstLetter = lastWord.charAt(0).toUpperCase();
    container.innerHTML = `<div id="avatar_letter" class="avatar-text-lg">${firstLetter}</div>`;
}

document.addEventListener("DOMContentLoaded", function() {
    updateAvatarLetter();
});

function previewImage(input) {
    const container = document.getElementById('avatar_container');
    const label = document.getElementById('avatar_label');
    const err = document.getElementById('error_avatar');
    
    err.innerText = "";

    if (input.files && input.files[0]) {
        const file = input.files[0];
        
        if (file.size > 2 * 1024 * 1024) {
            err.innerText = "Kích thước ảnh quá lớn (Tối đa 2MB)";
            input.value = "";
            label.innerText = "Thay đổi ảnh...";
            
            if (originalHasAvatar) {
                container.innerHTML = `<img id="avatar_preview" src="${originalAvatarSrc}" class="rounded-circle border shadow-sm" style="width: 130px; height: 130px; object-fit: cover;">`;
            } else {
                updateAvatarLetter();
            }
            return;
        }

        label.innerText = file.name;

        const reader = new FileReader();
        reader.onload = function(e) {
            container.innerHTML = `<img id="avatar_preview" src="${e.target.result}" 
                                         class="rounded-circle border shadow-sm" 
                                         style="width: 130px; height: 130px; object-fit: cover;">`;
        }
        reader.readAsDataURL(file);
    } else {
        if (originalHasAvatar) {
            container.innerHTML = `<img id="avatar_preview" src="${originalAvatarSrc}" class="rounded-circle border shadow-sm" style="width: 130px; height: 130px; object-fit: cover;">`;
        } else {
            updateAvatarLetter();
        }
    }
}

// ĐÃ SỬA: Đồng bộ hóa logic ẩn/hiện trường chuyên môn khi chọn vai trò (Chỉ role = 2 mới hiện khối giảng viên)
function toggleLecturerType() {
    const role = document.getElementById('role').value;
    if (role === "2") {
        document.getElementById('lecturer_type_container').style.display = "flex";
        document.getElementById('normal_status_container').style.display = "none";
    } else {
        document.getElementById('lecturer_type_container').style.display = "none";
        document.getElementById('normal_status_container').style.display = "block";
    }
}
</script>

<?php require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); ?>