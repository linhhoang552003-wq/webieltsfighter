<?php
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');
require('C:/xampp/htdocs/Webluyenthi/db/connect.php');

// Lấy ID học viên từ URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Xử lý khi form được submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $ngaysinh = mysqli_real_escape_string($conn, $_POST['ngaysinh']);
    $sdt = mysqli_real_escape_string($conn, trim($_POST['sdt']));
    // ĐÃ THÊM: Nhận và làm sạch dữ liệu email từ form
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $diachi = mysqli_real_escape_string($conn, trim($_POST['diachi']));
    $loaihocvien_id = intval($_POST['loaihocvien_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $hocphi_id = intval($_POST['hocphi_id']);
    
    // 🛑 BẪY SỐ ĐIỆN THOẠI Ở BACKEND
    if (!preg_match('/^0[0-9]{9}$/', $sdt)) {
        echo "<script>alert('Thất bại! Số điện thoại phải hợp lệ, bắt đầu bằng số 0 và đúng 10 chữ số.'); window.history.back();</script>";
        exit();
    }
    
    // ĐÃ THÊM: BẪY ĐỊNH DẠNG EMAIL Ở BACKEND
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Thất bại! Địa chỉ Email không đúng định dạng.'); window.history.back();</script>";
        exit();
    }
    
    // 🛑 BẪY LỖI: Kiểm tra trùng Số điện thoại với học viên khác
    $check_sdt_sql = "SELECT id FROM hocvien WHERE sdt = '$sdt' AND id != $id LIMIT 1";
    $check_sdt_result = mysqli_query($conn, $check_sdt_sql);

    if (mysqli_num_rows($check_sdt_result) > 0) {
        echo "<script>alert('Cập nhật thất bại! Số điện thoại này đã được sử dụng bởi một học viên khác.'); window.history.back();</script>";
        exit();
    }

    // ĐÃ THÊM: BẪY LỖI: Kiểm tra trùng Email với học viên khác
    $check_email_sql = "SELECT id FROM hocvien WHERE email = '$email' AND id != $id LIMIT 1";
    $check_email_result = mysqli_query($conn, $check_email_sql);

    if (mysqli_num_rows($check_email_result) > 0) {
        echo "<script>alert('Cập nhật thất bại! Địa chỉ Email này đã được sử dụng bởi một học viên khác.'); window.history.back();</script>";
        exit();
    }

    // ⚡ XỬ LÝ TẢI FILE ẢNH ĐẠI DIỆN MỚI
    $avatar_update = ""; 
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
        $allowed_extensions = array("jpg", "jpeg", "png", "gif", "webp");
        $upload_dir = "C:/xampp/htdocs/Webluyenthi/uploads/avatar/";
        
        $file_name = $_FILES['avatar']['name'];
        $file_size = $_FILES['avatar']['size'];
        $file_tmp  = $_FILES['avatar']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (in_array($file_ext, $allowed_extensions) === false) {
            echo "<script>alert('Thất bại! Chỉ chấp nhận các định dạng ảnh: JPG, JPEG, PNG, GIF, WEBP.'); window.history.back();</script>";
            exit();
        }

        if ($file_size > 2 * 1024 * 1024) {
            echo "<script>alert('Thất bại! Kích thước ảnh vượt quá giới hạn (Tối đa 2MB).'); window.history.back();</script>";
            exit();
        }

        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Tạo tên tệp mới ngẫu nhiên bài bản
        $new_avatar_name = 'hv_' . uniqid('', true) . '.' . $file_ext;
        $target_file = $upload_dir . $new_avatar_name;

        if (move_uploaded_file($file_tmp, $target_file)) {
            // Lấy tên file ảnh cũ để dọn dẹp hệ thống
            $sql_old_img = "SELECT avatar FROM hocvien WHERE id = $id LIMIT 1";
            $res_old_img = mysqli_query($conn, $sql_old_img);
            if ($res_old_img && $row_img = mysqli_fetch_assoc($res_old_img)) {
                $old_avatar = $row_img['avatar'];
                if (!empty($old_avatar) && $old_avatar !== 'default-avatar.png' && file_exists($upload_dir . $old_avatar)) {
                    unlink($upload_dir . $old_avatar); // Xóa ảnh cũ vật lý
                }
            }
            $avatar_update = ", avatar='$new_avatar_name'";
        }
    }

    // Xử lý mật khẩu (Chỉ cập nhật nếu có nhập mới)
    $password_update = "";
    if (!empty($_POST['password'])) {
        $password = mysqli_real_escape_string($conn, $_POST['password']);
        $password_update = ", password='$password'"; 
    }

    // Cập nhật thông tin tổng hợp
    // ĐÃ CẬP NHẬT: Thêm trường `email='$email'` vào câu lệnh SQL UPDATE
    $sql_update = "UPDATE hocvien SET 
                    name='$name', 
                    ngaysinh='$ngaysinh', 
                    sdt='$sdt', 
                    email='$email', 
                    diachi='$diachi', 
                    loaihocvien_id=$loaihocvien_id, 
                    status='$status',
                    hocphi_id=$hocphi_id
                    $password_update
                    $avatar_update 
                   WHERE id = $id";

    if (mysqli_query($conn, $sql_update)) {
        echo "<script>alert('Cập nhật thông tin học viên thành công!'); window.location.href='hocvien.php';</script>";
        exit();
    } else {
        echo "<script>alert('Lỗi: " . mysqli_error($conn) . "');</script>";
    }
}

// Lấy dữ liệu học viên phục vụ hiển thị lên Form
$sql_get = "SELECT * FROM hocvien WHERE id = $id";
$result = mysqli_query($conn, $sql_get);
$hocvien = mysqli_fetch_assoc($result);

if (!$hocvien) {
    die("<div class='container-fluid mt-5'><div class='alert alert-danger'>Không tìm thấy học viên!</div></div>");
}

// Tính toán chữ cái đại diện mặc định từ tên học viên
$name_trimmed = trim($hocvien['name']);
$words = explode(' ', $name_trimmed);
$last_word = end($words);
$first_letter = mb_strtoupper(mb_substr($last_word, 0, 1, 'UTF-8'), 'UTF-8');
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
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Quản lý Học viên</h1>
    </div>

    <div class="card shadow mb-4" style="border-radius: 12px; border: none;">
        <div class="card-header bg-primary text-white py-3" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-user-edit mr-2"></i>Sửa thông tin chi tiết học viên</h6>
        </div>
        
        <div class="card-body p-4 p-md-5">
            <form method="post" action="hocvien_edit.php?id=<?= $id ?>" enctype="multipart/form-data" onsubmit="return validateForm()">
                
                <div class="form-group row justify-content-center text-center mb-4">
                    <div class="col-md-4">
                        <label class="font-weight-bold text-dark small text-uppercase d-block mb-2">
                            <i class="fas fa-image mr-1 text-muted"></i> Ảnh đại diện hiện tại
                        </label>
                        <div class="position-relative d-inline-block">
                            <div id="avatar_container">
                                <?php if (!empty($hocvien['avatar']) && $hocvien['avatar'] !== 'default-avatar.png' && file_exists('C:/xampp/htdocs/Webluyenthi/uploads/avatar/' . $hocvien['avatar'])): ?>
                                    <img id="avatar_preview" src="/Webluyenthi/uploads/avatar/<?= htmlspecialchars($hocvien['avatar']) ?>" 
                                         class="rounded-circle border shadow-sm" 
                                         style="width: 130px; height: 130px; object-fit: cover;"
                                         onerror="this.style.display='none'; document.getElementById('avatar_letter').style.display='inline-flex';">
                                    <div id="avatar_letter" class="avatar-text-lg" style="display: none;"><?= $first_letter ?></div>
                                <?php else: ?>
                                    <div id="avatar_letter" class="avatar-text-lg"><?= $first_letter ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="custom-file mt-2" style="max-width: 250px; margin: 0 auto;">
                            <input type="file" class="custom-file-input" id="avatar" name="avatar" accept="image/*" onchange="previewImage(this)">
                            <label class="custom-file-label text-left small" for="avatar" id="avatar_label" style="border-radius: 6px;">Thay ảnh mới...</label>
                        </div>
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_avatar"></small>
                    </div>
                </div>
                
                <div class="form-group row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-user mr-1 text-muted"></i> Tên học viên <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($hocvien['name']) ?>" style="border-radius: 6px;" oninput="updateAvatarLetter()" required>
                    </div>
                    <div class="col-md-6">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-calendar-alt mr-1 text-muted"></i> Ngày tháng năm sinh <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="ngaysinh" value="<?= !empty($hocvien['ngaysinh']) ? date('Y-m-d', strtotime($hocvien['ngaysinh'])) : '' ?>" style="border-radius: 6px;" required>
                    </div>
                </div>
                
                <div class="form-group row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-phone mr-1 text-muted"></i> Số điện thoại <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="sdt" name="sdt" 
                               value="<?= htmlspecialchars($hocvien['sdt'] ?? '') ?>" 
                               style="border-radius: 6px;" 
                               maxlength="10"
                               pattern="0[0-9]{9}"
                               title="Số điện thoại phải bắt đầu bằng số 0 và có đúng 10 chữ số."
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_sdt"></small>
                    </div>
                    <div class="col-md-6">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-envelope mr-1 text-muted"></i> Địa chỉ Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?= htmlspecialchars($hocvien['email'] ?? '') ?>" 
                               placeholder="Nhập email học viên (VD: name@gmail.com)..." 
                               style="border-radius: 6px;" required>
                        <small class="text-danger font-weight-bold mt-1 d-block" id="error_email"></small>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-map-marker-alt mr-1 text-muted"></i> Địa chỉ <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="diachi" value="<?= htmlspecialchars($hocvien['diachi'] ?? '') ?>" style="border-radius: 6px;" required>
                    </div>
                    <div class="col-md-6">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-graduation-cap mr-1 text-muted"></i> Loại học viên <span class="text-danger">*</span></label>
                        <select class="form-control" name="loaihocvien_id" style="border-radius: 6px;" required>
                            <option value="">-- Chọn loại học viên --</option>
                            <?php
                            $sql_loai = "SELECT * FROM loaihocvien ORDER BY id";
                            $res_loai = mysqli_query($conn, $sql_loai);
                            if($res_loai) {
                                while ($row = mysqli_fetch_assoc($res_loai)) {
                                    $selected = ($row['id'] == $hocvien['loaihocvien_id']) ? "selected" : "";
                                    echo '<option value="' . $row['id'] . '" '.$selected.'>' . htmlspecialchars($row['name']) . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-group row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-toggle-on mr-1 text-muted"></i> Trạng thái học tập <span class="text-danger">*</span></label>
                        <select class="form-control" name="status" style="border-radius: 6px;" required>
                            <option value="Đang học" <?= $hocvien['status'] == 'Đang học' ? 'selected' : '' ?>>Đang học</option>
                            <option value="Bảo lưu" <?= $hocvien['status'] == 'Bảo lưu' ? 'selected' : '' ?>>Bảo lưu</option>
                            <option value="Đã tốt nghiệp" <?= $hocvien['status'] == 'Đã tốt nghiệp' ? 'selected' : '' ?>>Đã tốt nghiệp</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-wallet mr-1 text-muted"></i> Trạng thái học phí <span class="text-danger">*</span></label>
                        <select class="form-control" name="hocphi_id" style="border-radius: 6px;" required>
                            <option value="">-- Chọn trạng thái học phí --</option>
                            <?php
                            $sql_hp = "SELECT * FROM hocphi WHERE status = 1 ORDER BY id";
                            $res_hp = mysqli_query($conn, $sql_hp);
                            if($res_hp) {
                                while ($row_hp = mysqli_fetch_assoc($res_hp)) {
                                    $selected_hp = ($row_hp['id'] == $hocvien['hocphi_id']) ? "selected" : "";
                                    echo '<option value="' . $row_hp['id'] . '" '.$selected_hp.'>' . htmlspecialchars($row_hp['name']) . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-group row">
                    <div class="col-md-12">
                        <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-key mr-1 text-muted"></i> Mật khẩu mới (Tùy chọn)</label>
                        <input type="password" class="form-control" name="password" placeholder="Chỉ nhập nếu muốn đổi mật khẩu mới cho học viên. Để trống nếu muốn giữ nguyên..." style="border-radius: 6px;">
                    </div>
                </div>
                
                <hr class="my-4">
                
                <div class="text-center">
                    <button type="submit" class="btn btn-primary px-4 py-2 font-weight-bold shadow-sm mr-2" style="border-radius: 6px;">
                        <i class="fas fa-save mr-1"></i> Lưu thay đổi
                    </button>
                    <a href="hocvien.php" class="btn btn-secondary px-4 py-2 font-weight-bold shadow-sm" style="border-radius: 6px;">
                        <i class="fas fa-arrow-left mr-1"></i> Trở về
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Tự động đồng bộ chữ cái đại diện khi đổi họ tên học viên trên input field
function updateAvatarLetter() {
    const avatarInput = document.getElementById('avatar');
    if (avatarInput.files && avatarInput.files[0]) return; // Nếu đang hiển thị ảnh mới chọn thì không thay thế bằng chữ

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

// Xử lý Client-side Preview hình ảnh tải lên ngay lập tức cho Học Viên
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
            label.innerText = "Thay ảnh mới...";
            updateAvatarLetter(); 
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
        label.innerText = "Thay ảnh mới...";
        updateAvatarLetter();
    }
}

// Thêm hàm kiểm tra logic Email và SĐT ở Client-side trước khi submit form
function validateForm() {
    const sdt = document.getElementById('sdt').value.trim();
    const email = document.getElementById('email').value.trim();
    
    const errorSdt = document.getElementById('error_sdt');
    const errorEmail = document.getElementById('error_email');
    
    if(errorSdt) errorSdt.innerText = "";
    if(errorEmail) errorEmail.innerText = "";
    
    let isValid = true;

    if (!/^0[0-9]{9}$/.test(sdt)) {
        if(errorSdt) errorSdt.innerText = "Số điện thoại không hợp lệ! Phải bắt đầu bằng số 0 và đúng 10 chữ số.";
        document.getElementById('sdt').focus();
        isValid = false;
    }
    
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        if(errorEmail) errorEmail.innerText = "Định dạng địa chỉ Email không chính xác!";
        document.getElementById('email').focus();
        isValid = false;
    }
    
    return isValid;
}
</script>

<?php require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); ?>